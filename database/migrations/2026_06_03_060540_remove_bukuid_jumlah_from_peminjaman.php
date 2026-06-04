<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {

            $table->dropForeign(['bukuid']);

            $table->dropColumn('bukuid');

            $table->dropColumn('jumlah');

        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {

            $table->unsignedBigInteger('bukuid');

            $table->integer('jumlah')->default(1);

        });
    }
};