<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
final class LinkSubmissionRevisions extends Migration
{
    public function up() { $this->requireDatabase(); $this->db->query('ALTER TABLE `submissions` ADD CONSTRAINT `fk_submissions_active_revision_id` FOREIGN KEY (`active_revision_id`) REFERENCES `submission_revisions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT, ADD CONSTRAINT `fk_submissions_active_grade_id` FOREIGN KEY (`active_grade_id`) REFERENCES `submission_revisions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT'); }
    public function down() { $this->requireDatabase(true); $this->db->query('ALTER TABLE `submissions` DROP FOREIGN KEY `fk_submissions_active_revision_id`, DROP FOREIGN KEY `fk_submissions_active_grade_id`'); }

    private function requireDatabase(bool $rollback = false): void
    {
        $name = $this->db->query('SELECT DATABASE() AS db')->getRowArray()['db'] ?? '';
        $expected = ENVIRONMENT === 'testing' ? 'learnhub_test' : 'learnhub_db';
        if (!in_array(ENVIRONMENT, ['development','testing'], true) || $name !== $expected || ($rollback && ENVIRONMENT !== 'testing')) {
            throw new \RuntimeException('Migration restricted to designated local DB; rollback only on isolated testing DB.');
        }
    }
}
