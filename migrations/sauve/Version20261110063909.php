<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261110063909 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE work (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, is_loading TINYINT NOT NULL, estimated_at DATETIME DEFAULT NULL, finished_at DATETIME DEFAULT NULL, begin_at DATETIME DEFAULT NULL, is_valid_for_client TINYINT NOT NULL, is_valid_for_provider TINYINT NOT NULL, client_id INT DEFAULT NULL, provider_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_534E688019EB6921 (client_id), UNIQUE INDEX UNIQ_534E6880A53A8AA (provider_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work_tasks (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, estimated_at DATETIME NOT NULL, is_finish TINYINT NOT NULL, work_id INT DEFAULT NULL, INDEX IDX_78A31EB8BB3453DB (work_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E688019EB6921 FOREIGN KEY (client_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880A53A8AA FOREIGN KEY (provider_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE work_tasks ADD CONSTRAINT FK_78A31EB8BB3453DB FOREIGN KEY (work_id) REFERENCES work (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E688019EB6921');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880A53A8AA');
        $this->addSql('ALTER TABLE work_tasks DROP FOREIGN KEY FK_78A31EB8BB3453DB');
        $this->addSql('DROP TABLE work');
        $this->addSql('DROP TABLE work_tasks');
    }
}
