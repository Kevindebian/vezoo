<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260527182321 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE facture_section (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, facture_id INT DEFAULT NULL, INDEX IDX_6594DBB67F2DEE08 (facture_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE facture_section ADD CONSTRAINT FK_6594DBB67F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture_client (id)');
        $this->addSql('ALTER TABLE detail_facture ADD description LONGTEXT DEFAULT NULL, ADD facture_section_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE detail_facture ADD CONSTRAINT FK_9949E4C5323C0C7E FOREIGN KEY (facture_section_id) REFERENCES facture_section (id)');
        $this->addSql('CREATE INDEX IDX_9949E4C5323C0C7E ON detail_facture (facture_section_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE facture_section DROP FOREIGN KEY FK_6594DBB67F2DEE08');
        $this->addSql('DROP TABLE facture_section');
        $this->addSql('ALTER TABLE detail_facture DROP FOREIGN KEY FK_9949E4C5323C0C7E');
        $this->addSql('DROP INDEX IDX_9949E4C5323C0C7E ON detail_facture');
        $this->addSql('ALTER TABLE detail_facture DROP description, DROP facture_section_id');
    }
}
