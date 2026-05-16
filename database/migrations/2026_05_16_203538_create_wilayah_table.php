<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('wilayah', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('nama', 80)->unique();
            $table->decimal('lat', 9, 6);
            $table->decimal('lng', 9, 6);
            $table->smallInteger('radius')->default(20);
        });
    }
    public function down(): void { Schema::dropIfExists('wilayah'); }
};
