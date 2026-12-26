<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 40);
            $table->string('service', 40)->nullable();
            $table->string('area')->nullable();
            $table->text('message')->nullable();
            $table->json('photos')->nullable();
            $table->string('locale', 5)->default('en');
            $table->string('status', 20)->default('new')->index();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('service', 40)->nullable()->index();
            $table->string('photo');
            $table->boolean('in_progress')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('leads');
    }
};
