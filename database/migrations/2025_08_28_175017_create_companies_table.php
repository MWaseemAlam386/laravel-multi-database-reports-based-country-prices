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
        Schema::connection('mysql_sg')->create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->text('former_names')->nullable();
            $table->string('registration_number');
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::connection('mysql_mx')->create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('state_id')->constrained('states');  // Foreign key for state
            $table->string('registration_number');
            $table->text('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_sg')->dropIfExists('companies');
        Schema::connection('mysql_mx')->dropIfExists('companies');
    }
};
