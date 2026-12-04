
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('provider_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('species');
            $table->string('breed')->nullable();
            $table->string('gender')->nullable();

            $table->date('birth_date')->nullable();
            $table->string('size')->nullable();

            $table->text('description')->nullable();
            $table->json('personality')->nullable();

            $table->boolean('is_vaccinated')->default(false);
            $table->boolean('is_neutered')->default(false);
            $table->text('medical_information')->nullable();
            $table->text('special_needs')->nullable();

            $table->string('city');
            $table->string('status')->default('available');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
