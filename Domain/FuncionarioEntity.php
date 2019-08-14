<?php

namespace App\Modules\Funcionario\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class FuncionarioEntity
 * @package App\Modules\Funcionario\Domain
 */
class FuncionarioEntity extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_funcionario';

    /**
     * @var string
     */
    protected $primaryKey = 'id_funcionario';

    /**
     * @var bool
     */
    public $incrementing = false;

    /**
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_funcionario',
        'no_funcionario',
        'co_cpf',
        'co_cnpj',
        'dt_nascimento',
        'tx_foto',
        'dt_exclusao',
        'dt_alteracao',
        'id_usuario',
    ];
}
