<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Only this site's own tables, because other programs can share a database on the hosting. */
    private const array TABLES = [
        'accessibilities', 'blogs', 'cache', 'cache_locks', 'clients', 'emails', 'failed_jobs', 'job_batches', 'jobs', 'menus',
        'migrations', 'model_has_permissions', 'model_has_roles', 'pages', 'passkeys', 'password_reset_tokens', 'permissions',
        'product_categories', 'products', 'projects', 'role_has_permissions', 'roles', 'sessions', 'settings', 'taggables', 'tags',
        'team_members', 'users',
    ];

    /** The columns of each key, as table => columns. */
    private const array PRIMARY_KEYS = [
        'role_has_permissions' => ['permission_id', 'role_id'],
        'sessions' => ['id'],
    ];

    private const array UNIQUE_KEYS = [
        'permissions' => ['name', 'guard_name'],
        'products' => ['slug'],
        'projects' => ['slug'],
        'roles' => ['name', 'guard_name'],
        'settings' => ['key'],
        'taggables' => ['tag_id', 'taggable_id', 'taggable_type'],
        'users' => ['email'],
    ];

    /** Each as [table, columns]. */
    private const array INDEXES = [
        ['sessions', ['user_id']],
        ['sessions', ['last_activity']],
        ['taggables', ['taggable_type', 'taggable_id']],
    ];

    /** Each as [table, column, the table it points to, what happens to the row when the other one is deleted]. */
    private const array FOREIGN_KEYS = [
        ['menus', 'parent_id', 'menus', 'cascade'],
        ['model_has_permissions', 'permission_id', 'permissions', 'cascade'],
        ['model_has_roles', 'role_id', 'roles', 'cascade'],
        ['products', 'product_category_id', 'product_categories', 'set null'],
        ['role_has_permissions', 'permission_id', 'permissions', 'cascade'],
        ['role_has_permissions', 'role_id', 'roles', 'cascade'],
        ['taggables', 'tag_id', 'tags', 'cascade'],
    ];

    /**
     * The first tables were made on a host that created MyISAM tables, without foreign keys and transactions, and some of their
     * keys were lost when the site moved. This brings an old database to what a new one gets; a complete one stays as it is.
     */
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $this->useInnoDb();
            $this->correctColumnTypes();
        }

        $this->removeDoubleRows();
        $this->addMissingKeys();
        $this->addMissingForeignKeys();
    }

    private function useInnoDb(): void
    {
        $charset = DB::connection()->getConfig('charset');
        $collation = DB::connection()->getConfig('collation');

        foreach (self::TABLES as $table) {
            DB::statement("alter table {$table} engine = InnoDB, convert to character set {$charset} collate {$collation}");
        }
    }

    private function correctColumnTypes(): void
    {
        if (Schema::getColumnType('menus', 'id') !== 'bigint') {
            Schema::table('menus', fn (Blueprint $table) => $table->id()->change());
        }

        Schema::table('tags', function (Blueprint $table): void {
            $table->json('name')->change();
            $table->json('slug')->change();
        });

        Schema::table('blogs', fn (Blueprint $table) => $table->longText('description')->change());
    }

    /**
     * Without keys the same link or visit could be saved twice. These tables hold nothing else, so one of each is enough;
     * a double user, setting, product or project stops the migration instead, because someone has to choose which one stays.
     */
    private function removeDoubleRows(): void
    {
        $keys = [...self::PRIMARY_KEYS, ...Arr::only(self::UNIQUE_KEYS, 'taggables')];

        foreach ($keys as $table => $columns) {
            $doubles = DB::table($table)->select($columns)->selectRaw('count(*) - 1 as extra')->groupBy($columns)->having('extra', '>', 0)->get();

            foreach ($doubles as $double) {
                DB::table($table)->where(Arr::except((array) $double, 'extra'))->limit((int) $double->extra)->delete();
            }
        }
    }

    private function addMissingKeys(): void
    {
        foreach (self::PRIMARY_KEYS as $table => $columns) {
            if (! Schema::hasIndex($table, $columns, 'primary')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->primary($columns));
            }
        }

        foreach (self::UNIQUE_KEYS as $table => $columns) {
            if (! Schema::hasIndex($table, $columns, 'unique')) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->unique($columns));
            }
        }

        foreach (self::INDEXES as [$table, $columns]) {
            if (! Schema::hasIndex($table, $columns)) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->index($columns));
            }
        }
    }

    /**
     * Rows that point to something that no longer exists are treated the way the key would have treated them.
     */
    private function addMissingForeignKeys(): void
    {
        foreach (self::FOREIGN_KEYS as [$table, $column, $parent, $onDelete]) {
            if (Schema::hasForeignKey($table, [$column])) {
                continue;
            }

            $lost = DB::table($table)->whereNotNull($column)->whereNotIn($column, DB::table($parent)->pluck('id'));
            $onDelete === 'cascade' ? $lost->delete() : $lost->update([$column => null]);

            Schema::table($table, function (Blueprint $blueprint) use ($column, $parent, $onDelete): void {
                $blueprint->foreign($column)->references('id')->on($parent)->onDelete($onDelete);
            });
        }
    }
};
