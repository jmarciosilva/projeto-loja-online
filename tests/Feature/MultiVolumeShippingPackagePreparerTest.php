<?php

namespace Tests\Feature;

use App\DTO\Shipping\ShippingPackage;
use App\DTO\Shipping\ShippingPackageCandidate;
use App\Services\Shipping\MultiVolumeShippingPackagePreparer;
use App\Services\Shipping\SingleUnitShippingPackagePreparer;
use Tests\TestCase;

class MultiVolumeShippingPackagePreparerTest extends TestCase
{
    private MultiVolumeShippingPackagePreparer $preparer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->preparer = new MultiVolumeShippingPackagePreparer;
    }

    // -------------------------------------------------------------------------
    // Casos base
    // -------------------------------------------------------------------------

    public function test_single_product_single_unit_produces_one_package(): void
    {
        $result = $this->preparer->prepare([$this->candidate(1, 1, 3500)]);

        $this->assertTrue($result->available);
        $this->assertCount(1, $result->packages);
        $this->assertSame(3500, $result->declaredValueCents);
    }

    public function test_single_product_multiple_units_produces_one_package_per_unit(): void
    {
        $result = $this->preparer->prepare([$this->candidate(1, 3, 2000)]);

        $this->assertTrue($result->available);
        $this->assertCount(3, $result->packages);
        // Valor declarado = preço unitário × quantidade
        $this->assertSame(6000, $result->declaredValueCents);
    }

    public function test_multiple_products_single_unit_each_produces_one_package_per_product(): void
    {
        $result = $this->preparer->prepare([
            $this->candidate(1, 1, 4990),
            $this->candidate(2, 1, 3200),
        ]);

        $this->assertTrue($result->available);
        $this->assertCount(2, $result->packages);
        $this->assertSame(8190, $result->declaredValueCents);
    }

    public function test_multiple_products_multiple_units_produces_correct_package_count(): void
    {
        // Produto A: 2 unidades, Produto B: 3 unidades → 5 pacotes
        $result = $this->preparer->prepare([
            $this->candidate(1, 2, 1000),
            $this->candidate(2, 3, 500),
        ]);

        $this->assertTrue($result->available);
        $this->assertCount(5, $result->packages);
        $this->assertSame(3500, $result->declaredValueCents);
    }

    // -------------------------------------------------------------------------
    // Preservação das medidas de embalagem
    // -------------------------------------------------------------------------

    public function test_each_package_uses_the_candidate_unit_package_dimensions(): void
    {
        $package = new ShippingPackage(400, 35, 170, 240);
        $candidate = new ShippingPackageCandidate(1, 2, 2000, $package);

        $result = $this->preparer->prepare([$candidate]);

        $this->assertCount(2, $result->packages);
        foreach ($result->packages as $p) {
            $this->assertSame(400, $p->weightGrams);
            $this->assertSame(35, $p->heightMillimeters);
            $this->assertSame(170, $p->widthMillimeters);
            $this->assertSame(240, $p->lengthMillimeters);
        }
    }

    public function test_different_products_keep_their_own_package_dimensions(): void
    {
        $packageA = new ShippingPackage(300, 30, 150, 220);
        $packageB = new ShippingPackage(500, 40, 200, 300);

        $result = $this->preparer->prepare([
            new ShippingPackageCandidate(1, 1, 1000, $packageA),
            new ShippingPackageCandidate(2, 1, 1500, $packageB),
        ]);

        $this->assertCount(2, $result->packages);
        $this->assertSame(300, $result->packages[0]->weightGrams);
        $this->assertSame(500, $result->packages[1]->weightGrams);
    }

    // -------------------------------------------------------------------------
    // Soma correta dos valores declarados
    // -------------------------------------------------------------------------

    public function test_declared_value_is_unit_price_times_quantity_summed_across_products(): void
    {
        $result = $this->preparer->prepare([
            $this->candidate(1, 2, 1000),  // 2 × R$10,00 = R$20,00
            $this->candidate(2, 3, 2000),  // 3 × R$20,00 = R$60,00
            $this->candidate(3, 1, 500),   // 1 × R$5,00  = R$5,00
        ]);

        $this->assertTrue($result->available);
        $this->assertSame(8500, $result->declaredValueCents); // R$85,00
    }

    public function test_declared_value_zero_per_unit_produces_zero_total(): void
    {
        // Produto sem valor declarado (preço = 0) deve ser aceito sem erro.
        $result = $this->preparer->prepare([$this->candidate(1, 1, 0)]);

        $this->assertTrue($result->available);
        $this->assertSame(0, $result->declaredValueCents);
    }

    // -------------------------------------------------------------------------
    // Cenários sem envio físico
    // -------------------------------------------------------------------------

    public function test_empty_candidates_list_returns_unavailable(): void
    {
        $result = $this->preparer->prepare([]);

        $this->assertFalse($result->available);
        $this->assertSame('no_physical_candidates', $result->reasonCode);
    }

    // -------------------------------------------------------------------------
    // Limite de pacotes
    // -------------------------------------------------------------------------

    public function test_too_many_packages_returns_unavailable(): void
    {
        // 51 unidades de um produto → supera o limite de 50 pacotes
        $result = $this->preparer->prepare([
            $this->candidate(1, 51, 100),
        ]);

        $this->assertFalse($result->available);
        $this->assertSame('too_many_packages', $result->reasonCode);
    }

    public function test_exactly_max_packages_is_accepted(): void
    {
        $result = $this->preparer->prepare([
            $this->candidate(1, MultiVolumeShippingPackagePreparer::MAX_PACKAGES_PER_QUOTE, 100),
        ]);

        $this->assertTrue($result->available);
        $this->assertCount(MultiVolumeShippingPackagePreparer::MAX_PACKAGES_PER_QUOTE, $result->packages);
    }

    public function test_multiple_products_summing_to_above_limit_returns_unavailable(): void
    {
        // 30 + 25 = 55 pacotes → supera o limite
        $result = $this->preparer->prepare([
            $this->candidate(1, 30, 100),
            $this->candidate(2, 25, 100),
        ]);

        $this->assertFalse($result->available);
        $this->assertSame('too_many_packages', $result->reasonCode);
    }

    // -------------------------------------------------------------------------
    // Compatibilidade de contratos e DTOs
    // -------------------------------------------------------------------------

    public function test_returned_packages_are_all_shipping_package_instances(): void
    {
        $result = $this->preparer->prepare([
            $this->candidate(1, 2, 1000),
            $this->candidate(2, 1, 500),
        ]);

        $this->assertTrue($result->available);
        foreach ($result->packages as $package) {
            $this->assertInstanceOf(ShippingPackage::class, $package);
        }
    }

    public function test_preparer_implements_shipping_package_preparer_contract(): void
    {
        $this->assertInstanceOf(
            \App\Contracts\Shipping\ShippingPackagePreparer::class,
            $this->preparer,
        );
    }

    // -------------------------------------------------------------------------
    // Preservação da política anterior (SingleUnitShippingPackagePreparer)
    // -------------------------------------------------------------------------

    public function test_single_unit_preparer_still_rejects_multiple_physical_products(): void
    {
        $single = new SingleUnitShippingPackagePreparer;

        $result = $single->prepare([
            $this->candidate(1, 1, 1000),
            $this->candidate(2, 1, 1000),
        ]);

        $this->assertFalse($result->available);
        $this->assertSame('multiple_physical_products_not_supported', $result->reasonCode);
    }

    public function test_single_unit_preparer_still_rejects_multiple_units(): void
    {
        $single = new SingleUnitShippingPackagePreparer;

        $result = $single->prepare([$this->candidate(1, 2, 1000)]);

        $this->assertFalse($result->available);
        $this->assertSame('multiple_units_not_supported', $result->reasonCode);
    }

    public function test_single_unit_preparer_still_accepts_one_product_one_unit(): void
    {
        $single = new SingleUnitShippingPackagePreparer;

        $result = $single->prepare([$this->candidate(1, 1, 1000)]);

        $this->assertTrue($result->available);
        $this->assertCount(1, $result->packages);
    }

    // -------------------------------------------------------------------------
    // Helper
    // -------------------------------------------------------------------------

    private function candidate(int $productId, int $quantity, int $unitValueCents): ShippingPackageCandidate
    {
        return new ShippingPackageCandidate(
            $productId,
            $quantity,
            $unitValueCents,
            new ShippingPackage(350, 30, 160, 230),
        );
    }
}
