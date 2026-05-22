<?php

declare(strict_types=1);

namespace Modules\Message\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;
use Modules\Payment\Models\Payment;

class Quotation extends Model
{
    public const TYPE_PACKAGE = 'package';

    public const TYPE_CUSTOM = 'custom';

    public const PAYMENT_PENDING = 'pending';

    public const PAYMENT_PAID = 'paid';

    protected $fillable = [
        'uuid',
        'reference',
        'conversation_id',
        'influencer_id',
        'customer_id',
        'message_id',
        'type',
        'campaign_name',
        'description',
        'revision_count',
        'reel_count',
        'videos_count',
        'max_video_duration',
        'delivery_date',
        'price',
        'platforms',
        'customer_can_upload',
        'audience_tags',
        'package_name',
        'payment_status',
        'paid_at',
        'agreement_accepted_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'platforms' => 'array',
            'audience_tags' => 'array',
            'customer_can_upload' => 'boolean',
            'agreement_accepted_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function isPaid(): bool
    {
        if ($this->paid_at !== null) {
            return true;
        }

        return ($this->payment_status ?? self::PAYMENT_PENDING) === self::PAYMENT_PAID;
    }

    public function isPendingPayment(): bool
    {
        return ! $this->isPaid();
    }

    protected static function booted(): void
    {
        static::creating(function (Quotation $quotation): void {
            if (! filled($quotation->uuid)) {
                $quotation->uuid = (string) Str::uuid();
            }
            if (! filled($quotation->reference)) {
                $quotation->reference = 'Q-'.strtoupper(Str::random(8));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function influencer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'influencer_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function involvesUser(User $user): bool
    {
        return $this->customer_id === $user->id || $this->influencer_id === $user->id;
    }

    public function invoiceUrl(): string
    {
        return route('portal.quotations.show', $this->uuid);
    }

    public function isPackage(): bool
    {
        return $this->type === self::TYPE_PACKAGE;
    }

    public function isCustom(): bool
    {
        return $this->type === self::TYPE_CUSTOM;
    }

    /**
     * @return list<string>
     */
    public function platformLabels(): array
    {
        $platforms = config('message.quotation_platforms', []);
        $keys = is_array($this->platforms) ? $this->platforms : [];
        $labels = [];

        foreach ($keys as $key) {
            $key = (string) $key;
            $labels[] = is_array($platforms[$key] ?? null)
                ? (string) ($platforms[$key]['label'] ?? ucfirst($key))
                : ucfirst($key);
        }

        return $labels;
    }

    public function chatMessageBody(): string
    {
        $title = $this->isPackage()
            ? '📦 Package quotation '.$this->reference
            : '📋 Custom quotation '.$this->reference;

        $url = $this->invoiceUrl();

        return implode("\n", [
            $title,
            '',
            'View your invoice:',
            $url,
        ]);
    }
}
