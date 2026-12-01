<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261119112235 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE products (id BIGINT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, price NUMERIC(10, 2) DEFAULT NULL, unit_price VARCHAR(50) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_B3BA5A5A275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE products ADD CONSTRAINT FK_B3BA5A5A275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE category CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE domain_id domain_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE domain CHANGE id id BIGINT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE experiences CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE formations CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE information CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE profil CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE skill CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE sub_category CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE category_id category_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE sub_category_user CHANGE sub_category_id sub_category_id BIGINT NOT NULL, CHANGE user_id user_id BIGINT NOT NULL');
        $this->addSql('ALTER TABLE token_password_reset CHANGE id id BIGINT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE id id BIGINT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE verification_otp CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE profil_id profil_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE work CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE client_id client_id BIGINT DEFAULT NULL, CHANGE provider_id provider_id BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE work_tasks CHANGE id id BIGINT AUTO_INCREMENT NOT NULL, CHANGE work_id work_id BIGINT DEFAULT NULL, CHANGE check_for_id check_for_id BIGINT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE products DROP FOREIGN KEY FK_B3BA5A5A275ED078');
        $this->addSql('DROP TABLE products');
        $this->addSql('ALTER TABLE category CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE domain_id domain_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE domain CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE experiences CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE formations CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE information CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE profil CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE skill CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE user_id user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE sub_category CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE category_id category_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE sub_category_user CHANGE sub_category_id sub_category_id INT NOT NULL, CHANGE user_id user_id INT NOT NULL');
        $this->addSql('ALTER TABLE token_password_reset CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE `user` CHANGE id id INT AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE verification_otp CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE profil_id profil_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE work CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE client_id client_id INT DEFAULT NULL, CHANGE provider_id provider_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE work_tasks CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE work_id work_id INT DEFAULT NULL, CHANGE check_for_id check_for_id INT DEFAULT NULL');
    }
}
