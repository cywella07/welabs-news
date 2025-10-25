<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('url')->nullable();
            $table->text('description')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('country', 2)->nullable(); // ISO country code
            $table->string('language', 5)->default('en'); // ISO language code
            $table->boolean('is_active')->default(true);
            $table->json('api_config')->nullable(); // Store API-specific configuration
            $table->timestamps();

            $table->index(['is_active', 'country']);
            $table->index(['is_active', 'language']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sources');
    }
};
