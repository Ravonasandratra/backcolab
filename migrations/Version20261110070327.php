<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261110070327 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work_tasks ADD check_for_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE work_tasks ADD CONSTRAINT FK_78A31EB859CB20E2 FOREIGN KEY (check_for_id) REFERENCES profil (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_78A31EB859CB20E2 ON work_tasks (check_for_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work_tasks DROP FOREIGN KEY FK_78A31EB859CB20E2');
        $this->addSql('DROP INDEX UNIQ_78A31EB859CB20E2 ON work_tasks');
        $this->addSql('ALTER TABLE work_tasks DROP check_for_id');
    }
}
