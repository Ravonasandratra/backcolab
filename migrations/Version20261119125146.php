<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261119125146 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE category (id BIGINT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, domain_id BIGINT DEFAULT NULL, INDEX IDX_64C19C1115F0EE5 (domain_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE domain (id BIGINT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE experiences (id BIGINT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, post VARCHAR(255) NOT NULL, begin INT NOT NULL, end INT DEFAULT NULL, description LONGTEXT NOT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_82020E70275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE formations (id BIGINT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, school VARCHAR(255) NOT NULL, begin INT NOT NULL, end INT DEFAULT NULL, description LONGTEXT DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_40902137275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE information (id BIGINT AUTO_INCREMENT NOT NULL, town VARCHAR(255) NOT NULL, city VARCHAR(255) NOT NULL, phone VARCHAR(255) NOT NULL, openday VARCHAR(255) DEFAULT NULL, closedday VARCHAR(255) DEFAULT NULL, openhour TIME DEFAULT NULL, closedhour TIME DEFAULT NULL, exception VARCHAR(255) DEFAULT NULL, coordonne POINT NOT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_297918833A208812 (coordonne), INDEX IDX_29791883275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE products (id BIGINT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, price NUMERIC(10, 2) DEFAULT NULL, unit_price VARCHAR(50) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_B3BA5A5A275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profil (id BIGINT AUTO_INCREMENT NOT NULL, user_id BIGINT DEFAULT NULL, UNIQUE INDEX UNIQ_E6D6B297A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE refresh_tokens (refresh_token VARCHAR(128) NOT NULL, username VARCHAR(255) NOT NULL, valid DATETIME NOT NULL, family VARCHAR(32) DEFAULT NULL, family_valid DATETIME DEFAULT NULL, id INT AUTO_INCREMENT NOT NULL, UNIQUE INDEX UNIQ_9BACE7E1C74F2195 (refresh_token), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE skill (id BIGINT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, level INT NOT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_5E3DE477275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sub_category (id BIGINT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, category_id BIGINT DEFAULT NULL, INDEX IDX_BCE3F79812469DE2 (category_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sub_category_profil (sub_category_id BIGINT NOT NULL, profil_id BIGINT NOT NULL, INDEX IDX_F38508C3F7BFE87C (sub_category_id), INDEX IDX_F38508C3275ED078 (profil_id), PRIMARY KEY (sub_category_id, profil_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE token_password_reset (id BIGINT AUTO_INCREMENT NOT NULL, user INT NOT NULL, hash_token VARCHAR(255) NOT NULL, expired_at DATETIME NOT NULL, used_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `user` (id BIGINT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, firstname VARCHAR(255) NOT NULL, lastname VARCHAR(255) NOT NULL, avatar VARCHAR(255) DEFAULT NULL, phone VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, level INT NOT NULL, category VARCHAR(255) DEFAULT NULL, is_verified TINYINT DEFAULT NULL, is_demanded TINYINT DEFAULT NULL, is_client TINYINT DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649444F97DD (phone), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE verification_otp (id BIGINT AUTO_INCREMENT NOT NULL, secret VARCHAR(255) NOT NULL, expired_at DATETIME NOT NULL, verified_at DATETIME DEFAULT NULL, attempts INT NOT NULL, is_change_password TINYINT DEFAULT NULL, profil_id BIGINT DEFAULT NULL, INDEX IDX_2C8B3A87275ED078 (profil_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work (id BIGINT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, status VARCHAR(255) NOT NULL, estimated_at DATETIME DEFAULT NULL, finished_at DATETIME DEFAULT NULL, begin_at DATETIME DEFAULT NULL, valid_for_client_at DATETIME DEFAULT NULL, valid_for_provider_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, client_id BIGINT DEFAULT NULL, provider_id BIGINT DEFAULT NULL, INDEX IDX_534E688019EB6921 (client_id), INDEX IDX_534E6880A53A8AA (provider_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE work_tasks (id BIGINT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, estimated_at DATETIME DEFAULT NULL, finished_at DATETIME DEFAULT NULL, created_at DATETIME NOT NULL, status VARCHAR(255) NOT NULL, begin_at DATETIME DEFAULT NULL, work_id BIGINT DEFAULT NULL, check_for_id BIGINT DEFAULT NULL, INDEX IDX_78A31EB8BB3453DB (work_id), INDEX IDX_78A31EB859CB20E2 (check_for_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE category ADD CONSTRAINT FK_64C19C1115F0EE5 FOREIGN KEY (domain_id) REFERENCES domain (id)');
        $this->addSql('ALTER TABLE experiences ADD CONSTRAINT FK_82020E70275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE formations ADD CONSTRAINT FK_40902137275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE information ADD CONSTRAINT FK_29791883275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE products ADD CONSTRAINT FK_B3BA5A5A275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE profil ADD CONSTRAINT FK_E6D6B297A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE skill ADD CONSTRAINT FK_5E3DE477275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE sub_category ADD CONSTRAINT FK_BCE3F79812469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE sub_category_profil ADD CONSTRAINT FK_F38508C3F7BFE87C FOREIGN KEY (sub_category_id) REFERENCES sub_category (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE sub_category_profil ADD CONSTRAINT FK_F38508C3275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE verification_otp ADD CONSTRAINT FK_2C8B3A87275ED078 FOREIGN KEY (profil_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E688019EB6921 FOREIGN KEY (client_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE work ADD CONSTRAINT FK_534E6880A53A8AA FOREIGN KEY (provider_id) REFERENCES profil (id)');
        $this->addSql('ALTER TABLE work_tasks ADD CONSTRAINT FK_78A31EB8BB3453DB FOREIGN KEY (work_id) REFERENCES work (id)');
        $this->addSql('ALTER TABLE work_tasks ADD CONSTRAINT FK_78A31EB859CB20E2 FOREIGN KEY (check_for_id) REFERENCES profil (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE category DROP FOREIGN KEY FK_64C19C1115F0EE5');
        $this->addSql('ALTER TABLE experiences DROP FOREIGN KEY FK_82020E70275ED078');
        $this->addSql('ALTER TABLE formations DROP FOREIGN KEY FK_40902137275ED078');
        $this->addSql('ALTER TABLE information DROP FOREIGN KEY FK_29791883275ED078');
        $this->addSql('ALTER TABLE products DROP FOREIGN KEY FK_B3BA5A5A275ED078');
        $this->addSql('ALTER TABLE profil DROP FOREIGN KEY FK_E6D6B297A76ED395');
        $this->addSql('ALTER TABLE skill DROP FOREIGN KEY FK_5E3DE477275ED078');
        $this->addSql('ALTER TABLE sub_category DROP FOREIGN KEY FK_BCE3F79812469DE2');
        $this->addSql('ALTER TABLE sub_category_profil DROP FOREIGN KEY FK_F38508C3F7BFE87C');
        $this->addSql('ALTER TABLE sub_category_profil DROP FOREIGN KEY FK_F38508C3275ED078');
        $this->addSql('ALTER TABLE verification_otp DROP FOREIGN KEY FK_2C8B3A87275ED078');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E688019EB6921');
        $this->addSql('ALTER TABLE work DROP FOREIGN KEY FK_534E6880A53A8AA');
        $this->addSql('ALTER TABLE work_tasks DROP FOREIGN KEY FK_78A31EB8BB3453DB');
        $this->addSql('ALTER TABLE work_tasks DROP FOREIGN KEY FK_78A31EB859CB20E2');
        $this->addSql('DROP TABLE category');
        $this->addSql('DROP TABLE domain');
        $this->addSql('DROP TABLE experiences');
        $this->addSql('DROP TABLE formations');
        $this->addSql('DROP TABLE information');
        $this->addSql('DROP TABLE products');
        $this->addSql('DROP TABLE profil');
        $this->addSql('DROP TABLE refresh_tokens');
        $this->addSql('DROP TABLE skill');
        $this->addSql('DROP TABLE sub_category');
        $this->addSql('DROP TABLE sub_category_profil');
        $this->addSql('DROP TABLE token_password_reset');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE verification_otp');
        $this->addSql('DROP TABLE work');
        $this->addSql('DROP TABLE work_tasks');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
