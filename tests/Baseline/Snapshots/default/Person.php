<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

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
 * @property Person|null $person
 * @property Collection|Person[] $people
 *
 * @package Baseline\Models
 */
class Person extends Model
{
	protected $table = 'people';

	protected $casts = [
		'manager_id' => 'int'
	];

	protected $fillable = [
		'name',
		'manager_id'
	];

	public function person(): BelongsTo
	{
		return $this->belongsTo(Person::class, 'manager_id');
	}

	public function people(): HasMany
	{
		return $this->hasMany(Person::class, 'manager_id');
	}
}
