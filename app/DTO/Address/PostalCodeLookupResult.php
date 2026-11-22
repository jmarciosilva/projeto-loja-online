<?php

namespace App\DTO\Address;

use App\Enums\PostalCodeLookupStatus;

final readonly class PostalCodeLookupResult
{
    public function __construct(
        public PostalCodeLookupStatus $status,
        public string $street = '',
        public string $district = '',
        public string $city = '',
        public string $state = '',
    ) {}

    public static function found(string $street, string $district, string $city, string $state): self
    {
        return new self(PostalCodeLookupStatus::Found, $street, $district, $city, $state);
    }

    public static function notFound(): self
    {
        return new self(PostalCodeLookupStatus::NotFound);
    }

    public static function invalidFormat(): self
    {
        return new self(PostalCodeLookupStatus::InvalidFormat);
    }

    public static function apiError(): self
    {
        return new self(PostalCodeLookupStatus::ApiError);
    }

    public function isFound(): bool
    {
        return $this->status === PostalCodeLookupStatus::Found;
    }
}
