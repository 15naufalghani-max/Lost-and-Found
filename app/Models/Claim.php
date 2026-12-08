<?php

namespace App\Models;

use Database\Factories\ClaimFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Claim extends Model
{
    /** @use HasFactory<ClaimFactory> */
    use HasFactory;

    public const MAX_ATTEMPTS = 3;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_PICKED_UP = 'picked_up';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
        self::STATUS_PICKED_UP,
    ];

    protected $table = 'claims';

    protected $primaryKey = 'id';

    public $timestamps = true;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'user_id',
        'claim_code',
        'answer',
        'notes',
        'contact_type',
        'contact_value',
        'proof_image',
        'proof_images',
        'status',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'picked_up_at',
        'picked_up_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'proof_images' => 'array',
            'reviewed_at' => 'datetime',
            'picked_up_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function pickupOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'picked_up_by');
    }

    /**
     * Mengembalikan daftar seluruh path foto bukti (kompatibel dengan kolom lama proof_image).
     *
     * @return list<string>
     */
    public function getAllProofImagesAttribute(): array
    {
        $images = is_array($this->proof_images)
            ? array_values(array_filter($this->proof_images))
            : [];

        if ($images === [] && ! empty($this->proof_image)) {
            $images[] = $this->proof_image;
        }

        return $images;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApprovedAwaitingPickup(): bool
    {
        return $this->status === self::STATUS_APPROVED && $this->picked_up_at === null;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isPickedUp(): bool
    {
        return $this->status === self::STATUS_PICKED_UP || $this->picked_up_at !== null;
    }

    public static function generateClaimCode(int $id): string
    {
        return 'KLM-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
    }

    public static function matchesSecretAnswer(?string $submitted, ?string $expected): bool
    {
        $normalizedExpected = self::normalizeText((string) $expected);
        $normalizedSubmitted = self::normalizeText((string) $submitted);

        if ($normalizedExpected === '' || $normalizedSubmitted === '') {
            return false;
        }

        return $normalizedSubmitted === $normalizedExpected
            || str_contains($normalizedSubmitted, $normalizedExpected);
    }

    private static function normalizeText(string $value): string
    {
        return preg_replace('/\s+/u', ' ', mb_strtolower(trim($value))) ?? '';
    }
}