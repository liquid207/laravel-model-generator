<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Post
 * 
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $body
 * @property string $status
 * @property array|null $meta_json
 * @property array|null $config_json
 * @property Carbon|null $published_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User $user
 * @property Collection|Comment[] $comments
 * @property Collection|Tag[] $tags
 *
 * @package Baseline\Models
 */
class Post extends Model
{
	use SoftDeletes;
	protected $table = 'posts';

	protected $casts = [
		'user_id' => 'int',
		'meta_json' => 'json',
		'config_json' => 'json',
		'published_at' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'title',
		'body',
		'status',
		'meta_json',
		'config_json',
		'published_at'
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function comments(): HasMany
	{
		return $this->hasMany(Comment::class);
	}

	public function tags(): BelongsToMany
	{
		return $this->belongsToMany(Tag::class)
					->withPivot('position', 'note')
					->withTimestamps();
	}
}
