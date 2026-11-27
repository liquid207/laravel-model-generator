<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\Country;
use Baseline\Models\Region;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class City
 * 
 * @property int $id
 * @property string $country_code
 * @property string $region_code
 * @property string $name
 * 
 * @property Country $country
 *
 * @package Baseline\Models\Base
 */
class City extends Model
{
    const ID = 'id';
    const COUNTRY_CODE = 'country_code';
    const REGION_CODE = 'region_code';
    const NAME = 'name';
    protected $table = 'cities';
    public $timestamps = false;

    protected $columns = [
        'id',
        'country_code',
        'region_code',
        'name'
    ];

    protected $casts = [
        self::ID => 'int'
    ];

    protected $fillable = [
        self::COUNTRY_CODE,
        self::REGION_CODE,
        self::NAME
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, \Baseline\Models\City::COUNTRY_CODE);
    }

    public function country_code(): BelongsTo
    {
        return $this->belongsTo(Region::class, \Baseline\Models\City::COUNTRY_CODE)
                    ->where('regions.country_code', '=', 'cities.country_code')
                    ->where('regions.code', '=', 'cities.region_code');
    }
}
