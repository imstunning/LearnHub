<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateSubmissionRevisions extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `submission_revisions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `submission_id` BIGINT UNSIGNED NOT NULL,
  `sequence_no` INT UNSIGNED NOT NULL,
  `kind` ENUM('answer','grade','reopen') NOT NULL,
  `actor_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `answer_revision_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `answer_text` TEXT NULL DEFAULT NULL,
  `file_key` VARCHAR(255) NULL DEFAULT NULL,
  `file_mime` VARCHAR(100) NULL DEFAULT NULL,
  `file_size` INT UNSIGNED NULL DEFAULT NULL,
  `file_label` VARCHAR(160) NULL DEFAULT NULL,
  `assignment_snapshot` JSON NULL DEFAULT NULL,
  `score` DECIMAL(5,2) NULL DEFAULT NULL,
  `rubric_scores` JSON NULL DEFAULT NULL,
  `feedback` TEXT NULL DEFAULT NULL,
  `reason` VARCHAR(500) NULL DEFAULT NULL,
  `request_key` CHAR(36) NOT NULL,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT `fk_submission_revisions_submission_id` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_submission_revisions_actor_id` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  CONSTRAINT `fk_submission_revisions_answer_revision_id` FOREIGN KEY (`answer_revision_id`) REFERENCES `submission_revisions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_submission_revisions_1` (`file_key`),
  UNIQUE KEY `uq_submission_revisions_2` (`submission_id`, `sequence_no`),
  UNIQUE KEY `uq_submission_revisions_3` (`submission_id`, `request_key`),
  KEY `ix_submission_revisions_4` (`submission_id`, `kind`),
  KEY `ix_submission_revisions_5` (`actor_id`),
  KEY `ix_submission_revisions_6` (`answer_revision_id`),
  CONSTRAINT `ck_submission_revisions_0` CHECK (score IS NULL OR score BETWEEN 0 AND 100),
  CONSTRAINT `ck_submission_revisions_1` CHECK (file_size IS NULL OR file_size <= 5242880)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `submission_revisions`');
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
