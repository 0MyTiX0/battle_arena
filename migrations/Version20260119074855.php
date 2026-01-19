<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260119074855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game ADD declared_winner_by_player1_id INT DEFAULT NULL, ADD declared_winner_by_player2_id INT DEFAULT NULL, DROP score_player1, DROP score_player2');
        $this->addSql('ALTER TABLE game ADD CONSTRAINT FK_232B318C4C3DD06B FOREIGN KEY (declared_winner_by_player1_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE game ADD CONSTRAINT FK_232B318C5E887F85 FOREIGN KEY (declared_winner_by_player2_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_232B318C4C3DD06B ON game (declared_winner_by_player1_id)');
        $this->addSql('CREATE INDEX IDX_232B318C5E887F85 ON game (declared_winner_by_player2_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game DROP FOREIGN KEY FK_232B318C4C3DD06B');
        $this->addSql('ALTER TABLE game DROP FOREIGN KEY FK_232B318C5E887F85');
        $this->addSql('DROP INDEX IDX_232B318C4C3DD06B ON game');
        $this->addSql('DROP INDEX IDX_232B318C5E887F85 ON game');
        $this->addSql('ALTER TABLE game ADD score_player1 INT DEFAULT NULL, ADD score_player2 INT DEFAULT NULL, DROP declared_winner_by_player1_id, DROP declared_winner_by_player2_id');
    }
}
