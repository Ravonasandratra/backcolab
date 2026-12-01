<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261116055927 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work_tasks DROP INDEX UNIQ_78A31EB859CB20E2, ADD INDEX IDX_78A31EB859CB20E2 (check_for_id)');
        $this->addSql('ALTER TABLE work_tasks DROP FOREIGN KEY `work_tasks_ibfk_2`');
        $this->addSql('ALTER TABLE work_tasks ADD CONSTRAINT FK_78A31EB8BB3453DB FOREIGN KEY (work_id) REFERENCES work (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work_tasks DROP INDEX IDX_78A31EB859CB20E2, ADD UNIQUE INDEX UNIQ_78A31EB859CB20E2 (check_for_id)');
        $this->addSql('ALTER TABLE work_tasks DROP FOREIGN KEY FK_78A31EB8BB3453DB');
        $this->addSql('ALTER TABLE work_tasks ADD CONSTRAINT `work_tasks_ibfk_2` FOREIGN KEY (work_id) REFERENCES work (id) ON UPDATE CASCADE ON DELETE CASCADE');
    }
}
