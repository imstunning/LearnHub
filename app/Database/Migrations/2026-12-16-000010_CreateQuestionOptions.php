<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateQuestionOptions extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `question_options` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `content_id` VARCHAR(64) NOT NULL,
  `question_id` BIGINT UNSIGNED NOT NULL,
  `text` TEXT NOT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `incorrect_feedback` TEXT NULL DEFAULT NULL,
  `display_order` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `asset_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `asset_alt_text` VARCHAR(500) NULL DEFAULT NULL,
  CONSTRAINT `fk_question_options_question_id` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_question_options_asset_id` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_question_options_1` (`content_id`),
  UNIQUE KEY `uq_question_options_2` (`question_id`, `display_order`),
  KEY `ix_question_options_3` (`question_id`, `is_correct`),
  KEY `ix_question_options_4` (`asset_id`),
  CONSTRAINT `ck_question_options_0` CHECK (display_order BETWEEN 1 AND 4)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `question_options`');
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
