<?php


namespace App\Modules\Funcionario\Database\Seeds;

use App\Core\Domain\RoleEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FuncionarioPatchPermissionSeeder extends Seeder
{
    public function run()
    {
        $array = [
            '\App\Modules\Funcionario\Http\Controllers\IndexController@patch',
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
