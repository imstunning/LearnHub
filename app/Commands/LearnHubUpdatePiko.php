<?php
namespace App\Commands;

use App\Libraries\ContentCatalog;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use RuntimeException;

/** One-time, idempotent asset patch for the approved Piko design. No schema changes. */
final class LearnHubUpdatePiko extends BaseCommand
{
    protected $group = 'LearnHub';
    protected $name = 'learnhub:update-piko';
    protected $description = 'Apply Piko v1.4 to existing assets and synchronize their metadata.';
    protected $usage = 'learnhub:update-piko <absolute-payload-directory>';

    private function insist(bool $ok, string $message): void
    { if (!$ok) throw new RuntimeException($message); }

    private function read(string $file): string
    {
        $data = is_file($file) && !is_link($file) ? file_get_contents($file) : false;
        if ($data === false) throw new RuntimeException('Cannot read '.$file);
        return $data;
    }

    private function write(string $file, string $data): void
    {
        $tmp = tempnam(dirname($file), '.piko-');
        if ($tmp === false) throw new RuntimeException('Cannot prepare '.$file);
        try {
            if (file_put_contents($tmp, $data) !== strlen($data)) throw new RuntimeException('Write failed '.$file);
            $mode = is_file($file) ? (fileperms($file) & 0777) : 0644;
            if (!chmod($tmp, $mode) || !rename($tmp, $file)) throw new RuntimeException('Replace failed '.$file);
        } finally { if (is_file($tmp)) unlink($tmp); }
    }

