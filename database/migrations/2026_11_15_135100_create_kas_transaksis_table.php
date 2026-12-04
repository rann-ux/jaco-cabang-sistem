<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kas_transaksi', function (Blueprint $table) {
            $table->increments('id_kas');
            $table->unsignedInteger('id_cabang');
            $table->unsignedInteger('id_karyawan');
            $table->unsignedInteger('id_faktur')->nullable();
            $table->dateTime('tanggal')->useCurrent();
            $table->enum('jenis', ['masuk', 'keluar', 'setoran']);
            $table->decimal('jumlah', 15, 2);
            $table->string('keterangan', 255)->nullable();

            $table->foreign('id_cabang')
                ->references('id_cabang')
                ->on('cabang')
                ->restrictOnDelete();

            $table->foreign('id_karyawan')
                ->references('id_karyawan')
                ->on('karyawan')
                ->restrictOnDelete();

            $table->foreign('id_faktur')
                ->references('id_faktur')
                ->on('faktur')
                ->restrictOnDelete();

            $table->index(['id_cabang', 'tanggal']);
        });

        DB::statement("
            ALTER TABLE kas_transaksi
            ADD CONSTRAINT chk_kas_jumlah_positive
            CHECK (jumlah > 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('kas_transaksi');
    }
};
