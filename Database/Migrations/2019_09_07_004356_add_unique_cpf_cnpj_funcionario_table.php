<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniqueCpfCnpjFuncionarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tb_funcionario', function (Blueprint $table) {
            $table->dropUnique('tb_funcionario_co_cnpj_unique');
            $table->dropUnique('tb_funcionario_co_cpf_unique');
            $table->unique(['co_cpf', 'dt_exclusao']);
            $table->unique(['co_cnpj', 'dt_exclusao']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tb_funcionario', function (Blueprint $table) {
            $table->dropUnique('tb_funcionario_co_cnpj_dt_exclusao_unique');
            $table->dropUnique('tb_funcionario_co_cpf_dt_exclusao_unique');
        });
    }
}
