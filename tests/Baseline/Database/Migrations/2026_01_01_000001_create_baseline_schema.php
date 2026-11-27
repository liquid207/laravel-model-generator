<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->string('code', 2)->primary();
            $table->string('name');
        });

        Schema::create('regions', function (Blueprint $table) {
            $table->string('country_code', 2);
            $table->string('code', 20);
            $table->string('name');
            $table->primary(['country_code', 'code']);
        });

        Schema::create('cities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('country_code', 2);
            $table->string('region_code', 20);
            $table->string('name');

            $table->foreign('country_code')->references('code')->on('countries');
            $table->foreign(['country_code', 'region_code'])->references(['country_code', 'code'])->on('regions');
        });

        Schema::create('all_column_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('char_column', 10)->nullable();
            $table->string('string_column')->nullable();
            $table->string('string_with_length_column', 100)->nullable();
            $table->tinyText('tiny_text_column')->nullable();
            $table->text('text_column')->nullable();
            $table->mediumText('medium_text_column')->nullable();
            $table->longText('long_text_column')->nullable();
            $table->integer('integer_column')->nullable();
            $table->tinyInteger('tiny_integer_column')->nullable();
            $table->smallInteger('small_integer_column')->nullable();
            $table->mediumInteger('medium_integer_column')->nullable();
            $table->bigInteger('big_integer_column')->nullable();
            $table->unsignedInteger('unsigned_integer_column')->nullable();
            $table->unsignedTinyInteger('unsigned_tiny_integer_column')->nullable();
            $table->unsignedSmallInteger('unsigned_small_integer_column')->nullable();
            $table->unsignedMediumInteger('unsigned_medium_integer_column')->nullable();
            $table->unsignedBigInteger('unsigned_big_integer_column')->nullable();
            $table->float('float_column')->nullable();
            $table->double('double_column')->nullable();
            $table->decimal('decimal_column', 12, 4)->nullable();
            $table->boolean('boolean_column')->nullable();
            $table->enum('enum_column', ['draft', 'published', 'archived'])->nullable();
            $table->set('set_column', ['read', 'write', 'execute'])->nullable();
            $table->date('date_column')->nullable();
            $table->dateTime('date_time_column')->nullable();
            $table->dateTimeTz('date_time_tz_column')->nullable();
            $table->time('time_column')->nullable();
            $table->timeTz('time_tz_column')->nullable();
            $table->timestamp('timestamp_column')->nullable();
            $table->timestampTz('timestamp_tz_column')->nullable();
            $table->year('year_column')->nullable();
            $table->binary('binary_column')->nullable();
            $table->json('json_column')->nullable();
            $table->uuid('uuid_column')->nullable();
            $table->ulid('ulid_column')->nullable();
            $table->ipAddress('ip_address_column')->nullable();
            $table->macAddress('mac_address_column')->nullable();
            $table->geometry('geometry_column')->nullable();
            $table->geography('geography_column', 'point', 4326)->nullable();
            $table->rememberToken();
        });

        Schema::create('column_modifiers', function (Blueprint $table) {
            $table->id();
            $table->string('status', 20)->default('draft');
            $table->integer('priority')->default(10);
            $table->boolean('is_featured')->default(false);
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('quantity')->default(1);
            $table->string('note')->nullable()->comment('Internal note exposed as a hint');
            $table->string('charset_scoped')->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci');
            $table->dateTime('publish_at')->nullable();
            $table->timestamp('refreshed_at')->useCurrent();
            $table->timestamp('changed_at')->nullable()->useCurrentOnUpdate();
            $table->decimal('line_total', 12, 2)->storedAs('price * quantity');
            $table->integer('double_quantity')->virtualAs('quantity * 2');
            $table->string('invisible_column')->nullable()->invisible();
        });

        Schema::create('indexed_columns', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('slug');
            $table->unsignedBigInteger('tenant_id')->default(0);
            $table->string('status', 20)->index();
            $table->string('searchable')->fullText();
            $table->geometry('coordinates', 'point', 4326)->spatialIndex();

            $table->unique(['tenant_id', 'slug']);
            $table->index(['status', 'tenant_id'], 'status_tenant_index');
        });

        Schema::create('string_primary_keys', function (Blueprint $table) {
            $table->string('code', 20)->primary();
            $table->string('name');
        });

        Schema::create('uuid_primary_keys', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
        });

        Schema::create('ulid_primary_keys', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
        });

        Schema::create('composite_primary_keys', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id');
            $table->string('code', 20);
            $table->string('name');
            $table->primary(['tenant_id', 'code']);
        });

        Schema::create('unique_only_tables', function (Blueprint $table) {
            $table->unsignedBigInteger('external_id')->unique();
            $table->string('name');
        });

        Schema::create('no_primary_keys', function (Blueprint $table) {
            $table->string('name');
            $table->integer('value')->nullable();
        });

        Schema::create('tiny_increment_records', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name');
        });

        Schema::create('small_increment_records', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('name');
        });

        Schema::create('medium_increment_records', function (Blueprint $table) {
            $table->mediumIncrements('id');
            $table->string('name');
        });

        Schema::create('increment_records', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
        });

        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('api_token', 80)->nullable()->unique();
            $table->rememberToken();
            $table->string('country_code', 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('country_code')->references('code')->on('countries')->nullOnDelete();
        });

        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('status', 20)->default('draft');
            $table->json('meta_json')->nullable();
            $table->text('config_json')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->timestamps();
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('comments')->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->morphs('attachable');
            $table->nullableMorphs('owner');
            $table->uuidMorphs('uuid_attachable');
            $table->ulidMorphs('ulid_attachable');
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('post_tag', function (Blueprint $table) {
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->integer('position')->default(0);
            $table->string('note')->nullable();
            $table->timestamps();

            $table->primary(['post_id', 'tag_id']);
        });

        Schema::create('timestamped_records', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tz_timestamped_records', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('datetime_soft_delete_records', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletesDatetime();
        });

        Schema::create('custom_timestamp_records', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->dateTime('created_on')->nullable();
            $table->dateTime('updated_on')->nullable();
            $table->dateTime('removed_on')->nullable();
        });

        Schema::create('no_timestamp_records', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('manager_id')->nullable()->constrained('people')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('data', function (Blueprint $table) {
            $table->id();
            $table->string('value')->nullable();
        });

        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('prefixed_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('legacy_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('number');
            $table->timestamps();
        });

        Schema::create('UPPERCASE_TABLES', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('camel_case_columns', function (Blueprint $table) {
            $table->id();
            $table->string('firstName');
            $table->string('lastName');
            $table->string('emailAddress')->nullable();
            $table->timestamps();
        });

        DB::statement('CREATE VIEW active_users AS SELECT id, name, email FROM users WHERE deleted_at IS NULL');
    }
};