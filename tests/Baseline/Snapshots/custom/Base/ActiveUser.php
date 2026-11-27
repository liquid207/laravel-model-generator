<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ActiveUser
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 *
 * @package Baseline\Models\Base
 */
class ActiveUser extends Model
{
    const ID = 'id';
    const NAME = 'name';
    const EMAIL = 'email';
    protected $table = 'active_users';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'id',
        'name',
        'email'
    ];

    protected $casts = [
        self::ID => 'int'
    ];

    protected $fillable = [
        self::ID,
        self::NAME,
        self::EMAIL
    ];
}
