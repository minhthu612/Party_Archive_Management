<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $primaryKey = 'category_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'category_id',
        'parent_id',
        'category_code',
        'category_name',
        'description',
    ];

    /**
     * Danh mục cha của danh mục hiện tại.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'parent_id',
            'category_id'
        );
    }

    /**
     * Danh sách danh mục con.
     */
    public function children(): HasMany
    {
        return $this->hasMany(
            Category::class,
            'parent_id',
            'category_id'
        );
    }

    /**
     * Các tài liệu thuộc danh mục này.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(
            Document::class,
            'category_id',
            'category_id'
        );
    }
}
