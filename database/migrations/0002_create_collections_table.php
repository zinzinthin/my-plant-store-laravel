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
        Schema::create('collections', function (Blueprint $table) {
            
            $table->id();
            $table->string('cover')->nullable(true);
            $table->json('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable(true);
            $table->boolean('status')->default(true);
            $table->boolean('show_at_plant')->default(true);
            $table->boolean('show_at_blog')->default(true);
            $table->foreignId('label_id')->nullable()->constrained('labels')->onDelete('cascade');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
