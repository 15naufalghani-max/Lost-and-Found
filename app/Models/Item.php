<?php

namespace App\Models;

use Database\Factories\ItemFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    /** @use HasFactory<ItemFactory> */
    use HasFactory;

    public const TYPE_LOST = 'lost';

    public const TYPE_FOUND = 'found';

    public const TYPES = [
        self::TYPE_LOST,
        self::TYPE_FOUND,
    ];

    public const STATUS_OPEN = 'open';

    public const STATUS_PENDING_PICKUP = 'pending_pickup';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_PENDING_PICKUP,
        self::STATUS_RESOLVED,
        self::STATUS_CLOSED,
        self::STATUS_EXPIRED,
    ];

    public const CATEGORIES = [
        'Elektronik',
        'Dokumen & KTM',
        'Dompet & Tas',
        'Dompet & kartu',
        'Earphone & aksesori',
        'Kunci',
        'Botol & tumbler',
        'Tas',
        'Buku & alat tulis',
        'Payung',
        'Aksesoris',
        'Lainnya',
    ];

    public const LOCATIONS = [
        'Gedung FIK',
        'Lab Komputer FIK',
        'Lab Komputer',
        'Perpustakaan',
        'Kantin',
        'Kantin FIK',
        'Masjid',
        'Masjid kampus',
        'Musala',
        'Parkiran',
        'Ruang Kelas',
        'Lapangan',
        'Taman depan',
        'Lainnya',
    ];

    protected $table = 'items';

    protected $primaryKey = 'id';

    public $timestamps = true;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'category',
        'location',
        'location_detail',
        'description',
        'image',
        'photos',
        'status',
        'event_at',
        'expires_at',
        'verification_question',
        'verification_answer',
        'contact_type',
        'contact_value',
        'pj_confirmed',
        'estimated_value',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'verification_answer',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'pj_confirmed' => 'boolean',
            'estimated_value' => 'integer',
            'event_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    public function foundResponses(): HasMany
    {
        return $this->hasMany(FoundResponse::class);
    }

    /**
     * Compatibility accessors for frontend templates using name/occurred_at/image_path.
     */
    public function getNameAttribute(): ?string
    {
        return $this->title;
    }

    public function getOccurredAtAttribute(): mixed
    {
        return $this->event_at;
    }

    public function getImagePathAttribute(): ?string
    {
        return $this->image;
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    public function scopeLost(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_LOST);
    }

    public function scopeFound(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_FOUND);
    }

    public function claimants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'claims')
            ->withPivot('id', 'answer', 'proof_image', 'status', 'reviewed_at')
            ->withTimestamps();
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $keyword = trim((string) ($filters['search'] ?? $filters['q'] ?? ''));
        $type = (string) ($filters['type'] ?? '');
        if ($type === '' && in_array((string) ($filters['tab'] ?? ''), self::TYPES, true)) {
            $type = (string) $filters['tab'];
        }
        $rawCategories = $filters['category'] ?? [];
        $categories = array_values(array_filter(
            is_array($rawCategories) ? $rawCategories : [$rawCategories],
            fn ($value) => is_string($value) && trim($value) !== '' && trim($value) !== 'all'
        ));
        $location = trim((string) ($filters['location'] ?? ''));
        $status = (string) ($filters['status'] ?? '');
        $dateFrom = trim((string) ($filters['date_from'] ?? ''));
        $dateTo = trim((string) ($filters['date_to'] ?? ''));

        return $query
            ->when($keyword !== '', function (Builder $q) use ($keyword) {
                $like = '%' . addcslashes($keyword, '%_\\') . '%';
                $q->where(function (Builder $sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhere('location_detail', 'like', $like)
                        ->orWhere('category', 'like', $like);
                });
            })
            ->when(in_array($type, self::TYPES, true), fn (Builder $q) => $q->where('type', $type))
            ->when($categories !== [], fn (Builder $q) => $q->whereIn('category', $categories))
            ->when($location !== '' && $location !== 'all', function (Builder $q) use ($location) {
                if (str_starts_with($location, 'Parkiran')) {
                    $q->where('location', 'like', 'Parkiran%');
                } else {
                    $q->where('location', $location);
                }
            })
            ->when(preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom) === 1, fn (Builder $q) => $q->whereDate('event_at', '>=', $dateFrom))
            ->when(preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo) === 1, fn (Builder $q) => $q->whereDate('event_at', '<=', $dateTo))
            ->when(in_array($status, self::STATUSES, true), fn (Builder $q) => $q->where('status', $status));
    }

    public static function expireOverdue(): int
    {
        return static::query()
            ->where('status', self::STATUS_OPEN)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->update(['status' => self::STATUS_EXPIRED]);
    }

    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED
            || ($this->status === self::STATUS_OPEN && $this->expires_at !== null && $this->expires_at->isPast());
    }
}