<?php

namespace App\Modules\Cliente\Domain;

use App\Core\Traits\Uuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ClienteEntity
 * @package App\Modules\Cliente\Domain
 */
class ClienteEntity extends Model
{
    use Uuids;

    /**
     * @var string
     */
    protected $table = 'tb_cliente';

    /**
     * @var string
     */
    protected $primaryKey = 'id_cliente';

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
        'id_cliente',
        'no_cliente',
        'co_cpf',
        'dt_nascimento',
        'tx_foto',
        'dt_exclusao',
        'dt_alteracao',
        'id_usuario',
    ];
}
