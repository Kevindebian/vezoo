<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260528183706 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE detail_devis (id INT AUTO_INCREMENT NOT NULL, prestation VARCHAR(255) NOT NULL, quantite VARCHAR(255) NOT NULL, prix_unitaire NUMERIC(10, 2) NOT NULL, tva NUMERIC(5, 1) NOT NULL, prix_totaux NUMERIC(10, 2) NOT NULL, created_at DATETIME NOT NULL, descrption LONGTEXT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE detail_devis');
    }
}
