<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateAssets extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `assets` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_id` VARCHAR(64) NOT NULL,
  `name` VARCHAR(120) NOT NULL,
  `filename` VARCHAR(160) NOT NULL,
  `alt_text` VARCHAR(500) NOT NULL,
  `related_ref` VARCHAR(64) NOT NULL,
  `brief_json` JSON NOT NULL,
  `storage_key` VARCHAR(255) NULL DEFAULT NULL,
  `mime_type` VARCHAR(100) NULL DEFAULT NULL,
  `byte_size` INT UNSIGNED NULL DEFAULT NULL,
  `readiness` ENUM('planned','ready') NOT NULL DEFAULT 'planned',
  `publication_status` ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_assets_1` (`content_id`),
  UNIQUE KEY `uq_assets_2` (`storage_key`),
  KEY `ix_assets_3` (`readiness`, `publication_status`),
  CONSTRAINT `ck_assets_0` CHECK (readiness='planned' OR (storage_key IS NOT NULL AND mime_type IS NOT NULL AND byte_size IS NOT NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `assets`');
    }

    private function requireDatabase(bool $rollback = false): void
    {
        $name = $this->db->query('SELECT DATABASE() AS db')->getRowArray()['db'] ?? '';
        $target = (string) getenv('LEARNHUB_INIT_DATABASE');

        if (
            !$rollback
            && ENVIRONMENT === 'production'
            && PHP_SAPI === 'cli'
            && getenv('LEARNHUB_PRODUCTION_INIT') === '1'
            && (bool) getenv('RAILWAY_ENVIRONMENT_ID')
            && $target !== ''
            && !in_array($target, ['learnhub_db', 'learnhub_test'], true)
            && $name === $target
        ) {
            return;
        }

        $expected = ENVIRONMENT === 'testing' ? 'learnhub_test' : 'learnhub_db';
        if (!in_array(ENVIRONMENT, ['development','testing'], true) || $name !== $expected || ($rollback && ENVIRONMENT !== 'testing')) {
            throw new \RuntimeException('Migration restricted to designated local DB; rollback only on isolated testing DB.');
        }
    }
}
