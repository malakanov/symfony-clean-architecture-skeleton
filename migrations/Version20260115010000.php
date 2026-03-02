<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260115010000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create api_tokens table for API token authentication';
    }

    public function up(Schema $schema): void
    {
        $table = $schema->createTable('api_tokens');

        $table->addColumn('id', 'integer', ['autoincrement' => true]);
        $table->addColumn('token', 'string', ['length' => 255]);
        $table->addColumn('identifier', 'string', ['length' => 255]);
        $table->addColumn('roles', 'json');
        $table->addColumn('active', 'boolean', ['default' => true]);
        $table->addColumn('expires_at', 'datetime_immutable', ['notnull' => false]);

        $table->setPrimaryKey(['id']);
        $table->addUniqueIndex(['token'], 'uniq_api_tokens_token');
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('api_tokens');
    }
}
