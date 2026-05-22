<?php

declare(strict_types=1);

namespace Modules\Message\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'customer_id',
        'influencer_id',
        'last_message_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function influencer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'influencer_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function involvesUser(User $user): bool
    {
        return $this->customer_id === $user->id || $this->influencer_id === $user->id;
    }

    /** The other participant when viewing as $viewer. */
    public function counterpartFor(User $viewer): User
    {
        if ($this->customer_id === $viewer->id) {
            return $this->influencer;
        }

        return $this->customer;
    }

    public function unreadCountFor(User $viewer): int
    {
        return $this->messages()
            ->where('sender_id', '!=', $viewer->id)
            ->whereNull('read_at')
            ->count();
    }

    public function markReadFor(User $viewer): void
    {
        $this->messages()
            ->where('sender_id', '!=', $viewer->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public static function findOrCreateForCustomerAndInfluencer(User $customer, User $influencer): self
    {
        return self::query()->firstOrCreate(
            [
                'customer_id' => $customer->id,
                'influencer_id' => $influencer->id,
            ],
            [
                'last_message_at' => null,
            ],
        );
    }
}
