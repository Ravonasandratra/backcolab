<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261110165850 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE profil DROP FOREIGN KEY `FK_E6D6B297BB3453DB`');
        $this->addSql('DROP INDEX IDX_E6D6B297BB3453DB ON profil');
        $this->addSql('ALTER TABLE profil DROP work_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE profil ADD work_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE profil ADD CONSTRAINT `FK_E6D6B297BB3453DB` FOREIGN KEY (work_id) REFERENCES work (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_E6D6B297BB3453DB ON profil (work_id)');
    }
}
