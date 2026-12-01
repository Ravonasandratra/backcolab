<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261121115920 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE norme_iso (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(255) NOT NULL, intitule VARCHAR(255) NOT NULL, status VARCHAR(255) NOT NULL, formed_at DATETIME DEFAULT NULL, init_audit_at DATETIME DEFAULT NULL, expired_at DATETIME DEFAULT NULL, planned_certification_at DATETIME DEFAULT NULL, organisme VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_E85B6093275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE norme_iso ADD CONSTRAINT FK_E85B6093275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE norme_iso DROP FOREIGN KEY FK_E85B6093275ED078');
        $this->addSql('DROP TABLE norme_iso');
    }
}
