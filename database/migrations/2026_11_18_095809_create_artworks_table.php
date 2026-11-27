<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('artworks', function (Blueprint $table) {
        $table->unsignedBigInteger('id')->primary();
        $table->string('title', 500);
        $table->string('artist')->nullable()->index();
        $table->text('artist_bio')->nullable();
        $table->string('date_display')->nullable();
        $table->integer('year')->nullable()->index();
        $table->text('medium')->nullable();
        $table->string('artwork_type', 64)->nullable()->index();
        $table->text('dimensions')->nullable();
        $table->string('culture')->nullable();
        $table->string('region', 100)->nullable()->index();
        $table->string('department')->nullable();
        $table->longText('description')->nullable();
        $table->text('did_you_know')->nullable();
        $table->text('credit_line')->nullable();
        $table->string('source_url', 500)->nullable();
        $table->string('image_url', 500)->nullable();
        $table->float('aspect_ratio')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artworks');
    }
};
