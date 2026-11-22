<?php

namespace App\Services\Shipping;

use App\Contracts\Shipping\ShippingPackagePreparer;
use App\DTO\Shipping\ShippingPackageCandidate;
use App\DTO\Shipping\ShippingPackagePreparation;

/**
 * Política de empacotamento conservadora: um pacote individual por unidade física.
 *
 * Cada unidade de cada produto gera um pacote separado, usando as medidas de
 * embalagem cadastradas (`package_*`) — nunca os dados dimensionais do produto.
 * Isso preserva o valor declarado correto e evita subdimensionar embalagens.
 *
 * Restrições:
 * - Todos os candidatos físicos precisam de embalagem individual medida.
 * - Não consolida produtos diferentes em uma única caixa.
 * - Não garante que o provedor aceite N volumes; essa verificação é
 *   responsabilidade do adaptador de cada provedor.
 * - Produtos sem envio físico (não estão nos candidatos) são ignorados
 *   antes de chegar aqui.
 */
final class MultiVolumeShippingPackagePreparer implements ShippingPackagePreparer
{
    public const MAX_PACKAGES_PER_QUOTE = 50;

    /** @param list<ShippingPackageCandidate> $candidates */
    public function prepare(array $candidates): ShippingPackagePreparation
    {
        if ($candidates === []) {
            return ShippingPackagePreparation::unavailable('no_physical_candidates');
        }

        $packages = [];
        $totalDeclaredValueCents = 0;

        foreach ($candidates as $candidate) {
            if ($candidate->quantity < 1) {
                return ShippingPackagePreparation::unavailable('invalid_quantity');
            }

            for ($i = 0; $i < $candidate->quantity; $i++) {
                $packages[] = $candidate->unitPackage;
            }

            // Valor declarado = preço unitário × quantidade, somado ao total.
            $totalDeclaredValueCents += $candidate->unitDeclaredValueCents * $candidate->quantity;
        }

        if (count($packages) > self::MAX_PACKAGES_PER_QUOTE) {
            return ShippingPackagePreparation::unavailable('too_many_packages');
        }

        return ShippingPackagePreparation::available($packages, $totalDeclaredValueCents);
    }
}
