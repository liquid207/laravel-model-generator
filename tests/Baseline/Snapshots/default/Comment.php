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
 * Class Comment
 * 
 * @property int $id
 * @property int $post_id
 * @property int|null $user_id
 * @property int|null $parent_id
 * @property string $body
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Comment|null $comment
 * @property Post $post
 * @property User|null $user
 * @property Collection|Comment[] $comments
 *
 * @package Baseline\Models
 */
class Comment extends Model
{
	protected $table = 'comments';

	protected $casts = [
		'post_id' => 'int',
		'user_id' => 'int',
		'parent_id' => 'int'
	];

	protected $fillable = [
		'post_id',
		'user_id',
		'parent_id',
		'body'
	];

	public function comment(): BelongsTo
	{
		return $this->belongsTo(Comment::class, 'parent_id');
	}

	public function post(): BelongsTo
	{
		return $this->belongsTo(Post::class);
	}

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function comments(): HasMany
	{
		return $this->hasMany(Comment::class, 'parent_id');
	}
}
