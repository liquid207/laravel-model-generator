<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\City;
use Baseline\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Country
 * 
 * @property string $code
 * @property string $name
 * 
 * @property Collection|City[] $cities
 * @property Collection|User[] $users
 *
 * @package Baseline\Models\Base
 */
class Country extends Model
{
    const CODE = 'code';
    const NAME = 'name';
    protected $table = 'countries';
    protected $primaryKey = 'code';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'code',
        'name'
    ];

    protected $fillable = [
        self::NAME
    ];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class, City::COUNTRY_CODE);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, User::COUNTRY_CODE);
    }
}
