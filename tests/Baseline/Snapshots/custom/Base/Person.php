<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Person
 * 
 * @property int $id
 * @property string $name
 * @property int|null $manager_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property \Baseline\Models\Person|null $manager
 * @property Collection|\Baseline\Models\Person[] $people_where_manager
 *
 * @package Baseline\Models\Base
 */
class Person extends Model
{
    const ID = 'id';
    const NAME = 'name';
    const MANAGER_ID = 'manager_id';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'people';

    protected $columns = [
        'id',
        'name',
        'manager_id',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::MANAGER_ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::NAME,
        self::MANAGER_ID
    ];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(\Baseline\Models\Person::class, \Baseline\Models\Person::MANAGER_ID);
    }

    public function people_where_manager(): HasMany
    {
        return $this->hasMany(\Baseline\Models\Person::class, \Baseline\Models\Person::MANAGER_ID);
    }
}
