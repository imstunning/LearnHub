<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateChallengeAttempts extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `challenge_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `challenge_id` BIGINT UNSIGNED NOT NULL,
  `challenge_version` INT UNSIGNED NOT NULL,
  `snapshot_json` JSON NOT NULL,
  `matched_json` JSON NOT NULL,
  `status` ENUM('in_progress','completed','stale') NOT NULL DEFAULT 'in_progress',
  `start_key` CHAR(36) NOT NULL,
  `version` INT UNSIGNED NOT NULL DEFAULT 1,
  `completed_at` DATETIME(6) NULL DEFAULT NULL,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT `fk_challenge_attempts_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_challenge_attempts_challenge_id` FOREIGN KEY (`challenge_id`) REFERENCES `challenges` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_challenge_attempts_1` (`user_id`, `start_key`),
  KEY `ix_challenge_attempts_2` (`user_id`, `challenge_id`, `status`),
  KEY `ix_challenge_attempts_3` (`challenge_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `challenge_attempts`');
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
