<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261113075154 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work ADD status VARCHAR(255) NOT NULL, ADD valid_for_client_at DATETIME DEFAULT NULL, ADD valid_for_provider_at DATETIME DEFAULT NULL, DROP is_loading, DROP is_valid_for_client, DROP is_valid_for_provider');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work ADD is_loading TINYINT NOT NULL, ADD is_valid_for_client TINYINT NOT NULL, ADD is_valid_for_provider TINYINT NOT NULL, DROP status, DROP valid_for_client_at, DROP valid_for_provider_at');
    }
}
