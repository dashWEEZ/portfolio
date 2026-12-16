<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261216000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Creation de la table visiteurs_cv';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE visiteurs_cv (id SERIAL NOT NULL, date_enregistrement TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, nom VARCHAR(180) NOT NULL, entreprise VARCHAR(180) NOT NULL, email VARCHAR(180) NOT NULL, ip VARCHAR(64) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('COMMENT ON COLUMN visiteurs_cv.date_enregistrement IS \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE visiteurs_cv');
    }
}
