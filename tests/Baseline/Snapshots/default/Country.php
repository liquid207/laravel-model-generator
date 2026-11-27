<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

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
 * @package Baseline\Models
 */
class Country extends Model
{
	protected $table = 'countries';
	protected $primaryKey = 'code';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function cities(): HasMany
	{
		return $this->hasMany(City::class, 'country_code');
	}

	public function users(): HasMany
	{
		return $this->hasMany(User::class, 'country_code');
	}
}
