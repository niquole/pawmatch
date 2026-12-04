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
 Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('adopter')->after('password');
        });

        Schema::create('adopter_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('city')->nullable();
            $table->text('bio')->nullable();
            $table->date('birth_date')->nullable();
            $table->json('lifestyle')->nullable();
            $table->json('pet_preferences')->nullable();

            $table->timestamps();
        });

        Schema::create('provider_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->string('provider_type');
            $table->string('organization_name')->nullable();
            $table->string('city')->nullable();
            $table->text('description')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('is_verified')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provider_profiles');
        Schema::dropIfExists('adopter_profiles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
