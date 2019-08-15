<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuncionarioUsuarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_funcionario_usuario', function (Blueprint $table) {
            $table->uuid('id_funcionario');
            $table->foreign('id_funcionario')->references('id_funcionario')->on('tb_funcionario');
            $table->integer('id_usuario');
            $table->foreign('id_usuario')->references('id')->on('users');
            $table->primary(['id_funcionario', 'id_usuario']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_funcionario_usuario');
    }
}
