<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('aksi', function (Blueprint $table) {
            $table->increments('id');
            $table->date('tanggal');
            $table->unsignedSmallInteger('wilayah_id');
            $table->string('nama_aksi', 200);
            $table->unsignedInteger('massa')->default(0);
            $table->unsignedSmallInteger('leader_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('kategori', 50)->nullable();
            $table->string('akun_sosmed', 200)->nullable();
            $table->string('link_postingan', 500)->nullable();
            $table->text('sosmed_gambar')->nullable();
            $table->text('sosmed_caption')->nullable();
            $table->timestamps();
            $table->index('tanggal');
            $table->index('wilayah_id');
            $table->index('leader_id');
            $table->foreign('wilayah_id')->references('id')->on('wilayah')->onUpdate('cascade')->onDelete('restrict');
            $table->foreign('leader_id')->references('id')->on('leader')->onUpdate('cascade')->onDelete('set null');
        });
    }
    public function down(): void { Schema::dropIfExists('aksi'); }
};
