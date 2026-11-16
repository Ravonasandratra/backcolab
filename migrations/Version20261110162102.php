<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261110162102 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY `FK_534E688019EB6921`');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY `FK_534E6880A53A8AA`');
        $this->addSql('DROP INDEX UNIQ_534E688019EB6921 ON work');
        $this->addSql('DROP INDEX UNIQ_534E6880A53A8AA ON work');
        $this->addSql('ALTER TABLE work DROP client_id, DROP provider_id');
        $this->addSql('ALTER TABLE work_tasks CHANGE estimated_at estimated_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work ADD client_id INT DEFAULT NULL, ADD provider_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT `FK_534E688019EB6921` FOREIGN KEY (client_id) REFERENCES profil (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT `FK_534E6880A53A8AA` FOREIGN KEY (provider_id) REFERENCES profil (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_534E688019EB6921 ON work (client_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_534E6880A53A8AA ON work (provider_id)');
        $this->addSql('ALTER TABLE work_tasks CHANGE estimated_at estimated_at DATETIME NOT NULL');
    }
}