    public function run(array $params)
    {
        $db = null; $locked = false; $transaction = false; $written = []; $backup = null;
        try {
            $this->insist(ENVIRONMENT === 'development', 'Development environment required.');
            $payload = realpath($params[0] ?? '');
            $this->insist($payload !== false && is_dir($payload), 'Payload directory missing. Run the supplied apply.sh.');
            $manifestPath = $payload.'/docs/sync/piko-v1.4.json';
            $manifest = json_decode($this->read($manifestPath), true, 512, JSON_THROW_ON_ERROR);
            $this->insist(($manifest['version'] ?? '') === '1.4' && count($manifest['changes'] ?? []) === 13, 'Unexpected patch manifest.');
            $catalogPath = ROOTPATH.'content/assets.json';
            $catalogRaw = $this->read($catalogPath);
            $catalog = json_decode($catalogRaw, true, 512, JSON_THROW_ON_ERROR);
            $index = array_flip(array_column($catalog, 'id'));
            $db = db_connect();
            $name = $db->query('SELECT DATABASE() AS db')->getRowArray()['db'] ?? '';
            $this->insist($name === 'learnhub_db', 'Expected learnhub_db. No data changed.');
            $lock = $db->query('SELECT GET_LOCK(?, 10) AS acquired', ['learnhub_seed_'.$name])->getRowArray();
            $locked = (int)($lock['acquired'] ?? 0) === 1;
            $this->insist($locked, 'Cannot obtain catalog lock.');
            $db->transException(true);
            $this->insist($db->transBegin(), 'Cannot start transaction.');
            $transaction = true;
            $files = []; $updates = []; $seen = [];
            foreach ($manifest['changes'] as $change) {
                $id = $change['id']; $path = $change['path']; $before = $change['before']; $after = $change['after'];
                $this->insist(!isset($seen[$id]) && isset($index[$id]) && preg_match('#^assets/[a-zA-Z0-9_/-]+\.svg$#D', $path) === 1 && !str_contains($path, '..'), 'Invalid patch ID/path.');
                $seen[$id] = true; $i = $index[$id];
                $this->insist($catalog[$i]['public_path'] === $path, 'Catalog path changed: '.$id);
                $dest = FCPATH.$path;
                $old = $this->read($dest); $new = $this->read($payload.'/public/'.$path);
                $this->insist(in_array(hash('sha256', $old), [$before['sha256'], $after['sha256']], true), 'Local asset changed: '.$path.'. No overwrite.');
                $this->insist(hash('sha256', $new) === $after['sha256'] && strlen($new) === $after['byte_size'], 'Payload damaged: '.$path);
                foreach ($before as $key => $value) {
                    $this->insist(in_array($catalog[$i][$key] ?? null, [$value, $after[$key]], true), 'Catalog field changed: '.$id.'/'.$key.'. No overwrite.');
                    $catalog[$i][$key] = $after[$key];
                }
                $row = $db->query('SELECT id, storage_key, mime_type, byte_size, alt_text, brief_json FROM assets WHERE content_id = ? FOR UPDATE', [$id])->getRowArray();
                $this->insist(is_array($row) && $row['storage_key'] === $path && $row['mime_type'] === 'image/svg+xml', 'Database asset missing or changed: '.$id);
                $brief = json_decode($row['brief_json'], true, 512, JSON_THROW_ON_ERROR);
                foreach (['sha256','description','license_note'] as $key) {
                    $this->insist(in_array($brief[$key] ?? null, [$before[$key], $after[$key]], true), 'Database metadata changed: '.$id.'/'.$key);
                    $brief[$key] = $after[$key];
                }
                $this->insist(in_array((int)$row['byte_size'], [$before['byte_size'], $after['byte_size']], true) && in_array($row['alt_text'], [$before['alt_text'], $after['alt_text']], true), 'Database asset fields changed: '.$id);
                $updates[] = ['id'=>$row['id'], 'byte_size'=>$after['byte_size'], 'alt_text'=>$after['alt_text'], 'brief_json'=>json_encode($brief, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)];
                if ($old !== $new) $files[$dest] = ['old'=>$old,'new'=>$new,'relative'=>'public/'.$path];
            }
            $newCatalog = json_encode($catalog, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)."\n";
            if ($catalogRaw !== $newCatalog) $files[$catalogPath] = ['old'=>$catalogRaw,'new'=>$newCatalog,'relative'=>'content/assets.json'];
            // Keep pre-patch file copies outside the project and web root. No .env or DB password copied.
            if ($files !== []) {
                $backup = dirname(rtrim(ROOTPATH, '/\\')).'/LearnHub_Piko_Backup_'.date('Ymd_His').'_'.bin2hex(random_bytes(3));
                $this->insist(mkdir($backup, 0700), 'Cannot create backup folder.');
                foreach ($files as $file) {
                    $target = $backup.'/'.$file['relative'];
                    if (!is_dir(dirname($target))) $this->insist(mkdir(dirname($target), 0700, true), 'Cannot create backup directory.');
                    $this->insist(file_put_contents($target, $file['old']) === strlen($file['old']), 'Backup failed.');
                }
                foreach ($files as $dest => $file) { $this->write($dest, $file['new']); $written[$dest] = $file['old']; }
            }
            // Validate all 73 files and content references before committing DB metadata.
            (new ContentCatalog(rtrim(ROOTPATH, '/\\')))->plan();
            foreach ($updates as $update) {
                $id = $update['id']; unset($update['id']);
                $this->insist($db->table('assets')->where('id', $id)->update($update), 'Asset metadata update failed.');
            }
            $this->insist($db->transStatus() && $db->transCommit(), 'Database commit failed.');
            $transaction = false; $written = [];
            CLI::write('PASS: Piko v1.4 applied. 13 assets synchronized; IDs, schema, and learner history unchanged.', 'green');
            if ($backup !== null) CLI::write('File backup: '.$backup);
            return 0;
        } catch (\Throwable $e) {
            if ($transaction && $db !== null) $db->transRollback();
            foreach ($written as $dest => $old) {
                try { $this->write($dest, $old); } catch (\Throwable $restore) { CLI::error('Restore needed: '.$dest); }
            }
            CLI::error('Piko update stopped: '.$e->getMessage());
            if ($backup !== null) CLI::write('File backup: '.$backup);
            return 1;
        } finally {
            if ($locked && $db !== null) $db->query('SELECT RELEASE_LOCK(?)', ['learnhub_seed_learnhub_db']);
        }
    }
}
