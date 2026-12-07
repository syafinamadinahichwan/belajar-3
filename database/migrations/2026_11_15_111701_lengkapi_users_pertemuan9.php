<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['username', 'roles', 'address', 'phone', 'status'] as $kolom) {
            if (!Schema::hasColumn('users', $kolom)) {
                Schema::table('users', function (Blueprint $table) use ($kolom) {
                    if ($kolom === 'username') {
                        $table->string('username')->nullable()->unique();
                    } elseif ($kolom === 'address') {
                        $table->text('address')->nullable();
                    } elseif ($kolom === 'status') {
                        $table->enum('status', ['ACTIVE', 'INACTIVE'])
                            ->nullable();
                    } else {
                        $table->string($kolom)->nullable();
                    }
                });
            }
        }

        DB::table('users')
            ->where(function ($query) {
                $query->whereNull('roles')->orWhere('roles', '');
            })
            ->update(['roles' => json_encode(['USER'])]);

        DB::table('users')
            ->where(function ($query) {
                $query->whereNull('status')->orWhere('status', '');
            })
            ->update(['status' => 'ACTIVE']);
    }

    public function down(): void
    {
        // Kolom tidak dihapus karena bisa sudah ada sebelum migration ini.
    }
};