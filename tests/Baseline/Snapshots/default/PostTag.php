<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class PostTag
 * 
 * @property int $post_id
 * @property int $tag_id
 * @property int $position
 * @property string|null $note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Post $post
 * @property Tag $tag
 *
 * @package Baseline\Models
 */
class PostTag extends Model
{
	protected $table = 'post_tag';
	public $incrementing = false;

	protected $casts = [
		'post_id' => 'int',
		'tag_id' => 'int',
		'position' => 'int'
	];

	protected $fillable = [
		'position',
		'note'
	];

	public function post(): BelongsTo
	{
		return $this->belongsTo(Post::class);
	}

	public function tag(): BelongsTo
	{
		return $this->belongsTo(Tag::class);
	}
}
