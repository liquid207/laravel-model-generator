<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IndexedColumn
 * 
 * @property int $id
 * @property string $email
 * @property string $slug
 * @property int $tenant_id
 * @property string $status
 * @property string $searchable
 * @property point $coordinates
 *
 * @package Baseline\Models\Base
 */
class IndexedColumn extends Model
{
    const ID = 'id';
    const EMAIL = 'email';
    const SLUG = 'slug';
    const TENANT_ID = 'tenant_id';
    const STATUS = 'status';
    const SEARCHABLE = 'searchable';
    const COORDINATES = 'coordinates';
    protected $table = 'indexed_columns';
    public $timestamps = false;

    protected $columns = [
        'id',
        'email',
        'slug',
        'tenant_id',
        'status',
        'searchable',
        'coordinates'
    ];

    protected $casts = [
        self::ID => 'int',
        self::TENANT_ID => 'int',
        self::COORDINATES => 'point'
    ];

    protected $fillable = [
        self::EMAIL,
        self::SLUG,
        self::TENANT_ID,
        self::STATUS,
        self::SEARCHABLE,
        self::COORDINATES
    ];
}
