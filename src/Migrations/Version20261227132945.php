<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261227132945 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'v0.2.0 : User sécurisé, catégories communes, montants en FCFA entiers, dates par trait, restaurant et code de remise sur la commande';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie DROP CONSTRAINT fk_497dd6346885ac1b');
        $this->addSql('DROP INDEX idx_497dd6346885ac1b');
        $this->addSql('ALTER TABLE categorie DROP gestionnaire_id');
        $this->addSql('ALTER TABLE categorie ALTER nom TYPE VARCHAR(100)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CATEGORIE_NOM ON categorie (nom)');
        $this->addSql('ALTER TABLE commande ADD sous_total INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE commande ADD frais_livraison INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE commande ADD code_remise VARCHAR(4) NOT NULL');
        $this->addSql('ALTER TABLE commande ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('ALTER TABLE commande ADD restaurant_id INT NOT NULL');
        $this->addSql('ALTER TABLE commande ALTER total TYPE INT');
        $this->addSql('ALTER TABLE commande ALTER total SET DEFAULT 0');
        $this->addSql('ALTER TABLE commande RENAME COLUMN date_commande TO created_at');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT FK_6EEAA67DB1E7706E FOREIGN KEY (restaurant_id) REFERENCES restaurant (id) NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_6EEAA67DB1E7706E ON commande (restaurant_id)');
        $this->addSql('ALTER TABLE ligne_commande ALTER prix_unitaire TYPE INT');
        $this->addSql('ALTER TABLE plat ADD is_plat_du_jour BOOLEAN DEFAULT false NOT NULL');
        $this->addSql('ALTER TABLE plat ADD created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE plat ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('ALTER TABLE plat ALTER prix TYPE INT');
        $this->addSql('ALTER TABLE plat ALTER description DROP NOT NULL');
        $this->addSql('ALTER TABLE plat ALTER image DROP NOT NULL');
        $this->addSql('ALTER TABLE plat ALTER is_disponible SET DEFAULT true');
        $this->addSql('ALTER TABLE plat ALTER restaurant_id SET NOT NULL');
        $this->addSql('ALTER TABLE restaurant ADD telephone VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE restaurant ADD type VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE restaurant ADD is_ouvert BOOLEAN DEFAULT true NOT NULL');
        $this->addSql('ALTER TABLE restaurant ADD is_verifie BOOLEAN DEFAULT false NOT NULL');
        $this->addSql('ALTER TABLE restaurant ADD created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE restaurant ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('ALTER TABLE "user" ADD langue VARCHAR(5) DEFAULT \'fr\' NOT NULL');
        $this->addSql('ALTER TABLE "user" ADD created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE "user" ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('ALTER TABLE "user" RENAME COLUMN role TO roles');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_EMAIL ON "user" (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_CATEGORIE_NOM');
        $this->addSql('ALTER TABLE categorie ADD gestionnaire_id INT NOT NULL');
        $this->addSql('ALTER TABLE categorie ALTER nom TYPE VARCHAR(255)');
        $this->addSql('ALTER TABLE categorie ADD CONSTRAINT fk_497dd6346885ac1b FOREIGN KEY (gestionnaire_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_497dd6346885ac1b ON categorie (gestionnaire_id)');
        $this->addSql('ALTER TABLE commande DROP CONSTRAINT FK_6EEAA67DB1E7706E');
        $this->addSql('DROP INDEX IDX_6EEAA67DB1E7706E');
        $this->addSql('ALTER TABLE commande DROP sous_total');
        $this->addSql('ALTER TABLE commande DROP frais_livraison');
        $this->addSql('ALTER TABLE commande DROP code_remise');
        $this->addSql('ALTER TABLE commande DROP updated_at');
        $this->addSql('ALTER TABLE commande DROP restaurant_id');
        $this->addSql('ALTER TABLE commande ALTER total TYPE DOUBLE PRECISION');
        $this->addSql('ALTER TABLE commande ALTER total DROP DEFAULT');
        $this->addSql('ALTER TABLE commande RENAME COLUMN created_at TO date_commande');
        $this->addSql('ALTER TABLE ligne_commande ALTER prix_unitaire TYPE DOUBLE PRECISION');
        $this->addSql('ALTER TABLE plat DROP is_plat_du_jour');
        $this->addSql('ALTER TABLE plat DROP created_at');
        $this->addSql('ALTER TABLE plat DROP updated_at');
        $this->addSql('ALTER TABLE plat ALTER prix TYPE DOUBLE PRECISION');
        $this->addSql('ALTER TABLE plat ALTER description SET NOT NULL');
        $this->addSql('ALTER TABLE plat ALTER image SET NOT NULL');
        $this->addSql('ALTER TABLE plat ALTER is_disponible DROP DEFAULT');
        $this->addSql('ALTER TABLE plat ALTER restaurant_id DROP NOT NULL');
        $this->addSql('ALTER TABLE restaurant DROP telephone');
        $this->addSql('ALTER TABLE restaurant DROP type');
        $this->addSql('ALTER TABLE restaurant DROP is_ouvert');
        $this->addSql('ALTER TABLE restaurant DROP is_verifie');
        $this->addSql('ALTER TABLE restaurant DROP created_at');
        $this->addSql('ALTER TABLE restaurant DROP updated_at');
        $this->addSql('DROP INDEX UNIQ_USER_EMAIL');
        $this->addSql('ALTER TABLE "user" DROP langue');
        $this->addSql('ALTER TABLE "user" DROP created_at');
        $this->addSql('ALTER TABLE "user" DROP updated_at');
        $this->addSql('ALTER TABLE "user" RENAME COLUMN roles TO role');
    }
}
