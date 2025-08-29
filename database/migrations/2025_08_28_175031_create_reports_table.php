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
        Schema::connection('mysql_sg')->create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('info');
            $table->integer('is_active')->default(1);
            $table->decimal('amount', 8, 2);  // Store report price
            $table->timestamps();
        });

        Schema::connection('mysql_mx')->create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('info', 255)->collation('utf8mb4_general_ci');
            $table->integer('order')->default(0);
            $table->boolean('default')->default(0);
            $table->integer('status')->nullable();
            $table->timestamps();
        });

        Schema::connection('mysql_mx')->create('report_state', function (Blueprint $table) {
            $table->id();
            $table->foreignId('state_id')->constrained('states');
            $table->foreignId('report_id')->constrained('reports');
            $table->decimal('amount', 8, 2); // Pricing for reports based on state
            $table->timestamps();
        });
        Schema::connection('mysql_mx')->create('states', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_sg')->dropIfExists('reports');
        Schema::connection('mysql_mx')->dropIfExists('reports');
        Schema::connection('mysql_mx')->dropIfExists('report_state');
        Schema::connection('mysql_mx')->dropIfExists('states');
    }
};
