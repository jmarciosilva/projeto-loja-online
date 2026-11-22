<?php

namespace Tests\Feature;

use App\Enums\PostalCodeLookupStatus;
use App\Services\Address\PostalCodeLookupService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PostalCodeLookupServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Cache::flush();
    }

    // -------------------------------------------------------------------------
    // CEP válido — ViaCEP
    // -------------------------------------------------------------------------

    public function test_valid_cep_returns_found_with_address_data(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response($this->viaCepPayload()),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::Found, $result->status);
        $this->assertSame('Avenida Paulista', $result->street);
        $this->assertSame('Bela Vista', $result->district);
        $this->assertSame('São Paulo', $result->city);
        $this->assertSame('SP', $result->state);
    }

    public function test_cep_with_formatting_mask_is_normalized(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response($this->viaCepPayload()),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310-100');

        $this->assertSame(PostalCodeLookupStatus::Found, $result->status);
    }

    // -------------------------------------------------------------------------
    // CEP inválido
    // -------------------------------------------------------------------------

    public function test_cep_with_fewer_than_eight_digits_returns_invalid_format(): void
    {
        Http::fake(); // should never be called

        $result = app(PostalCodeLookupService::class)->lookup('0131010');

        $this->assertSame(PostalCodeLookupStatus::InvalidFormat, $result->status);
        Http::assertNothingSent();
    }

    public function test_all_zeros_cep_returns_invalid_format_without_api_call(): void
    {
        Http::fake();

        $result = app(PostalCodeLookupService::class)->lookup('00000000');

        $this->assertSame(PostalCodeLookupStatus::InvalidFormat, $result->status);
        Http::assertNothingSent();
    }

    public function test_cep_with_repeated_non_zero_digits_is_valid_format_but_not_found(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response(['erro' => true]),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('11111111');

        // Format is valid; it simply does not exist in the postal system.
        $this->assertSame(PostalCodeLookupStatus::NotFound, $result->status);
    }

    public function test_empty_string_returns_invalid_format(): void
    {
        Http::fake();

        $result = app(PostalCodeLookupService::class)->lookup('');

        $this->assertSame(PostalCodeLookupStatus::InvalidFormat, $result->status);
        Http::assertNothingSent();
    }

    // -------------------------------------------------------------------------
    // CEP inexistente — ViaCEP retorna {"erro": true}
    // -------------------------------------------------------------------------

    public function test_cep_not_found_in_viacep_returns_not_found(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response(['erro' => true]),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('99999999');

        $this->assertSame(PostalCodeLookupStatus::NotFound, $result->status);
    }

    // -------------------------------------------------------------------------
    // Fallback para BrasilAPI
    // -------------------------------------------------------------------------

    public function test_viacep_failure_triggers_brasilapi_fallback(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response(null, 503),
            'brasilapi.com.br/*' => Http::response($this->brasilApiPayload()),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::Found, $result->status);
        $this->assertSame('Avenida Paulista', $result->street);
        $this->assertSame('Bela Vista', $result->district);
        $this->assertSame('São Paulo', $result->city);
        $this->assertSame('SP', $result->state);
    }

    public function test_brasilapi_returns_not_found_on_404(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response(null, 503),
            'brasilapi.com.br/*' => Http::response(['message' => 'CEP não encontrado'], 404),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('99999999');

        $this->assertSame(PostalCodeLookupStatus::NotFound, $result->status);
    }

    // -------------------------------------------------------------------------
    // API indisponível / timeout
    // -------------------------------------------------------------------------

    public function test_both_apis_unavailable_returns_api_error(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response(null, 503),
            'brasilapi.com.br/*' => Http::response(null, 503),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::ApiError, $result->status);
    }

    public function test_connection_exception_falls_through_to_brasilapi(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::sequence()->pushStatus(500),
            'brasilapi.com.br/*' => Http::response($this->brasilApiPayload()),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::Found, $result->status);
    }

    // -------------------------------------------------------------------------
    // Retorno incompleto
    // -------------------------------------------------------------------------

    public function test_viacep_response_with_partial_data_is_normalized(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response([
                'cep' => '01310-100',
                'logradouro' => 'Avenida Paulista',
                // bairro absent
                'localidade' => 'São Paulo',
                'uf' => 'SP',
            ]),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::Found, $result->status);
        $this->assertSame('Avenida Paulista', $result->street);
        $this->assertSame('', $result->district);
        $this->assertSame('São Paulo', $result->city);
    }

    public function test_viacep_non_json_response_falls_through_to_brasilapi(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response('not json', 200, ['Content-Type' => 'text/plain']),
            'brasilapi.com.br/*' => Http::response($this->brasilApiPayload()),
        ]);

        $result = app(PostalCodeLookupService::class)->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::Found, $result->status);
    }

    // -------------------------------------------------------------------------
    // Cache
    // -------------------------------------------------------------------------

    public function test_repeated_lookup_uses_cache_and_does_not_call_api_again(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::sequence()
                ->push($this->viaCepPayload())
                ->push(['erro' => 'should not be called']),
        ]);

        $service = app(PostalCodeLookupService::class);
        $first = $service->lookup('01310100');
        $second = $service->lookup('01310100');

        $this->assertSame(PostalCodeLookupStatus::Found, $first->status);
        $this->assertSame(PostalCodeLookupStatus::Found, $second->status);
        Http::assertSentCount(1);
    }

    // -------------------------------------------------------------------------
    // Sem chamadas HTTP reais
    // -------------------------------------------------------------------------

    public function test_no_real_http_requests_are_made(): void
    {
        Http::fake([
            'viacep.com.br/*' => Http::response($this->viaCepPayload()),
        ]);

        app(PostalCodeLookupService::class)->lookup('01310100');

        Http::assertSentCount(1);
        Http::assertSent(fn ($req) => str_contains($req->url(), 'viacep.com.br'));
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    private function viaCepPayload(): array
    {
        return [
            'cep' => '01310-100',
            'logradouro' => 'Avenida Paulista',
            'bairro' => 'Bela Vista',
            'localidade' => 'São Paulo',
            'uf' => 'SP',
            'ibge' => '3550308',
        ];
    }

    private function brasilApiPayload(): array
    {
        return [
            'cep' => '01310100',
            'street' => 'Avenida Paulista',
            'neighborhood' => 'Bela Vista',
            'city' => 'São Paulo',
            'state' => 'SP',
        ];
    }
}
