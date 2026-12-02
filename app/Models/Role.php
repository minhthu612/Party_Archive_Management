<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    // Tên bảng trong database
    protected $table = 'roles';

    // Khóa chính
    protected $primaryKey = 'role_id';

    // Khóa chính dạng chuỗi, không tự tăng
    public $incrementing = false;

    protected $keyType = 'string';

    // Bảng roles không có created_at và updated_at
    public $timestamps = false;

    // Các trường được phép gán hàng loạt
    protected $fillable = [
        'role_id',
        'role_name',
        'description',
    ];

    /**
     * Một vai trò có nhiều người dùng.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }
}
