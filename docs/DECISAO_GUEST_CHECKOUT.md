# Decisão Comercial — Guest Checkout (Compra sem Cadastro)

**Data da decisão:** 2026-11-22  
**Substituição:** Requisito de autenticação obrigatória no checkout, originalmente definido no ROADMAP.md Fase 5.  
**Responsável pela decisão:** Jose Marcio Ferreira da Silva (proprietário da UAU NetShopping)

---

## 1. A Decisão

A UAU NetShopping **não exigirá criação de conta, senha ou login para que um visitante conclua uma compra**.

A autenticação será uma funcionalidade opcional, disponibilizada como benefício após a finalização do pedido.

---

## 2. Justificativa Comercial

Formulários de cadastro obrigatório no checkout são a principal causa de abandono de carrinho em e-commerces. O visitante que já selecionou um produto e informou seus dados de entrega não deve ser obrigado a criar uma senha antes de pagar.

**Princípio:** cada ação obrigatória no caminho da compra reduz a conversão. O objetivo é o menor número de ações necessárias entre "acessar a loja" e "compra confirmada".

---

## 3. Jornada Esperada

```
1. Visitante acessa a loja (sem login)
2. Navega por categorias e produtos
3. Adiciona produto ao carrinho
4. Revisa itens, quantidades e subtotal no carrinho
5. Clica em "Finalizar Compra"
6. Preenche: nome, e-mail, telefone, CEP, endereço completo
7. Sistema calcula o frete (quando configurado)
8. Visitante seleciona a modalidade de entrega
9. Visualiza o total final (subtotal + frete)
10. Realiza o pagamento (Pix como primeira opção)
11. Recebe confirmação por e-mail
12. Acompanha o pedido pelo número fornecido + e-mail
```

Nenhuma etapa exige conta, senha ou confirmação de e-mail prévia.

---

## 4. Arquitetura do Carrinho

### Decisão de persistência

O carrinho é **armazenado na sessão HTTP** (não em banco de dados).

**Justificativa:**
- Remove dependência de autenticação
- Elimina a necessidade de sincronização sessão/login
- Simplifica a arquitetura da Fase 5
- Compatível com todos os visitantes desde o primeiro acesso

### O que a sessão guarda

Apenas: `product_id → quantidade`.

Preço, nome do produto, disponibilidade de estoque e subtotal são **revalidados a cada leitura** contra o banco de dados. O visitante nunca consegue pagar um valor manipulado pelo browser.

### Implementação atual (origin/main, aguardando pull)

```
app/Services/CartService.php        — serviço de carrinho (270 linhas)
app/DTO/Cart/CartLine.php           — DTO de linha de carrinho
app/Enums/CartLineStatus.php        — status: comprable, out_of_stock, unavailable
app/Exceptions/CartException.php    — exceção de domínio
app/Livewire/Cart/AddToCartButton   — botão na página de produto
app/Livewire/Cart/CartCounter       — contador no cabeçalho
app/Livewire/Cart/CartPage          — página do carrinho (/carrinho)
resources/views/cart/index.blade.php
resources/views/livewire/cart/*.blade.php
```

Limite: 10 unidades por produto por sessão.

Método `readyForCheckout()` bloqueia o prosseguimento se qualquer item estiver indisponível ou esgotado.

---

## 5. Arquitetura do Checkout

### Etapas planejadas

```
Etapa 1: Identificação e endereço (BuyerForm — IMPLEMENTADO)
Etapa 2: Modalidade de entrega com cotação de frete (GC-02)
Etapa 3: Revisão do pedido e pagamento (GC-03 + GC-05)
Etapa 4: Confirmação e acompanhamento (GC-06)
```

### Implementação atual (origin/main, aguardando pull)

```
app/Http/Controllers/CheckoutController.php   — controller da etapa 1
app/Livewire/Checkout/BuyerForm.php           — formulário Livewire (170 linhas)
app/Services/Checkout/CheckoutSession.php     — dados do comprador na sessão
app/Enums/BrazilianState.php                  — 27 estados + DF
resources/views/checkout/index.blade.php
resources/views/livewire/checkout/buyer-form.blade.php
```

