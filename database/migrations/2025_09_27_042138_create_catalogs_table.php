    <?php

    // database/migrations/xxxx_xx_xx_create_catalogs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalogs', function (Blueprint $table) {
            $table->id(); // Primary Key standar Laravel, nama kolom 'id'
            $table->string('nama_catalog');
            $table->text('deskripsi');
            $table->integer('harga');
            $table->string('image');
            $table->integer('kapasitas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalogs');
    }
};
