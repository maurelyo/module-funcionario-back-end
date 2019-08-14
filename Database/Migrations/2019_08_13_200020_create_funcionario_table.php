<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuncionarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_funcionario', function (Blueprint $table) {
            $table->uuid('id_funcionario');
            $table->primary('id_funcionario');
            $table->string('no_funcionario', 200);
            $table->string('co_cpf', 11)->nullable()->unique();
            $table->string('co_cnpj', 14)->nullable()->unique();
            $table->date('dt_nascimento')->nullable();
            $table->text('tx_foto')->nullable();
            $table->timestamp('dt_exclusao')->nullable();
            $table->timestamp('dt_alteracao')->useCurrent();
            $table->integer('id_usuario');
            $table->foreign('id_usuario')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_funcionario');
    }
}
