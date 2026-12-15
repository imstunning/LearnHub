<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateMaterials extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `materials` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_id` VARCHAR(64) NOT NULL,
  `module_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `objective` TEXT NOT NULL,
  `core_concept` TEXT NOT NULL,
  `duration_min` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `duration_max` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `asset_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `stages_json` JSON NOT NULL,
  `metadata_json` JSON NOT NULL,
  `attachment_key` VARCHAR(255) NULL DEFAULT NULL,
  `attachment_mime` VARCHAR(100) NULL DEFAULT NULL,
  `attachment_size` INT UNSIGNED NULL DEFAULT NULL,
  `attachment_label` VARCHAR(160) NULL DEFAULT NULL,
  `version` INT UNSIGNED NOT NULL DEFAULT 1,
  `publication_status` ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT `fk_materials_module_id` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_materials_asset_id` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_materials_1` (`content_id`),
  UNIQUE KEY `uq_materials_2` (`attachment_key`),
  UNIQUE KEY `uq_materials_3` (`module_id`, `display_order`),
  KEY `ix_materials_4` (`module_id`, `publication_status`, `display_order`),
  KEY `ix_materials_5` (`asset_id`),
  CONSTRAINT `ck_materials_0` CHECK (duration_min > 0 AND duration_max >= duration_min),
  CONSTRAINT `ck_materials_1` CHECK (JSON_TYPE(stages_json) = 'ARRAY' AND JSON_LENGTH(stages_json) = 7)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `materials`');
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
