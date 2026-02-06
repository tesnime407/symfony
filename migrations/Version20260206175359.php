<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260206175359 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE entrainement (id INT AUTO_INCREMENT NOT NULL, date_entrainement DATE NOT NULL, heure_debut TIME NOT NULL, heure_fin TIME NOT NULL, type VARCHAR(255) NOT NULL, objectif VARCHAR(255) NOT NULL, lieu VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE entrainement_entraineur (entrainement_id INT NOT NULL, entraineur_id INT NOT NULL, INDEX IDX_DA7B54E8A15E8FD (entrainement_id), INDEX IDX_DA7B54E8F8478A1 (entraineur_id), PRIMARY KEY (entrainement_id, entraineur_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE entraineur (id INT AUTO_INCREMENT NOT NULL, yes VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE joueur (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE participation (id INT AUTO_INCREMENT NOT NULL, presence VARCHAR(255) NOT NULL, justification_absence VARCHAR(255) NOT NULL, entrainement_id INT NOT NULL, joueur_id INT DEFAULT NULL, INDEX IDX_AB55E24FA15E8FD (entrainement_id), UNIQUE INDEX UNIQ_AB55E24FA9E2D76C (joueur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE performance (id INT AUTO_INCREMENT NOT NULL, note_physique NUMERIC(4, 2) NOT NULL, note_technique NUMERIC(4, 2) NOT NULL, note_tactique NUMERIC(4, 2) NOT NULL, commentaire VARCHAR(255) DEFAULT NULL, entrainement_id INT NOT NULL, joueur_id INT NOT NULL, UNIQUE INDEX UNIQ_82D79681A15E8FD (entrainement_id), UNIQUE INDEX UNIQ_82D79681A9E2D76C (joueur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE entrainement_entraineur ADD CONSTRAINT FK_DA7B54E8A15E8FD FOREIGN KEY (entrainement_id) REFERENCES entrainement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE entrainement_entraineur ADD CONSTRAINT FK_DA7B54E8F8478A1 FOREIGN KEY (entraineur_id) REFERENCES entraineur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24FA15E8FD FOREIGN KEY (entrainement_id) REFERENCES entrainement (id)');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24FA9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueur (id)');
        $this->addSql('ALTER TABLE performance ADD CONSTRAINT FK_82D79681A15E8FD FOREIGN KEY (entrainement_id) REFERENCES entrainement (id)');
        $this->addSql('ALTER TABLE performance ADD CONSTRAINT FK_82D79681A9E2D76C FOREIGN KEY (joueur_id) REFERENCES joueur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE entrainement_entraineur DROP FOREIGN KEY FK_DA7B54E8A15E8FD');
        $this->addSql('ALTER TABLE entrainement_entraineur DROP FOREIGN KEY FK_DA7B54E8F8478A1');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24FA15E8FD');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24FA9E2D76C');
        $this->addSql('ALTER TABLE performance DROP FOREIGN KEY FK_82D79681A15E8FD');
        $this->addSql('ALTER TABLE performance DROP FOREIGN KEY FK_82D79681A9E2D76C');
        $this->addSql('DROP TABLE entrainement');
        $this->addSql('DROP TABLE entrainement_entraineur');
        $this->addSql('DROP TABLE entraineur');
        $this->addSql('DROP TABLE joueur');
        $this->addSql('DROP TABLE participation');
        $this->addSql('DROP TABLE performance');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
