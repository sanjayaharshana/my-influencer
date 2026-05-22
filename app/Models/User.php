<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\InfluencerNiches;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Modules\Tasks\Models\Task;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'password',
    'profile_photo_path',
    'cover_photo_path',
    'address',
    'city',
    'website',
    'influencer_type',
    'influencer_niche_types',
    'influencer_categories',
    'influencer_platforms',
    'influencer_social_links',
    'bank_id',
    'bank_name',
    'bank_account_number',
    'bank_account_name',
    'bank_branch',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'influencer_categories' => 'array',
            'influencer_platforms' => 'array',
            'influencer_social_links' => 'array',
            'influencer_niche_types' => 'array',
        ];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    /** Public URL for the profile photo, or null if unset. */
    public function profilePhotoPublicUrl(): ?string
    {
        $path = $this->profile_photo_path;
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        return asset('storage/'.$path);
    }

    /** Public URL for the cover photo, or null if unset. */
    public function coverPhotoPublicUrl(): ?string
    {
        $path = $this->cover_photo_path;
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        return asset('storage/'.$path);
    }

    /** Remove stored file from the public disk if present. */
    public static function deletePublicDiskFile(?string $path): void
    {
        if (! is_string($path) || trim($path) === '') {
            return;
        }

        Storage::disk('public')->delete($path);
    }

    /** Influencer accounts must pick at least one creator niche “type” from the taxonomy. */
    public function needsInfluencerTypeSelection(): bool
    {
        if (! $this->hasRole('influencer')) {
            return false;
        }

        $n = $this->influencer_niche_types;
        if (! is_array($n) || $n === []) {
            return true;
        }

        $allowed = array_flip(InfluencerNiches::allSlugs());
        $valid = 0;
        foreach ($n as $slug) {
            $k = trim((string) $slug);
            if ($k !== '' && isset($allowed[$k])) {
                $valid++;
            }
        }

        return $valid < 1;
    }

    /** @return list<string> */
    public function influencerNicheTypeLabels(): array
    {
        $n = $this->influencer_niche_types;

        return is_array($n) ? InfluencerNiches::labelsFor($n) : [];
    }

    /** Completed influencer profile visible to customers in Explore. */
    public function isDiscoverableInfluencer(): bool
    {
        return $this->hasRole('influencer') && ! $this->needsInfluencerProfileWizard();
    }

    /** Prefilled mailto URL for customer outreach from Explore. */
    public function exploreContactMailtoUrl(?string $senderName = null): string
    {
        $appName = (string) config('app.name', 'MyInfluencer');
        $subject = rawurlencode("Collaboration inquiry via {$appName}");
        $lines = ["Hi {$this->name},"];
        $sender = trim((string) $senderName);
        if ($sender !== '') {
            $lines[] = '';
            $lines[] = "I'm {$sender} and I'd like to connect about a possible collaboration.";
        } else {
            $lines[] = '';
            $lines[] = "I'd like to connect about a possible collaboration.";
        }
        $body = rawurlencode(implode("\n", $lines));

        return "mailto:{$this->email}?subject={$subject}&body={$body}";
    }

    /** Whether onboarding should show the influencer profile wizard on the dashboard. */
    public function needsInfluencerProfileWizard(): bool
    {
        if (! $this->hasRole('influencer')) {
            return false;
        }

        if (! filled(trim((string) ($this->address ?? '')))) {
            return true;
        }

        if (! filled(trim((string) ($this->city ?? '')))) {
            return true;
        }

        $categories = $this->influencer_categories;
        if (! is_array($categories)) {
            return true;
        }

        $hasCategory = false;
        foreach ($categories as $category) {
            if (filled(trim((string) $category))) {
                $hasCategory = true;
                break;
            }
        }
        if (! $hasCategory) {
            return true;
        }

        $platforms = $this->influencer_platforms;
        if (! is_array($platforms) || count(array_filter($platforms)) === 0) {
            return true;
        }

        $platforms = array_values(array_filter($platforms, static fn ($p) => $p !== 'other'));
        if ($platforms === []) {
            return true;
        }

        $links = $this->influencer_social_links;
        if (! is_array($links)) {
            return true;
        }

        foreach ($platforms as $platform) {
            $url = trim((string) ($links[$platform] ?? ''));
            if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
                return true;
            }
        }

        $hasBank = ($this->bank_id !== null && Bank::query()->whereKey($this->bank_id)->exists())
            || filled(trim((string) ($this->bank_name ?? '')));

        if (! $hasBank) {
            return true;
        }

        foreach (['bank_account_number', 'bank_account_name', 'bank_branch'] as $field) {
            if (! filled(trim((string) ($this->{$field} ?? '')))) {
                return true;
            }
        }

        return false;
    }
}
