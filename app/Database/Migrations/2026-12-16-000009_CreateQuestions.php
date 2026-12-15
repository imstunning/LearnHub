<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateQuestions extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `questions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_id` VARCHAR(64) NOT NULL,
  `material_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `world_id` BIGINT UNSIGNED NOT NULL,
  `usage` ENUM('practice','quiz','both') NOT NULL DEFAULT 'practice',
  `text` TEXT NOT NULL,
  `explanation` TEXT NOT NULL,
  `difficulty` VARCHAR(32) NOT NULL DEFAULT 'dasar',
  `learning_objective` TEXT NOT NULL,
  `version` INT UNSIGNED NOT NULL DEFAULT 1,
  `publication_status` ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  `display_order` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `visual_mode` ENUM('text','image','image_label') NOT NULL DEFAULT 'text',
  `prompt_asset_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `prompt_alt_text` VARCHAR(500) NULL DEFAULT NULL,
  CONSTRAINT `fk_questions_material_id` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_questions_world_id` FOREIGN KEY (`world_id`) REFERENCES `learning_worlds` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_questions_prompt_asset_id` FOREIGN KEY (`prompt_asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_questions_1` (`content_id`),
  KEY `ix_questions_2` (`material_id`, `usage`, `publication_status`),
  KEY `ix_questions_3` (`world_id`, `publication_status`),
  KEY `ix_questions_4` (`prompt_asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `questions`');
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
