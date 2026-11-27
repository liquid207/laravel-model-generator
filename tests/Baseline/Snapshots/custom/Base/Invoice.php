<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Invoice
 * 
 * @property int $id
 * @property string $number
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models\Base
 */
class Invoice extends Model
{
    const ID = 'id';
    const NUMBER = 'number';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'legacy_invoices';

    protected $columns = [
        'id',
        'number',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::NUMBER
    ];
}
