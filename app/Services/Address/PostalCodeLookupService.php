<?php

namespace App\Services\Address;

use App\DTO\Address\PostalCodeLookupResult;
use App\Enums\PostalCodeLookupStatus;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

final class PostalCodeLookupService
{
    private const TIMEOUT_SECONDS = 8;

    // CEP data changes infrequently — 7 days is safe and reduces API hits.
    private const CACHE_SECONDS = 604800;

    private const VIACEP_URL = 'https://viacep.com.br/ws/%s/json/';

    private const BRASILAPI_URL = 'https://brasilapi.com.br/api/cep/v1/%s';

    public function lookup(string $rawPostalCode): PostalCodeLookupResult
    {
        $cep = $this->normalize($rawPostalCode);

        if (! $this->isValidFormat($cep)) {
            return PostalCodeLookupResult::invalidFormat();
        }

        return Cache::remember(
            "postal_code_lookup:{$cep}",
            self::CACHE_SECONDS,
            fn () => $this->fetchWithFallback($cep),
        );
    }

    private function normalize(string $postalCode): string
    {
        return preg_replace('/\D/', '', $postalCode) ?? '';
    }

    private function isValidFormat(string $cep): bool
    {
        // 8 digits; 00000000 is a placeholder that means "no CEP" in Brazil.
        return strlen($cep) === 8 && ctype_digit($cep) && $cep !== '00000000';
    }

    private function fetchWithFallback(string $cep): PostalCodeLookupResult
    {
        $viaCep = $this->fetchViaCep($cep);

        if ($viaCep !== null) {
            return $viaCep;
        }

        // ViaCEP failed or timed out — try BrasilAPI as fallback.
        return $this->fetchBrasilApi($cep) ?? PostalCodeLookupResult::apiError();
    }

    private function fetchViaCep(string $cep): ?PostalCodeLookupResult
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->get(sprintf(self::VIACEP_URL, $cep));

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();

            if (! is_array($data)) {
                return null;
            }

            // ViaCEP signals "CEP not found" with {"erro": true} at HTTP 200.
            if (isset($data['erro'])) {
                return PostalCodeLookupResult::notFound();
            }

            return $this->buildFromViaCep($data);
        } catch (Throwable $e) {
            Log::warning('PostalCodeLookupService: ViaCEP request failed', [
                'cep' => $cep,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function buildFromViaCep(array $data): PostalCodeLookupResult
    {
        return PostalCodeLookupResult::found(
            street: $this->safe($data['logradouro'] ?? ''),
            district: $this->safe($data['bairro'] ?? ''),
            city: $this->safe($data['localidade'] ?? ''),
            state: $this->safe($data['uf'] ?? ''),
        );
    }

    private function fetchBrasilApi(string $cep): ?PostalCodeLookupResult
    {
        try {
            $response = Http::timeout(self::TIMEOUT_SECONDS)
                ->get(sprintf(self::BRASILAPI_URL, $cep));

            if ($response->status() === 404) {
                return PostalCodeLookupResult::notFound();
            }

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();

            if (! is_array($data)) {
                return null;
            }

            return PostalCodeLookupResult::found(
                street: $this->safe($data['street'] ?? ''),
                district: $this->safe($data['neighborhood'] ?? ''),
                city: $this->safe($data['city'] ?? ''),
                state: $this->safe($data['state'] ?? ''),
            );
        } catch (Throwable $e) {
            Log::warning('PostalCodeLookupService: BrasilAPI request failed', [
                'cep' => $cep,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function safe(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }
}
