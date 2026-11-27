<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CamelCaseColumn
 * 
 * @property int $id
 * @property string $firstName
 * @property string $lastName
 * @property string|null $emailAddress
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models\Base
 */
class CamelCaseColumn extends Model
{
    const ID = 'id';
    const FIRST_NAME = 'firstName';
    const LAST_NAME = 'lastName';
    const EMAIL_ADDRESS = 'emailAddress';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'camel_case_columns';
    public static $snakeAttributes = false;

    protected $columns = [
        'id',
        'firstName',
        'lastName',
        'emailAddress',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::FIRSTNAME,
        self::LASTNAME,
        self::EMAILADDRESS
    ];
}
