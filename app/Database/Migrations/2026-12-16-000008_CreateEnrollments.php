<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateEnrollments extends Migration
{
    public function up()
    {
        $this->requireDatabase();
        $this->db->query("SET time_zone = '+00:00'");
        $this->db->query(<<<'SQL'
CREATE TABLE `enrollments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `world_id` BIGINT UNSIGNED NOT NULL,
  `last_material_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `last_opened_at` DATETIME(6) NULL DEFAULT NULL,
  `created_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  `updated_at` DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT `fk_enrollments_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_enrollments_world_id` FOREIGN KEY (`world_id`) REFERENCES `learning_worlds` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `fk_enrollments_last_material_id` FOREIGN KEY (`last_material_id`) REFERENCES `materials` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_enrollments_1` (`user_id`, `world_id`),
  KEY `ix_enrollments_2` (`user_id`, `last_opened_at`),
  KEY `ix_enrollments_3` (`world_id`),
  KEY `ix_enrollments_4` (`last_material_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
SQL);
    }

    public function down()
    {
        $this->requireDatabase(true);
        $this->db->query('DROP TABLE `enrollments`');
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
