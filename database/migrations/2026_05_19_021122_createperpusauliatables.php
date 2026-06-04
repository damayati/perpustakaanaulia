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
        /*
        |--------------------------------------------------------------------------
        | USER
        |--------------------------------------------------------------------------
        */

        Schema::create('user', function (Blueprint $table) {

            $table->id();
            $table->string('nama');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('role')->default('petugas');
            $table->timestamps();

        });

        /*
        |--------------------------------------------------------------------------
        | RAK
        |--------------------------------------------------------------------------
        */

        Schema::create('rak', function (Blueprint $table) {

            $table->id();
            $table->string('koderak');
            $table->string('namarak');
            $table->string('lokasi');
            $table->timestamps();

        });

        /*
        |--------------------------------------------------------------------------
        | KATEGORI
        |--------------------------------------------------------------------------
        */

        Schema::create('kategori', function (Blueprint $table) {

            $table->id();
            $table->string('namakategori');
            $table->text('deskripsi')->nullable();
            $table->timestamps();

        });

        /*
        |--------------------------------------------------------------------------
        | PENERBIT
        |--------------------------------------------------------------------------
        */

        Schema::create('penerbit', function (Blueprint $table) {

            $table->id();
            $table->string('namapenerbit');
            $table->string('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->timestamps();

        });

        /*
        |--------------------------------------------------------------------------
        | BUKU
        |--------------------------------------------------------------------------
        */

        Schema::create('buku', function (Blueprint $table) {

            $table->id();

            $table->string('kodebuku')->unique();

            $table->string('judul');

            $table->string('penulis');

            $table->unsignedBigInteger('kategoriid');

            $table->unsignedBigInteger('penerbitid');

            $table->unsignedBigInteger('rakid');

            $table->year('tahunterbit');

            $table->integer('stok')->default(0);

            // TAMBAHAN FITUR
            $table->text('deskripsi')->nullable();

            $table->string('cover')->nullable();

            $table->timestamps();

            // RELASI
            $table->foreign('kategoriid')
                ->references('id')
                ->on('kategori')
                ->onDelete('cascade');

            $table->foreign('penerbitid')
                ->references('id')
                ->on('penerbit')
                ->onDelete('cascade');

            $table->foreign('rakid')
                ->references('id')
                ->on('rak')
                ->onDelete('cascade');

        });

        /*
        |--------------------------------------------------------------------------
        | PEMINJAM
        |--------------------------------------------------------------------------
        */

        Schema::create('peminjam', function (Blueprint $table) {

            $table->id();

            $table->string('nama');

            $table->string('username')->unique();

            $table->string('password');

            $table->string('jurusan');

            $table->string('alamat')->nullable();

            $table->string('telepon')->nullable();

            $table->timestamps();

        });

        /*
        |--------------------------------------------------------------------------
        | PEMINJAMAN
        |--------------------------------------------------------------------------
        */

        Schema::create('peminjaman', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('peminjamid');

            $table->unsignedBigInteger('bukuid');

            $table->date('tanggalpinjam');

            $table->date('tanggalkembali');

            $table->enum('status', ['dipinjam', 'dikembalikan'])
                ->default('dipinjam');

            $table->timestamps();

            $table->foreign('peminjamid')
                ->references('id')
                ->on('peminjam')
                ->onDelete('cascade');

            $table->foreign('bukuid')
                ->references('id')
                ->on('buku')
                ->onDelete('cascade');

        });

        /*
        |--------------------------------------------------------------------------
        | PENGEMBALIAN
        |--------------------------------------------------------------------------
        */

        Schema::create('pengembalian', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('peminjamanid');

            $table->date('tanggaldikembalikan');

            $table->integer('terlambat')->default(0);

            $table->timestamps();

            $table->foreign('peminjamanid')
                ->references('id')
                ->on('peminjaman')
                ->onDelete('cascade');

        });

        /*
        |--------------------------------------------------------------------------
        | DENDA
        |--------------------------------------------------------------------------
        */

        Schema::create('denda', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('pengembalianid');

            $table->integer('jumlahdenda');

            $table->enum('status', ['belumbayar', 'sudahbayar'])
                ->default('belumbayar');

            $table->timestamps();

            $table->foreign('pengembalianid')
                ->references('id')
                ->on('pengembalian')
                ->onDelete('cascade');

        });

        /*
        |--------------------------------------------------------------------------
        | SURAT BEBAS PUSTAKA
        |--------------------------------------------------------------------------
        */

        Schema::create('suratbebaspustaka', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('peminjamid');

            $table->date('tanggalsurat');

            $table->enum('status', ['diproses', 'selesai'])
                ->default('diproses');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('peminjamid')
                ->references('id')
                ->on('peminjam')
                ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suratbebaspustaka');
        Schema::dropIfExists('denda');
        Schema::dropIfExists('pengembalian');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('peminjam');
        Schema::dropIfExists('buku');
        Schema::dropIfExists('penerbit');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('rak');
        Schema::dropIfExists('user');
    }
};