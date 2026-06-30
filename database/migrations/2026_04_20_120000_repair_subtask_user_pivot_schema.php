<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('subtask_user')) {
            Schema::create('subtask_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('subtask_id')->nullable()->constrained('subtasks')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['subtask_id', 'user_id']);
            });

            return;
        }

        Schema::table('subtask_user', function (Blueprint $table) {
            if (!Schema::hasColumn('subtask_user', 'subtask_id')) {
                $table->foreignId('subtask_id')->nullable()->after('id');
            }

            if (!Schema::hasColumn('subtask_user', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('subtask_id');
            }
        });

        $this->addForeignKeyIfMissing('subtask_user', 'subtask_id', 'subtasks');
        $this->addForeignKeyIfMissing('subtask_user', 'user_id', 'users');
        $this->addUniqueIndexIfMissing('subtask_user', 'subtask_user_subtask_id_user_id_unique', ['subtask_id', 'user_id']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('subtask_user')) {
            return;
        }

        Schema::table('subtask_user', function (Blueprint $table) {
            if (Schema::hasColumn('subtask_user', 'subtask_id')) {
                $table->dropForeign(['subtask_id']);
            }

            if (Schema::hasColumn('subtask_user', 'user_id')) {
                $table->dropForeign(['user_id']);
            }

            $table->dropUnique('subtask_user_subtask_id_user_id_unique');

            if (Schema::hasColumn('subtask_user', 'subtask_id')) {
                $table->dropColumn('subtask_id');
            }

            if (Schema::hasColumn('subtask_user', 'user_id')) {
                $table->dropColumn('user_id');
            }
        });
    }

    private function addForeignKeyIfMissing(string $tableName, string $columnName, string $referencesTable): void
    {
        $databaseName = DB::getDatabaseName();

        $constraintExists = DB::table('information_schema.KEY_COLUMN_USAGE')
            ->where('TABLE_SCHEMA', $databaseName)
            ->where('TABLE_NAME', $tableName)
            ->where('COLUMN_NAME', $columnName)
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->exists();

        if ($constraintExists) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($columnName, $referencesTable) {
            $table->foreign($columnName)->references('id')->on($referencesTable)->cascadeOnDelete();
        });
    }

    private function addUniqueIndexIfMissing(string $tableName, string $indexName, array $columns): void
    {
        $databaseName = DB::getDatabaseName();

        $indexExists = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $databaseName)
            ->where('TABLE_NAME', $tableName)
            ->where('INDEX_NAME', $indexName)
            ->exists();

        if ($indexExists) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) use ($columns) {
            $table->unique($columns);
        });
    }
};