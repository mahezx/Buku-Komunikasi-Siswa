<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama_siswa');
            $table->string('gambar')->nullable();
            $table->enum('kelas', ['X','XI', 'XII']);
            $table->enum('jurusan', ['PPLG','Animasi', 'TKJ','BRF', 'TEI']); //pengen ganti enum okeee
            $table->bigInteger('nisn');
            $table->enum('jenis_kelamin', ['Laki-laki','Perempuan']);
            $table->text('alamat');
            $table->bigInteger('no_telp');
            $table->string('email');
            $table->string('password');
            $table->unsignedBigInteger('guru_id');
            $table->foreign('guru_id')->references('id')->on('guru');
            $table->unsignedBigInteger('poin_id')->nullable();
            $table->foreign('poin_id')->references('id')->on('pelanggaran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('siswa');
    }
};
