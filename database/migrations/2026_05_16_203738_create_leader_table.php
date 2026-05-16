<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('leader', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('nama', 100)->unique();
            $table->string('kontak', 100)->default('');
            $table->string('foto', 500)->nullable();
            $table->string('jabatan', 150)->nullable();
            $table->string('organisasi', 200)->nullable();
        });
    }
    public function down(): void { Schema::dropIfExists('leader'); }
};
