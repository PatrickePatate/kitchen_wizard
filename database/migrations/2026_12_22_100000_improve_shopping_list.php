<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shopping_list_recipes', function (Blueprint $table) {
            // null = number of people the recipe was written for
            $table->unsignedSmallInteger('servings')->nullable();
        });

        Schema::table('shopping_list_checked_items', function (Blueprint $table) {
            // Quantity needed when the item was checked: if it changes, the item has to be bought again
            $table->text('quantity_text')->nullable();
        });

        Schema::create('shopping_list_custom_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('label');
            $table->dateTime('checked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopping_list_custom_items');

        Schema::table('shopping_list_checked_items', function (Blueprint $table) {
            $table->dropColumn('quantity_text');
        });

        Schema::table('shopping_list_recipes', function (Blueprint $table) {
            $table->dropColumn('servings');
        });
    }
};
