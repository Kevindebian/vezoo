<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260528184314 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE devis_section (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, devis_id_id INT DEFAULT NULL, INDEX IDX_BF9DE1B369678373 (devis_id_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE devis_section ADD CONSTRAINT FK_BF9DE1B369678373 FOREIGN KEY (devis_id_id) REFERENCES devis (id)');
        $this->addSql('ALTER TABLE detail_devis ADD devis_section_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE detail_devis ADD CONSTRAINT FK_F6D70E726882A892 FOREIGN KEY (devis_section_id) REFERENCES devis_section (id)');
        $this->addSql('CREATE INDEX IDX_F6D70E726882A892 ON detail_devis (devis_section_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE devis_section DROP FOREIGN KEY FK_BF9DE1B369678373');
        $this->addSql('DROP TABLE devis_section');
        $this->addSql('ALTER TABLE detail_devis DROP FOREIGN KEY FK_F6D70E726882A892');
        $this->addSql('DROP INDEX IDX_F6D70E726882A892 ON detail_devis');
        $this->addSql('ALTER TABLE detail_devis DROP devis_section_id');
    }
}
