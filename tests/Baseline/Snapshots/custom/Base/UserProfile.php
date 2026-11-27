<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Baseline\Models\User;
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
 * @package Baseline\Models\Base
 */
class UserProfile extends Model
{
    const ID = 'id';
    const USER_ID = 'user_id';
    const BIO = 'bio';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'user_profiles';

    protected $columns = [
        'id',
        'user_id',
        'bio',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::USER_ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::USER_ID,
        self::BIO
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
