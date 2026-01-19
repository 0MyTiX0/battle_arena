<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251107073925 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is modified to drop and recreate FK safely (drop only if exists)
        $this->addSql("SET @fk := (SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sporty' AND COLUMN_NAME = 'created_by_id' LIMIT 1)");
        $this->addSql("SET @sql := IF(@fk IS NOT NULL, CONCAT('ALTER TABLE sporty DROP FOREIGN KEY ', @fk), 'SELECT 1')");
        $this->addSql('PREPARE stmt FROM @sql');
        $this->addSql('EXECUTE stmt');
        $this->addSql('DEALLOCATE PREPARE stmt');

        $this->addSql('ALTER TABLE sporty CHANGE created_by_id created_by_id INT NOT NULL');

        $this->addSql("SET @fk2 := (SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sporty' AND COLUMN_NAME = 'created_by_id' LIMIT 1)");
        $this->addSql("SET @sql2 := IF(@fk2 IS NULL, CONCAT('ALTER TABLE sporty ADD CONSTRAINT FK_931C1002B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)'), 'SELECT 1')");
        $this->addSql('PREPARE stmt2 FROM @sql2');
        $this->addSql('EXECUTE stmt2');
        $this->addSql('DEALLOCATE PREPARE stmt2');
    }

    public function down(Schema $schema): void
    {
        // reverse the change: drop FK (if exists), make column nullable, re-add FK (if absent)
        $this->addSql("SET @fk := (SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sporty' AND COLUMN_NAME = 'created_by_id' LIMIT 1)");
        $this->addSql("SET @sql := IF(@fk IS NOT NULL, CONCAT('ALTER TABLE sporty DROP FOREIGN KEY ', @fk), 'SELECT 1')");
        $this->addSql('PREPARE stmt FROM @sql');
        $this->addSql('EXECUTE stmt');
        $this->addSql('DEALLOCATE PREPARE stmt');

        $this->addSql('ALTER TABLE sporty CHANGE created_by_id created_by_id INT DEFAULT NULL');

        $this->addSql("SET @fk2 := (SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'sporty' AND COLUMN_NAME = 'created_by_id' LIMIT 1)");
        $this->addSql("SET @sql2 := IF(@fk2 IS NULL, CONCAT('ALTER TABLE sporty ADD CONSTRAINT FK_931C1002B03A8386 FOREIGN KEY (created_by_id) REFERENCES `user` (id)'), 'SELECT 1')");
        $this->addSql('PREPARE stmt2 FROM @sql2');
        $this->addSql('EXECUTE stmt2');
        $this->addSql('DEALLOCATE PREPARE stmt2');
    }
}
