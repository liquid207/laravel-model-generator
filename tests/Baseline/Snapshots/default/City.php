<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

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
 * @property Region $region
 *
 * @package Baseline\Models
 */
class City extends Model
{
	protected $table = 'cities';
	public $timestamps = false;

	protected $fillable = [
		'country_code',
		'region_code',
		'name'
	];

	public function country(): BelongsTo
	{
		return $this->belongsTo(Country::class, 'country_code');
	}

	public function region(): BelongsTo
	{
		return $this->belongsTo(Region::class, 'country_code')
					->where('regions.country_code', '=', 'cities.country_code')
					->where('regions.code', '=', 'cities.region_code');
	}
}
