<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoundResponse extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_CLAIMED = 'claimed';

    public const STATUS_DISMISSED = 'dismissed';

    protected $table = 'found_responses';

    protected $primaryKey = 'id';

    public $timestamps = true;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'item_id',
        'user_id',
        'found_location',
        'found_at',
        'description',
        'photos',
        'contact_type',
        'contact_value',
        'pj_confirmed',
        'status',
        'matched_item_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'photos' => 'array',
            'found_at' => 'date',
            'pj_confirmed' => 'boolean',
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

    public function matchedItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'matched_item_id');
    }
}
