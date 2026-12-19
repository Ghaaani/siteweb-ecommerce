<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Historical guest rows have no reliable owner. Preserve them without assigning one.
        foreach (['cart_items', 'checkouts'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->uuid('cart_key')->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        foreach (['checkouts', 'cart_items'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropIndex(['cart_key']);
                $table->dropColumn('cart_key');
            });
        }
    }
};
