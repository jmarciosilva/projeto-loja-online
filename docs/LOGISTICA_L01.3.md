# Logística L01.3 — Empacotamento Multi-Volume

## Contexto

A fase L01.2 introduziu o `SingleUnitShippingPackagePreparer`: uma política conservadora que aceitava
apenas 1 produto físico com 1 unidade. Essa limitação foi documentada explicitamente como provisória.

A fase L01.3 substitui o binding no container pelo `MultiVolumeShippingPackagePreparer`, que suporta
carrinhos reais com múltiplos produtos e quantidades variadas, mantendo a classe anterior para
referência e testes.

---

## Política Adotada para Múltiplos Volumes

**Um pacote individual por unidade física.**

Cada unidade de cada produto gera um volume separado na cotação, usando as medidas de embalagem
cadastradas (`package_weight_kg`, `package_height_cm`, `package_width_cm`, `package_length_cm`).

### Exemplos

| Carrinho | Pacotes gerados |
|---|---|
| Produto A × 1 | 1 pacote com medidas de A |
| Produto A × 3 | 3 pacotes idênticos com medidas de A |
| Produto A × 1, Produto B × 1 | 2 pacotes (medidas A e medidas B) |
| Produto A × 2, Produto B × 3 | 5 pacotes (2 com medidas A, 3 com medidas B) |

### Por que essa política

- Preserva o valor declarado correto: `preço_unitário × quantidade` por produto.
- Evita subdimensionar embalagens ao não consolidar produtos diferentes em uma caixa.
- É segura para qualquer provedor: N volumes é o subconjunto comum entre todos os provedores
  suportados (Frenet, Melhor Envio).
- Não exige conhecimento prévio das capacidades do adaptador durante a preparação dos pacotes.

---

## Requisitos de Embalagem

Para que um produto seja incluído na cotação, **ambos** os grupos de medidas devem estar preenchidos
no painel Admin → Produtos → Estoque/Envio:

**Medidas do produto** (peso e dimensões físicas do item):
- `weight_kg` > 0
- `height_cm` > 0
- `width_cm` > 0
- `length_cm` > 0

**Medidas da embalagem** (peso e dimensões da embalagem individual de uma unidade):
- `package_weight_kg` > 0
- `package_height_cm` > 0
- `package_width_cm` > 0
- `package_length_cm` > 0

A embalagem é deliberadamente distinta do produto: o pacote pode ser maior (produto + material de
proteção). O preparer usa exclusivamente as medidas de embalagem para gerar os volumes de cotação.

---

## Limitações

### Limite de volumes por cotação

`MAX_PACKAGES_PER_QUOTE = 50`. Carrinhos que gerariam mais de 50 volumes retornam
`ShippingPackagePreparation::unavailable('too_many_packages')`. Esse limite é conservador e evita
rejeições silenciosas dos provedores.

### Sem consolidação de volumes

Dois produtos diferentes **nunca** são agrupados em uma única embalagem. Essa decisão é intencional:
consolidar exigiria regras de geometria (encaixe) e políticas de fragilidade que a aplicação não
implementa.

### Produtos digitais não aparecem nos candidatos

O `ShippingQuotePreparationService` filtra candidatos com `requires_shipping = false` antes de chamar
o preparer. O preparer não recebe nem descarta digitais — eles simplesmente não chegam a ele.

### Produtos sem perfil ou com medidas incompletas

São filtrados pelo `ShippingQuotePreparationService` antes do preparer. O resultado retorna
`ShippingQuotePreparationStatus::Unavailable` com um código de razão específico
(`shipping_profile_pending`, `product_measurements_incomplete` ou `package_measurements_incomplete`).

---

## Dependências dos Futuros Adaptadores

O `MultiVolumeShippingPackagePreparer` gera uma `list<ShippingPackage>` que é incluída no
`ShippingQuoteRequest`. Os adaptadores futuros devem:

1. **Verificar quantos volumes o provedor aceita** e retornar erro adequado se o limite for menor que
   `count($request->packages)`. O limite de 50 do preparer é uma salvaguarda local; cada provedor
   tem o seu próprio.

2. **Mapear `ShippingPackage` para o formato da API do provedor.** Exemplo Frenet:
   - `weightGrams` → `Weight` (em gramas ou kg, conforme a API)
   - `heightMillimeters` → `Height` (em cm na API — converter: `mm / 10`)
   - etc.

3. **Não alterar o `declaredValueCents`** calculado pelo preparer. O valor declarado vem do preço do
   servidor, nunca do browser.

4. **Não assumir que os volumes são idênticos** apenas porque têm o mesmo produto. As medidas são
   copiadas do `unitPackage` do candidato, e futuras políticas podem ter volumes distintos por
   unidade.

---

## Critérios de Segurança

| Aspecto | Garantia |
|---|---|
| Fonte das medidas | Sempre do banco de dados — nunca da sessão ou do browser |
| Valor declarado | Calculado no servidor: `preço_unitário × quantidade`, somado por produto |
| Produtos não cadastrados | Filtrados antes do preparer — nunca chegam à cotação |
| Produtos fora de estoque | `CartService` filtra antes do checkout — `ShippingQuotePreparationService` recusa carrinhos não prontos |
| Valor fictício em caso de falha | Proibido — `ShippingPackagePreparation::unavailable()` retorna razão, não preço |

---

## Casos Não Suportados Nesta Fase

| Caso | Motivo |
|---|---|
| Frete grátis condicional | Regra de negócio — pertence ao `ShippingQuoteService` (GC-02-D) |
| Cotação sem provedor configurado | `ShippingQuotePreparationService` recusa antes do preparer |
| Produtos com embalagem reutilizável (caixa compartilhada) | Requer política de consolidação — fora de escopo |
| Volumes acima de 50 | Limitação explícita — erro `too_many_packages` |
| Cotação com múltiplos provedores simultaneamente | Fora de escopo — a aplicação usa um único provedor ativo |
| Cancelamento ou rastreamento de envio | Fases futuras (GC-04 e além) |

---

## Arquivos

| Arquivo | Papel |
|---|---|
| `app/Services/Shipping/MultiVolumeShippingPackagePreparer.php` | Política ativa de empacotamento (binding no container) |
| `app/Services/Shipping/SingleUnitShippingPackagePreparer.php` | Política anterior (preservada para referência e testes) |
| `app/Providers/AppServiceProvider.php` | Binding: `ShippingPackagePreparer → MultiVolumeShippingPackagePreparer` |
| `app/Contracts/Shipping/ShippingPackagePreparer.php` | Interface que ambos implementam |
| `app/DTO/Shipping/ShippingPackagePreparation.php` | DTO de resultado (`available/unavailable`) |
| `app/DTO/Shipping/ShippingPackageCandidate.php` | Candidato: produto + quantidade + embalagem unitária |
| `app/DTO/Shipping/ShippingPackage.php` | Volume individual em unidades SI (gramas, milímetros) |
| `tests/Feature/MultiVolumeShippingPackagePreparerTest.php` | Testes da nova política + preservação da anterior |
| `tests/Feature/ShippingQuotePreparationTest.php` | Testes de integração — atualizado para múltiplos itens |

---

## Status GC-02

GC-02-B concluída. A cotação real (GC-02-C: `FrenetAdapter`) e a seleção na interface (GC-02-F:
`ShippingStep`) ainda não estão implementadas.
