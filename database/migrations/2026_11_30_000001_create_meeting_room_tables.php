<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tb_user')) {
            Schema::create('tb_user', function (Blueprint $table) {
                $table->string('username', 30)->primary();
                $table->string('fullname', 50);
                $table->string('password', 255);
                $table->string('level', 20);
                $table->rememberToken();
            });
        }

        if (! Schema::hasTable('tb_ruangan')) {
            Schema::create('tb_ruangan', function (Blueprint $table) {
                $table->string('id_ruangan', 10)->primary();
                $table->string('nama_ruangan', 50);
                $table->string('status', 16);
                $table->unsignedInteger('kapasitas')->default(10);
                $table->string('room_qr_key', 64)->nullable();
            });
        }

        if (! Schema::hasTable('tb_peminjaman')) {
            Schema::create('tb_peminjaman', function (Blueprint $table) {
                $table->string('id_peminjaman', 10)->primary();
                $table->string('peminjam', 25);
                $table->string('ruangan_dipinjam', 50);
                $table->string('keterangan', 255);
                $table->dateTime('waktu_pengajuan');
                $table->dateTime('waktu_penyetujuan')->nullable();
                $table->dateTime('waktu_pembatalan')->nullable();
                $table->dateTime('waktu_pengembalian')->nullable();
                $table->string('verifikasi_bp', 5)->default('-');
                $table->string('verifikasi_kabag', 5)->default('-');
                $table->string('status_pinjam', 15);
                $table->date('tanggal_meeting')->nullable();
                $table->time('jam_meeting')->nullable();
                $table->string('nama_peminjam', 50)->nullable();
                $table->string('departemen_peminjam', 50)->nullable();
                $table->string('telepon_peminjam', 20)->nullable();
                $table->dateTime('waktu_checkin')->nullable();
            });
        }

        if (! Schema::hasTable('tb_tap')) {
            Schema::create('tb_tap', function (Blueprint $table) {
                $table->id();
                $table->string('id_kartu', 20);
                $table->string('nama_ruangan', 50);
                $table->dateTime('waktu_akses');
                $table->dateTime('waktu_tutup')->nullable();
                $table->string('status_akses', 10)->default('Dibuka');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_tap');
        Schema::dropIfExists('tb_peminjaman');
        Schema::dropIfExists('tb_ruangan');
        Schema::dropIfExists('tb_user');
    }
};
