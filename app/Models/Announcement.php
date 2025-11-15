<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    public const TARGET_ALL = 'Semua';
    public const TARGET_TEACHER = 'Guru';
    public const TARGET_STUDENT = 'Siswa';
    public const TARGET_PARENT = 'Orang Tua';

    public static function targetToUserRoles(string $target): array
    {
        return match ($target) {
            self::TARGET_TEACHER => [User::ROLE_TEACHER],
            self::TARGET_STUDENT => [User::ROLE_STUDENT],
            self::TARGET_PARENT => [User::ROLE_PARENT],
            default => [User::ROLE_ADMIN, User::ROLE_TEACHER, User::ROLE_STUDENT, User::ROLE_PARENT],
        };
    }
    use HasFactory;

    protected $fillable = ['user_id', 'title', 'content', 'target_role', 'academic_year_id', 'classroom_id'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }
}
