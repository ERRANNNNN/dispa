<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260423165830 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE okved (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(16) NOT NULL, name VARCHAR(500) NOT NULL, UNIQUE INDEX uniq_okved_code (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE organization (id INT AUTO_INCREMENT NOT NULL, inn VARCHAR(12) NOT NULL, ogrn VARCHAR(15) DEFAULT NULL, name VARCHAR(255) NOT NULL, full_name LONGTEXT DEFAULT NULL, type VARCHAR(20) NOT NULL, type_full VARCHAR(255) DEFAULT NULL, status VARCHAR(32) NOT NULL, registration_date DATETIME NOT NULL, actuality_date DATETIME NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, main_okved_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_C1EE637CE93323CB (inn), INDEX IDX_C1EE637C9D970E83 (main_okved_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE organization ADD CONSTRAINT FK_C1EE637C9D970E83 FOREIGN KEY (main_okved_id) REFERENCES okved (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE organization DROP FOREIGN KEY FK_C1EE637C9D970E83');
        $this->addSql('DROP TABLE okved');
        $this->addSql('DROP TABLE organization');
    }
}
