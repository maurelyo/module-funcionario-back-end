<?php

namespace App\Modules\Funcionario\Domain;

use Illuminate\Database\Eloquent\Model;

/**
 * Class FuncionarioUsuarioEntity
 * @package App\Modules\Funcionario\Domain
 */
class FuncionarioUsuarioEntity extends Model
{
    /**
     * @var string
     */
    protected $table = 'tb_funcionario_usuario';

    /**
     * @var string
     */
    protected $primaryKey = null;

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
        'id_usuario',
    ];
}
