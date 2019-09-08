<?php


namespace App\Modules\Funcionario\Database\Seeds;

use App\Core\Domain\RoleEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulePermissionSeeder extends Seeder
{
    public function run()
    {
        $array = [
            '\App\Modules\Funcionario\Http\Controllers\IndexController@index',
            '\App\Modules\Funcionario\Http\Controllers\IndexController@store',
            '\App\Modules\Funcionario\Http\Controllers\IndexController@show',
            '\App\Modules\Funcionario\Http\Controllers\IndexController@update',
            '\App\Modules\Funcionario\Http\Controllers\IndexController@destroy',

            '\App\Modules\Funcionario\Http\Controllers\FuncionarioUsuarioController@store',
            '\App\Modules\Funcionario\Http\Controllers\FuncionarioUsuarioController@destroy',
            '\App\Modules\Funcionario\Http\Controllers\FuncionarioUsuarioController@show',
            '\App\Modules\Funcionario\Http\Controllers\FuncionarioUsuarioController@update',
        ];
        foreach ($array as $strName) {
            DB::table('permissions')->insert([
                'name' => $strName,
                'guard_name' => RoleEntity::GUARD_NAME,
                'created_at' => new DateTime,
                'updated_at' => new DateTime,
            ]);
        }
    }
}
