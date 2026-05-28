<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260525152242 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE detail_facture ADD id_facture_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE detail_facture ADD CONSTRAINT FK_9949E4C5DAA76EDF FOREIGN KEY (id_facture_id) REFERENCES facture_client (id)');
        $this->addSql('CREATE INDEX IDX_9949E4C5DAA76EDF ON detail_facture (id_facture_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE detail_facture DROP FOREIGN KEY FK_9949E4C5DAA76EDF');
        $this->addSql('DROP INDEX IDX_9949E4C5DAA76EDF ON detail_facture');
        $this->addSql('ALTER TABLE detail_facture DROP id_facture_id');
    }
}
