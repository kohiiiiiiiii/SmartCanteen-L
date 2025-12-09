<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Ensure the manager_requests.store_id foreign key references stores.store_id
        if (Schema::hasTable('manager_requests') && Schema::hasTable('stores')) {
            Schema::table('manager_requests', function (Blueprint $table) {
                // Attempt to drop existing foreign key if present
                try {
                    $table->dropForeign(['store_id']);
                } catch (\Exception $e) {
                    // ignore if it does not exist
                }

                // Add foreign key referencing the stores.store_id primary key
                $table->foreign('store_id')
                    ->references('store_id')
                    ->on('stores')
                    ->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('manager_requests')) {
            Schema::table('manager_requests', function (Blueprint $table) {
                try {
                    $table->dropForeign(['store_id']);
                } catch (\Exception $e) {
                    // ignore
                }
            });
        }
    }
};
