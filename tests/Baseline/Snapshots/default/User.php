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
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $api_token
 * @property string|null $remember_token
 * @property string|null $country_code
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Country|null $country
 * @property Collection|Article[] $articles
 * @property Collection|Comment[] $comments
 * @property Collection|Post[] $posts
 * @property UserProfile|null $user_profile
 *
 * @package Baseline\Models
 */
class User extends Model
{
	use SoftDeletes;
	protected $table = 'users';

	protected $hidden = [
		'password',
		'api_token',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'password',
		'api_token',
		'remember_token',
		'country_code'
	];

	public function country(): BelongsTo
	{
		return $this->belongsTo(Country::class, 'country_code');
	}

	public function articles(): HasMany
	{
		return $this->hasMany(Article::class, 'reviewer_id');
	}

	public function comments(): HasMany
	{
		return $this->hasMany(Comment::class);
	}

	public function posts(): HasMany
	{
		return $this->hasMany(Post::class);
	}

	public function user_profile(): HasOne
	{
		return $this->hasOne(UserProfile::class);
	}
}