Campos coletados: nome, e-mail, celular (DDD + número), CEP, logradouro, número, complemento, bairro, cidade, UF, ponto de referência.

Dados preservados na sessão após validação. Sem criação de pedido nesta etapa.

### Rota: `/finalizar-compra` (sem autenticação)

---

## 6. Pedidos de Visitantes

O schema de pedidos (a implementar em GC-03) deverá aceitar `user_id = NULL`.

```sql
orders.user_id  BIGINT UNSIGNED NULL   — NULL para visitantes
                                        — FK para users quando o visitante cria conta depois
```

Dados de identificação do comprador (nome, e-mail, telefone, endereço) serão armazenados diretamente no pedido como snapshot, não como referência a um cadastro.

**Razão:** o visitante pode nunca criar conta. Os dados do pedido precisam ser íntegros independentemente.

---

## 7. Segurança dos Dados

| Ponto de risco | Mitigação |
|---|---|
| Consulta de pedido por número | Exige e-mail do comprador além do número — dupla verificação |
| Acesso a dados de outra sessão | Isolamento por sessão HTTP + CSRF |
| Manipulação de preço pelo browser | Preço sempre recalculado no servidor |
| Duplicação de pagamento | Idempotência via ID externo do gateway |
| Webhook de pagamento falso | Validação de assinatura do provedor |
| Dados sensíveis em log | Mascaramento de e-mail e telefone nos logs |

---

## 8. Cadastro Opcional (Pós-Venda)

Após a confirmação do pedido, o comprador receberá um e-mail com:
- Confirmação do pedido
- Link seguro e temporário (token de uso único, expiração: 72 horas)
- Convite para criar conta, **como benefício**, não como obrigação

O link de criação de conta usará o e-mail já validado na compra.

**Regra crítica:** um pedido só é associado a uma conta quando o próprio comprador aciona o link enviado ao e-mail usado na compra. A simples coincidência de e-mail entre um pedido de visitante e uma conta existente **não** associa automaticamente o pedido.

---

## 9. LGPD

Dados coletados durante a compra:
- Nome, e-mail, telefone, endereço de entrega: necessários para execução do contrato de compra.
- Nenhum dado é coletado além do estritamente necessário para processar o pedido.
- O visitante não recebe marketing sem consentimento explícito.
- O e-mail é usado somente para: confirmação do pedido, atualizações de entrega e convite opcional de cadastro.

---

## 10. Impactos nas Fases Existentes

### Fase 3 — Autenticação e Permissões

A Fase 3 permanece no plano de desenvolvimento, mas **não é pré-requisito para a loja receber vendas**.

Clientes poderão comprar sem conta. A Fase 3 entregará a área de cliente para quem optar pelo cadastro voluntário.

Ordem recomendada: implementar GC-01 → GC-06 (vender) antes de implementar a Fase 3 (área de cliente).

### Fase 5 — Carrinho e Checkout (ROADMAP original)

O ROADMAP original da Fase 5 previa:
- Modelo Cart com tabela própria no banco
- Autenticação obrigatória no checkout (`GET /checkout (autenticação obrigatória)`)
- Sincronização sessão/login

**Essas orientações estão substituídas** pela presente decisão. O carrinho de sessão implementado em GC-01 (origem: `2fe74c1`) substitui o Model Cart previsto. Não haverá tabela `carts` nem `cart_items`.

A Fase 5 do ROADMAP original é absorvida pela trilha GC.

### Fase 6 — Pedidos e Rastreamento

A estrutura de pedidos (GC-03) seguirá o escopo da Fase 6, com a alteração de `user_id` ser nullable.

---

## 11. Referências

- Decisão comunicada em: 2026-11-22
- Commits de implementação inicial: `2fe74c1` (cart), `7535d2e` (checkout buyer)
- Trilha de desenvolvimento: GC-01 a GC-06 (ver ROADMAP.md)
