<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if we have the default Laravel structure
            $hasName = Schema::hasColumn('users', 'name');
            $hasFirstName = Schema::hasColumn('users', 'first_name');
            
            // If we have 'name' but not 'first_name', rename it
            if ($hasName && !$hasFirstName) {
                $table->renameColumn('name', 'first_name');
            }
            
            // Add missing columns only if they don't exist
            if (!Schema::hasColumn('users', 'middle_name')) {
                $table->string('middle_name', 50)->nullable()->after('first_name');
            }
            
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name', 50)->after('middle_name');
            }
            
            if (!Schema::hasColumn('users', 'suffix')) {
                $table->string('suffix', 10)->nullable()->after('last_name');
            }
            
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['Admin', 'StoreOwner', 'StoreManager', 'Customer'])
                      ->default('Customer')
                      ->after('password');
            }
            
            if (!Schema::hasColumn('users', 'profile_pic')) {
                $table->string('profile_pic')->nullable()->after('role');
            }
        });
    }

    public function down()
    {
        // We can leave this empty for now for safety
        // Or add specific rollback logic later
    }
};