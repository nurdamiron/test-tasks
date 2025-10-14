<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251014194907 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX idx_50586597b8b4e6');
        $this->addSql('ALTER TABLE tasks ADD user_id INT NOT NULL');
        $this->addSql('ALTER TABLE tasks ADD createdAt TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE tasks ADD updatedAt TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE tasks DROP created_at');
        $this->addSql('ALTER TABLE tasks DROP updated_at');
        $this->addSql('ALTER TABLE tasks ALTER id DROP DEFAULT');
        $this->addSql('ALTER TABLE tasks ALTER status DROP DEFAULT');
        $this->addSql('ALTER TABLE tasks ADD CONSTRAINT FK_50586597A76ED395 FOREIGN KEY (user_id) REFERENCES users (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_50586597A76ED395 ON tasks (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE tasks DROP CONSTRAINT FK_50586597A76ED395');
        $this->addSql('DROP INDEX IDX_50586597A76ED395');
        $this->addSql('ALTER TABLE tasks ADD created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE tasks ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE tasks DROP user_id');
        $this->addSql('ALTER TABLE tasks DROP createdAt');
        $this->addSql('ALTER TABLE tasks DROP updatedAt');
        $this->addSql('CREATE SEQUENCE tasks_id_seq');
        $this->addSql('SELECT setval(\'tasks_id_seq\', (SELECT MAX(id) FROM tasks))');
        $this->addSql('ALTER TABLE tasks ALTER id SET DEFAULT nextval(\'tasks_id_seq\')');
        $this->addSql('ALTER TABLE tasks ALTER status SET DEFAULT \'pending\'');
        $this->addSql('CREATE INDEX idx_50586597b8b4e6 ON tasks (status)');
    }
}
