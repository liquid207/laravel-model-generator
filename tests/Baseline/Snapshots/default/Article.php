<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Article
 * 
 * @property int $id
 * @property int $author_id
 * @property int|null $editor_id
 * @property int|null $reviewer_id
 * @property string $title
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 *
 * @package Baseline\Models
 */
class Article extends Model
{
	protected $table = 'articles';

	protected $casts = [
		'author_id' => 'int',
		'editor_id' => 'int',
		'reviewer_id' => 'int'
	];

	protected $fillable = [
		'author_id',
		'editor_id',
		'reviewer_id',
		'title'
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class, 'reviewer_id');
	}
}
