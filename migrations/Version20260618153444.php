<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260618153444 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chat_participants ALTER joined_at SET DEFAULT CURRENT_TIMESTAMP');
        $this->addSql('ALTER TABLE chats ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL');
        $this->addSql('ALTER TABLE chats ALTER created_at SET DEFAULT CURRENT_TIMESTAMP');
        $this->addSql('ALTER TABLE messages ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL');
        $this->addSql('ALTER TABLE messages ALTER created_at SET DEFAULT CURRENT_TIMESTAMP');
        $this->addSql('ALTER TABLE messages ALTER is_deleted SET DEFAULT false');
        $this->addSql('ALTER TABLE users ADD phone VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE users ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP NOT NULL');
        $this->addSql('ALTER TABLE users ALTER created_at SET DEFAULT CURRENT_TIMESTAMP');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE chat_participants ALTER joined_at DROP DEFAULT');
        $this->addSql('ALTER TABLE chats DROP updated_at');
        $this->addSql('ALTER TABLE chats ALTER created_at DROP DEFAULT');
        $this->addSql('ALTER TABLE messages DROP updated_at');
        $this->addSql('ALTER TABLE messages ALTER created_at DROP DEFAULT');
        $this->addSql('ALTER TABLE messages ALTER is_deleted DROP DEFAULT');
        $this->addSql('ALTER TABLE users DROP phone');
        $this->addSql('ALTER TABLE users DROP updated_at');
        $this->addSql('ALTER TABLE users ALTER created_at DROP DEFAULT');
    }
}
