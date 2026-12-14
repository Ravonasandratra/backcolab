<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261212135732 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE notifications (id BIGINT AUTO_INCREMENT NOT NULL, type VARCHAR(100) NOT NULL, title VARCHAR(255) NOT NULL, message LONGTEXT DEFAULT NULL, target_type VARCHAR(100) DEFAULT NULL, target_id BIGINT DEFAULT NULL, data JSON DEFAULT NULL, is_read TINYINT NOT NULL, read_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, recipient_id BIGINT DEFAULT NULL, sender_id BIGINT DEFAULT NULL, INDEX IDX_6000B0D3E92F8F78 (recipient_id), INDEX IDX_6000B0D3F624B39D (sender_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE notifications ADD CONSTRAINT FK_6000B0D3E92F8F78 FOREIGN KEY (recipient_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE notifications ADD CONSTRAINT FK_6000B0D3F624B39D FOREIGN KEY (sender_id) REFERENCES profil (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE notifications DROP FOREIGN KEY FK_6000B0D3E92F8F78');
        $this->addSql('ALTER TABLE notifications DROP FOREIGN KEY FK_6000B0D3F624B39D');
        $this->addSql('DROP TABLE notifications');
    }
}
