<?php

declare(strict_types=1);

namespace Modules\Payment\Support;

use App\Models\User;

final readonly class PayoutDetails
{
    public function __construct(
        public ?string $bankName,
        public ?string $accountNumber,
        public ?string $accountName,
        public ?string $branch,
    ) {}

    public static function fromUser(User $user): self
    {
        $user->loadMissing('bank');

        return new self(
            bankName: $user->bank_name ?? $user->bank?->name,
            accountNumber: $user->bank_account_number,
            accountName: $user->bank_account_name,
            branch: $user->bank_branch,
        );
    }

    public function hasBankAccount(): bool
    {
        return filled($this->bankName) && filled($this->accountNumber);
    }
}
