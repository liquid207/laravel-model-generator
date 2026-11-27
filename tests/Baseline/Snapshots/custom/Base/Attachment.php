<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Attachment
 * 
 * @property int $id
 * @property string $name
 * @property string $attachable_type
 * @property int $attachable_id
 * @property string|null $owner_type
 * @property int|null $owner_id
 * @property string $uuid_attachable_type
 * @property string $uuid_attachable_id
 * @property string $ulid_attachable_type
 * @property string $ulid_attachable_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models\Base
 */
class Attachment extends Model
{
    const ID = 'id';
    const NAME = 'name';
    const ATTACHABLE_TYPE = 'attachable_type';
    const ATTACHABLE_ID = 'attachable_id';
    const OWNER_TYPE = 'owner_type';
    const OWNER_ID = 'owner_id';
    const UUID_ATTACHABLE_TYPE = 'uuid_attachable_type';
    const UUID_ATTACHABLE_ID = 'uuid_attachable_id';
    const ULID_ATTACHABLE_TYPE = 'ulid_attachable_type';
    const ULID_ATTACHABLE_ID = 'ulid_attachable_id';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'attachments';

    protected $columns = [
        'id',
        'name',
        'attachable_type',
        'attachable_id',
        'owner_type',
        'owner_id',
        'uuid_attachable_type',
        'uuid_attachable_id',
        'ulid_attachable_type',
        'ulid_attachable_id',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::ATTACHABLE_ID => 'int',
        self::OWNER_ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::NAME,
        self::ATTACHABLE_TYPE,
        self::ATTACHABLE_ID,
        self::OWNER_TYPE,
        self::OWNER_ID,
        self::UUID_ATTACHABLE_TYPE,
        self::UUID_ATTACHABLE_ID,
        self::ULID_ATTACHABLE_TYPE,
        self::ULID_ATTACHABLE_ID
    ];
}
