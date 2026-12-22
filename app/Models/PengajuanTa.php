<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class PengajuanTa extends Model
{
    use HasFactory;

    public const DELETE_WINDOW_MINUTES = 5;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_REVISI = 'revisi';
    public const STATUS_DITOLAK = 'ditolak';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'status',
        'is_read',
        'read_at',
        'catatan_dosen',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deleteDeadline(): Carbon
    {
        return ($this->submitted_at ?? $this->created_at)->copy()->addMinutes(self::DELETE_WINDOW_MINUTES);
    }

    public function canBeDeleted(): bool
    {
        return now()->lessThan($this->deleteDeadline());
    }

    public function remainingDeleteSeconds(): int
    {
        return max(0, (int) now()->diffInSeconds($this->deleteDeadline(), false));
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_REVISI => 'Revisi',
            self::STATUS_DITOLAK => 'Ditolak',
            default => 'Menunggu',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_DISETUJUI => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
            self::STATUS_REVISI => 'bg-amber-50 text-amber-800 ring-amber-200',
            self::STATUS_DITOLAK => 'bg-red-50 text-red-800 ring-red-200',
            default => 'bg-indigo-50 text-indigo-800 ring-indigo-200',
        };
    }
}
