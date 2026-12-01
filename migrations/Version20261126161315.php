<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261126161315 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE comments_likes (id INT AUTO_INCREMENT NOT NULL, comments_id INT DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_1FCA91B63379586 (comments_id), INDEX IDX_1FCA91B275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE publication (id BIGINT AUTO_INCREMENT NOT NULL, content LONGTEXT DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, like_count INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, deleted_at DATETIME DEFAULT NULL, is_valid TINYINT NOT NULL, expired_at DATETIME DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_AF3C67798B8E8428 (created_at), INDEX IDX_AF3C6779275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE publication_comments (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT NOT NULL, like_count INT NOT NULL, reply_count INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, deleted_at DATETIME NOT NULL, publication_id BIGINT DEFAULT NULL, profil_id BIGINT DEFAULT NULL, comment_parent_id INT DEFAULT NULL, INDEX IDX_70F9637B38B217A7 (publication_id), INDEX IDX_70F9637B275ED078 (profil_id), INDEX IDX_70F9637B9B042B26 (comment_parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE publication_likes (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL, publication_id BIGINT DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_AC1408F138B217A7 (publication_id), INDEX IDX_AC1408F1275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE publication_media (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, path VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, position INT NOT NULL, publication_id BIGINT DEFAULT NULL, INDEX IDX_8FF2E78038B217A7 (publication_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE comments_likes ADD CONSTRAINT FK_1FCA91B63379586 FOREIGN KEY (comments_id) REFERENCES publication_comments (id)');
        $this->addSql('ALTER TABLE comments_likes ADD CONSTRAINT FK_1FCA91B275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE publication ADD CONSTRAINT FK_AF3C6779275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE publication_comments ADD CONSTRAINT FK_70F9637B38B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('ALTER TABLE publication_comments ADD CONSTRAINT FK_70F9637B275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE publication_comments ADD CONSTRAINT FK_70F9637B9B042B26 FOREIGN KEY (comment_parent_id) REFERENCES publication_comments (id)');
        $this->addSql('ALTER TABLE publication_likes ADD CONSTRAINT FK_AC1408F138B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
        $this->addSql('ALTER TABLE publication_likes ADD CONSTRAINT FK_AC1408F1275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE publication_media ADD CONSTRAINT FK_8FF2E78038B217A7 FOREIGN KEY (publication_id) REFERENCES publication (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE comments_likes DROP FOREIGN KEY FK_1FCA91B63379586');
        $this->addSql('ALTER TABLE comments_likes DROP FOREIGN KEY FK_1FCA91B275ED078');
        $this->addSql('ALTER TABLE publication DROP FOREIGN KEY FK_AF3C6779275ED078');
        $this->addSql('ALTER TABLE publication_comments DROP FOREIGN KEY FK_70F9637B38B217A7');
        $this->addSql('ALTER TABLE publication_comments DROP FOREIGN KEY FK_70F9637B275ED078');
        $this->addSql('ALTER TABLE publication_comments DROP FOREIGN KEY FK_70F9637B9B042B26');
        $this->addSql('ALTER TABLE publication_likes DROP FOREIGN KEY FK_AC1408F138B217A7');
        $this->addSql('ALTER TABLE publication_likes DROP FOREIGN KEY FK_AC1408F1275ED078');
        $this->addSql('ALTER TABLE publication_media DROP FOREIGN KEY FK_8FF2E78038B217A7');
        $this->addSql('DROP TABLE comments_likes');
        $this->addSql('DROP TABLE publication');
        $this->addSql('DROP TABLE publication_comments');
        $this->addSql('DROP TABLE publication_likes');
        $this->addSql('DROP TABLE publication_media');
    }
}
