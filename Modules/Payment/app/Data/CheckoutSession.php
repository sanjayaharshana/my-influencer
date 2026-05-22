<?php

declare(strict_types=1);

namespace Modules\Payment\Data;

final readonly class CheckoutSession
{
    /**
     * @param  array<string, string|bool|float>  $fields
     */
    public function __construct(
        public string $actionUrl,
        public array $fields,
        public bool $useJavascriptSdk = false,
        public ?string $sdkScriptUrl = null,
    ) {}
}
