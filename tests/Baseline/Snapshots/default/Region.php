<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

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
 * @property Collection|City[] $cities
 *
 * @package Baseline\Models
 */
class Region extends Model
{
	protected $table = 'regions';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function cities(): HasMany
	{
		return $this->hasMany(City::class, 'country_code');
	}
}
