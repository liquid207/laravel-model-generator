<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\Article;
use Baseline\Models\Comment;
use Baseline\Models\Country;
use Baseline\Models\Post;
use Baseline\Models\UserProfile;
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
 * @property Collection|Article[] $articles_where_author
 * @property Collection|Article[] $articles_where_editor
 * @property Collection|Article[] $articles_where_reviewer
 * @property Collection|Comment[] $comments
 * @property Collection|Post[] $posts
 * @property UserProfile|null $user_profile
 *
 * @package Baseline\Models\Base
 */
class User extends Model
{
    use SoftDeletes;
    const ID = 'id';
    const NAME = 'name';
    const EMAIL = 'email';
    const PASSWORD = 'password';
    const API_TOKEN = 'api_token';
    const REMEMBER_TOKEN = 'remember_token';
    const COUNTRY_CODE = 'country_code';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    const DELETED_AT = 'deleted_at';
    protected $table = 'users';

    protected $columns = [
        'id',
        'name',
        'email',
        'password',
        'api_token',
        'remember_token',
        'country_code',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $hidden = [
        self::PASSWORD,
        self::API_TOKEN,
        self::REMEMBER_TOKEN
    ];

    protected $fillable = [
        self::NAME,
        self::EMAIL,
        self::PASSWORD,
        self::API_TOKEN,
        self::REMEMBER_TOKEN,
        self::COUNTRY_CODE
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, \Baseline\Models\User::COUNTRY_CODE);
    }

    public function articles_where_author(): HasMany
    {
        return $this->hasMany(Article::class, Article::AUTHOR_ID);
    }

    public function articles_where_editor(): HasMany
    {
        return $this->hasMany(Article::class, Article::EDITOR_ID);
    }

    public function articles_where_reviewer(): HasMany
    {
        return $this->hasMany(Article::class, Article::REVIEWER_ID);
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
