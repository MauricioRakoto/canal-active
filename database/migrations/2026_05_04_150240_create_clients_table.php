<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->integer('client_id')->unsigned()->autoIncrement()->primary();
            $table->string('nom_client', 100);
            $table->string('prenom_client', 100);
            $table->string('tel', 50)->nullable();
            $table->string('type', 50)->nullable();
            $table->time('heure_active')->nullable();
            $table->date('before')->nullable();
            $table->date('after')->nullable();
            $table->date('date_fin')->nullable();
            $table->date('date_expirer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
