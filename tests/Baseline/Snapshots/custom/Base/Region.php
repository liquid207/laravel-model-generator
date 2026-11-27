<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\City;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Region
 * 
 * @property string $country_code
 * @property string $code
 * @property string $name
 * 
 * @property Collection|City[] $cities_where_country_code
 *
 * @package Baseline\Models\Base
 */
class Region extends Model
{
    const COUNTRY_CODE = 'country_code';
    const CODE = 'code';
    const NAME = 'name';
    protected $table = 'regions';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'country_code',
        'code',
        'name'
    ];

    protected $fillable = [
        self::NAME
    ];

    public function cities_where_country_code(): HasMany
    {
        return $this->hasMany(City::class, City::COUNTRY_CODE);
    }
}
