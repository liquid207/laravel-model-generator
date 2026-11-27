<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserProfile
 * 
 * @property int $id
 * @property int $user_id
 * @property string|null $bio
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User $user
 *
 * @package Baseline\Models
 */
class UserProfile extends Model
{
	protected $table = 'user_profiles';

	protected $casts = [
		'user_id' => 'int'
	];

	protected $fillable = [
		'user_id',
		'bio'
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}
