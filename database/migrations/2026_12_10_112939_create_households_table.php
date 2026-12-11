
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();

            // Référence humanitaire unique du ménage
            $table->string('reference')->unique();

            // Personne responsable du ménage
            $table->string('responsible_name');

            // Contact facultatif
            $table->string('contact_phone')->nullable();

            // Origine géographique du ménage
            $table->string('country')->default('RDC');
            $table->string('province')->nullable();
            $table->string('territory')->nullable();
            $table->string('locality')->nullable();

            // Localisation déclarée actuelle, si nécessaire
            $table->string('current_locality')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('location_source')->nullable();
            $table->timestamp('location_updated_at')->nullable();

            // Origine de l'enregistrement
            $table->string('registration_method')->default('self');

            // Statut général du dossier
            $table->string('status')->default('active');

            // Utilisateur ou agent ayant créé le dossier
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['province', 'territory']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
