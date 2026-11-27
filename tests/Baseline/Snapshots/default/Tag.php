<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Tag
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Post[] $posts
 *
 * @package Baseline\Models
 */
class Tag extends Model
{
	protected $table = 'tags';

	protected $fillable = [
		'name'
	];

	public function posts(): BelongsToMany
	{
		return $this->belongsToMany(Post::class)
					->withPivot('position', 'note')
					->withTimestamps();
	}
}
