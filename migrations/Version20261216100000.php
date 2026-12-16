<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216100000 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        if ($this->connection->getDatabasePlatform() instanceof AbstractMySQLPlatform) {
            $this->addSql('CREATE TABLE ruche (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, latitude DOUBLE PRECISION NOT NULL, longitude DOUBLE PRECISION NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
            $this->addSql('CREATE TABLE intervention (id INT AUTO_INCREMENT NOT NULL, ruche_id INT NOT NULL, date DATETIME NOT NULL, texte LONGTEXT NOT NULL, INDEX IDX_D11814AB9CF945AA (ruche_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
            $this->addSql('CREATE TABLE recolte (id INT AUTO_INCREMENT NOT NULL, ruche_id INT NOT NULL, date DATE NOT NULL, poids INT NOT NULL, INDEX IDX_3433713C9CF945AA (ruche_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
            $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814AB9CF945AA FOREIGN KEY (ruche_id) REFERENCES ruche (id)');
            $this->addSql('ALTER TABLE recolte ADD CONSTRAINT FK_3433713C9CF945AA FOREIGN KEY (ruche_id) REFERENCES ruche (id)');
        } else {
            $this->addSql('CREATE TABLE ruche (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, latitude DOUBLE PRECISION NOT NULL, longitude DOUBLE PRECISION NOT NULL)');
            $this->addSql('CREATE TABLE intervention (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, ruche_id INTEGER NOT NULL, date DATETIME NOT NULL, texte CLOB NOT NULL, CONSTRAINT FK_D11814AB9CF945AA FOREIGN KEY (ruche_id) REFERENCES ruche (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
            $this->addSql('CREATE INDEX IDX_D11814AB9CF945AA ON intervention (ruche_id)');
            $this->addSql('CREATE TABLE recolte (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, ruche_id INTEGER NOT NULL, date DATE NOT NULL, poids INTEGER NOT NULL, CONSTRAINT FK_3433713C9CF945AA FOREIGN KEY (ruche_id) REFERENCES ruche (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
            $this->addSql('CREATE INDEX IDX_3433713C9CF945AA ON recolte (ruche_id)');
        }
    }

    public function down(Schema $schema): void
    {
        if ($this->connection->getDatabasePlatform() instanceof AbstractMySQLPlatform) {
            $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814AB9CF945AA');
            $this->addSql('ALTER TABLE recolte DROP FOREIGN KEY FK_3433713C9CF945AA');
        }
        $this->addSql('DROP TABLE intervention');
        $this->addSql('DROP TABLE recolte');
        $this->addSql('DROP TABLE ruche');
    }
}
