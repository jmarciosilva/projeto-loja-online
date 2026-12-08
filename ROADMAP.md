# 🗺️ Roadmap — Loja Online

## Status Geral

- **Fase Atual:** Fase 2 — CMS e Configurações Admin ⏳ (iniciada em 2026-09-04)
  - F2.1 — Fundação do CMS: ✅ concluída
  - F2.2 — Fundação do Admin: ✅ concluída
  - **F2.3 — Configurações Globais: ✅ concluída em 2026-09-06**
    - F2.3-A — Configurações gerais: ✅ concluída
    - F2.3-B — Tema e cores: ✅ concluída
    - F2.3-C — Logo e favicon: ✅ concluída em 2026-09-06
  - **F2.4 — Páginas Estáticas: ✅ concluída em 2026-09-05**
    - F2.4-A — Fundação de domínio e persistência: ✅ concluída
    - F2.4-B — Administração e CRUD: ✅ concluída
    - F2.4-C — Publicação, Markdown, preview e SEO: ✅ concluída
  - **F2.7 — Biblioteca de Mídia: ✅ concluída em 2026-09-06**
    - F2.7-A — Domínio, persistência e storage: ✅ concluída em 2026-09-06
    - F2.7-B — Upload e processamento: ✅ concluída em 2026-09-06
    - F2.7-C — Biblioteca administrativa e exclusão protegida: ✅ concluída em 2026-09-06
  - **F2.5 — Banners: ✅ concluída em 2026-09-07**
    - F2.5-A — Domínio, persistência e Service Layer: ✅ concluída em 2026-09-06
    - F2.5-B — Administração e ordenação: ✅ concluída em 2026-09-06
    - F2.5-C — Consulta pública, integração e hardening: ✅ concluída em 2026-09-07
  - **F2.6 — Menus: ✅ concluída em 2026-11-02** — contrato arquitetural fechado em 2026-09-07
    - F2.6-A — Domínio, persistência, hierarquia e Service Layer: ✅ concluída em 2026-09-07
    - F2.6-B — Administração, CRUD e ordenação: ✅ concluída em 2026-09-08
    - F2.6-C — Consulta pública, integração e hardening: ✅ concluída em 2026-11-02
  - A F2.6 foi concluída; a Fase 2 segue ⏳ em desenvolvimento, aguardando a revisão de encerramento formal.
- **Catálogo E02–E02.3:** implementação entregue em 2026-11-02 como parte
  parcial da Fase 4. Inclui categorias, produtos, precificação, promoções,
  editor rico sanitizado, galeria de até seis imagens e responsividade.
  Pedidos e pagamentos seguem pendentes.
- **E05 — Catálogo comercial e controle de estoque:** implementação local em
  andamento, aguardando revisão. As duas migrations foram aplicadas somente no
  banco local após backup; nenhum saldo foi atribuído a produtos existentes.
  O teste de saída concorrente depende de MySQL de testes isolado e permanece
  pendente nesta validação. Não há pedidos, reservas de estoque para venda ou
  pagamentos nesta etapa.
- **GC-01 — Carrinho e identificação do comprador (Guest Checkout): ✅ implementado
  e sincronizado com `origin/main`** (commits `feed8a9`, `1338f80`, `2fe74c1`,
  `7535d2e`, `497a9ce`). Inclui carrinho de visitante na sessão (`CartService`,
  componentes Livewire, `/carrinho`), checkout de identificação e endereço
  (`BuyerForm`, `CheckoutSession`, `/finalizar-compra`), consulta automática de
  CEP com ViaCEP e fallback BrasilAPI (GC-01.1) e máscaras de CEP e celular.
  Sem pedido, frete ou pagamento nesta etapa. A validação manual dos critérios
  de aceite da GC-01 ainda não foi registrada.
- **GC-02 — Frete e entrega: 🔄 em andamento.** GC-02-B concluída (preparação
  multivolume: um pacote por unidade, até 50 volumes; ver
  [LOGISTICA_L01.3.md](./docs/LOGISTICA_L01.3.md)). Pendentes: GC-02-C
  (`FrenetAdapter`, depende de credenciais sandbox) e GC-02-F (`ShippingStep`,
  seleção na interface).
- **Decisão comercial — Guest Checkout:** A UAU NetShopping **não exigirá
  cadastro ou login para comprar**. Ver
  [DECISAO_GUEST_CHECKOUT.md](./docs/DECISAO_GUEST_CHECKOUT.md). Essa decisão
  substitui o requisito de autenticação obrigatória no checkout previsto na
  Fase 5 original. A Fase 3 (área de cliente) permanece planejada como
  funcionalidade opcional pós-venda.
- **Logística L01.1:** configurações administrativas de Frenet e Melhor Envio
  concluídas; não há adaptadores nem conexão validada.
- **Logística L01.2:** perfis logísticos e preparação local de cotação
  implementados. A política inicial (uma unidade) foi substituída pela L01.3.
  Não há chamadas externas nem cotação real. Ver
  [LOGISTICA_L01.2.md](./docs/LOGISTICA_L01.2.md). A migration precisa ser
  aplicada explicitamente em cada ambiente.
- **Logística L01.3:** preparação multivolume em uso
  (`MultiVolumeShippingPackagePreparer`). Ver
  [LOGISTICA_L01.3.md](./docs/LOGISTICA_L01.3.md).
- **Fase 1:** ✅ Concluída em 2026-09-04
- **Data de Início:** 2026-09-04
- **Data Estimada de MVP Comercial (primeira venda):** ⚠️ **em risco — a replanejar.**
  A estimativa anterior (2026-12-13) assumia GC-01 a GC-05 concluídas. Em
  2026-12-08, GC-02-C a GC-02-F, GC-03, GC-04, GC-05 e GC-06 continuam pendentes.
- **Data Estimada de v1.0 Production:** a definir após MVP comercial validado
- **Progresso Geral:** percentual não recalculado; prioridade é a trilha GC.

> **Como ler este arquivo:** um item só é marcado `[x]` depois de existir no
> repositório e ter sido executado com sucesso. Itens `[ ]` são planejamento —
> inclusive quando a tecnologia já aparece na Stack Técnica do README.
> Registros datados de auditorias e decisões preservam o estado da época; para
> o estado atual, use o resumo acima e os status das fases abaixo.

---

## 📊 Fases do Projeto

### Fase 1 — Infraestrutura Docker & Setup Base ✅ CONCLUÍDA

**Status:** ✅ **Concluída** — infraestrutura Docker e bootstrap do Laravel
**Data de Conclusão:** 2026-09-04
**Duração Estimada:** Semana 1 (2026-09-04 → 2026-09-10)
**Responsável:** Arquitetura

**Resultado final:** 7 containers rodando, 4 endpoints de health em 200,
`composer test` passando.

#### 1a. Infraestrutura Docker ✅ Concluída

- [x] Docker Compose com os 7 serviços
  - [x] PHP-FPM 8.3 (imagem própria, `docker/Dockerfile`)
  - [x] Nginx 1.27 (`docker/nginx.conf`)
  - [x] MySQL 8.4 (imagem própria, `docker/Dockerfile.mysql`)
  - [x] Redis 7
  - [x] Node.js 20 LTS
  - [x] MailPit (SMTP fake)
  - [x] phpMyAdmin
- [x] Extensões PHP compiladas e carregando: bcmath, gd, mbstring, pdo_mysql,
      pcntl, sockets, zip, redis, xdebug
- [x] Health checks em app, nginx, mysql e redis (todos `healthy`)
- [x] Endpoint de liveness (`public/health.php`) respondendo HTTP 200
- [x] Conectividade app → MySQL 8.4.11 e app → Redis verificada
- [x] Tuning do `mysql.cnf` confirmado ativo (não apenas presente)
- [x] `.env.example` com todas as variáveis
- [x] `.dockerignore` e `.gitignore`
- [x] Documentação: README, ROADMAP, ARQUITETURA, INSTALACAO_RAPIDA,
      DOCKER_DEVELOPMENT, CONTRIBUTING, template de PR
- [x] Reprodutível a partir de `docker compose down -v && docker compose up -d --build`

Resultados completos em [`docker/VERIFICACAO.md`](./docker/VERIFICACAO.md).

#### 1b. Bootstrap do Laravel ✅ Concluída

- [x] Laravel 12.69.1 instalado no container
- [x] `APP_KEY` gerada
- [x] Migrations iniciais aplicadas contra o MySQL do compose
      (`users`, `cache`, `jobs` — 3 migrations, schema padrão do framework)
- [x] Vite 7.3.6 + TailwindCSS 4 compilando — configuração CSS-first via
      `@theme` em `resources/css/app.css` (sem `tailwind.config.js`)
- [x] Livewire 4.4.3 instalado (traz o AlpineJS embutido)
- [x] `npm install` funcionando no container `node`
- [x] `composer test` passando (2 testes do esqueleto)
- [x] Laravel Pint disponível para formatação (`vendor/bin/pint`)
- [x] `GET /` serve a aplicação (HTTP 200) com os assets do Vite
- [x] Cache confirmado no Redis (database 1, via `CACHE_STORE=redis`)
- [x] Extensões PHP completas: pdo_mysql, gd, bcmath, intl, exif, opcache,
      zip, redis, sockets, mbstring, pcntl
- [x] Pacotes do projeto instalados: spatie/laravel-permission 8.3.0,
      laravel/sanctum 4.3.3, intervention/image 4.3.2,
      barryvdh/laravel-dompdf 3.1.2
- [x] `routes/api.php` criado via `artisan install:api`
- [x] Layout base (`layouts/app.blade.php`) e home placeholder
- [x] Health checks: `/health` (app + MySQL + Redis), `/api/health`,
      `/up` (nativo do Laravel) e `/health.php` (estático, sem Laravel)

Pendente, mas não bloqueante:

- [ ] Publicar a porta 5173 no `compose.yaml` para usar o dev server do Vite
      (`npm run build` funciona; só o hot reload a partir do host depende disso)

Decisões tomadas contra a especificação original, por serem contraproducentes:

- **`alpinejs` não foi adicionado ao `package.json`.** O Livewire 4 já embute o
  Alpine; instalar em separado cria duas instâncias e o console acusa
  `Alpine has already been initialized`.
- **`tailwind.config.js` não foi criado.** O TailwindCSS 4 é CSS-first — a
  configuração vive no `@theme` do `resources/css/app.css`. Um config JS seria
  peso morto.
- **Não há migration separada de `password_reset_tokens`.** No Laravel 12 essa
  tabela já é criada dentro de `create_users_table`; uma segunda quebraria o
  `migrate`.
- **As migrations do spatie/laravel-permission não foram publicadas.** Isso é
  escopo da Fase 3, junto com os papéis e as policies.

#### Notas Técnicas

Cada decisão abaixo veio de uma falha real ao montar o ambiente — estão
detalhadas em [`docs/DOCKER_DEVELOPMENT.md`](./docs/DOCKER_DEVELOPMENT.md):

- `ext/sockets` exige `linux-headers`; sem ele o build quebra.
- As libs de runtime (libpng, libjpeg-turbo, freetype, libzip, oniguruma) ficam
  permanentes na imagem — descartá-las com as build deps faz `gd` e `zip`
  compilarem mas não carregarem.
- `mysql.cnf` é embutido na imagem, não bind-mountado: no Windows/WSL o bind
  mount o expõe como world-writable e o MySQL o ignora silenciosamente.
- Healthchecks usam `127.0.0.1`, não `localhost` — o wget do BusyBox resolve
  `localhost` como `::1` e o nginx só escuta IPv4.
- `public/health.php` vive no repositório porque o bind mount `./:/app`
  sombreia qualquer arquivo criado no build.
- Volumes nomeados para `vendor` e `node_modules` (performance no Windows).
  Efeito colateral: essas pastas não ficam visíveis no host.
- As imagens são Alpine — use `sh`, não `bash`, no `docker compose exec`.
- `storage/` e `bootstrap/cache` chegam pelo bind mount com dono do host
  (root), mas os workers do php-fpm rodam como `www-data`. Sem correção o
  Laravel devolve 500 com `tempnam(): file created in the system's temporary
  directory` — o PHP caindo no /tmp após falhar a escrita. Resolvido por
  `docker/entrypoint.sh`, que ajusta o dono a cada boot; fazer isso no
  Dockerfile não adianta, porque o bind mount substitui o que a imagem tiver
  nesses caminhos.
- O Laravel 11+ lê `CACHE_STORE`; a antiga `CACHE_DRIVER` é ignorada em
  silêncio. O `.env.example` já vinha com a errada e o cache não estaria indo
  para o Redis.
- O cache do Laravel usa o **database 1** do Redis (`REDIS_CACHE_DB`), então
  `redis-cli KEYS` no db 0 não mostra nada — use `redis-cli -n 1`.
- O bloco `location = /health` do nginx foi removido: ele interceptava a rota
  antes do Laravel, e qualquer rota `/health` da aplicação nasceria morta.
- Editar `docker/nginx.conf` não basta — o arquivo é bind-mount read-only e o
  nginx segue com a config carregada no boot. Exige
  `docker compose restart nginx`.
- `opcache` já vem ativo na imagem oficial e aparece como `Zend OPcache` no
  `php -m` — procurar por "opcache" dá falso negativo.
- Testado em Windows 11 + Docker Desktop. **Não** testado em WSL2 nem Linux.

#### Próximo Passo
→ **Fase 2** (CMS e Configurações Admin)

---

### Fase 2 — CMS e Configurações Admin ⏳ EM DESENVOLVIMENTO

**Status:** ⏳ **Em desenvolvimento**
**Data de Início:** 2026-09-04
**Duração Estimada:** Semana 2 (2026-09-10 → 2026-09-17)
**Responsável:** TBD

A Fase 2 está dividida em sete subfases incrementais. Cada uma é fechada,
testável e entregável por conta própria — o objetivo é evitar um bloco único de
trabalho que só possa ser validado no fim.

**Sequência pretendida**, com F2.1 e F2.2 já concluídas:

```text
F2.3-A → F2.3-B → F2.4 → F2.7 → F2.3-C → F2.5 → F2.6
```

A F2.4 e a F2.7 são executadas internamente em três etapas cada, o que **não**
altera a sequência global acima — a divisão é interna a cada subfase:

```text
F2.3-A → F2.3-B → [F2.4-A → F2.4-B → F2.4-C]
       → [F2.7-A → F2.7-B → F2.7-C] → F2.3-C → F2.5 → F2.6
```

Uma subfase posterior não começa automaticamente ao término da anterior. A F2.3
aparece dividida porque suas três partes têm dependências distintas.

> **Ponto atual da fila:** a F2.3-C está concluída e, com ela, a **F2.3 está
> encerrada** — assim como F2.4 e F2.7. A **F2.5 — Banners** foi concluída em
> 2026-09-07, com as três subfases internas encerradas: F2.5-A e F2.5-B em
> 2026-09-06, F2.5-C em 2026-09-07. A **F2.6 — Menus** teve as três subfases
> concluídas (A em 2026-09-07, B em 2026-09-08, C em 2026-11-02). A fila da
> Fase 2 está completa; falta apenas o encerramento formal da fase.

Duas decisões arquiteturais explicam essa ordem, e ambas evitam duplicar o
mesmo mecanismo:

- **A F2.7 precede a F2.3-C**, porque logo e favicon usam a biblioteca de mídia
  em vez de upload próprio. Consequência intencional, hoje realizada: a F2.3
  ficou **parcialmente executada** após A e B, e só foi encerrada depois que a
  F2.7 existiu e a F2.3-C reutilizou sua infraestrutura.
- **A F2.7 precede a F2.5**, porque os banners também consomem a biblioteca.

A numeração das subfases é preservada — apenas a ordem de execução muda. A F2.7
não é movida para dentro da F2.3 nem renumerada.

**Modelo de negócio:** e-commerce próprio de operação única (single-store),
sem marketplace, lojistas ou vendedores terceiros. Produtos, estoque, pedidos
e pagamentos pertencem à operação comercial da própria loja.

#### Vocabulário de status

| Marcador | Significado |
| --- | --- |
| ✅ Concluída | Existe no repositório e foi executada/validada com sucesso |
| ⏳ Em desenvolvimento | Trabalho em andamento |
| 📋 Planejado | Escopo definido, sem trabalho iniciado |
| 🚧 Aguardando decisão | Há uma decisão arquitetural pendente que precede a implementação |

Vale o princípio já adotado no projeto: **um item só recebe `[x]` quando existe
no repositório e foi executado/validado com sucesso.**

#### Panorama das subfases

| Subfase | Status | Entregável | Depende de |
| --- | --- | --- | --- |
| F2.1 — Fundação do CMS | ✅ Concluída | Domínio e infraestrutura de configuração | Fase 1 |
| F2.2 — Fundação do Admin | ✅ Concluída | Autenticação, rotas, layout e navegação de `/admin` | Fase 1 |
| F2.3 — Configurações Globais | ✅ Concluída | Configurações gerais, tema e identidade visual integrada à F2.7 | F2.1, F2.2 (C também da F2.7) |
| F2.4 — Páginas Estáticas | ✅ Concluída | CRUD de páginas com SEO e publicação | F2.2 |
| F2.7 — Biblioteca de Mídia | ✅ Concluída | Upload, processamento e consulta de mídia, em F2.7-A/B/C concluídas | F2.2 |
| F2.5 — Banners | ✅ Concluída | CRUD de banners com ordenação e consulta pública, sobre a mídia da F2.7 — F2.5-A, B e C concluídas | F2.2, **F2.7** |
| F2.6 — Menus | ✅ Concluída em 2026-11-02 | Menus hierárquicos públicos e administração | F2.2, F2.4 |

> A tabela segue a **ordem de execução**, não a numeração: a F2.7 precede a
> F2.5 porque os banners dependem da biblioteca de mídia.

> A F2.3, a F2.4 e a F2.7 têm subfases internas — `F2.3-A/B/C`, `F2.4-A/B/C` e
> `F2.7-A/B/C`. Elas continuam sendo **uma** subfase da Fase 2 cada. A F2.6
> dependia da **F2.4 completa**: com a F2.4 concluída, essa dependência está
> satisfeita — mas a F2.6 continua na sua posição da fila, depois da F2.5.

---

#### F2.1 — Fundação do CMS ✅ Concluída

**Objetivo:** estabelecer o domínio e a infraestrutura de configuração do CMS
antes de qualquer interface, para que as subfases seguintes consumam uma base
já testada.

**Progresso interno**

- [x] **F2.1-A — Persistência e contrato do domínio**
  - Commit: `5c9194a9e50a6cbaa13df950de0beee3a4d936d3`
- [x] **F2.1-B — Service Layer, Redis, TTL e invalidação**
  - Commit: `db113a0255791b35f2a8fb88081b6afe95c2f663`
- [x] **F2.1-C — Hardening e fechamento da fundação do CMS**
  - Commit: `d79f83c77b20947b4565eb52f99f2ae3273ebb2b`

**Escopo:** apenas domínio, persistência e cache. **Sem** interface
administrativa, componentes Livewire administrativos ou páginas de
configuração — isso é escopo da F2.3.

**Entregáveis**

- [x] Migration `site_settings`
- [x] Model `SiteSetting`
- [x] Definição do formato `key`/`value`, incluindo a estratégia para valores
      JSON (como serializar, quando desserializar, e como tipar a leitura)
- [x] Service Layer responsável pelas operações de configuração
- [x] Integração com Redis para cache
- [x] Estratégia explícita de invalidação do cache após alterações
- [ ] Helpers/getters/setters — **somente se realmente necessários**; não criar
      açúcar sintático sem uso comprovado

**Testes / critério de aceite**

- [x] Persistência: gravar uma configuração e recuperá-la do banco
- [x] Leitura: ler valores escalares e valores JSON, com o tipo correto
- [x] Atualização: sobrescrever um valor existente
- [x] Cache: leitura subsequente vem do Redis, não do banco
- [x] Invalidação: após alteração, a leitura reflete o novo valor — este é o
      teste que pega o defeito mais provável desta subfase

**Dependências:** Fase 1 (concluída).

**Bloqueadores / decisões pendentes:** nenhum.

---

#### F2.2 — Fundação do Admin ✅ Concluída

**Objetivo:** entregar incrementalmente a fundação administrativa, sem
antecipar a autorização definitiva da Fase 3.

**Concluída em 2026-09-04**, com as três subfases implementadas e validadas:

| Subfase | Entregou |
| --- | --- |
| F2.2-A | Fortify mínimo, login, logout e proteção de `/admin` com `auth` |
| F2.2-B | Layout administrativo único, sidebar, topbar, breadcrumbs e responsividade básica |
| F2.2-C | Dashboard estrutural, navegação ativa, testes de integração e regressões de autenticação e layout |

Detalhes e evidências de cada uma nas seções abaixo.

**Sequência interna:** F2.2-A → F2.2-B → F2.2-C. A F2.2 só seria concluída
quando as três subfases estivessem concluídas e validadas — condição
satisfeita.

**Decisão arquitetural registrada — Opção 1: autenticação mínima na F2.2**

Visitantes não autenticados não acessam `/admin`; qualquer usuário autenticado
acessa provisoriamente a infraestrutura administrativa. Essa barreira de
autenticação não representa a política definitiva de autorização administrativa.

Continuam exclusivamente na **Fase 3**: roles, permissions, Spatie Permission,
autorização granular, policies, middleware baseado em role ou permission, CRUD
de usuários e roles, a definição definitiva dos perfis que acessam `/admin` e
as regras de `admin`, `gerente`, `editor`, `operador` e `customer`.

##### F2.2-A — Fortify mínimo + autenticação ✅ Concluída

**Objetivo:** estabelecer a autenticação web mínima para proteger `/admin`,
usando Laravel Fortify como infraestrutura a ser expandida na Fase 3.

**Concluída e validada em 2026-09-04.**
Commit: `bf175ec9a1e3068bf3d67ee1f051c8a07ad3434a`
(`feat(fase-2): adiciona autenticacao minima com Fortify`)

Validação: 7 testes / 34 assertions na suíte da subfase; 31 testes /
87 assertions na suíte completa. `laravel/fortify v1.39.0` com
`features => []`, guard `web` e redirect pós-login para `/admin`.

**Escopo**

- [x] Instalação e configuração mínima do Laravel Fortify
- [x] Login por email/password, sessão autenticada e logout
- [x] View de login e redirect após login para `/admin`
- [x] Middleware `auth` e proteção de `/admin`
- [x] View administrativa provisória mínima e testes da autenticação

**Fora do escopo:** roles, permissions, Spatie Permission, policies,
autorização granular, `is_admin`, cadastro de clientes, recuperação/reset de
senha, email verification, 2FA, Sanctum tokens, layout administrativo,
sidebar, topbar, breadcrumbs e dashboard real.

##### F2.2-B — Layout administrativo e navegação ✅ Concluída

**Objetivo:** construir sobre a F2.2-A a infraestrutura visual reutilizável do
painel administrativo.

**Concluída e validada em 2026-09-04.**
Commit: `a178dd8d6fa865433f6fe407b223ca98d276a96d`
(`feat(fase-2): adiciona layout administrativo e navegacao`)

Validação: 7 testes / 34 assertions na suíte de autenticação; 31 testes /
87 assertions na suíte completa; Pint sem violações; `git diff --check` limpo.

**Escopo entregue**

- [x] Layout administrativo único (`resources/views/layouts/admin.blade.php`)
- [x] Sidebar (`admin/partials/sidebar.blade.php`)
- [x] Topbar (`admin/partials/topbar.blade.php`)
- [x] Breadcrumbs (`admin/partials/breadcrumbs.blade.php`)
- [x] Migração de `/admin` para o layout — a view deixou de declarar documento
      HTML próprio e passou a usar `@extends('layouts.admin')`
- [x] Responsividade básica sem JavaScript — abaixo de `lg` a sidebar vira
      faixa no topo

**Decisões registradas**

- A sidebar traz apenas o link de Dashboard. Nenhuma seção futura ganhou link:
  apontar para página inexistente é caminho quebrado, não prévia.
- Os breadcrumbs são estáticos de propósito. Uma trilha dinâmica exige mais de
  um nível de navegação, que ainda não existe; aqui apenas se fixa a posição
  visual onde ela aparecerá.
- Nenhum componente Blade, Livewire ou Alpine foi criado — os partials simples
  bastaram para o escopo.

**Fora do escopo:** dashboard funcional, indicadores, métricas, estado ativo
genérico de menu (F2.2-C), roles, permissions, policies e autorização granular
(Fase 3).

**Dependência:** F2.2-A concluída.

##### F2.2-C — Dashboard, navegação ativa e hardening ✅ Concluída

**Objetivo:** completar e endurecer a Fundação do Admin antes das subfases
administrativas seguintes.

**Concluída e validada em 2026-09-04.**
Commit: `359bdf16afe4d97ff7982e49de85c866491f85d7`
(`feat(fase-2): adiciona dashboard e hardening do admin`)

Validação: `AdminAuthenticationTest` com 8 testes / 40 assertions;
`AdminLayoutTest` com 10 testes / 31 assertions; suíte completa com 42 testes /
124 assertions; Pint sem violações; `git diff --check` limpo.

**Escopo entregue**

- [x] Dashboard estrutural inicial
- [x] Identificação do usuário autenticado
- [x] Estado ativo do Dashboard na sidebar, derivado da rota atual
- [x] `aria-current="page"` no item ativo
- [x] Ausência de links para páginas administrativas inexistentes
- [x] Regressão de proteção de `/admin` após logout
- [x] Testes estruturais de layout e navegação
- [x] Validação de que não existe autorização granular na F2.2
- [x] Validação de layout administrativo único

**O dashboard é estrutural, não analítico.** Ele descreve o que a fundação
oferece e cita as próximas áreas em texto corrido, sem link — enquanto as
páginas não existirem, transformá-las em `href` produziria caminhos quebrados.
Nenhuma consulta a banco foi introduzida: o único acesso a dados é o nome do
usuário já carregado da sessão.

**Não foram implementados:** métricas, KPIs, gráficos, consultas de negócio,
services ou repositories de dashboard, menu dinâmico, breadcrumbs dinâmicos,
Livewire ou Alpine para navegação, e autorização granular.

**Nota sobre os testes:** a primeira versão do teste de estado ativo procurava
`aria-current="page"` na página e teria passado mesmo sem o estado ativo — os
breadcrumbs também usam esse atributo. Foi reescrita para casar contra o
próprio `<a>` da sidebar e confirmada removendo o atributo do link e observando
o teste falhar.

**Dependência:** F2.2-B concluída.

**Dependências posteriores:** a conclusão da F2.2 satisfez a dependência que
originalmente bloqueava F2.3, F2.4 e F2.7. Desde então, a F2.3-A e a F2.3-B
foram executadas, a **F2.4 foi concluída** e a **F2.7 foi concluída**: as
F2.7-A, F2.7-B e F2.7-C foram concluídas em 2026-09-06.

As dependências adicionais continuam valendo: a **F2.5 depende da F2.7
completa** (os banners consomem a biblioteca de mídia), a **F2.6 depende da
F2.4** (itens de menu que apontam para páginas — dependência hoje satisfeita, o
que não a antecipa na fila) e a **F2.3-C depende da F2.3-A + F2.7 completa**
(logo e favicon usam a biblioteca de mídia).

> A dependência técnica da F2.3-C na F2.7 foi satisfeita e **a F2.3-C já foi
> concluída**, encerrando a F2.3. A F2.5 também dependia da F2.7 completa e foi
> concluída em 2026-09-07. A **F2.6** foi concluída em 2026-11-02 (A, B e C).

A ordem de execução detalhada segue:

```text
F2.3-A → F2.3-B → F2.4 → F2.7 → F2.3-C → F2.5 → F2.6
```

---

#### F2.3 — Configurações Globais ✅ Concluída

**Objetivo:** fornecer a interface administrativa de configurações globais
consumindo o `SiteSettingService`, sem reimplementar persistência ou cache e
sem criar fluxo paralelo de mídia.

A F2.1 já entregou o model `SiteSetting`, o contrato tipado, a persistência, o
`SiteSettingService`, o cache e a invalidação. **A F2.3 consome essa fundação —
não a duplica.**

**Fronteira arquitetural**

A interface desta subfase trabalha sobre um **conjunto explícito de chaves
suportadas pela aplicação**, persistidas por `SiteSettingService`. Ela não:

- reimplementa persistência ou cache;
- acessa `site_settings` diretamente para contornar o Service Layer;
- oferece um CRUD genérico da tabela;
- permite ao administrador criar chaves ou tipos arbitrários;
- cria infraestrutura própria de mídia.

> `site_settings` permanece um mecanismo genérico de armazenamento interno; a
> interface administrativa da F2.3 não é um editor genérico dessa tabela.

Persistência genérica no banco não implica interface administrativa genérica.
A aplicação trabalha com um conjunto conhecido e versionado de configurações.

**Auditoria — fora do escopo**

> Auditoria persistente de alterações administrativas não faz parte da F2.3.
> Caso seja necessária, deverá receber contrato próprio em etapa futura,
> especialmente após a consolidação de usuários, papéis e permissões na Fase 3.

Não serão criados nesta fase: tabela de auditoria, model de audit, activity
log, pacote externo, histórico before/after ou eventos de auditoria.

**Subfases**

| Subfase | Status | Depende de |
| --- | --- | --- |
| F2.3-A — Configurações gerais | ✅ Concluída | F2.1, F2.2 |
| F2.3-B — Tema e cores | ✅ Concluída | F2.3-A |
| F2.3-C — Logo e favicon | ✅ Concluída | F2.3-A **+ F2.7** |

**Dependências internas**

```text
F2.3-A → F2.3-B
F2.3-A + F2.7 → F2.3-C
```

A F2.3-B **não** é pré-requisito técnico da F2.3-C. Não há motivo comprovado
para acoplá-las: cores e arquivos de identidade são independentes entre si.

**Encerramento da F2.3**

**A F2.3 foi encerrada em 2026-09-06**, após a conclusão e a validação da
F2.3-C. Com A, B e C concluídas, nenhuma parte dela permanece aberta.

A dependência `F2.3-A + F2.7` foi satisfeita pela conclusão da biblioteca de
mídia, e é ela que explica a ordem: logo e favicon reutilizaram a
infraestrutura centralizada da F2.7 — armazenamento, processamento e proteção
contra exclusão de mídia em uso — em vez de criar um upload paralelo. Entre
A/B e C a F2.3 ficou deliberadamente **parcialmente executada**; dividir a
subfase foi preferível a duplicar upload de arquivos só para fechá-la antes.

Com F2.3, F2.4 e F2.7 concluídas, a etapa operacional seguinte passou a ser a
**F2.5 — Banners**, concluída em 2026-09-07 com as subfases A, B e C. A F2.6
foi concluída em 2026-11-02, conforme o resumo geral e a seção F2.6 abaixo.

**Dependências:** F2.1 (fundação e cache), F2.2 (layout e rotas admin) — ambas
concluídas.

---

##### F2.3-A — Configurações gerais ✅ Concluída

**Objetivo:** entregar a primeira interface administrativa funcional para
edição das configurações textuais globais da loja.

**Concluída e validada em 2026-09-04.**
Commit: `07ce5221669af5b150393c2d57525057f97e1e4e`
(`feat(fase-2): adiciona configuracoes gerais do CMS`)

Validação: 64 testes / 197 assertions na suíte completa; Pint sem violações;
`composer validate` válido; `git diff --check` limpo.

**Entregue:** página `/admin/configuracoes` com `GET` e `PUT` protegidos por
`auth`, em Controller + Blade + Form Request. As quatro chaves — `site.name`,
`site.support_email`, `site.phone` e `site.address` — são persistidas como
`string` exclusivamente via `SiteSettingService`; a leitura aplica defaults sem
persistir, opcionais vazios são normalizados para `''`, e a interface fica
restrita ao conjunto suportado, sem CRUD genérico de `site_settings`. Sidebar e
breadcrumbs integrados. Nada da F2.3-B ou F2.3-C foi antecipado.

**Extensão controlada da fundação F2.1**

A F2.3-A introduziu `SiteSettingService::setMany()` para permitir persistência
atômica de múltiplas configurações, com rollback integral e invalidação
granular de cache somente após o commit. É extensão compatível: `set()` manteve
assinatura e comportamento, e a **F2.1 permanece concluída**, sem reabertura.

**Escopo**

- [x] Nome da loja/site
- [x] Email de suporte
- [x] Telefone
- [x] Endereço
- [x] Formulário administrativo
- [x] Carregamento dos valores já persistidos
- [x] Persistência via `SiteSettingService`
- [x] Validações
- [x] Feedback de sucesso e de erro
- [x] Integração com o layout administrativo da F2.2
- [x] Integração com a sidebar — **somente quando a rota realmente existir**
- [x] Estado ativo da navegação, no padrão iniciado na F2.2-C
- [x] Testes de integração

**Chaves implementadas**

```text
site.name
site.support_email
site.phone
site.address
```

Os valores usam o tipo `string`, respeitando o contrato já fornecido pela
F2.1. Estas chaves **não** viram tabela ou configuração dinâmica de formulário
— são um conjunto conhecido, definido em código.

**Critérios de aceite**

- [x] Guest não acessa a página administrativa
- [x] Usuário autenticado acessa a página
- [x] O formulário carrega os valores já persistidos
- [x] Ausência de configuração usa comportamento/default explicitamente definido
- [x] Submissão válida persiste via `SiteSettingService`
- [x] A alteração reflete na leitura posterior
- [x] Email inválido é rejeitado
- [x] Valores inválidos não sobrescrevem configuração válida
- [x] Sucesso gera feedback ao usuário
- [x] A interface não permite editar chaves arbitrárias
- [x] A sidebar só ganha o link quando a rota existir
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Fora do escopo:** logo, favicon, editor de cores, CSS variables, preview de
tema, upload, mídia, auditoria persistente e CRUD genérico de `site_settings`.

**Dependências:** F2.1, F2.2 (ambas concluídas).

**Bloqueadores / decisões pendentes:** nenhum bloqueador arquitetural conhecido.

---

##### F2.3-B — Tema e cores ✅ Concluída

**Objetivo:** adicionar as configurações visuais básicas do tema sobre a mesma
fundação do `SiteSettingService`.

**Concluída e validada em 2026-09-04.**
Commit: `98244c3028d9e087669c8c8826ea1ba13bed29ef`
(`feat(fase-2): adiciona tema e cores configuraveis`)

Validação: 96 testes / 307 assertions na suíte completa; Pint sem violações;
`composer validate` válido; `git diff --check` limpo.

**Arquitetura entregue**

`ThemeSettingController` + `UpdateThemeSettingsRequest` + Blade, com escrita por
`SiteSettingService::setMany()` e leitura por um `ThemeService` que concentra
chaves, defaults e acesso. O `ThemeService` não tem persistência própria e não
acessa Model, DB ou Cache diretamente. A fundação da F2.1 e da F2.3-A foi
reutilizada **sem alteração** — nenhuma das duas foi redesenhada.

As cores chegam ao layout público por um **View Composer específico de
`layouts.app`**, e daí para o HTML como CSS variables de runtime.

**Rotas** — `GET` e `PUT` em `/admin/configuracoes/tema`, nomeadas
`admin.settings.theme.edit` e `admin.settings.theme.update`, protegidas por
`auth`. As rotas de configurações gerais permanecem intactas.

**Navegação** — navegação local de Configurações com **Gerais** e **Tema e
cores**. "Identidade visual" não aparecia então, porque a F2.3-C ainda não
existia — ela foi acrescentada à navegação em 2026-09-06, quando a rota passou a
existir. Breadcrumb da tela de tema: `Dashboard / Configurações / Tema e cores`.

**Escopo entregue**

- [x] Cor primária
- [x] Cor secundária
- [x] Cor de destaque
- [x] Campos administrativos para as três
- [x] Validação de formato de cor
- [x] Persistência via `SiteSettingService`
- [x] Leitura das cores configuradas
- [x] CSS variables
- [x] Aplicação das CSS variables na interface
- [x] Preview mínimo
- [x] Testes

**Chaves implementadas**

```text
theme.primary_color
theme.secondary_color
theme.accent_color
```

Todas com `type = string`, no contrato `#RRGGBB`, **normalizadas para
maiúsculas antes de persistir** — `#abcdef` e `#ABCDEF` são a mesma cor, e
gravar as duas formas faria comparações divergirem.

Defaults, centralizados no `ThemeService`:

```text
theme.primary_color   → #111827
theme.secondary_color → #4B5563
theme.accent_color    → #2563EB
```

A leitura aplica os defaults **sem materializar registros**: abrir a página não
cria configurações que o administrador nunca salvou.

**Validação**

O contrato é estreito de propósito: formas abreviadas de três dígitos, `rgb()`,
`rgba()`, `hsl()`, nomes de cor, `var()` e `url()` são rejeitados. Como os
valores são interpolados dentro de um bloco `<style>`, é esse contrato que
impede conteúdo arbitrário de chegar lá.

**CSS variables — decisão arquitetural**

As cores são configurações de **runtime** e são expostas no HTML renderizado:

```text
--color-primary
--color-secondary
--color-accent
```

Elas **não** são gravadas no bloco `@theme` do Tailwind, que o Vite compila.
Como consequência, alterar as cores **não** modifica `resources/css/app.css`,
**não** exige `npm run build` e **não** exige rebuild ou deploy do frontend — a
mudança aparece nas requisições seguintes, a partir do valor persistido e
cacheado. O `app.css` contém apenas classes semânticas que consomem
`var(--color-*)`.

**Frontend e admin**

As variáveis são aplicadas ao layout público, com consumo real mínimo — não
ficam apenas declaradas. O **painel administrativo permanece visualmente
neutro**: as cores da loja não tematizam sidebar, topbar ou botões do admin, e
aparecem lá somente no contexto da própria configuração e do preview. Decisão
deliberada.

**Preview mínimo**

Visualização simples das cores configuradas, **server-side**: reflete o que
está persistido depois de salvar e recarregar, não acompanha a digitação. Sem
JavaScript, sem Livewire e sem Alpine. Não é um theme builder nem tem autosave.

**Critérios de aceite**

- [x] As três cores podem ser configuradas
- [x] Valores válidos são persistidos
- [x] Valores inválidos são rejeitados
- [x] As CSS variables refletem os valores configurados
- [x] O preview mínimo reflete as cores
- [x] Defaults definidos para configurações ausentes
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Fora do escopo:** seleção de fontes, construtor visual completo, presets de
tema, dark mode configurável, drag-and-drop, dezenas de propriedades CSS, logo,
favicon, upload e biblioteca de mídia.

**Bloqueadores / decisões pendentes:** nenhum. A F2.3-A, sua dependência,
estava concluída.

---

##### F2.3-C — Logo e favicon ✅ Concluída

**Objetivo:** permitir a configuração da identidade visual baseada em arquivos,
usando a Biblioteca de Mídia criada pela F2.7.

**Concluída e validada em 2026-09-06.**

| Commit | Papel |
| --- | --- |
| `b63f14dacef95d4d31a0483925dbfe098190f922` | `feat(fase-2): adiciona logo e favicon com protecao de midia` |
| `ad248d1b2db265754d13c7bd4186d7fc24d1902b` | `fix(fase-2): restringe favicon da identidade visual a PNG` |

O segundo commit foi uma **correção residual contratual**, não um recurso novo:
a primeira entrega aceitava qualquer mídia da biblioteca como favicon, enquanto
este documento já estabelecia, antes da implementação, que o favicon viria da
biblioteca em PNG. A verificação remota apontou a divergência e ela foi
alinhada ao contrato prévio. O histórico fica registrado em dois commits em vez
de reescrito.

**Dependências:** **F2.3-A + F2.7** — ambas concluídas antes do início desta
subfase.

**Decisão arquitetural**

> A F2.3-C não cria upload próprio de logo ou favicon. Os arquivos usam a
> infraestrutura centralizada de mídia da F2.7.

A razão: evitar dois mecanismos de upload, dois padrões de armazenamento e
processamento duplicado de imagens; permitir reuso dos arquivos; e permitir a
proteção contra exclusão de mídia em uso, que já é contrato da F2.7.

**Escopo**

- [x] Integração com a F2.7
- [x] Seleção da logo a partir da biblioteca de mídia
- [x] Seleção do favicon a partir da biblioteca de mídia
- [x] Associação da mídia às configurações globais
- [x] Leitura das referências
- [x] Renderização da logo
- [x] Renderização do favicon
- [x] Proteção das referências
- [x] Testes

**Referência de mídia — realizada**

`SiteSetting` armazena a referência estável à mídia gerenciada pela F2.7 em duas
chaves canônicas:

```text
site.logo_media_id
site.favicon_media_id
```

Contrato de valor efetivamente implementado:

```text
com mídia selecionada   →  type = integer   value = Media.id
sem mídia               →  type = null      value = null
```

`Media.id` é a identidade persistida. **Nem caminho nem URL são gravados** como
referência: a URL é derivada da própria mídia pela infraestrutura da F2.7
(`Storage::disk($media->disk)->url($media->path)`), de modo que trocar `APP_URL`
ou o disco não invalida nenhum registro.

A leitura é defensiva: só um inteiro positivo é aceito como referência, e a
mídia ainda precisa existir. Uma referência órfã — ou um tipo inconsistente
resultante de manipulação externa do banco — degrada para ausência, e o
storefront cai no fallback em vez de responder 500.

**Persistência e atomicidade**

O `VisualIdentityService` é a camada autoritativa da identidade visual: chaves,
resolução, contrato de ausência e persistência vivem nele, e não no Controller,
na Blade ou nos models.

Logo e favicon são gravados em **uma única chamada** a
`SiteSettingService::setMany()`. A F2.3-C **não cria transação própria** —
reutiliza a atomicidade que o `SiteSettingService` já fornecia, cujo rollback
integral foi validado. Um submit é uma decisão só: nenhuma tela consegue gravar
metade da identidade visual.

**Administração**

```text
GET  /admin/configuracoes/identidade-visual   admin.settings.identity.edit
PUT  /admin/configuracoes/identidade-visual   admin.settings.identity.update
```

Protegidas somente por `auth`, no grupo administrativo já existente. A navegação
local de Configurações passou a listar **Gerais**, **Tema e cores** e
**Identidade visual** — esta última acrescentada apenas agora que a rota existe.

A seleção é feita por **dois `<select>` server-side**, cujo `value` é sempre
`Media.id`. Não há upload próprio na tela, nem Livewire, Alpine, modal, seletor
global reutilizável ou AJAX. A consulta das mídias vive no Service Layer.

**Logo**

A logo aceita **JPEG, PNG e WebP** existentes na biblioteca da F2.7 — todo o
conjunto que ela armazena.

No storefront:

```text
logo configurada e resolvida  →  <img> no cabeçalho, com link para a home
sem logo ou referência órfã   →  fallback textual com o nome da aplicação
```

A URL é sempre derivada, e a apresentação preserva a proporção da imagem. O
fallback textual não foi removido.

**Favicon**

```text
Favicon aceita somente mídia com mime_type = image/png.
```

A restrição pertence ao **consumidor**, não à biblioteca: a F2.7 continua
aceitando JPEG, PNG e WebP, e seu pipeline não foi alterado. `.ico` e `.svg`
continuam fora do escopo da F2.7, e **não há conversão automática** para PNG.

A regra é decidida pelo `mime_type` gravado pela F2.7 — nunca pela extensão do
arquivo, pelo `original_name` ou por inspeção de substring. Ela vale em três
pontos: o seletor administrativo oferece apenas PNG; o Form Request rejeita um
favicon JPEG ou WebP existente; e o `VisualIdentityService` também recusa a
chamada direta, fora do HTTP, para que a interface não seja a única barreira.

No storefront, `<link rel="icon">` é emitido apenas quando há favicon
configurado e resolvido, com o `type` derivado do MIME da mídia.

**Proteção de referências — realizada**

Logo e favicon configurados contam como mídia **em uso**. A F2.3-C integrou-se
ao contrato de proteção da F2.7 em vez de criar proteção paralela: ela registra
seus próprios verificadores no `MediaUsageRegistry`, com dois rótulos humanos e
estáveis:

```text
Logo do site
Favicon do site
```

A direção de dependência foi preservada: **a F2.7 permanece genérica e não
conhece logo nem favicon** — é a F2.3-C que se apresenta ao registro, no
bootstrap da aplicação.

Comportamento verificado:

- mídia usada como logo não pode ser excluída;
- mídia usada como favicon não pode ser excluída;
- a mesma mídia pode acumular os dois usos, e a exclusão bloqueada reporta os
  dois rótulos;
- ao trocar ou limpar uma referência, a mídia anterior volta a ser removível se
  nenhum outro consumidor a utilizar.

> Como a referência mora em `site_settings`, uma tabela genérica de
> chave/valor, **não há chave estrangeira** disponível como barreira final —
> permanece valendo o registro de verificadores, como já previsto.

**Critérios de aceite**

- [x] O administrador seleciona uma logo existente na biblioteca
- [x] O administrador seleciona um favicon existente na biblioteca
- [x] A configuração guarda a referência à mídia
- [x] A leitura resolve corretamente a referência
- [x] A logo configurada é renderizada no ponto definido
- [x] O favicon configurado é renderizado
- [x] Mídia configurada não pode ser removida ignorando a proteção de "em uso"
- [x] Nenhum fluxo paralelo de upload é criado
- [x] Favicon JPEG ou WebP é rejeitado
- [x] Referência órfã não quebra o storefront
- [x] Troca ou limpeza da referência libera a mídia anterior
- [x] A persistência conjunta de logo e favicon permanece atômica
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Validação**

```text
suíte completa       365 testes / 1110 assertions
regressões focadas   218 testes / 685 assertions
```

Validado contra o MySQL 8.4 do ambiente Docker. Pint sem violações;
`composer validate` válido; `composer audit` sem vulnerabilidades conhecidas;
`npm run build` com sucesso; `git diff --check` limpo. Nenhuma migration foi
criada — `site_settings` não mudou.

Durante o hardening foram usados **mutation checks manuais** — não há framework
de mutation testing instalado —, cobrindo de A a G. Dois merecem destaque:

- **F — quebra da gravação conjunta:** substituir `setMany()` por duas chamadas
  independentes derrubou os testes de payload e o de atomicidade, que passou a
  flagrar o estado parcial;
- **G — remoção da restrição PNG:** aceitar qualquer mídia como favicon derrubou
  cinco testes, incluindo as rejeições de JPEG e WebP e o filtro do seletor.

Todas as mutações foram integralmente revertidas.

**Fora do escopo:** upload próprio, armazenamento próprio e qualquer
processamento de imagem fora da F2.7. Também ficaram deliberadamente de fora, e
não foram implementados: `.ico`, SVG, conversão automática de formato, seletor
global reutilizável, *cropper* e upload múltiplo.

**Bloqueadores / decisões pendentes:** nenhum. As dependências F2.3-A e F2.7
estão concluídas.

---

#### F2.4 — Páginas Estáticas ✅ Concluída

**Concluída em 2026-09-05**, entregue incrementalmente em três subfases, todas
✅ concluídas:

| Subfase | Commit técnico |
| --- | --- |
| F2.4-A — Fundação de domínio e persistência | `2533158` |
| F2.4-B — Administração e CRUD | `232af8c` |
| F2.4-C — Publicação, Markdown, preview e SEO | `f650c18` |

A F2.4 passou a fornecer: entidade `Page` com identidade estável, slug único e
mutável, `SoftDeletes` e `PageStatus` (`draft`/`published`); o `PageService`
como camada autoritativa das invariantes; CRUD administrativo com Form
Requests, listagem, sidebar e breadcrumbs; publicação pública em
`/paginas/{slug}` restrita a páginas publicadas; Markdown renderizado com
segurança; preview administrativo; SEO mínimo; e testes de domínio, CRUD,
publicação, segurança e preview.

> **Contrato arquitetural definido antes da implementação.** As decisões abaixo
> foram fechadas e revisadas antes de qualquer código, e foram cumpridas na
> entrega.

**Objetivo:** permitir a criação e publicação de páginas de conteúdo estático
institucional ou editorial, com identidade estável, URL pública por slug, ciclo
simples rascunho/publicado, conteúdo Markdown renderizado com segurança, SEO
mínimo e preview administrativo.

Não é um CMS genérico: o escopo é a página estática, não um construtor de
páginas.

---

##### Divisão interna — F2.4-A → F2.4-B → F2.4-C

A F2.4 é executada em três subfases internas, incrementais e testáveis
isoladamente. A divisão é **documental e organizacional**: ela não altera o
contrato arquitetural já definido, não antecipa implementação e não promove
A/B/C a subfases independentes da Fase 2. A F2.4 continua sendo **uma** subfase
da Fase 2.

```text
F2.4-A → F2.4-B → F2.4-C
```

| Subfase | Status | Entrega principal | Depende de |
| --- | --- | --- | --- |
| F2.4-A — Fundação de domínio e persistência | ✅ Concluída | Entidade `Page`, persistência, `PageStatus`, `SoftDeletes`, **núcleo do `PageService`** e invariantes de slug | F2.2 |
| F2.4-B — Administração e CRUD | ✅ Concluída | Controller, Form Requests, Blades, rotas e integração administrativa sobre o serviço já fundado | F2.4-A |
| F2.4-C — Publicação, Markdown, preview e SEO | ✅ Concluída | Renderização segura, publicação pública, preview e SEO mínimo | F2.4-B |

**Por que dividir:** a F2.4 concentra três preocupações com riscos distintos —
invariantes de domínio, operação administrativa e exposição pública segura.
Validar as três de uma vez só no fim adiaria a descoberta de defeitos para o
ponto mais caro. Cada subfase fecha com suíte verde, Pint e `git diff --check`.

**A F2.4 só é encerrada após a F2.4-C** — e foi: com A, B e C concluídas, a
F2.4 está encerrada. Isso satisfaz a dependência da F2.6, que exigia a F2.4
**completa** e não apenas a identidade entregue pela F2.4-A.

Uma subfase posterior não começa automaticamente ao término da anterior: a
próxima na ordem de execução é a **F2.7**, não a F2.6.

---

##### Contratos arquiteturais compartilhados

As decisões desta seção valem para as três subfases internas e não são
redefinidas dentro de A, B ou C.

**Identidade — decisão fundamental**

> **`Page.id` é a identidade interna estável da página; o `slug` é seu endereço
> público e pode mudar.**

Essa separação existe principalmente para preservar a integração futura com a
F2.6. Quando os menus forem implementados, um item interno deverá relacionar-se
à **identidade** da página — conceitualmente `page_id → pages.id` — e **nunca**
usar o slug como chave estrangeira.

Assim, uma página com `id = 17` e `slug = quem-somos` pode passar a
`slug = sobre-a-empresa` sem que o menu perca o vínculo.

A F2.4 **não** implementa `MenuItem`, não define a migration da F2.6 e não
escolhe a modelagem de destinos de menu. Ela apenas fornece a identidade
estável que a F2.6 poderá consumir.

**Conteúdo — Markdown**

> `Page.content` armazena **Markdown**, não HTML arbitrário.

O editor administrativo será inicialmente `textarea` + Markdown. **Não** haverá
WYSIWYG nesta subfase, nem dependência de editor visual — TinyMCE, CKEditor,
TipTap, Quill ou equivalente.

O Markdown é **persistido** pela F2.4-B, mas a responsabilidade de
**renderização pública segura** pertence integralmente à F2.4-C. Nenhum HTML
renderizado é persistido em `pages`.

**Camadas**

`PageService` é o Service Layer da subfase, responsável por criação,
atualização, exclusão lógica, geração e resolução de slug, consulta pública de
página publicada e demais regras da entidade.

Ele é **fundado pela F2.4-A**, junto das invariantes de domínio que implementa,
e apenas **consumido e estendido** por B e C. Não existe uma segunda camada de
regras: Controller, Form Request, Observer e Model não hospedam lógica de slug
ou de ciclo de vida da página.

```text
Admin:    Controller → Form Request → PageService → Page (Eloquent)
Público:  PageController → PageService → Page publicada
                        → PageContentRenderer → Blade
```

> **Repository não é necessário para a F2.4.**

Não serão criados `PageRepository`, `PageRepositoryInterface` nem
`EloquentPageRepository`. As consultas previstas são simples e o Eloquent
atende ao contrato; um repositório aqui seria abstração prematura. A diretriz
geral do projeto mantém o Repository como opcional.

**Autorização durante a Fase 2**

Todas as rotas administrativas da F2.4 são protegidas **somente por `auth`**.
Papéis, policies e permissões permanecem na Fase 3 — mesmo que `editor` venha a
ser o papel natural para páginas, ele não é antecipado aqui, em nenhuma das
três subfases internas.

**A home permanece fora do CMS**

> A rota `/` e a home atual **não** são convertidas em `Page` pela F2.4.

A home comercial é uma preocupação distinta e poderá futuramente combinar
banners, produtos, categorias e outros componentes do e-commerce. A F2.4 trata
apenas de páginas estáticas institucionais e editoriais.

---

##### F2.4-A — Fundação de domínio e persistência ✅ Concluída

**Concluída e validada em 2026-09-05.**
Commit: `253315872d6eda3d6b45e2ce3db9d319e2adcce0`
(`feat(fase-2): adiciona fundacao de paginas estaticas`)

Validação: 47 testes focados / 93 assertions; 143 testes / 400 assertions na
suíte completa; Pint sem violações (52 arquivos); `composer validate` válido;
`git diff --check` limpo.

**Objetivo:** estabelecer a entidade `Page` e suas invariantes **antes** de
construir interface administrativa ou publicação pública. Slug, unicidade,
status e exclusão lógica são regras de domínio — se estiverem erradas aqui,
nenhuma tela ou rota pública corrige.

Por isso a F2.4-A entrega também o **núcleo do `PageService`**: as invariantes
desta subfase precisam existir na camada que a arquitetura já designou para
elas, e precisam ser testáveis sem interface. A alternativa — espalhar geração
de slug por Controller, Observer ou Model só para respeitar a divisão — criaria
exatamente a duplicação de regras que o Service Layer existe para evitar.

**Dependências:** F2.2 (satisfeita).

**Model `Page` — contrato**

```text
pages

id                BIGINT autoincremental — identidade interna estável
title             VARCHAR(255)
slug              VARCHAR(255), UNIQUE
content           LONGTEXT — Markdown
status            VARCHAR, indexado
meta_title        VARCHAR(255), nullable
meta_description  VARCHAR(320), nullable
created_at        timestamp
updated_at        timestamp
deleted_at        timestamp, nullable — SoftDeletes
```

O `id` segue a convenção já usada nas migrations do projeto (`$table->id()`).
**Não** serão introduzidos UUID, ULID ou identificador distribuído: nenhum
requisito atual justifica divergir da convenção existente.

Os campos `meta_title` e `meta_description` são **persistidos** aqui; sua
emissão no HTML público pertence à F2.4-C.

**Fora do contrato desta subfase:** `author_id`, `user_id`, `updated_by`,
`published_by`, `published_at`, `image_id`, `featured_image_id` e `menu_id`.
Autoria depende da Fase 3, imagem depende da F2.7 e vínculo com menu é da F2.6.
Nenhum campo é acrescentado ao schema acima.

**Status — enum PHP**

Dois estados, em um enum PHP `PageStatus` com armazenamento em coluna string:

```text
draft
published
```

**Não** será usado `ENUM` nativo do MySQL. Não entram `scheduled`, `archived`
nem `pending_review`, e não há agendamento de publicação nesta subfase. A
F2.4-A entrega o enum, o cast e a persistência do estado; a **regra de
exposição pública** derivada dele é da F2.4-C.

**Slug — contrato**

O slug é **único, normalizado, editável e público** — e não é a identidade da
entidade.

**Formato**, conceitualmente equivalente a:

```text
^[a-z0-9]+(?:-[a-z0-9]+)*$
```

Não são aceitos espaços, `/`, `..`, query string, fragmento `#`, HTML ou
caracteres arbitrários de URL.

**Na criação**, se o administrador não informar slug, ele é derivado do título:

```text
Política de Privacidade  →  politica-de-privacidade
```

**Colisão de slug gerado automaticamente** resolve-se por sufixo
determinístico, até encontrar disponibilidade:

```text
quem-somos
quem-somos-2
quem-somos-3
```

**Slug informado explicitamente e já ocupado é rejeitado pela validação.** Não
é alterado em silêncio para `-2`: o administrador pediu um endereço específico,
e trocá-lo sem avisar produziria uma URL que ele não escolheu.

**Na atualização**, alterar apenas o título **não** regenera o slug existente —
isso preserva URLs já divulgadas. O slug continua editável explicitamente, e
alterá-lo **não** altera `Page.id`.

**SoftDeletes**

`Page` usa `SoftDeletes`; o `DELETE` administrativo é exclusão lógica. **Não**
haverá lixeira, tela de excluídos, restore ou force delete nesta subfase.

> A unicidade do slug considera também páginas soft-deleted.

Um slug de página excluída logicamente **não** é reutilizado automaticamente:
caso contrário, uma URL antiga passaria a servir conteúdo semanticamente
diferente para quem a tivesse guardado.

**Núcleo do `PageService`**

A F2.4-A funda o `PageService` com as regras que precisam existir e ser
testadas **antes** de qualquer interface:

- criação da `Page`;
- atualização da `Page`;
- exclusão lógica;
- normalização do slug;
- geração automática do slug a partir do título;
- busca de disponibilidade do slug;
- colisão automática por sufixo determinístico (`-2`, `-3`, e seguintes);
- consideração de registros soft-deleted na disponibilidade;
- preservação do slug quando somente o título muda;
- alteração explícita do slug.

> A verificação de disponibilidade do slug considera registros soft-deleted —
> conceitualmente, uma consulta equivalente a `withTrashed()`.

Como isso é implementado internamente não é decidido aqui; o contrato é o
comportamento, não a mecânica.

Essas regras **não** ficam no Model, no Controller nem em um Observer. E a
F2.4-A entrega apenas o núcleo: nada de Controller, Blade, Form Request ou
rotas — a interface administrativa é da F2.4-B.

**Entregáveis planejados**

- [x] Model `Page`
- [x] Migration `pages` conforme o schema acima
- [x] Enum PHP `PageStatus` (`draft`, `published`), persistido em coluna string
- [x] Casts e configuração do model necessários ao contrato
- [x] `SoftDeletes` no model e `deleted_at` na migration
- [x] Geração automática de slug a partir do título
- [x] Normalização do slug conforme o formato definido
- [x] Sufixo determinístico para colisão de slug gerado automaticamente
- [x] Unicidade de slug considerando registros soft-deleted
- [x] Núcleo do `PageService` responsável pelas invariantes da entidade e do slug

**Testes / critério de aceite planejados**

- [x] Criação sem slug gera slug a partir do título
- [x] Slug gerado é normalizado
- [x] Slug é único
- [x] Colisão de slug automático recebe sufixo determinístico
- [x] Slug explícito duplicado é rejeitado
- [x] Alterar apenas o título não altera automaticamente o slug existente
- [x] Alteração explícita do slug é persistida
- [x] Alterar o slug não altera `Page.id`
- [x] Status `draft` e `published` persistem e são lidos pelo enum
- [x] Exclusão usa soft delete
- [x] Slug de página soft-deleted não é reutilizado automaticamente
- [x] Campos não suportados não são persistidos
- [x] As invariantes de slug são exercitadas pelo `PageService`, sem interface
- [x] Nenhuma regra de slug reside no Model, no Controller ou em Observer
- [x] Testes da fundação de domínio e persistência
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Resultado entregue**

Arquivos adicionados pelo commit técnico:

```text
app/Enums/PageStatus.php
app/Models/Page.php
app/Services/PageService.php
database/migrations/2026_09_05_120000_create_pages_table.php
tests/Feature/PageTest.php
tests/Feature/PageServiceTest.php
```

Schema confirmado no MySQL do ambiente Docker, com `up()`, rollback e
reaplicação executados:

```text
id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
title             VARCHAR(255) NOT NULL
slug              VARCHAR(255) NOT NULL UNIQUE
content           LONGTEXT NOT NULL
status            VARCHAR(20) NOT NULL INDEX
meta_title        VARCHAR(255) NULL
meta_description  VARCHAR(320) NULL
created_at
updated_at
deleted_at
```

Comportamento validado:

- `Page.id` permanece identidade estável; alterar o slug não o altera;
- slug ausente, `null`, vazio ou só com whitespace pede geração automática;
- slug explícito é validado pelo `PageService` — formato canônico e limite;
- slug explícito com tipo inválido é rejeitado, e não tratado como ausente;
- slug explícito duplicado é rejeitado, sem virar `-2` em silêncio;
- slug automático resolve colisão por sufixo determinístico `-2`, `-3`, …;
- o slug final nunca passa de 255 caracteres, e a geração longa reserva o
  espaço exato do sufixo antes de encurtar a base;
- páginas soft-deleted continuam reservando seus slugs;
- alterar apenas o título preserva o slug já publicado;
- o `PageService` continua autoritativo fora do HTTP, sem Form Request;
- a constraint `UNIQUE(slug)` permanece como proteção final contra corrida.

**Decisões da implementação**

- `status` ausente na criação assume `PageStatus::Draft`; `content` ausente
  assume `''`, já que a coluna é `NOT NULL`;
- título vazio ou ausente é rejeitado, assim como um título que não produza
  slug canônico — o slug é derivado dele;
- `InvalidArgumentException` é a exceção usada para entrada que viola o
  contrato, seguindo o que `SiteSetting` já fazia; não há hierarquia própria;
- `slugIsAvailable()` é público e consulta `withTrashed()`, para que a F2.4-B
  consiga dar feedback consultando a regra em vez de reimplementá-la.

> A validação de **tamanho** dos campos de entrada (`title`, `meta_title`,
> `meta_description`) é da camada administrativa da F2.4-B. O `PageService`
> garante o limite apenas do `slug`, que é o campo cuja unicidade e formato ele
> resolve sozinho.

**Fora do escopo da F2.4-A:** Controller, Blade, Form Request, rotas, CRUD
administrativo, rota pública, renderização de Markdown, preview e emissão de
SEO no HTML. O `PageService` entra aqui apenas com seu núcleo de domínio — as
necessidades administrativas e a consulta pública chegam em B e C.

**Bloqueadores / decisões pendentes:** nenhum. As subfases B e C, que a
sucederam, também estão concluídas.

---

##### F2.4-B — Administração e CRUD ✅ Concluída

**Concluída e validada em 2026-09-05.**
Commit: `232af8c8485a102552fc156fb490146790525811`
(`feat(fase-2): adiciona CRUD administrativo de paginas`)

Validação: 32 testes focados / 152 assertions; 47 testes / 93 assertions da
F2.4-A sem regressão; 175 testes / 551 assertions na suíte completa; Pint sem
violações (56 arquivos); `composer validate` válido; `git diff --check` limpo.

**Objetivo:** construir a operação administrativa das páginas sobre o domínio e
o `PageService` já estabilizados pela F2.4-A, sem ainda expor nada
publicamente.

**Dependências:** **F2.4-A.**

**Consumo do Service Layer**

```text
Controller → Form Request → PageService → Page (Eloquent)
```

> O `PageService` **não é criado nesta subfase** — ele já foi fundado pela
> F2.4-A, com criação, atualização, exclusão lógica e todas as regras de slug.
> A F2.4-B o **consome**.

O Controller não acessa o Eloquent diretamente para contornar o Service, e
**não reimplementa nem duplica as regras de slug**. O Form Request valida
entrada — formato, obrigatoriedade, tamanho e, inclusive, slug explícito já
ocupado — para devolver erro amigável ao formulário.

> Essa validação é uma **barreira antecipada de entrada e de experiência do
> usuário**. A invariante de disponibilidade e unicidade do slug continua
> garantida pelo `PageService`, inclusive para chamadas que não passem por
> HTTP — comando de console, seeder, teste ou qualquer outro consumidor.

O Form Request, portanto, **não é a fonte autoritativa da regra**, e não
reimplementa o algoritmo de geração ou de resolução de slug. Geração,
normalização, disponibilidade, colisão automática, consideração de registros
soft-deleted e preservação/alteração do slug permanecem no `PageService`,
conforme fundado pela F2.4-A.

Se a listagem administrativa exigir consultas que ainda não existam, o
`PageService` pode ganhar métodos de consulta. Isso é **extensão compatível**
do serviço fundado na F2.4-A — no mesmo espírito do `setMany()` acrescentado ao
`SiteSettingService` pela F2.3-A —, e não uma segunda camada nem
reimplementação das invariantes. As assinaturas e o comportamento entregues
pela F2.4-A permanecem intactos.

> `PageRepository` **não faz parte da F2.4** — nem desta subfase, nem de
> nenhuma outra. Ver "Camadas" nos contratos compartilhados.

**Rotas administrativas**

```text
GET    /admin/paginas                    admin.pages.index
GET    /admin/paginas/criar              admin.pages.create
POST   /admin/paginas                    admin.pages.store
GET    /admin/paginas/{page}/editar      admin.pages.edit
PUT    /admin/paginas/{page}             admin.pages.update
DELETE /admin/paginas/{page}             admin.pages.destroy
```

Todas protegidas **somente por `auth`**. A rota `admin.pages.preview` pertence
à F2.4-C e não é criada aqui.

**Formulário administrativo**

```text
title
slug
status
content
meta_title
meta_description
```

O slug pode ficar vazio na criação, para geração automática. O `content` é
editado como Markdown em `textarea` — sem WYSIWYG. **A renderização pública
segura desse Markdown é responsabilidade da F2.4-C**; a F2.4-B apenas persiste
o conteúdo.

Não entram imagem destacada, autor, mídia, template, menu, posição, categoria,
tags nem editor visual.

**Navegação administrativa**

Integração com o layout administrativo da F2.2, incluindo sidebar e
breadcrumbs, no padrão iniciado na F2.2-C. Como já vale para as demais
subfases, **o link só é adicionado à navegação quando a rota realmente
existir**.

**Entregáveis planejados**

- [x] Integração administrativa com o `PageService` fundado na F2.4-A
- [x] Extensões compatíveis de consulta do `PageService`, somente se a listagem exigir
- [x] Form Requests de criação e de atualização
- [x] Controller administrativo de páginas
- [x] Blade de listagem
- [x] Blade de criação
- [x] Blade de edição
- [x] Rotas administrativas com os nomes definidos acima
- [x] Feedback de sucesso e de erro
- [x] Integração com o layout administrativo da F2.2
- [x] Sidebar/navegação — somente quando as rotas existirem
- [x] Breadcrumbs

**Testes / critério de aceite planejados**

- [x] Guest não acessa o CRUD administrativo
- [x] Usuário autenticado acessa o CRUD administrativo
- [x] Criação de página persiste corretamente
- [x] Listagem exibe as páginas existentes
- [x] Edição carrega os valores persistidos
- [x] Atualização persiste as alterações
- [x] Exclusão administrativa é exclusão lógica
- [x] Validações rejeitam entradas inválidas
- [x] Os limites de tamanho da coluna são validados na entrada: `title` até 255,
      `slug` até 255, `meta_title` até 255 e `meta_description` até 320
- [x] Somente campos suportados podem ser persistidos
- [x] O CRUD administrativo opera através do `PageService`, sem acesso direto ao Eloquent
- [x] O `PageService` continua autoritativo sobre a disponibilidade do slug,
      inclusive fora do HTTP — validar no Form Request para dar feedback ao
      formulário não equivale a duplicar a invariante, desde que o algoritmo
      de geração e resolução não seja reimplementado ali
- [x] O comportamento entregue pela F2.4-A permanece inalterado
- [x] Integração com o layout administrativo verificada
- [x] Navegação e breadcrumbs verificados
- [x] Nenhuma autorização da Fase 3 é antecipada
- [x] Nenhuma funcionalidade da F2.6 é antecipada
- [x] Nenhuma funcionalidade da F2.7 é antecipada
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Resultado entregue**

Treze arquivos no commit técnico — oito novos:

```text
app/Http/Controllers/Admin/PageController.php
app/Http/Requests/Admin/StorePageRequest.php
app/Http/Requests/Admin/UpdatePageRequest.php
resources/views/admin/pages/index.blade.php
resources/views/admin/pages/create.blade.php
resources/views/admin/pages/edit.blade.php
resources/views/admin/pages/partials/form.blade.php
tests/Feature/AdminPagesTest.php
```

e cinco modificados:

```text
app/Services/PageService.php
routes/web.php
resources/views/admin/partials/sidebar.blade.php
resources/views/admin/partials/breadcrumbs.blade.php
tests/Feature/AdminLayoutTest.php
```

O painel passou a oferecer CRUD administrativo de páginas: listagem paginada
com estado vazio, criação, edição, exclusão lógica e feedback de sucesso, sobre
o layout administrativo da F2.2, com item próprio na sidebar e breadcrumbs. As
seis rotas planejadas existem, todas protegidas somente por `auth`, e nenhuma
rota pública ou de preview foi criada.

**`PageService` — reutilizado, não redesenhado**

O serviço fundado pela F2.4-A permaneceu a camada autoritativa das invariantes
de `Page`. A única alteração foi uma extensão compatível:

```text
paginate(int $perPage = 15): LengthAwarePaginator
```

Ela existe para a listagem administrativa não precisar consultar o Eloquent a
partir do Controller, e ordena por `updated_at` com desempate por `id` para ser
determinística. `create()`, `update()`, `delete()` e `slugIsAvailable()` não
foram tocados, e nenhuma invariante da F2.4-A mudou — os 47 testes daquela
subfase seguem passando sem alteração.

**Form Requests**

`StorePageRequest` e `UpdatePageRequest` são a barreira de entrada e de
experiência do usuário. Validam `title` até 255, `slug` até 255, `meta_title`
até 255, `meta_description` até 320, `status` restrito aos casos de
`PageStatus` e o formato canônico do slug explícito. A disponibilidade do slug
é consultada em `PageService::slugIsAvailable()` — não há `Rule::unique` nem
consulta paralela, que ignorariam as páginas excluídas logicamente e
contradiriam o domínio. O segundo request estende o primeiro e sobrescreve
apenas qual página ignorar na checagem.

**Slug — comportamento validado pela interface**

- alterar somente o título preserva o slug já publicado;
- deixar o campo de endereço em branco na edição preserva o slug atual, sem
  regenerar nem apagar;
- reenviar o próprio slug da página é aceito, sem conflito consigo mesma;
- alterar o slug explicitamente persiste o novo endereço;
- `Page.id` permanece estável em qualquer desses caminhos;
- o slug de uma página excluída logicamente continua reservado;
- um slug explícito já ocupado recebe erro amigável no formulário;
- geração, normalização e colisão continuam inteiramente no `PageService`.

**Exclusão e identidade**

O `DELETE` administrativo chama `PageService::delete()` e resulta em
`SoftDeletes`. Restore, lixeira e force delete continuam fora do escopo, e não
existem. As rotas administrativas resolvem `{page}` por `Page.id`: não há
`getRouteKeyName()` customizado, e trocar o slug não muda a URL administrativa.

**Fora do escopo da F2.4-B:** rota pública, regra de exposição
`draft`/`published`, `PageContentRenderer`, dependência direta de
`league/commonmark`, preview administrativo e emissão de SEO no HTML.

**Bloqueadores / decisões pendentes:** nenhum. A F2.4-C, que a sucedeu, também
está concluída.

---

##### F2.4-C — Publicação, Markdown, preview e SEO ✅ Concluída

**Concluída e validada em 2026-09-05.**
Commit: `f650c18ece6a52491ad2b2105a8dc4bca26acb6c`
(`feat(fase-2): publica paginas estaticas com Markdown seguro preview
administrativo e SEO`)

Validação: 48 testes focados / 107 assertions; 47 testes / 93 assertions da
F2.4-A e 42 testes / 183 assertions da F2.4-B sem regressão; 223 testes / 660
assertions na suíte completa; Pint sem violações (61 arquivos); `composer
validate` válido; `composer audit` sem vulnerabilidades conhecidas;
`npm run build` com sucesso; `git diff --check` limpo.

**Objetivo:** expor páginas publicadas com segurança e completar a experiência
editorial da F2.4.

**Dependências:** **F2.4-B.**

**Rota pública**

```text
GET /paginas/{slug}     →  pages.show
```

**Não** será usado um catch-all `/{slug}`. O projeto ainda receberá rotas
próprias de e-commerce — catálogo, produtos, carrinho, checkout, conta do
cliente — e um catch-all colocaria slugs de CMS competindo com elas.

Como a rota é namespaced, **não** será criada lista antecipada de slugs
reservados (`admin`, `login`, `checkout`, `produto`…). O namespace já resolve a
colisão; a validação protege o **formato** do slug, sem tentar adivinhar as
rotas futuras da plataforma.

**Regra de publicação**

> Somente páginas com status `published` são resolvidas pela rota pública.

Uma página `draft` resulta em **404**, não 403 — a rota pública não deve
revelar que o rascunho existe. **Estar autenticado não libera drafts pela rota
pública**: o preview acontece exclusivamente pela rota administrativa. Página
soft-deleted também não é acessível publicamente.

**Preview**

```text
GET /admin/paginas/{page}/preview   →  admin.pages.preview   (auth)
```

Exibe tanto `draft` quanto `published`, usando **o mesmo conteúdo, o mesmo
renderer e preferencialmente o mesmo layout público** da página publicada. O
objetivo é impedir que preview e resultado público divirjam.

Contrato de uso: **salvar → abrir preview**. Não haverá preview público por
token, URL compartilhável, iframe obrigatório, live preview, autosave nem
JavaScript de preview.

**Dependência direta do CommonMark**

> Embora `league/commonmark` já esteja presente transitivamente no
> `composer.lock`, a F2.4 utilizará essa biblioteca **diretamente no código da
> aplicação**. Portanto, durante a implementação técnica desta subfase,
> `league/commonmark` deverá ser declarado como **dependência direta** do
> projeto no `composer.json`, **antes** de sua API ser utilizada.

Depender implicitamente de uma dependência transitiva de outro pacote é frágil:
o pacote que hoje a traz pode removê-la ou trocar de versão numa atualização
qualquer, e o build quebraria por um motivo que não aparece no `composer.json`.

**Segurança do conteúdo**

> HTML arbitrário embutido no Markdown não deve ser renderizado como HTML
> executável.

O renderer deverá usar configuração segura equivalente a:

```text
html_input = strip
allow_unsafe_links = false
max_nesting_level = 100
```

- `html_input = strip` impede que HTML arbitrário escrito no editor chegue à
  página como marcação executável;
- `allow_unsafe_links = false` bloqueia protocolos inseguros em links;
- `max_nesting_level = 100` limita profundidade patológica de Markdown,
  reduzindo o risco de consumo excessivo de recursos ao renderizar.

Sem isso, o conteúdo administrativo viraria um vetor de script na página
pública.

**`PageContentRenderer`** — componente pequeno, de responsabilidade única:

```text
Markdown persistido  →  HTML seguro para renderização
```

Preview e página pública **compartilham** esse renderer. Ele não faz
persistência, e o HTML renderizado **não** é gravado em `pages`.

**SEO mínimo**

```text
meta_title        nullable, até 255 caracteres
meta_description  nullable, até 320 caracteres
```

Na página pública, `<title>` usa `meta_title ?? title`. Havendo
`meta_description`, é renderizada como `<meta name="description">`; não havendo,
nenhuma tag é emitida.

Ficam fora: meta keywords, OpenGraph, Twitter Cards, JSON-LD, canonical
configurável e robots configurável.

**Entregáveis planejados**

- [x] `league/commonmark` declarado como dependência direta no `composer.json`
- [x] `PageContentRenderer` com a configuração segura definida acima
- [x] Consulta pública de página publicada no `PageService`
- [x] Rota pública `GET /paginas/{slug}` → `pages.show`
- [x] Controller e Blade públicos da página
- [x] Integração com o layout público
- [x] Rota de preview `admin.pages.preview`, protegida por `auth`
- [x] Emissão de `<title>` e `<meta name="description">` conforme o contrato

**Testes / critério de aceite planejados**

- [x] `league/commonmark` é dependência direta do projeto antes de ser utilizado pelo `PageContentRenderer`
- [x] Markdown é renderizado corretamente
- [x] HTML inseguro não é renderizado como HTML executável
- [x] Links inseguros são bloqueados conforme a configuração do renderer
- [x] O renderer limita profundidade de Markdown conforme o contrato de segurança
- [x] HTML renderizado não é persistido
- [x] `published` é acessível pela rota pública
- [x] `draft` não é acessível pela rota pública (404)
- [x] Usuário autenticado não obtém draft pela rota pública apenas por estar autenticado
- [x] Página soft-deleted não é acessível publicamente
- [x] Preview administrativo exige autenticação
- [x] Preview consegue exibir draft
- [x] Preview consegue exibir published
- [x] Preview e público compartilham o mesmo renderer
- [x] `meta_title` substitui o título HTML quando preenchido
- [x] Ausência de `meta_title` usa `Page.title`
- [x] `meta_description` é renderizada quando existir
- [x] Ausência de `meta_description` não emite a tag
- [x] A home `/` permanece independente do CMS
- [x] Nenhuma funcionalidade da F2.6 é antecipada
- [x] Nenhuma funcionalidade da F2.7 é antecipada
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Resultado entregue**

Dezessete arquivos no commit técnico — oito novos:

```text
app/Http/Controllers/PageController.php
app/Services/PageContentRenderer.php
resources/views/pages/show.blade.php
resources/views/pages/partials/content.blade.php
resources/views/admin/pages/preview.blade.php
tests/Feature/PageContentRendererTest.php
tests/Feature/PagePublicTest.php
tests/Feature/PagePreviewTest.php
```

e nove modificados:

```text
composer.json
composer.lock
app/Services/PageService.php
app/Http/Controllers/Admin/PageController.php
routes/web.php
resources/views/layouts/app.blade.php
resources/views/admin/pages/edit.blade.php
resources/css/app.css
tests/Feature/AdminPagesTest.php
```

**Dependência direta de Markdown**

`league/commonmark ^2.10` passou a ser dependência **direta** do projeto. Ela
já existia transitivamente via `laravel/framework`, mas a aplicação agora usa
sua API diretamente, e depender do que outro pacote arrasta é frágil. A versão
instalada permaneceu **2.10.0** e o `composer.lock` mudou apenas o
`content-hash` — nenhuma atualização não relacionada.

**`PageContentRenderer`**

```text
App\Services\PageContentRenderer
Markdown persistido → HTML seguro
render(string $markdown): string
```

Configuração entregue:

```text
html_input = strip
allow_unsafe_links = false
max_nesting_level = 100
```

O serviço não conhece `Page`, status, slug, SEO, HTTP nem banco.

**Segurança do Markdown — comportamento comprovado**

Renderizam normalmente: headings, ênfase, listas, links HTTPS, blockquote e
código. São neutralizados: HTML cru (bloco e inline), `<script>`, `<iframe>` e
atributos como `onerror` — nenhum sobrevive como HTML executável; um link
`javascript:` perde o `href` e sobra apenas o texto. O limite de aninhamento é
efetivo: 150 níveis de citação produzem 100 `<blockquote>`.

O HTML renderizado **não é persistido** — `pages.content` continua guardando o
Markdown depois de renderizado.

**`PageService` — extensão pública**

```php
findPublishedBySlug(string $slug): ?Page
```

Devolve a página quando o slug confere, o status é `published` e o registro não
está excluído logicamente; em qualquer outro caso, `null`. `create()`,
`update()`, `delete()`, `slugIsAvailable()` e `paginate()` permaneceram
intactos.

**Publicação**

```text
GET /paginas/{slug}   →  pages.show   (sem auth)
```

Não existe catch-all `/{slug}`.

```text
published        → público
draft            → 404
soft-deleted     → 404
slug inexistente → 404
```

Estar autenticado no painel **não** muda a política pública: um rascunho segue
404 para o visitante autenticado.

**Preview administrativo**

```text
GET /admin/paginas/{page}/preview   →  admin.pages.preview   (auth)
```

Resolve por `Page.id`. Exibe rascunho e publicada, não publica, não altera
status, não persiste nada; página soft-deleted retorna 404 pelo binding padrão,
e trocar o slug não altera a URL administrativa.

**Renderização compartilhada**

Público e preview usam o mesmo `PageContentRenderer` e o mesmo parcial
`resources/views/pages/partials/content.blade.php` — é isso que faz o preview
representar o conteúdo público real.

**Segurança na camada Blade**

`$page->content` nunca é impresso sem processamento. O único HTML de conteúdo
impresso sem escape é `$content`, vindo do `PageContentRenderer`. O Blade não
sanitiza Markdown por conta própria: quem sanitiza é o renderer.

**SEO mínimo**

```text
meta_title preenchido  → <title>meta_title</title>
meta_title ausente     → fallback para Page.title
meta_description       → emitida quando existir
meta_description vazia → tag não emitida
```

Os valores editáveis são escapados. OpenGraph, Twitter Cards, JSON-LD, sitemap,
robots por página e canonical configurável continuam fora do escopo.

**Tipografia do conteúdo**

`resources/css/app.css` recebeu regras mínimas sob `.page-content` para
devolver legibilidade ao HTML gerado pelo Markdown, que o preflight do Tailwind
zera e que não tem como receber classes utilitárias. São regras deliberadamente
curtas: não constituem um segundo design system.

**Bloqueadores / decisões pendentes:** nenhum. Com a F2.4-C concluída, a **F2.4
está encerrada**.

---

##### Fora do escopo

Vale para a F2.4 inteira — A, B e C.

**Outras subfases:** menus e `MenuItem` (F2.6), biblioteca de mídia, upload e
imagem destacada (F2.7), banners (F2.5).

**Editor e frontend:** WYSIWYG e qualquer dependência de editor visual
(TinyMCE, CKEditor, TipTap, Quill), Livewire para o CRUD, JavaScript complexo,
autosave.

**Ciclo de conteúdo:** histórico e versionamento, agendamento de publicação,
workflow de aprovação, restore, lixeira, force delete, redirect manager.

**Fase 3:** papéis, permissões, policies, autor/editor por usuário e auditoria
persistente.

**SEO avançado:** OpenGraph, Twitter Cards, JSON-LD.

**Arquitetura:** `PageRepository` e suas variações.

---

##### Contrato futuro com a F2.6

> A F2.4 fornece `Page.id` como identidade estável. Quando a F2.6 for
> implementada, itens de menu internos deverão relacionar-se à página por sua
> **identidade**, e a URL deverá ser resolvida a partir da `Page` atual.

A F2.4 **não** decidiu se a F2.6 usaria enum de destino, relacionamento
polimórfico, `page_id` nullable, URL externa combinada com `page_id` ou outra
modelagem: isso pertencia à auditoria arquitetural da F2.6, fechada em
2026-09-07 — que optou por **enum `MenuItemType` (`page`/`url`) com `page_id`
nullable, sem polimorfismo**. O único contrato que a F2.4 fecha é:

```text
slug != identidade
Page.id = identidade estável
```

A F2.6 depende da **F2.4 concluída** — isto é, após a F2.4-C — e não apenas da
identidade entregue pela F2.4-A. Com a F2.4 encerrada, essa dependência está
**satisfeita**, e a F2.6 chegou à sua posição na ordem de execução, depois de
F2.7, F2.3-C e F2.5. Ela está ⏳ em desenvolvimento, com a **F2.6-A e a F2.6-B
concluídas**; a próxima etapa é a **F2.6-C — Consulta pública, integração e
hardening**.

---

**Dependências:** F2.2 (layout e rotas admin) — satisfeita. A F2.4 **não**
depende de F2.5, F2.6, F2.7, F2.3-C nem da Fase 3.

Internamente: `F2.4-A → F2.4-B → F2.4-C`.

**Bloqueadores / decisões pendentes:** nenhum. Com A, B e C concluídas, a
**F2.4 está encerrada**. Depois dela, a Fase 2 executou e concluiu a
**F2.7 — Biblioteca de Mídia** e a **F2.3-C**, ambas em 2026-09-06, encerrando
também a F2.3; em seguida executou e concluiu a **F2.5 — Banners**, em
2026-09-07. A **F2.6** está ⏳ em desenvolvimento, com a F2.6-A e a F2.6-B
concluídas; a etapa operacional seguinte é a **F2.6-C**.

---

#### F2.5 — Banners ✅ Concluída

**Status:** ✅ **Concluída em 2026-09-07.** A **F2.5-A** e a **F2.5-B** foram
concluídas em 2026-09-06 e a **F2.5-C foi concluída em 2026-09-07**, encerrando
as três subfases internas. Nenhum pacote foi instalado.

> **Contrato arquitetural definido antes da implementação**, no mesmo formato
> adotado por F2.4 e F2.7. As decisões desta seção foram fechadas em
> **2026-09-06**, sobre o HEAD `150cdd0`, confrontando o contrato resumido
> anterior com o repositório real — `Media`, `MediaUsageRegistry`,
> `MediaService`, `routes/web.php`, os enums e migrations existentes e o layout
> público.

**Objetivo:** gerenciar banners posicionáveis no site, reutilizando a Biblioteca
de Mídia da F2.7 como única origem das imagens.

Não é um gerenciador de campanhas: o escopo é a imagem posicionada com ordem e
estado, não segmentação, agendamento ou métricas.

---

##### Direção de dependência

```text
F2.7  →  F2.5
```

**Dependências:** **F2.2** (layout e rotas admin) e **F2.7** (biblioteca de
mídia) — ambas concluídas.

A F2.7 fornece, prontos: a entidade `Media`, a identidade `Media.id`, o
storage, o processamento de imagem, a URL derivada, a biblioteca
administrativa, o `MediaUsageRegistry` e a exclusão protegida.

> A F2.5 é **consumidora**. A F2.7 **não** passa a conhecer `Banner` — a
> direção nunca se inverte, exatamente como já vale para a F2.3-C.

**Decisão arquitetural (resolvida):** os banners **utilizam a Biblioteca de
Mídia centralizada da F2.7**. Não criar subsistema independente de
armazenamento/upload para banners. Isso evita duas rotas de upload, dois
formatos de armazenamento e a duplicação do processamento de imagens — e é o
motivo de a F2.7 ser executada antes da F2.5.

---

##### Divisão interna — F2.5-A → F2.5-B → F2.5-C

A F2.5 é executada em três subfases internas, incrementais e testáveis
isoladamente. A divisão é **documental e organizacional**: não altera o contrato
abaixo, não antecipa implementação e não promove A/B/C a subfases independentes
da Fase 2. A F2.5 continua sendo **uma** subfase da Fase 2, e a ordem global
`F2.5 → F2.6` permanece.

```text
F2.5-A → F2.5-B → F2.5-C
```

| Subfase | Status | Entrega principal | Depende de |
| --- | --- | --- | --- |
| F2.5-A — Domínio, persistência e Service Layer | ✅ Concluída em 2026-09-06 | Migration `banners`, model `Banner`, enum `BannerPosition`, FK para `media`, `BannerService` e registro do consumidor no `MediaUsageRegistry` | F2.2, F2.7 |
| F2.5-B — Administração e ordenação | ✅ Concluída em 2026-09-06 | Controller, Form Requests, CRUD, seleção de mídia existente, ativo/inativo e ordenação por posição | F2.5-A |
| F2.5-C — Consulta pública, integração com mídia e hardening | ✅ Concluída em 2026-09-07 | Consulta pública por posição, integração mínima do `hero` na home e regressão de A e B | F2.5-B |

**Por que dividir:** as três concentram riscos distintos — invariantes de
domínio e integridade referencial; operação administrativa com reordenação; e
exposição pública com link externo. É o mesmo critério que já justificou dividir
F2.4 e F2.7. Uma subfase posterior **não** começa automaticamente ao término da
anterior.

---

##### Modelagem — `banners`

```text
banners

id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
name        VARCHAR(120)   NOT NULL
media_id    BIGINT UNSIGNED NOT NULL
position    VARCHAR(32)    NOT NULL
link_url    VARCHAR(2048)  NULL
alt_text    VARCHAR(255)   NOT NULL
sort_order  INT UNSIGNED   NOT NULL
is_active   BOOLEAN        NOT NULL DEFAULT FALSE
created_at
updated_at

FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE RESTRICT

INDEX (position, is_active, sort_order)
```

**Índice — decisão:** um índice composto `(position, is_active, sort_order)`.

*Motivo:* a consulta pública conhecida e dominante é:

```text
WHERE position = ?
AND is_active = true
ORDER BY sort_order ASC, id ASC
```

O índice começa pelas colunas filtradas por igualdade — `position` e
`is_active` — e depois por `sort_order`, a primeira coluna da ordenação. Ele é
alinhado ao padrão de acesso contratado e existe para reduzir o custo esperado
dessa consulta.

O contrato funcional **não depende de um plano de execução específico**. O MySQL
pode escolher o plano que considerar adequado conforme estatísticas,
cardinalidade e distribuição dos dados; a aplicação deve permanecer correta
independentemente dessa escolha.

*Fronteira:* nenhum índice em `name`, `link_url`, `alt_text`, `created_at` ou
`updated_at` — não há consulta contratada que os filtre ou ordene. Nenhum índice
de busca textual. E **nenhum `UNIQUE`**, pelo motivo registrado em *Ordenação*.

*Nota:* o índice contratado não inclui `id` explicitamente. `id ASC` permanece
no `ORDER BY` como desempate funcional determinístico.

No MySQL/InnoDB a chave primária participa internamente das entradas dos índices
secundários; por isso não existe requisito arquitetural comprovado nesta fase
para acrescentar `id` explicitamente ao índice composto.

Se medição futura demonstrar necessidade de outro desenho de índice, a mudança
deverá ser baseada em evidência de performance — e não altera a regra funcional
de ordenação.

**Explicitamente fora do schema**, por ausência de requisito concreto:

```text
slug           content        html           description
starts_at      ends_at        published_at   target
target_blank   device         mobile_media_id  desktop_media_id
campaign_id    metadata       settings       user_id
tenant_id      deleted_at
```

Nenhuma coluna JSON. Nenhuma variante responsiva. Nenhum campo de marketplace
ou multi-tenancy — o projeto é *single-store*.

**Identidade — decisão:** `Banner.id`, `BIGINT` autoincremental via
`$table->id()`, seguindo a convenção de `users`, `site_settings`, `pages` e
`media`.
*Motivo:* nenhum requisito atual justifica divergir. UUID e ULID resolvem
geração distribuída e ocultação de cardinalidade em URL pública — e o banner não
tem nenhuma das duas: é criado por um único banco e nunca exposto por
identificador.
*Consequência:* **o banner não tem slug nem URL pública própria.** Ele é
renderizado dentro de outra página, não endereçado.

**`name` — identificação administrativa.**
*Decisão:* obrigatório, `VARCHAR(120)`.
*Motivo:* é como o administrador reconhece o banner na listagem do CRUD, e não
um título público. O storefront **não precisa renderizar `name`** — quem carrega
significado visual é a imagem, e quem carrega semântica acessível é o
`alt_text`.

---

##### Mídia — referência, nunca cópia

A imagem é **obrigatória** e vem sempre da biblioteca:

```text
banners.media_id  →  media.id
```

Nunca são persistidos `path`, URL, ou uma duplicata de `disk`/`path`. A URL
continua sendo derivada pela infraestrutura da F2.7, a partir do disco gravado
no próprio registro de mídia.

*Consequência:* trocar o disco, o domínio ou `APP_URL` não invalida nenhum
banner, porque nenhum banner guarda caminho.

**A F2.5 não cria upload próprio, não processa imagem e não copia o arquivo.**
Enviar imagem é operação da biblioteca; o banner apenas aponta para o que já
existe lá.

**Chave estrangeira — decisão:**

```text
media_id REFERENCES media(id) ON DELETE RESTRICT
```

Na forma idiomática do Laravel, algo equivalente a
`foreignId('media_id')->constrained()->restrictOnDelete()`, com a forma exata
confirmada contra o schema real durante a F2.5-A.

*Motivo:* é a **barreira final relacional** contra excluir uma mídia
referenciada. Diferente da F2.3-C — cuja referência mora em `site_settings`,
uma tabela genérica de chave/valor onde não cabe FK —, o banner tem coluna
própria e pode usar a integridade do banco.

---

##### `MediaUsageRegistry` — consumidor concreto

A F2.5 registra seu próprio verificador no registro compartilhado da F2.7, com
o rótulo canônico:

```text
Banner
```

Conceitualmente, a mídia está em uso quando existir **pelo menos um** banner
com `banners.media_id = media.id`.

*Decisão:* **um único checker cobre todos os banners.** Não se registra um
checker por posição — o rótulo apresentado ao administrador identifica o tipo de
consumidor, não onde ele aparece; e um checker por posição multiplicaria
consultas sem acrescentar informação acionável.

O `MediaUsageRegistry` **não** é modificado para conhecer `Banner`: ele
permanece genérico, e é a F2.5 que se apresenta a ele no bootstrap.

**Defesa em profundidade:**

```text
MediaUsageRegistry   →  mensagem administrativa clara, antes de tentar excluir
FK restrictOnDelete  →  barreira final, fecha a corrida entre verificar e apagar
```

---

##### Exclusão do banner

**Decisão:** `Banner` **não** usa `SoftDeletes`.

*Motivo:* o banner não tem slug público nem identidade externa a preservar; não
há requisito de histórico nem de *restore*. O motivo que justifica `SoftDeletes`
em `Page` — manter o endereço público reservado — não existe aqui, e o mesmo
raciocínio já levou `Media` a dispensá-los.

O `DELETE` administrativo é **exclusão física** da linha em `banners`.

```text
excluir Banner  →  remove somente o Banner
                →  NÃO remove a Media
```

Depois que o último consumidor de uma mídia desaparece, ela volta a poder ser
removida pela biblioteca — o mesmo comportamento já verificado na F2.3-C ao
trocar ou limpar logo e favicon.

---

##### Posições

**Decisão:** enum PHP `BannerPosition`, string-backed, persistido em coluna
`VARCHAR(32)`.

```text
hero
sidebar
footer
```

*Motivo:* **não** se usa `ENUM` nativo do MySQL — ele amarraria cada nova
posição a uma migration de alteração de schema, enquanto o enum PHP mantém o
conjunto definido e versionado em código. É a mesma decisão já tomada em
`PageStatus`.

Estes três valores são exatamente as posições que este documento já previa.
**Nenhuma posição nova é acrescentada por esta auditoria.** A validação da
F2.5-B deve aceitar somente os casos do enum.

---

##### Ordenação

`sort_order` é `INT UNSIGNED`, e a ordenação é **contextual à posição**:

```text
hero:     1, 2, 3 …
sidebar:  1, 2, 3 …
footer:   1, 2, 3 …
```

Não existe uma ordem global única entre posições diferentes — comparar o
`sort_order` de um `hero` com o de um `footer` não significa nada.

**Consulta ordenada:**

```text
ORDER BY sort_order ASC, id ASC
```

`id ASC` é o desempate determinístico, para que dois banners com a mesma ordem
não alternem entre requisições.

**Decisão: não criar `UNIQUE (position, sort_order)`.**
*Motivo:* reordenar uma lista passa por estados intermediários em que duas
linhas compartilham a mesma ordem. Uma constraint de unicidade obrigaria a
aplicação a inventar valores temporários ou a reordenar em duas passagens, para
resolver um conflito que não representa erro de domínio.
*Consequência:* a ordem pode ter empates, e é por isso que o desempate por `id`
é obrigatório na consulta. A operação de ordenação pertence ao `BannerService`.

**Atribuição do `sort_order` — decisão fechada**

```text
criação            →  MAX(sort_order da posição escolhida) + 1
posição vazia      →  sort_order = 1
```

O banner novo é **anexado ao fim** da sua posição: é o comportamento que o
administrador espera ao cadastrar, e não exige que ele escolha um número.

*Decisão:* a regra vive no `BannerService`. **O Controller e o Form Request não
calculam a próxima ordem** — eles não conhecem o estado das outras linhas da
posição, e espalhar esse cálculo pela camada HTTP faria a invariante divergir na
primeira chamada que não passasse por lá.

**Sem `DEFAULT 0` no banco.** `sort_order` permanece `INT UNSIGNED NOT NULL`,
sem default.
*Motivo:* um default `0` deixaria qualquer `INSERT` feito fora do serviço —
seeder, comando, correção manual — cair silenciosamente no **início** da lista,
acumulando banners na posição zero e enfraquecendo a invariante. Sem default, um
insert que ignore o serviço falha em vez de mentir sobre a ordem.

**Mudança de `position` — decisão fechada**

```text
position permanece igual  →  sort_order é preservado
position muda             →  MAX(sort_order da nova posição) + 1
nova posição vazia        →  sort_order = 1
```

Atualizar nome, imagem, link ou estado **não** reordena nada: só uma operação
explícita de reordenação muda a ordem dentro da mesma posição.

Exemplo:

```text
hero:            footer:          mover B de hero → footer:
1 A              1 D              footer:
2 B              2 E                1 D
3 C                                 2 E
                                    3 B
```

*Motivo de não preservar `sort_order = 2`:* a ordem é **contextual à posição**.
O número 2 descrevia o lugar de B entre os `hero`; no `footer` ele não descreve
nada, e reaproveitá-lo empurraria B para o meio de uma lista onde ninguém pediu
que ele estivesse — além de criar um empate com o `E` já existente.

*Consequência:* mudar a posição e atribuir a nova ordem são **uma única operação
lógica**. A implementação de F2.5-A/B deverá garantir atomicidade adequada:
entre ler o `MAX(sort_order)` e gravar a linha existe uma janela, e duas edições
concorrentes poderiam calcular o mesmo valor. Como não há `UNIQUE`, o resultado
seria um empate — resolvido de forma determinística pelo desempate por `id`, mas
ainda assim indesejado. A forma exata (transação, bloqueio ou recálculo) é
decisão da implementação; o contrato é que a operação não fique pela metade.

**Separação entre CRUD e reordenação**

```text
CRUD comum       →  não recebe sort_order livre do usuário como regra de negócio
criação          →  o BannerService anexa ao fim da posição
mudança de position  →  o BannerService anexa ao fim da nova posição
reordenação      →  operação explícita e própria, definida na F2.5-B
```

> `sort_order` **não é um campo numérico livre do formulário** de criação ou
> edição. Deixá-lo assim devolveria ao administrador a tarefa de administrar
> inteiros — e permitiria estados que a reordenação existe justamente para
> evitar. O verbo, a URI e o payload fechados na F2.5-B são os registrados em
> *Administração* abaixo.

---

##### Estado

**Decisão:** `is_active`, booleano.

```text
true   →  visível publicamente na sua posição
false  →  administrável, mas ausente da consulta pública
```

*Motivo:* dois estados bastam. **Não** se cria enum de status nem os estados
`draft`, `published`, `scheduled` ou `archived`: o banner não tem ciclo
editorial como uma página — ou está no ar, ou não está.

**Default do schema — decisão fechada:**

```text
is_active BOOLEAN NOT NULL DEFAULT FALSE
```

na forma idiomática, `$table->boolean('is_active')->default(false)`.

*Contrato de negócio:* **um banner novo nasce inativo.**

*Motivo:* criar um registro não deve publicá-lo. Um banner recém-cadastrado
pode estar com a imagem errada, o link incompleto ou a ordem ainda por ajustar
— e um default `true` colocaria tudo isso no ar no instante do `INSERT`,
inclusive para inserts que não passem pela interface.

*Fronteira:* a interface administrativa **pode** criar um banner já ativo,
quando a submissão válida informar `true` explicitamente. O default do schema é
a rede de proteção para quando ninguém disse nada — não uma proibição de
publicar na criação.

**Agendamento está fora da F2.5.** Não existem `starts_at`, `ends_at` nem
`scheduled_at`; a ativação é manual, por `is_active`. Agendamento implicaria
decidir fuso horário, granularidade, o que fazer com janelas sobrepostas e como
uma consulta pública barata avalia tempo — contrato próprio, se algum dia for
necessário.

---

##### Texto alternativo

**Decisão:** `alt_text` obrigatório, `VARCHAR(255)`.

*Motivo:* o texto alternativo é propriedade **do uso**, não do arquivo. A
biblioteca representa o arquivo; o banner representa o contexto em que aquela
imagem é apresentada, e a mesma imagem pode significar coisas diferentes em
posições diferentes.

**Não** se reutiliza `Media.original_name` como `alt` automaticamente: ele é
metadado administrativo — texto controlado por quem fez o upload, muitas vezes
um nome de arquivo — e não descreve a imagem para quem usa leitor de tela.

---

##### Link

**Decisão:** `link_url` opcional, `VARCHAR(2048)`.

Um banner pode existir sem link — nem toda imagem promocional leva a algum
lugar.

**Normalização — decisão fechada:**

```text
null               →  null
string vazia       →  null
string só espaços  →  null
valor preenchido   →  trim antes de validar e persistir
```

"Sem link" tem **uma** representação no banco: `null`. Guardar `''` obrigaria
todo leitor a tratar dois valores como a mesma ausência.

> **A normalização não inventa protocolo.** `www.exemplo.com` **não** é
> convertido para `https://www.exemplo.com`: adivinhar o esquema significa
> escolher por quem digitou, e a escolha errada leva o visitante a outro lugar.
> Um valor sem esquema e sem `/` inicial é simplesmente **inválido**, e o
> administrador corrige.

**URL relativa interna — contrato:**

```text
deve começar por  /
não pode começar por  //
```

```text
válidos:    /produtos    /categorias/promocoes    /paginas/quem-somos
inválidos:  //evil.example    produtos
```

`//evil.example` é recusado porque, num navegador, é uma URL **protocol-relative**
— aparenta ser um caminho interno e leva a um host externo. A barra invertida
não substitui `/`: `\evil.example` também é recusado, porque alguns navegadores
a normalizam para `/`.

**URL absoluta — contrato:**

```text
esquema  →  somente http ou https
host     →  obrigatório e válido
```

```text
válidos:  https://example.com/campanha    http://example.com/promocao
```

**Recusados:** `javascript:`, `data:`, `vbscript:`, `file:`, `ftp:` e **qualquer
outro esquema** — a lista é uma allowlist de dois, não uma blocklist a manter.

A validação é **server-side**: o `BannerService` mantém a normalização e a
invariante, inclusive para chamadas fora do HTTP, e o Form Request oferece a
rejeição amigável ao formulário. A interface não pode ser a única barreira.

**Não** são criados nesta fase `link_type`, `page_id`, `product_id`,
`category_id`, `target` nem `target_blank`. O banner não vira um sistema
genérico de destinos: quando um destino tipado for realmente necessário, ele
receberá contrato próprio, como já ficou combinado para os itens de menu da
F2.6.

---

##### Camadas

```text
Admin:    Controller → Form Request → BannerService → Banner (Eloquent)
Público:  BannerService → banners ativos da posição → Blade
```

`BannerService` é a camada autoritativa da subfase, responsável por:

- criação, atualização e exclusão;
- consulta administrativa e consulta pública por posição;
- **atribuir o `sort_order` inicial**, anexando ao fim da posição;
- **preservar a ordem** quando a atualização não muda a posição;
- **mover o banner para o fim da nova posição** quando `position` muda;
- a operação de reordenação;
- as invariantes de `BannerPosition`;
- **normalizar `link_url`** — vazio vira `null`, `trim` antes de validar, sem
  inventar esquema;
- executar com **atomicidade adequada** toda alteração que afete posição ou
  ordem.

Controller e Blade **não** hospedam regra de domínio, no mesmo padrão já
estabelecido por `PageService`, `MediaService` e `VisualIdentityService`.

> **Repository não é necessário para a F2.5.**

Não serão criados `BannerRepository`, `BannerRepositoryInterface` nem
`EloquentBannerRepository`. As consultas previstas são uma listagem
administrativa e um filtro por posição e estado; um repositório aqui seria
abstração prematura, pela mesma diretriz já aplicada a F2.4 e F2.7.

---

##### Consulta pública

Contrato conceitual do serviço:

```text
activeForPosition(BannerPosition $position)
```

ou assinatura semanticamente equivalente, decidida na implementação.

Devolve apenas banners com `is_active = true` **e** `position` igual à
solicitada, ordenados por `sort_order ASC, id ASC`. Um banner inativo nunca
aparece nesse resultado.

**A Blade pública não consulta `Banner` diretamente** — recebe o que o serviço
resolveu, como já vale para o tema e a identidade visual no layout público.

---

##### Integração inicial no storefront

A F2.5-C faz uma integração pública **mínima e real**, com um consumidor só:

```text
hero  →  home
```

*Motivo de não fazer mais:* `sidebar` e `footer` podem existir no domínio e no
serviço sem uso visual imediato. Inventar uma barra lateral ou uma faixa
promocional no rodapé só para provar que os valores do enum existem produziria
interface que ninguém pediu — e que a Fase 5 provavelmente redesenharia.

A home **continua sendo a home comercial existente**. Ela não é convertida em
`Page`, e a decisão da F2.4 sobre isso permanece intacta.

---

##### Administração

CRUD *server-side* na F2.5-B, no padrão Controller + Form Requests + Blade +
`BannerService`, sobre o layout administrativo da F2.2.

**Rotas administrativas entregues**, seguindo as convenções reais do projeto — `banners` é a
mesma palavra em português e inglês, então o segmento serve às duas:

```text
GET    /admin/banners                  admin.banners.index
GET    /admin/banners/criar            admin.banners.create
POST   /admin/banners                  admin.banners.store
GET    /admin/banners/{banner}/editar  admin.banners.edit
PUT    /admin/banners/{banner}         admin.banners.update
DELETE /admin/banners/{banner}         admin.banners.destroy
POST   /admin/banners/{banner}/mover   admin.banners.move
```

**Middleware:** somente `auth`, durante toda a Fase 2. Sem roles, permissions,
policies ou `Gate` — isso permanece na Fase 3.

> **Rota de reordenação decidida na F2.5-B:** `POST
> /admin/banners/{banner}/mover`, com `direction=up|down`. O fluxo usa
> `moveUp()`/`moveDown()` e não recebe uma lista completa nem um número livre.

**Seleção da mídia:** apresentação *server-side* da biblioteca existente —
inicialmente um `select` de `Media.id`, ou equivalente coerente com a UI
administrativa já entregue. **Não** são criados upload no formulário do banner,
modal genérico da biblioteca, seletor global reutilizável, Livewire, Alpine,
AJAX ou *drag-and-drop* de mídia. Um seletor visual reutilizável, se algum dia
for necessário, terá contrato próprio.

**Formatos de imagem:** o banner aceita **qualquer formato que a F2.7 já aceite
e processe** — JPEG, PNG e WebP. **Não** se introduz a restrição PNG do
favicon: aquela é específica do consumidor da F2.3-C, pelo contrato de `.ico` e
`.svg` fora do escopo, e não tem paralelo aqui.

---

##### Cache

**Decisão:** nenhum cache de banner nesta fase.

A consulta pública vai ao banco pelo `BannerService`. Não se cria chave por
posição, TTL nem invalidação — introduzir cache antes de medir necessidade
custaria definir consistência após cada CRUD e cada reordenação, para um ganho
que ninguém demonstrou.

*Fronteira:* cache futuro precisará definir chave, TTL, invalidação e
consistência após CRUD e reorder. Fora desta fase enquanto não houver
necessidade comprovada.

---

##### Fora do escopo

Upload próprio, processamento próprio de imagem e cópia da mídia; variantes
desktop/mobile; *cropper*; agendamento; campanhas; analytics; contagem de
impressões e cliques; *targeting*; personalização; multi-tenancy; marketplace;
HTML arbitrário; editor visual; *drag-and-drop* visual de banners; cache; API
pública específica de banners; roles, permissions e policies; auditoria
persistente; e `SoftDeletes`.

Autoria e autorização administrativa definitivas dependem da Fase 3 — não há
`created_by`, `updated_by`, *audit log*, *activity log*, histórico nem *restore*.

---

##### Entregáveis planejados

###### F2.5-A — Domínio, persistência e Service Layer ✅ Concluída

**Concluída e validada em 2026-09-06.**

| Commit | Papel |
| --- | --- |
| `f7fb5437776afb525ea1fa3b708feb4da086d4a3` | `feat(banners): implementa dominio e service da F2.5-A` |

- [x] Migration `banners` conforme o schema contratado
- [x] FK `media_id` com `restrictOnDelete()`
- [x] Model `Banner`, sem `SoftDeletes`
- [x] Enum `BannerPosition` (`hero`, `sidebar`, `footer`), persistido em coluna string
- [x] Relacionamento `Banner → Media`
- [x] Índice composto `(position, is_active, sort_order)`
- [x] Default `is_active = false` no schema
- [x] `BannerService` com as invariantes da entidade
- [x] Atribuição do `sort_order` inicial no `BannerService`, anexando ao fim da posição
- [x] Normalização de `link_url` no `BannerService`
- [x] Consulta ordenada básica por `sort_order ASC, id ASC`
- [x] Registro do consumidor `Banner` no `MediaUsageRegistry`
- [x] Factory de `Banner`, se os testes exigirem
- [x] Testes de domínio e persistência

Sem interface administrativa, sem rota pública e sem alteração visual da home.

**O que foi entregue**

O schema saiu exatamente como contratado, confirmado contra o MySQL real:
`sort_order INT UNSIGNED NOT NULL` **sem default**, `is_active BOOLEAN NOT NULL
DEFAULT FALSE`, `media_id` com `ON DELETE RESTRICT`, o índice
`(position, is_active, sort_order)` e **nenhum** `UNIQUE (position, sort_order)`.

O `BannerService` é a camada autoritativa, com quatro métodos públicos:

```text
create()   update()   delete()   orderedForPosition()
```

`orderedForPosition()` é a consulta ordenada de domínio e devolve
deliberadamente **todos** os banners da posição, ativos ou não — o filtro por
`is_active` pertence à consulta pública da F2.5-C. `sort_order` nunca é lido do
chamador: o serviço monta o payload a partir dos próprios campos suportados. O
`DELETE` é físico e remove somente o banner; a mídia permanece na biblioteca.

**Atomicidade e concorrência — mecanismo validado**

```text
MAX(sort_order da posição) + 1 lido como locking read
+
DB::transaction($callback, 3)
+
captura da posição persistida antes da transação, no update
```

O locking read serializa posições já populadas. Numa faixa ainda vazia os gap
locks do InnoDB são compatíveis entre si, e o par gap/insert-intention forma
deadlock — transitório, resolvido pelo retry nativo e **limitado** do Laravel,
que reexecuta a operação inteira e recalcula o `MAX`. Esgotadas as três
tentativas, a exceção volta a ser propagada: nada é engolido.

No `update()`, a posição de origem é lida com `getOriginal('position')` **antes**
da transação. O rollback desfaz o banco, mas não o objeto em memória; decidir
pela posição já mutada faria a segunda tentativa pular o recálculo da ordem e
regravar um `sort_order` obsoleto. Sem essa captura, o retry produzia duplicata
silenciosa.

> A estratégia concorrente foi validada no MySQL canônico em `REPEATABLE READ`.

Nenhum isolamento é fixado pela aplicação, e nenhuma configuração de banco foi
acrescentada: vale o padrão do servidor. Não foram usados `UNIQUE`, lock
externo, advisory lock, tabela auxiliar nem retry escrito à mão.

**Validação**

```text
foco             105 testes / 152 assertions
suíte completa   470 testes / 1262 assertions
```

Ambas verdes no **MySQL 8.4.11** real do ambiente Docker e na suíte canônica.
Pint PASS; `composer validate` válido; `composer audit` sem vulnerabilidades
conhecidas; `git diff --check` limpo. A concorrência foi exercitada com sessões
MySQL independentes e simultâneas — criação e mudança de posição, em faixa vazia
e populada —, sem nenhuma duplicata de `sort_order` e com todas as operações
concluindo. Os *mutation checks* manuais confirmaram que o desempate por `id`, a
reatribuição de ordem na mudança de posição, o registro no `MediaUsageRegistry`
e o próprio retry são load-bearing.

**Fora desta subfase:** Controller, Form Requests, views, rotas, seleção
administrativa de mídia, reordenação, `activeForPosition()`, consulta pública,
integração do `hero` na home, upload, cache, roles e policies — tudo permanece
com a F2.5-B e a F2.5-C.

###### F2.5-B — Administração e ordenação ✅ Concluída

**Concluída e validada em 2026-09-06.**

| Commit | Papel |
| --- | --- |
| `a369ce85953edfa46639d347e085a51f1c2c1d69` | `feat(banners): implementa administracao e ordenacao da F2.5-B` |

- [x] Controller administrativo de banners
- [x] Form Requests de criação e de atualização
- [x] Blades de listagem, criação e edição
- [x] As seis rotas administrativas, somente com `auth`
- [x] Seleção *server-side* de mídia existente
- [x] Validação de `position` restrita aos casos do enum
- [x] Validação *server-side* de `link_url`, recusando esquemas inseguros
- [x] Alternância de `is_active`
- [x] Reatribuição do `sort_order` ao fim quando a `position` muda, de forma atômica
- [x] `sort_order` não exposto como campo numérico livre do formulário
- [x] Ordenação por posição, com rota própria decidida nesta subfase
- [x] Sidebar e breadcrumbs, somente quando as rotas existirem
- [x] Feedback de sucesso e de erro
- [x] Testes administrativos

Sem upload, sem Livewire, sem Alpine e sem AJAX.

**O que foi entregue**

O CRUD administrativo usa Controller fino, `StoreBannerRequest`,
`UpdateBannerRequest`, `MoveBannerRequest` e Blades server-side. A mídia é
selecionada entre os registros existentes da F2.7; banners aceitam JPEG, PNG e
WebP, sem upload próprio. O consumidor `Banner` continua protegido pelo
`MediaUsageRegistry`, e excluir um banner não exclui sua mídia.

O Form Request antecipa a validação de `link_url` por
`BannerService::isSupportedLink()`, mantendo o serviço como autoridade. O
checkbox HTTP de `is_active` é normalizado para booleano antes do serviço, e
`sort_order` não é aceito como campo editável nem controla create/update.

**Ordenação — decisão realizada**

```text
POST /admin/banners/{banner}/mover
direction=up|down
moveUp()/moveDown()
```

Cada `position` mantém sequência independente, com banners ativos e inativos.
Um movimento efetivo troca com o vizinho e renumera a posição para `1..N`; os
extremos são no-op. O CRUD comum não compacta lacunas. A operação lê a sequência
da posição com `lockForUpdate()` e executa em `DB::transaction(..., 3)`.

A atomicidade da renumeração foi validada por falha intermediária determinística,
com o estado anterior integralmente restaurado. Cenários concorrentes
move/move na mesma posição, move/create na mesma posição e movimentos em
posições diferentes foram exercitados no MySQL real, sem duplicatas
permanentes, estado parcial ou desaparecimento de banners. O controle negativo
confirmou aumento de conflitos/retries ao retirar `lockForUpdate()`.

**Validação**

```text
foco administrativo e domínio       176 testes / 386 assertions
regressões administrativas           155 testes / 563 assertions
suíte completa                       541 testes / 1495 assertions
MySQL                                8.4.11 / REPEATABLE READ
qualidade                            Pint PASS; composer validate --strict PASS
                                     composer audit sem vulnerabilidades
                                     npm build PASS; git diff --check limpo
```

Ao fim desta subfase a F2.5 permanecia ⏳ em desenvolvimento: consulta
pública, integração do `hero` na home e hardening final continuavam
integralmente na F2.5-C.

###### F2.5-C — Consulta pública, integração e hardening ✅ Concluída

**Concluída e validada em 2026-09-07.**

| Commit | Papel |
| --- | --- |
| `55dff08d8f002f27d2cfd1c359ed8df8d3f8b3fd` | `feat(banners): integra consulta publica da F2.5-C` |

- [x] Consulta pública por posição no `BannerService`
- [x] Somente banners ativos são expostos
- [x] Ordem determinística na consulta pública
- [x] Integração mínima do `hero` na home
- [x] URL da imagem derivada da F2.7
- [x] `alt_text` renderizado na imagem pública
- [x] Link opcional aplicado com segurança
- [x] Regressão da proteção de mídia em uso
- [x] Regressão do CRUD e da ordenação
- [x] Suíte completa verde
- [x] Hardening final

Sem cache, sem agendamento, sem superfície pública para `sidebar` ou `footer` e
sem pacote novo.

**O que foi entregue**

O `BannerService` ganhou a consulta da vitrine:

```php
activeForPosition(BannerPosition $position): Collection
```

Contrato comprovado:

```text
with('media')
where position = posição solicitada
where is_active = true
orderBy sort_order ASC
orderBy id ASC
```

As duas consultas por posição convivem com papéis distintos:

```text
orderedForPosition()  →  domínio/administração — ativos + inativos
activeForPosition()   →  vitrine pública — somente ativos
```

`orderedForPosition()` não teve a semântica alterada. O filtro acontece **no
banco**, e não sobre uma coleção já carregada, e o eager loading de `media`
evita N+1 na renderização dos banners públicos. **Sem cache**: nenhuma chave por
posição, TTL ou invalidação foi introduzida, conforme a decisão desta fase.

**Integração no storefront**

```text
hero  →  home
```

A home continuou sendo a página comercial existente — não foi reconstruída, não
virou `Page` e nenhuma seção foi substituída. A rota `/` passou a resolver
`BannerService` e `MediaService` pelo container e a consultar exclusivamente
`BannerPosition::Hero`; a Blade recebe o que o serviço já filtrou e ordenou e
não consulta `Banner`. **Não** foi criada superfície pública para `sidebar` nem
para `footer`: as duas continuam existindo no domínio e na consulta do serviço,
sem interface visual.

**Mídia**

```text
Banner.media_id  →  Media.id  →  MediaService::url()
```

A URL pública é derivada pelo mecanismo canônico da F2.7. Não existe URL
persistida no `Banner`, path duplicado, cópia de mídia, variante específica de
banner nem upload específico de banner.

**Acessibilidade e apresentação**

O `alt_text` vem do próprio `Banner` — nunca de `Media.original_name` nem de
`Banner.name`. `Banner.name` permanece identificação administrativa e não é
título público. O Blade usa escape normal `{{ }}` em URL, `alt` e conteúdo; não
há `{!! !!}` em nenhum ponto do banner público.

**Link opcional**

```text
link_url = null   →  imagem sem <a>
link_url válido   →  imagem envolvida por <a href="...">
```

Sem `target="_blank"` automático, sem `rel` automático e sem JavaScript. A
validação autoritativa do link permanece no `BannerService`, e nenhuma política
de URL nova foi criada. O contrato preservado continua sendo: caminho relativo
iniciado por `/` aceito; `//` recusado; barra invertida recusada como
substituta de `/`; URL absoluta aceita somente com esquema HTTP/HTTPS e host
válido; `www.example.com` sem esquema não é convertido automaticamente; e
esquemas inseguros ou não suportados continuam recusados — entre eles
`javascript:`, `data:`, `vbscript:`, `file:` e `ftp:`.

**Proteção da mídia — regressão comprovada**

```text
Media usada por Banner
→ exclusão bloqueada pelo MediaUsageRegistry
→ MediaInUseException
→ rótulo Banner

último Banner consumidor removido
→ Media volta a ser removível
```

A FK `RESTRICT` permanece como proteção complementar do banco. Excluir um
banner continua removendo somente o banner, nunca a mídia.

**Regressão da F2.5-A/B**

`create()`, `update()`, `delete()`, `availableMedia()`, `isSupportedLink()`,
`orderedForPosition()`, `moveUp()` e `moveDown()` seguem verdes, e com eles as
invariantes de ordenação:

```text
criação                →  append no fim da posição
mudança de position    →  append no destino
mesma position         →  preserva sort_order
delete                 →  não compacta lacunas
movimento efetivo      →  normaliza 1..N
extremos               →  no-op
ativos e inativos      →  participam da ordenação administrativa
```

O hardening concorrente — `lockForUpdate()`, `DB::transaction(..., 3)` e a
validação no MySQL canônico em `REPEATABLE-READ` — foi implementado na F2.5-A/B
e **não** é entrega desta subfase; a F2.5-C apenas confirmou sua regressão
verde, sem refatorá-lo.

**Mutation testing dirigido**

Seis mutações temporárias foram aplicadas e revertidas, todas detectadas:
remoção do filtro `is_active`, remoção do filtro `position`, remoção explícita
do desempate `id ASC`, uso de `orderedForPosition()` na home, troca do
`alt_text` por `media.original_name` e criação de `<a>` mesmo sem link.

Ressalva fiel ao desempate: no InnoDB a ordem material **pode** coincidir
incidentalmente com `id`, porque a chave primária já compõe as entradas do
índice secundário. Por isso a remoção de `ORDER BY id` foi detectada pela
asserção sobre o contrato SQL emitido, e não por dependência de uma ordem
incidental do banco.

**Validação**

```text
testes focados                  287 testes /  773 assertions
regressões administrativas      226 testes /  797 assertions
suíte completa                  569 testes / 1583 assertions
baseline anterior               541 testes / 1495 assertions
delta                           +28 testes / +88 assertions, zero failures
MySQL                           8.4.11 / REPEATABLE-READ
qualidade                       Pint --test PASS (93 arquivos)
                                composer validate --strict PASS
                                composer audit sem vulnerabilidades conhecidas
                                npm run build PASS; git diff --check PASS
```

A configuração de isolation não foi alterada.

Com A, B e C concluídas, a **F2.5 está encerrada**; a etapa operacional seguinte
da Fase 2 é a **F2.6 — Menus**.

---

##### Critérios arquiteturais de aceite da F2.5 completa

- [x] O banner referencia `Media.id`, nunca path ou URL
- [x] A FK impede excluir mídia referenciada por um banner
- [x] O `MediaUsageRegistry` identifica mídia usada por banner, com o rótulo `Banner`
- [x] Excluir um banner não exclui a mídia
- [x] A mídia volta a ser removível quando o último uso desaparece
- [x] `position` aceita somente `hero`, `sidebar` e `footer`
- [x] A ordenação é respeitada dentro de cada posição
- [x] O empate de `sort_order` é desempatado por `id ASC`
- [x] Novo banner é anexado ao fim da posição
- [x] O primeiro banner de uma posição recebe `sort_order = 1`
- [x] Alterar campos sem mudar `position` preserva o `sort_order`
- [x] Mudar `position` move o banner para o fim da nova posição
- [x] Novo banner nasce inativo por default quando o estado não é explicitamente informado
- [x] Banner inativo não aparece publicamente
- [x] Banner ativo aparece somente na posição correta
- [x] A consulta pública usa o filtro `position` + `is_active` e mantém ordem determinística
- [x] O link é opcional e esquemas inseguros são recusados
- [x] `link_url` vazio ou só com espaços é normalizado para `null`
- [x] Link relativo iniciado por `//` é rejeitado
- [x] URL absoluta é aceita somente com esquema HTTP/HTTPS e host válido
- [x] `alt_text` é persistido e renderizado
- [x] Não existe upload paralelo
- [x] Não existe cache prematuro
- [x] A home consome pelo menos a posição `hero`
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Bloqueadores / decisões pendentes:** nenhum. As dependências F2.2 e F2.7
estão concluídas, a F2.5-A entregou o domínio sobre o qual B e C se apoiaram e
as três subfases foram encerradas. A **F2.5 está concluída** desde 2026-09-07;
a F2.6 foi concluída em 2026-11-02.

---

#### F2.6 — Menus ✅ Concluída

**Status:** ✅ **Concluída em 2026-11-02.** O contrato arquitetural foi fechado em
2026-09-07; a **F2.6-A foi concluída em 2026-09-07**, entregando domínio,
persistência, hierarquia e Service Layer, e a **F2.6-B em 2026-09-08**,
entregando a administração, o CRUD e a ordenação. A **F2.6-C** concluiu a
consulta pública, integração, regressão e hardening. Nenhum pacote foi instalado.

> **Contrato arquitetural definido antes da implementação**, no mesmo formato
> adotado por F2.4, F2.7 e F2.5. As decisões desta seção foram fechadas em
> **2026-09-07**, sobre o HEAD `3770f35`, confrontando o contrato resumido
> anterior com o repositório real — `Page`, `PageStatus`, `PageService`,
> `routes/web.php`, `layouts.app`, o `AppServiceProvider` e o layout
> administrativo existentes.

**Objetivo:** montar a navegação do site a partir de menus hierárquicos
administráveis, reutilizando as páginas da F2.4 como destino interno.

Não é um construtor de páginas nem um sistema de segmentação: o escopo é a
árvore de links com rótulo, destino, ordem e estado.

---

##### Direção de dependência

```text
F2.4  →  F2.6
F2.2  →  F2.6
```

**Dependências:** **F2.2** (layout e rotas administrativas) e **F2.4 completa**
— isto é, após a F2.4-C, e não apenas a identidade entregue pela F2.4-A.
**Ambas satisfeitas.**

A F2.4 fornece, prontos: a entidade `Page`, a identidade `Page.id`, o `slug`
como endereço público mutável, o `PageStatus` (`draft`/`published`), os
SoftDeletes e a rota pública `pages.show`.

> A F2.6 é **consumidora**. A F2.4 **não** passa a conhecer `MenuItem` — a
> direção nunca se inverte, exatamente como já vale para a F2.3-C e a F2.5 em
> relação à F2.7.

---

##### Divisão interna — F2.6-A → F2.6-B → F2.6-C

A F2.6 é executada em três subfases internas, incrementais e testáveis
isoladamente. A divisão é **documental e organizacional**: não altera o contrato
abaixo, não antecipa implementação e não promove A/B/C a subfases independentes
da Fase 2. A F2.6 continua sendo **uma** subfase da Fase 2, e é a última da fila.

```text
F2.6-A → F2.6-B → F2.6-C
```

| Subfase | Status | Entrega principal | Depende de |
| --- | --- | --- | --- |
| F2.6-A — Domínio, persistência, hierarquia e Service Layer | ✅ Concluída em 2026-09-07 | Migrations `menus` e `menu_items`, models, enum `MenuItemType`, FKs, invariantes da árvore e `MenuService` | F2.2, F2.4 |
| F2.6-B — Administração, CRUD e ordenação | ✅ Concluída em 2026-09-08 | Controller, Form Requests, CRUD de menu e de item, hierarquia, estado e ordenação | F2.6-A |
| F2.6-C — Consulta pública, integração e hardening | ✅ Concluída em 2026-11-02 | Consulta pública por `code`, integração do menu `main` no header e regressões | F2.6-B |

**Por que dividir:** as três concentram riscos distintos — integridade de uma
árvore com ciclos possíveis; operação administrativa com reordenação dentro de
grupos de irmãos; e exposição pública com resolução de destino e visibilidade
herdada. É o mesmo critério que já justificou dividir F2.4, F2.7 e F2.5. Uma
subfase posterior **não** começa automaticamente ao término da anterior.

---

##### Modelagem — `menus`

```text
menus

id          BIGINT UNSIGNED AUTO_INCREMENT PK
name        VARCHAR(120)  NOT NULL
code        VARCHAR(64)   NOT NULL UNIQUE
is_active   BOOLEAN       NOT NULL DEFAULT FALSE
created_at  TIMESTAMP     NULL
updated_at  TIMESTAMP     NULL
```

`name` é a **identificação administrativa humana** — o que o administrador lê na
listagem: `Menu principal`, `Institucional`, `Rodapé`.

`code` é a **identidade técnica estável** pela qual um consumidor público
localiza o menu: `main`, `institutional`, `footer`.

---

##### Identidade técnica — `code`

Formato canônico, validado pelo serviço:

```text
^[a-z0-9]+(?:-[a-z0-9]+)*$
```

Minúsculas, dígitos e hífen simples entre segmentos. Não é slug de endereço
público — é chave de consumo interno, e por isso não passa por geração
automática a partir do nome nem por resolução de colisão com sufixo numérico.

**O `code` é imutável depois da criação.** A atualização normal de um menu pode
alterar `name` e `is_active`, mas **nunca** `code`.

*Motivo:* o consumidor público localiza o menu pelo código técnico. Renomear
`main` para `principal` faria a navegação do storefront simplesmente sumir, sem
erro, sem log e sem nada na tela que explicasse o porquê. Um identificador que
outra camada usa como endereço não pode ser editável por engano num formulário.

A unicidade é garantida pelo `UNIQUE` do banco **e** conferida pelo serviço, no
mesmo arranjo já usado por `pages.slug`: a checagem antecipada devolve erro de
domínio, e o índice fecha a corrida entre verificar e inserir.

---

##### Menu não é posição visual

`Menu` é **container de navegação**, não localização na página. Nesta fase
**não** existem `MenuLocation`, `position`, `header`, `footer` ou `sidebar` como
enum ou coluna.

Onde um menu aparece é decisão de **quem o consome**: o layout pede o menu pelo
`code` que lhe interessa. Gravar a posição no próprio menu inverteria isso —
passaria a ser o dado a decidir o layout, e cada tema novo exigiria migration.

Na F2.6-C, apenas o menu técnico `code = main` recebe integração pública
comprovada. Nenhum menu `footer` é criado automaticamente só porque o domínio
aceita outros códigos.

---

##### Modelagem — `menu_items`

```text
menu_items

id          BIGINT UNSIGNED AUTO_INCREMENT PK

menu_id     BIGINT UNSIGNED NOT NULL
parent_id   BIGINT UNSIGNED NULL

label       VARCHAR(120)    NOT NULL
type        VARCHAR(20)     NOT NULL

page_id     BIGINT UNSIGNED NULL
url         VARCHAR(2048)   NULL

sort_order  INT UNSIGNED    NOT NULL
is_active   BOOLEAN         NOT NULL DEFAULT FALSE

created_at  TIMESTAMP       NULL
updated_at  TIMESTAMP       NULL
```

`sort_order` **não** tem default no schema: quem atribui é o serviço, a partir
do estado dos irmãos. Um default silencioso faria toda inserção fora do serviço
nascer com a mesma ordem.

**Não** entram sem requisito comprovado: `icon`, `image_id`, `css_class`,
`target`, `rel`, `metadata`, `settings JSON`, `tenant_id`, `user_id`, `role_id`,
`starts_at`, `ends_at`, `deleted_at`.

---

##### Relação Menu → itens

```text
menu_items.menu_id  →  menus.id  →  ON DELETE RESTRICT
```

O `MenuItem` **pertence estruturalmente** ao menu: fora dele não significa nada,
não tem endereço próprio e não é compartilhável. Mesmo assim a FK é `RESTRICT`,
e não `CASCADE` — e a razão é a hierarquia.

*Por que não cascade:* `parent_id` é auto-referencial com `RESTRICT`, e o InnoDB
verifica as constraints **imediatamente**, linha a linha. Um cascade do menu
apagaria um item pai antes dos seus filhos e esbarraria no próprio `RESTRICT` da
hierarquia — a exclusão falharia justamente nos menus que têm árvore, que são o
caso normal. Manter as duas barreiras `RESTRICT` e remover a árvore
explicitamente é o que faz as duas regras conviverem.

O `RESTRICT` também impede a exclusão direta e acidental de um menu que ainda
tenha itens — por linha de comando, por script ou por qualquer caminho que não
passe pela Service Layer.

**Excluir um menu inteiro é operação de domínio do `MenuService`**, não efeito
implícito do banco:

```text
excluir Menu (Service Layer)
→ abre transação
→ carrega e valida a árvore do menu
→ remove os MenuItems das folhas para as raízes
→ remove o Menu
→ commit
```

A ordem folhas → raízes é o que satisfaz o `RESTRICT` de `parent_id` a cada
passo: nenhum item é removido enquanto ainda tiver filhos. Tudo acontece em
**uma única transação** — se qualquer etapa falhar, o rollback devolve o menu e
a árvore inteiros, sem estado parcial.

Do ponto de vista de quem usa, o comportamento público não muda: excluir um menu
pela Service Layer remove o menu e todos os seus itens. O que muda é que isso
deixa de depender de um `ON DELETE CASCADE` incompatível com a hierarquia.

É o oposto do vínculo com `Media` na F2.5 em outro sentido: lá o arquivo existe
independentemente de quem o consome, e por isso nunca é removido junto; aqui o
item não sobrevive ao menu — mas quem o remove é o serviço, não o banco.

**`MenuItem.menu_id` é estruturalmente imutável depois da criação.** O CRUD
normal não move item nem subárvore entre menus. Se algum dia houver requisito
para isso, será operação explícita própria, com contrato próprio — mover uma
subárvore inteira entre menus é outra operação, não um campo editável.

---

##### Hierarquia — adjacency list

```text
menu_items.parent_id  →  menu_items.id  →  ON DELETE RESTRICT
```

A escolha é **adjacency list**: uma coluna, uma FK, sem tabela de fechamento,
sem `path` materializado e sem `lft`/`rgt` de nested set. Os menus são árvores
curtas e rasas, lidas inteiras de uma vez — a estrutura mais simples que resolve
o problema é a certa, e as alternativas existem para consultas de subárvore em
árvores grandes, que aqui não acontecem.

`RESTRICT`, e **não** `CASCADE`: excluir um item pai não pode apagar
silenciosamente toda a sua subárvore. Quem remove "Produtos" precisa ver que
existem três filhos e decidir o que fazer com eles.

**Profundidade:** nenhum limite artificial de dois ou três níveis é introduzido.
A estrutura permite profundidade arbitrária; a interface pode ser simples, mas o
domínio não ganha um teto sem requisito que o justifique.

---

##### Integridade da árvore

O `MenuService` é autoritativo e recusa:

```text
item como pai de si mesmo
pai pertencente a outro Menu
item transformado em filho de um descendente seu
qualquer ciclo
```

O caso que a FK sozinha não pega:

```text
A
└── B
    └── C
        └── A     ← recusado
```

Cada uma dessas linhas é referencialmente válida — o ciclo só aparece
percorrendo a cadeia de ancestrais. Por isso a verificação é do serviço, e o
Form Request **não** é a única barreira: uma chamada direta ao Service Layer,
fora do HTTP, recebe exatamente a mesma proteção.

---

##### Destino do item

Enum PHP, string-backed, persistido em `VARCHAR(20)` — nunca `ENUM` nativo do
MySQL, pela mesma razão de `PageStatus`, `BannerPosition` e do restante do
projeto: um tipo novo não deve exigir migration de alteração de schema.

```php
enum MenuItemType: string
{
    case Page = 'page';
    case Url = 'url';
}
```

**Sem polimorfismo.** Não existem `target_type`, `target_id` nem `morphTo()`
nesta fase.

*Motivo:* hoje a aplicação tem exatamente **dois** destinos comprovados — uma
`Page` existente e uma URL customizada. `Product`, `Category`, `Brand`,
`Collection`, `Campaign` e busca pertencem a fases futuras ou sequer têm
contrato. Modelar a generalidade agora custaria o índice composto, a FK real
para `pages` e a legibilidade da consulta, em troca de flexibilidade para
entidades que ninguém sabe ainda como serão.

*Fronteira:* se um terceiro destino aparecer com contrato, a migração de
`page_id` para um alvo polimórfico é uma decisão própria, tomada com o caso real
na mão.

---

##### Destino `page` — vínculo por `Page.id`

```text
type = page   →   page_id != null   E   url = null
```

```text
menu_items.page_id  →  pages.id  →  ON DELETE RESTRICT
```

**Contrato herdado da F2.4**, agora resolvido:

```text
Page.id    = identidade estável
Page.slug  = endereço público mutável
```

`MenuItem` guarda `page_id`. **Nunca** o slug, a URL pública nem o path. Na
renderização:

```text
MenuItem.page_id  →  Page.id  →  slug atual  →  route('pages.show', [...])
```

Alterar o slug de uma página muda o endereço público **sem** exigir qualquer
atualização em `menu_items`.

> **Observação obrigatória sobre a FK:** `Page` usa `SoftDeletes`. A exclusão
> lógica **não** remove a linha e **não** dispara o `RESTRICT` — o vínculo
> continua existindo administrativamente. A FK protege apenas contra remoção
> física; quem impede o item de aparecer publicamente é o critério de
> publicabilidade, não o banco.

**Página em rascunho:** um item que aponta para uma `Page` com `status = draft`
**não aparece publicamente**, mas continua existindo no admin. O item não é
excluído automaticamente — publicar a página de volta deve restaurar a
navegação sem reconfiguração.

**Página soft-deleted:** o `MenuItem` permanece persistido e não aparece
publicamente. Seus filhos **não** são promovidos a outro nível: a configuração
administrativa é preservada como está.

---

##### Destino `url`

```text
type = url   →   url != null   E   page_id = null
```

A combinação ambígua `page_id != null` **e** `url != null` é recusada pelo
serviço. Dois destinos preenchidos significam que ninguém sabe para onde o link
vai.

O contrato da URL é o **mesmo já endurecido nos banners da F2.5**, e não uma
política nova:

```text
aceito     /contato
           /promocoes
           https://example.com
           http://example.com

recusado   //example.com          (protocol-relative)
           www.example.com        (sem esquema)
           \contato               (barra invertida)
           javascript:  data:  vbscript:  file:  ftp:
```

URL absoluta somente com esquema **HTTP/HTTPS** e host válido. A validação
**não inventa protocolo**: `www.example.com` não vira `https://www.example.com`,
porque adivinhar o esquema é escolher por quem digitou.

A regra autoritativa vive no `MenuService`; o Form Request apenas a antecipa,
como já fazem `BannerService::isSupportedLink()` e
`VisualIdentityService::isSupportedFavicon()`.

**Sem `target` e sem `rel` configuráveis** na F2.6: a renderização é um link
simples, sem `target="_blank"`, sem `rel` automático, sem JavaScript e sem
`onclick`.

---

##### Rótulo

`label` é **texto simples**, obrigatório, normalizado com `trim` e recusado
quando vazio ou só com espaços. HTML **não** é persistido.

Renderização com escape normal do Blade:

```blade
{{ $item->label }}
```

Nunca `{!! $item->label !!}` — nem para o rótulo, nem para a URL.

---

##### Estado

```text
Menu.is_active       BOOLEAN NOT NULL DEFAULT FALSE
MenuItem.is_active   BOOLEAN NOT NULL DEFAULT FALSE
```

Menu novo e item novo **nascem inativos**, salvo estado explicitamente
informado. Criar um registro não é publicá-lo: montar uma árvore de navegação
leva vários passos, e nenhum deles deve aparecer pela metade no site.

---

##### Ordenação

`sort_order` pertence ao **grupo de irmãos**, identificado por:

```text
(menu_id, parent_id)
```

Não existe ordem global do menu: comparar a ordem de um item raiz com a de um
neto não significa nada — é a mesma lógica de `sort_order` contextual à
`position` na F2.5.

```text
raiz                          filhos de "Produtos"
Produtos      1               Masculino   1
Quem somos    2               Feminino    2
Contato       3               Infantil    3
```

**Ordem determinística.** Toda consulta ordenada de irmãos usa:

```text
sort_order ASC, id ASC
```

`id` é o desempate: sem ele, dois irmãos de mesma ordem poderiam alternar entre
requisições.

**Sem `UNIQUE (menu_id, parent_id, sort_order)`.** A reordenação passa por
estados intermediários com empate, e a restrição quebraria justamente a operação
que ela pareceria proteger. Sua ausência **não** dispensa Service Layer nem
locking — é o serviço que garante a invariante.

**Novo item:** `MAX(sort_order dos irmãos) + 1`; grupo vazio começa em `1`. O
chamador **não** controla `sort_order` no CRUD normal.

**Atualização no mesmo pai:** alterar `label`, `type`, `page_id`, `url` ou
`is_active` sem mudar `parent_id` **preserva** o `sort_order`. A ordem só muda
por uma decisão sobre a ordem.

**Mudança de pai:** quando `parent_id` muda — inclusive para `null`, movendo ao
raiz — o item é **anexado ao fim do novo grupo de irmãos**. O número antigo
descrevia o lugar dele entre outros irmãos e, no novo grupo, não descreve nada.
A operação valida ciclo e pertencimento ao mesmo menu.

**Exclusão:** um item **sem filhos** é removido fisicamente. Lacunas **não** são
compactadas de imediato — `1, 2, 5, 8` continua válido, porque a ordem é
relativa e não uma contagem. Uma reordenação efetiva normaliza depois para
`1, 2, 3, 4`.

**Exclusão de item com filhos:** **recusada**, com erro de domínio compreensível.
A subárvore não é cascateada silenciosamente; o administrador remove ou
reposiciona os filhos primeiro.

**Sem `SoftDeletes`** em `Menu` e `MenuItem` nesta fase — e portanto sem
lixeira, `restore` ou `forceDelete`. A razão que os justifica em `Page` — manter
o slug reservado, porque é endereço público — não existe aqui: nem menu nem item
têm endereço próprio.

---

##### Índices

```text
INDEX (menu_id, parent_id, sort_order)
```

Cobre a consulta predominante — irmãos de um grupo, na ordem contratada — e
serve igualmente à leitura da árvore inteira de um menu pelo prefixo `menu_id`.

O `UNIQUE (code)` de `menus` é o segundo índice relevante, e é o mesmo que
sustenta a consulta pública por código.

Nenhum índice é criado em `label`, `url`, `created_at` ou `updated_at` sem uma
consulta que o justifique.

---

##### Concorrência

Operações que calculam ordem ou reordenam irmãos reutilizam o padrão já
comprovado na F2.5, sem inventar mecanismo novo:

```php
DB::transaction($callback, 3)
```

com `lockForUpdate()` sobre o conjunto relevante — o grupo de irmãos, não a
tabela.

Ambiente canônico de validação:

```text
MySQL 8.4 / REPEATABLE-READ
```

O isolamento **não** é fixado pela aplicação: vale o padrão do servidor. Ficam
fora: `Redis lock`, `GET_LOCK()`, `LOCK TABLES`, semáforo e
`UNIQUE (sort_order)`.

---

##### Camadas

```text
Controller  →  MenuService  →  Menu / MenuItem
```

O `MenuService` é a camada autoritativa: invariantes da árvore, atribuição de
ordem, exclusividade `page`/`url`, contrato da URL, imutabilidade de `code` e de
`menu_id`, e atomicidade. Controller e Form Requests antecipam a rejeição na
interface, mas nunca são a fonte da regra.

> **Repository não é necessário para a F2.6.** Não são criados `MenuRepository`,
> `MenuRepositoryInterface` nem `EloquentMenuRepository` — é a mesma decisão já
> tomada em F2.4, F2.7 e F2.5.

Responsabilidades que o contrato exige do serviço, sem fixar aqui os nomes
exatos dos métodos:

```text
criar / atualizar / excluir Menu
criar / atualizar / excluir MenuItem
mover item para cima / para baixo
reordenar um grupo de irmãos
resolver a árvore pública de um Menu por code
resolver a URL pública de um item
```

---

##### Consulta pública

A consulta pública é **por `Menu.code`** — e não por `id`, que é interno, nem
por `name`, que é editável. Para a integração comprovada desta fase, `main`.

Ela considera:

```text
Menu ativo
itens ativos e publicáveis
Pages relacionadas, já carregadas
ordem determinística em cada grupo de irmãos
```

**Critério de publicabilidade.** Um item é publicável quando:

```text
o Menu está ativo
E o item está ativo
E o destino é resolvível
E todos os seus ancestrais também são publicáveis
```

Destino `page` resolvível: a `Page` existe, **não** está soft-deleted e tem
`status = published`. A URL sai da página atual.

Destino `url` resolvível: o valor atende ao contrato seguro — e a persistência
de um valor inválido já é impedida pelo serviço.

**Visibilidade herdada.** Se um ancestral não é publicável, seus descendentes
também não são:

```text
pai inativo                        →  filhos ocultos
pai aponta para draft              →  filhos ocultos
pai aponta para Page soft-deleted  →  filhos ocultos
```

Os filhos **não** são promovidos para o nível superior. Promover mudaria a
navegação que o administrador montou sem que ele tenha pedido nada.

**Sem N+1 recursivo.** É proibido descer a árvore consultando o banco nível a
nível:

```text
SELECT raízes
SELECT filhos da raiz 1
SELECT filhos da raiz 2
SELECT netos...
```

A estratégia é carregar os itens do menu em um conjunto controlado de consultas,
carregar as `Pages` relacionadas junto, e **montar a árvore em memória**. A
recursão acontece sobre a `Collection` já carregada, não sobre o banco.

---

##### Cache

**Decisão:** nenhum cache de menu na F2.6.

A consulta pública vai ao banco pelo `MenuService`. Antes de cachear é preciso
estabilizar hierarquia, publicabilidade herdada, invalidação implícita e
resolução de destino — cachear uma árvore cuja visibilidade depende de `Page`,
de ancestrais e de dois estados independentes custaria definir invalidação para
cada um desses eixos, por um ganho que ninguém mediu.

*Fronteira:* cache futuro precisará definir chave, TTL, invalidação e
consistência após cada CRUD, cada reordenação e cada mudança de status de
`Page`. Fora desta fase enquanto não houver necessidade comprovada.

---

##### Integração inicial no storefront

A F2.6-C faz uma integração pública **mínima e real**, com um consumidor só:

```text
Menu.code = main  →  header do layouts.app
```

O layout público já reserva o espaço da navegação no cabeçalho, ao lado do link
de marca. Não são integrados `footer`, sidebar pública ou mega menu sem
requisito comprovado.

**Ausência do `main`.** Se o menu `main` não existir, ou existir inativo, ou não
tiver nenhum item publicável:

```text
o layout público continua respondendo normalmente
logo, link de marca e rodapé continuam funcionando
nenhum menu é renderizado — e nenhuma moldura vazia é emitida
```

Nenhum seeder cria o menu `main` só para satisfazer a view. Uma tela que
depende de um registro semeado quebra na primeira instalação limpa que não o
tiver.

**Como o menu chega ao layout.** O `AppServiceProvider` já mantém um View
Composer específico para `layouts.app` — é ele que hoje entrega `themeColors` e
`visualIdentity`. A F2.6-C amplia **o mesmo composer** com o menu resolvido pelo
`MenuService`.

Ficam recusados: `Menu::query()` dentro da Blade, `View::share` global e
middleware criado só para injetar o menu.

**Renderização.** Partial público dedicado — conceitualmente
`partials/main-navigation.blade.php` —, com um partial recursivo para os nós se
a árvore exigir. Escape normal do Blade em rótulo e URL; nenhum HTML arbitrário
persistido é impresso.

---

##### Administração

CRUD *server-side* na F2.6-B, no padrão Controller + Form Requests + Blade +
`MenuService`, sobre o layout administrativo da F2.2, sob o prefixo:

```text
/admin/menus
```

**Middleware:** somente `auth`, durante toda a Fase 2. Sem roles, permissions,
policies ou `Gate` — isso permanece na Fase 3.

A tela administra menu e item, hierarquia, estado ativo, destino `page`/`url` e
ordenação. A seleção da página de destino é *server-side* sobre as páginas
existentes, no mesmo padrão da seleção de mídia da F2.5 — sem modal genérico,
sem seletor global e sem AJAX.

O link **Menus** só entra na sidebar administrativa quando a rota existir de
fato. O princípio vigente no projeto continua valendo: link para funcionalidade
inexistente é caminho quebrado, e por isso ele **não** é antecipado neste
fechamento arquitetural.

---

##### Ordenação na interface — drag-and-drop

**Contrato preservado:** *drag-and-drop pertence somente à camada de interface*.
A ordem real é persistida por `sort_order`, nunca pelo componente visual. A UI
envia uma ordem; o `MenuService` valida e persiste.

**Fallback acessível obrigatório.** Mesmo que o arrastar seja implementado,
existe mecanismo equivalente e testável de **mover para cima** e **mover para
baixo** — a funcionalidade não pode depender exclusivamente de gesto de
arrastar, nem para quem usa teclado ou leitor de tela, nem para o teste
automatizado.

**Sem pacote novo.** O Alpine já vem embutido no Livewire 4 instalado no
projeto; `alpinejs` **não** é instalado separadamente, sob pena de duas
instâncias competirem. Se o arrastar exigir JavaScript, usa-se a infraestrutura
existente ou uma solução mínima comprovada.

---

##### Fora do escopo

Registrado explicitamente como **fora da F2.6**:

```text
menus por usuário, por role ou por tenant
mega menu
ícones, imagens ou mídia em item
banners dentro do menu
Product, Category, Brand ou Collection como destino
polimorfismo de destino
multilíngue
agendamento de publicação
analytics de clique
cache
API / mobile
target="_blank" configurável
rel configurável
HTML customizado no rótulo
CSS customizado por item
publicação por período
importação / exportação
```

---

##### F2.6-A — Domínio, persistência, hierarquia e Service Layer ✅ Concluída

**Concluída e validada em 2026-09-07.**

| Commit | Papel |
| --- | --- |
| `30df68e6ad90ef10997812df6d402b192fd17ff9` | `feat(menus): implementa dominio e persistencia da F2.6-A` |

- [x] Migration `menus` conforme o schema contratado
- [x] Migration `menu_items` conforme o schema contratado
- [x] Model `Menu`, sem `SoftDeletes`
- [x] Model `MenuItem`, sem `SoftDeletes`
- [x] Enum `MenuItemType` (`page`, `url`), persistido em coluna string
- [x] Relacionamentos `Menu → MenuItem`, `MenuItem → parent/children` e `MenuItem → Page`
- [x] FK `menu_id` com `restrictOnDelete()`
- [x] FK `parent_id` com `restrictOnDelete()`
- [x] FK `page_id` com `restrictOnDelete()`
- [x] Índice composto `(menu_id, parent_id, sort_order)`
- [x] `Menu.code` único, no formato canônico e imutável após a criação
- [x] Invariantes de destino: `page` exige `page_id`, `url` exige `url`, nunca ambos
- [x] Contrato de URL segura reaproveitado, recusando esquemas inseguros
- [x] Proteção contra ciclos, self-parent e pai de outro menu no `MenuService`
- [x] `menu_id` imutável no item após a criação
- [x] Ordenação por grupo de irmãos `(menu_id, parent_id)`, com `sort_order ASC, id ASC`
- [x] Atribuição do `sort_order` inicial anexando ao fim do grupo
- [x] Mudança de `parent_id` anexando ao fim do novo grupo
- [x] Exclusão recusada quando o item tem filhos
- [x] Exclusão transacional de `Menu` removendo os `MenuItems` das folhas para as raízes
- [x] `MenuService` como camada autoritativa
- [x] `lockForUpdate()` e `DB::transaction(..., 3)` nas operações de ordem
- [x] Factories de `Menu` e `MenuItem`, se os testes exigirem
- [x] Testes de domínio, persistência e Service Layer

Sem interface administrativa, sem consulta pública e sem alteração do layout.

**O que foi entregue**

O schema saiu como contratado, confirmado contra o MySQL real: as **três FKs
em `RESTRICT`**, o índice `(menu_id, parent_id, sort_order)`, `sort_order`
**sem default** e **nenhum** `UNIQUE` de ordem. O `MenuService` é a camada
autoritativa, com nove métodos públicos:

```text
createMenu()   updateMenu()   deleteMenu()
createItem()   updateItem()   deleteItem()
orderedSiblings()   isSupportedCode()   isSupportedUrl()
```

A exclusão de um menu remove a árvore **das folhas para as raízes**, em uma
transação, validando antes que ela seja fechada em si mesma; um ciclo gravado
direto no banco faz a operação falhar em vez de girar para sempre, e
`FOREIGN_KEY_CHECKS` nunca é desligado.

**Concorrência — medida com processos reais**

A ordem é atribuída sob uma **âncora de bloqueio na linha de `menus`**, tomada
antes de tudo, mais `lockForUpdate()` na leitura do `MAX`, dentro de
`DB::transaction(..., 3)`. A âncora existe porque um grupo de irmãos ainda
vazio não tem linha alguma para travar.

Quatro cenários — raiz vazio, raiz populado, grupo de filhos vazio e populado —
foram exercitados com **dois processos simultâneos de verdade**, 20 iterações
cada, em MySQL 8.4.11 sob `REPEATABLE READ`: sequência exata `1..N` nas 80
rodadas, sem nenhuma ordem duplicada. Os controles negativos mostraram que
**cada barreira sozinha já basta**, e que sem as duas a ordem duplica nos
quatro cenários — as duas são mantidas de propósito, e o registro dessa medição
está no docblock do serviço.

A atomicidade da exclusão foi provada com uma escrita parcial real: a primeira
folha é removida dentro da transação, uma falha é injetada logo em seguida e o
rollback do InnoDB devolve menu e árvore inteiros. Sem o `DB::transaction`, o
teste falha — a prova não é decorativa.

**Validação**

```text
foco F2.6-A                          153 testes /  389 assertions
regressões Page e Banner             331 testes /  828 assertions
suíte completa                       722 testes / 1972 assertions
suíte padrão (SQLite)                716 verdes + 6 MySQL-only ignorados
MySQL                                8.4.11 / REPEATABLE READ
qualidade                            Pint PASS; composer validate --strict PASS
                                     composer audit sem vulnerabilidades
                                     npm build PASS; git diff --check limpo
```

**Fora desta subfase:** Controller, Form Requests, views, rotas, sidebar,
reordenação administrativa, drag-and-drop, consulta pública, integração no
header, View Composer, cache, Repository, roles e policies — tudo permanece
com a F2.6-B e a F2.6-C.

##### F2.6-B — Administração, CRUD e ordenação ✅ Concluída

**Concluída e validada em 2026-09-08.**

| Commit | Papel |
| --- | --- |
| `503b7f14c4fe282bcde1a9d982f834464de906b1` | `feat(menus): implementa administracao e ordenacao da F2.6-B` |

- [x] Controller administrativo de menus e itens
- [x] Form Requests de criação e de atualização
- [x] Blades de listagem, criação e edição
- [x] Rotas administrativas sob `/admin/menus`, somente com `auth`
- [x] CRUD de `Menu`, com `code` imutável na edição
- [x] CRUD de `MenuItem`
- [x] Seleção *server-side* da `Page` de destino
- [x] Escolha do tipo de destino `page`/`url`, com validação antecipada
- [x] Gerenciamento da hierarquia, incluindo mover para o nível raiz
- [x] Alternância de `is_active` em menu e item
- [x] Mover para cima e mover para baixo dentro do grupo de irmãos
- [x] Reordenação persistida por `sort_order`, validada pelo `MenuService`
- [x] Drag-and-drop **não implementado** — requisito condicional dispensado; a
      ordenação oficial é por mover para cima/baixo (ver abaixo)
- [x] Sidebar e breadcrumbs, somente quando as rotas existirem
- [x] Feedback de sucesso e de erro
- [x] Testes administrativos

Sem roles, sem policies e sem pacote novo.

**Drag-and-drop: deliberadamente ausente**

O contrato pedia drag-and-drop **somente na camada de interface, se
implementado** — um requisito condicional, não uma entrega obrigatória. Ele
**não foi implementado**, e o item acima está marcado porque a condição foi
resolvida por decisão explícita, não porque exista arrastar e soltar na tela.

A interface oficial de ordenação desta subfase é **mover para cima / mover para
baixo**: dois botões por linha, sem JavaScript, no mesmo padrão já adotado pelos
banners na F2.5-B. Nas bordas do grupo o botão impossível vem desabilitado, e o
backend trata a operação como *no-op* caso a requisição chegue assim mesmo — a
interface esconde o impossível, mas não é ela a barreira. É a alternativa
acessível por teclado e sem script; drag-and-drop, se um dia entrar, será
acréscimo visual sobre esta mesma operação de domínio, nunca um caminho de
escrita paralelo.

**O que foi entregue**

Um único `MenuController` cobre menus e itens: o item não tem listagem própria,
não tem endereço público e não existe fora do menu, então a árvore, o formulário
de novo item e os controles de ordem moram todos na tela de edição do menu.
Toda escrita passa pelo `MenuService` — não há `Menu::create()`, cálculo de
ordem nem `update()` de `sort_order` na camada HTTP.

O serviço foi estendido **somente para a ordenação administrativa**, com três
métodos públicos novos:

```text
reorderSiblings()   moveItemUp()   moveItemDown()
```

`reorderSiblings()` é a operação autoritativa: bloqueia primeiro a linha do
menu, depois os irmãos, e **valida a sequência inteira antes da primeira
escrita**. O conjunto recebido precisa descrever exatamente o grupo
`(menu_id, parent_id)` — id repetido, inexistente, de outro menu, de outro pai,
conjunto incompleto ou com sobra são recusados. Só `sort_order` muda, e a
gravação **normaliza para `1..N`**, diferente da exclusão simples da F2.6-A, que
pode deixar lacunas. Subir e descer montam a nova sequência e terminam no mesmo
ponto de escrita, de modo que a regra não pode divergir entre as duas entradas.

**Rotas aninhadas e pertencimento**

`/admin/menus/{menu}/itens/{item}` resolve os dois parâmetros de forma
independente: um id de item válido de outro menu chegaria intacto à ação. O
pertencimento é conferido **explicitamente** no Controller, com `404`, e não por
`scopeBindings()` — a regra fica no código que a testa, e removê-la quebra
testes em vez de passar despercebida.

**Exceções de domínio viram feedback**

`InvalidArgumentException` e, na edição de item, `RuntimeException` — que
`guardNoCycle()` lança quando a cadeia de ancestrais já está corrompida no banco
— são convertidas em mensagens PT-BR com input preservado. Nenhuma exceção crua
chega à tela e nenhuma falha é silenciada; uma árvore inconsistente produz
recusa explicada, não erro 500.

**Validação**

```text
foco F2.6 (MySQL)                    242 testes /  695 assertions
foco F2.6 (SQLite)                   236 verdes + 6 MySQL-only ignorados
suíte completa (MySQL)               811 testes / 2277 assertions
suíte completa (SQLite)              805 verdes + 6 MySQL-only ignorados
mutations dirigidas                  7 aplicadas, 7 detectadas, 7 revertidas
qualidade                            Pint PASS; composer validate --strict PASS
                                     composer audit sem vulnerabilidades
                                     npm build PASS; git diff --check limpo
```

As mutations cobriram pertencimento cross-menu, `code` editável, `sort_order`
vindo do request, validação do conjunto em `reorderSiblings()`, pai de outro
menu, `auth` nas rotas e o tratamento do `RuntimeException` de árvore
inconsistente — cada uma derrubou o teste correspondente.

**Fora desta subfase:** consulta pública por `code`, integração do menu `main`
no header, View Composer público, filtro de publicabilidade, resolução pública
de `Page`, cache, Repository, roles e policies — tudo permanece com a F2.6-C.

##### F2.6-C — Consulta pública, integração e hardening ✅ Concluída

- [x] Consulta pública da árvore por `Menu.code`
- [x] Somente menu ativo é exposto
- [x] Somente itens ativos e publicáveis são expostos
- [x] Destino `page` resolvido por `Page.id`, apenas quando publicada
- [x] URL derivada do slug atual da `Page`, nunca de valor persistido no item
- [x] `Page` em rascunho não é renderizada
- [x] `Page` soft-deleted não é renderizada
- [x] Ancestral não publicável oculta seus descendentes, sem promovê-los
- [x] Ordem determinística em cada grupo de irmãos
- [x] Árvore montada em memória, sem N+1 recursivo
- [x] Integração do menu `main` no header do `layouts.app`
- [x] Ausência ou inatividade do `main` não quebra o layout
- [x] Escape seguro de rótulo e URL na Blade
- [x] Regressão da administração da F2.6-B
- [x] Regressão da hierarquia e da ordenação
- [x] Suíte completa verde (866 aprovados; 7 testes de concorrência MySQL ignorados no SQLite)
- [x] Hardening final de autorização, URLs e renderização pública

**Verificação final em 2026-11-02:** suíte completa aprovada com 866 testes e
2508 assertions; os sete testes ignorados exigem MySQL de testes para concorrência.
Pint, build Vite e `git diff --check` também foram aprovados. O usuário já havia
validado manualmente a vitrine em dispositivos móveis e tablet.

---

##### Critérios arquiteturais de aceite da F2.6 completa

Os critérios abaixo foram verificados pela implementação e pelos testes da
F2.6-A/B/C. A suíte integral passou em 2026-11-02; sete testes de concorrência
continuam pendentes porque exigem um banco MySQL de testes isolado.

- [x] O menu tem identidade técnica própria em `code`, único e imutável
- [x] Itens pertencem a um menu e pais pertencem ao mesmo menu
- [x] Ciclos na hierarquia são recusados pelo Service Layer
- [x] Destinos internos usam `page_id`; URL e `page_id` são exclusivos
- [x] URLs inseguras são rejeitadas
- [x] Ordenação determinística por grupo de irmãos
- [x] Novo item e mudança de pai mantêm a ordenação do grupo
- [x] Exclusão de item com filhos é recusada e exclusão de menu é atômica
- [x] Menus e itens inativos não são expostos publicamente
- [x] Páginas em rascunho ou removidas não são expostas
- [x] Slug atual da página determina a URL pública
- [x] Ancestral não publicável oculta seus descendentes
- [x] Árvore pública é montada sem N+1 recursivo
- [x] Menu `main` integrado ao header; sua ausência não quebra o layout
- [x] Blade escapa rótulos e URLs
- [x] Sem destino polimórfico ou cache prematuro
- [x] Suíte completa aprovada; concorrência MySQL segue pendente
- [x] Pint e build Vite aprovados
- [x] `git diff --check` aprovado

---

#### F2.7 — Biblioteca de Mídia ✅ Concluída

**Status:** ✅ **Concluída.** A F2.7 foi concluída integralmente em 2026-09-06:

- F2.7-A — domínio, persistência e storage — commit `8811b75`;
- F2.7-B — upload e processamento — commit `29fdacb`;
- F2.7-C — biblioteca administrativa e exclusão protegida — commit `eec2d6c`.

Com A, B e C implementadas e validadas, a F2.7 está encerrada. A dependência
técnica da F2.3-C e da F2.5 na biblioteca de mídia foi satisfeita, e a F2.3-C já
a consumiu: ela foi concluída em 2026-09-06, registrando `Logo do site` e
`Favicon do site` no `MediaUsageRegistry` sem que a F2.7 precisasse conhecê-los.
A F2.5 consumiu a biblioteca e foi concluída em 2026-09-07; a **F2.6** foi
concluída em 2026-11-02. Nenhum pacote
Composer adicional foi necessário.

> **Contrato arquitetural definido antes da implementação**, no mesmo formato
> adotado pela F2.4. As decisões desta seção foram fechadas em **2026-09-06**,
> sobre o HEAD `9ab0629`, por auditoria confrontando o contrato anterior com o
> repositório real: `composer.json`, `composer.lock`, `config/filesystems.php`,
> `.env.example`, `docker/Dockerfile`, `docker/php.ini`, `docker/nginx.conf`,
> `routes/web.php`, os models, services e Form Requests existentes, o layout
> administrativo e a **API realmente instalada** do Intervention Image.

**Objetivo:** centralizar upload, processamento e reuso de arquivos de imagem,
entregando às subfases seguintes uma **referência estável de mídia** em vez de
caminhos de arquivo espalhados por configurações e tabelas.

Não é um DAM (*digital asset manager*) e não é um gerenciador de arquivos: o
escopo é a biblioteca de imagens administrativas reutilizáveis.

---

##### Direção de dependência — preservada

```text
F2.7  →  F2.3-C   (logo e favicon)
F2.7  →  F2.5     (banners)
```

> **A F2.7 não depende da F2.3-C nem da F2.5.** A direção nunca se inverte: a
> biblioteca é infraestrutura e pode ser implementada, validada e encerrada com
> **zero consumidores existentes**.

Consequência direta e vinculante: nada nesta subfase menciona logo, favicon,
banner, produto ou categoria em código. Não há `Banner::`, `SiteSetting::` nem
`Product::` dentro do `MediaService`. Nenhum verificador de consumidor é
implementado aqui — os consumidores se registram quando existirem.

**Dependências:** F2.2 (layout e rotas admin) — satisfeita.

---

##### Fatos confirmados no repositório

A auditoria verificou o que o contrato anterior afirmava, em vez de repeti-lo.

**Intervention Image — já é dependência direta.**

```text
composer.json   "intervention/image": "^4.3"
composer.lock   4.3.2
```

**Nenhum pacote novo é necessário** e nenhum será instalado pela F2.7 — ao
contrário da F2.4-C, que precisou promover `league/commonmark` a dependência
direta. A biblioteca já está no `require`, e sua API já é usada diretamente
pela aplicação a partir daí.

**O *bridge* `intervention/image-laravel` NÃO está instalado.** Não existe
facade `Image`, não existe `config/image.php` e não há service provider do
pacote. Consequência: a F2.7 **instancia o `ImageManager` explicitamente**,
escolhendo o driver, e o registra no container se quiser injeção — não há atalho
de facade a usar, e inventar um exigiria instalar um pacote que o contrato não
pede.

**API real da versão 4.3.2** — verificada no código instalado e exercitada no
container, não deduzida de versões anteriores:

```text
new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class)
ImageManager::usingDriver(...)
$manager->decode(...) | decodeBinary(...) | decodePath(...) | decodeSplFileInfo(...)
$image->orient()
$image->scaleDown(width, height)
$image->width() | height()
$image->encode(EncoderInterface)
```

> `ImageManager::gd()`, `ImageManager::imagick()` e `Image::make()` **não
> existem** na 4.3.2. São API de versões anteriores ou do *bridge* Laravel, e
> documentá-las produziria código que não compila.

**Filesystem — confirmado em `config/filesystems.php`:** discos `local`,
`public` e `s3`; `public` com `root = storage_path('app/public')`,
`visibility = public` e `url` derivada de `APP_URL`; e o link simbólico
`public/storage → storage/app/public` declarado em `links`.

A F2.7 **reutiliza o Laravel Filesystem**. Nenhuma arquitetura paralela de
arquivos, nenhum acesso direto a `file_put_contents`, `move_uploaded_file` ou
`public_path()`.

**Limites de infraestrutura já suficientes:** `docker/php.ini` define
`upload_max_filesize = 100M` e `post_max_size = 100M`, `memory_limit = 512M`, e
`docker/nginx.conf` define `client_max_body_size 100M`. O limite de upload da
F2.7 é, portanto, **decisão de aplicação** e cabe com folga na infraestrutura
atual — nenhuma alteração de `docker/` é necessária por causa do tamanho.

---

##### Pré-requisitos de ambiente — dois, ambos reais

A auditoria encontrou duas condições de ambiente que **não estão satisfeitas
hoje** e que a implementação precisa tratar. Nenhuma delas é resolvida nesta
execução documental.

**1. `public/storage` não existe.**

```text
public/storage        →  ausente no host e dentro do container
.gitignore            →  /public/storage (versionar o link seria errado)
docker/entrypoint.sh  →  não cria o link
```

`Storage::disk('public')->url()` já devolve a URL correta —
`http://localhost/storage/media/...`, confirmado no container —, mas **sem o
link ela responde 404**.

**Decisão — gate operacional da F2.7-A.** O filesystem **não** é redesenhado e
**não** se cria rota própria para servir arquivos: a configuração do Laravel já
prevê o link em `config/filesystems.php`. O que falta é executá-lo:

```bash
php artisan storage:link
```

ou o equivalente idempotente exigido pelo ambiente. Precisa ficar documentado no
README/INSTALACAO_RAPIDA no momento da implementação.

**Critério de aceite operacional — quatro passos, no Docker real:**

```text
1. escrever um arquivo de prova no disk public
2. resolver a URL via Storage::disk('public')->url(...)
3. confirmar acesso HTTP ao arquivo por /storage/...
4. remover o arquivo de prova
```

> **`Storage::fake('public')` é adequado aos testes unitários e de feature de
> storage, mas não comprova que o symlink público existe em uma instalação
> real.** O *fake* substitui o disco inteiro: a suíte fica verde com o link
> ausente.

Por isso este gate é **verificação no ambiente Docker real durante a
implementação da F2.7-A**, e não um teste automatizado. O `storage:link` **não
é executado por esta auditoria** — alterar o ambiente estaria fora do escopo
documental; aqui apenas se documenta o contrato.

**2. Na auditoria arquitetural inicial, o GD da imagem então vigente não
suportava WebP.**

Verificado por `gd_info()` no container `app`:

```text
JPEG Support = true
PNG  Support = true
GIF  Read/Create Support = true
WebP Support = false
AVIF Support = false
```

A causa está em `docker/Dockerfile`, que configura
`docker-php-ext-configure gd --with-freetype --with-jpeg` e instala
`libpng`/`libjpeg-turbo`/`freetype`, **sem `libwebp`**. Imagick não está
instalado. Naquele estado do ambiente, tentar codificar WebP falhava de forma
dura:

```text
Error: Call to undefined function Intervention\Image\Drivers\Gd\Encoders\imagewebp()
```

É um `Error` do PHP, não uma exceção do Intervention — ou seja, **não seria
capturado** por um `catch (Throwable)` mal posicionado nem produziria erro de
validação amigável.

**Decisão — quem satisfaz o gate: a própria F2.7-B.**

> O WebP **faz parte do escopo planejado da F2.7-B**, e sua aceitação depende de
> uma alteração explícita de infraestrutura **executada dentro da própria
> F2.7-B**. Não é uma condição externa, delegada a outra fase ou deixada sem
> dono: é uma tarefa da subfase, com verificação obrigatória.

> **Estado: ✅ gate cumprido nos quatro passos em 2026-09-06**, pela F2.7-B
> (commit `29fdacb`). O texto abaixo é preservado como contrato — é ele que
> define o que precisava ser comprovado, e continua valendo para qualquer
> ambiente novo em que a imagem seja reconstruída.

**Gate técnico da F2.7-B — quatro passos, nesta ordem:**

```text
1. Docker fornece as bibliotecas de build/runtime necessárias ao WebP
2. GD é recompilado com suporte a WebP
3. o ambiente comprova gd_info()['WebP Support'] === true
4. uma codificação WebP real pelo Intervention Image passa
```

**Enquanto os quatro passos não estiverem satisfeitos, `image/webp` NÃO pode ser
aceito pelo upload** — não entra na lista de MIME válidos, não chega ao
*encoder*, e o contrato registra a redução. Aceitar um formato que quebra em
execução seria pior do que não oferecê-lo.

**JPEG e PNG não dependem deste gate** e são aceitos desde o primeiro dia da
F2.7-B. Nada mais muda: **GIF permanece rejeitado**, **SVG permanece fora do
escopo**, e **não há conversão automática entre formatos** — o gate decide
apenas se `image/webp` é um formato de *entrada* aceitável.

A alteração de `docker/` pertenceu à implementação da F2.7-B — a auditoria
documental apenas a especificou. Ela foi executada em 2026-09-06, num diff de
três linhas: `libwebp` no runtime, `libwebp-dev` nas build deps e `--with-webp`
no `docker-php-ext-configure gd`.

---

##### Identidade — decisão fundamental

> **`Media.id` é a identidade interna estável da mídia. Caminho, nome físico e
> URL são representações do armazenamento, e não identidade.**

**Decisão:** `BIGINT` autoincremental, via `$table->id()`, seguindo a convenção
já usada por `users`, `site_settings` e `pages`.

**Motivo:** nenhum requisito atual justifica divergir da convenção. UUID e ULID
resolvem geração distribuída, ocultação de cardinalidade em URL pública e
inserção sem *round-trip* — e a mídia não tem nada disso: é criada por um único
banco, referenciada apenas por rotas administrativas e nunca exposta por
identificador em URL pública. Introduzir UUID aqui seria inventar um requisito.

**Consequência:** consumidores referenciam a mídia por `media_id → media.id`.

```text
Banner / configuração / outro consumidor
        ↓
     media_id
        ↓
     Media.id
```

e **nunca**:

```text
consumidor  →  "/storage/media/2026/09/01J.....webp"
```

**Fronteira:** trocar o disco, reorganizar a estrutura de pastas ou migrar para
S3 no futuro não invalida nenhuma referência existente, porque nenhuma
referência guarda caminho.

---

##### Schema de `media`

O model `Media` resolve a tabela `media` automaticamente — confirmado:
`Str::plural('Media') === 'Media'` e o nome de tabela derivado é `media`, não
`medias`. Nenhum `$table` explícito é necessário, embora declará-lo seja
inofensivo.

```text
media

id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
disk           VARCHAR(32)   NOT NULL
path           VARCHAR(255)  NOT NULL
original_name  VARCHAR(255)  NOT NULL
mime_type      VARCHAR(128)  NOT NULL
size           INT UNSIGNED  NOT NULL   -- bytes do arquivo armazenado
width          INT UNSIGNED  NOT NULL   -- pixels do arquivo armazenado
height         INT UNSIGNED  NOT NULL   -- pixels do arquivo armazenado
created_at
updated_at

UNIQUE (disk, path)
```

**`extension` foi removida do contrato.**
*Decisão:* não existe coluna `extension`.
*Motivo:* ela seria a terceira fonte da mesma informação. O nome físico é
gerado pelo sistema e sua extensão é escolhida pelo *encoder* a partir do
formato de saída, que já está em `mime_type`; a extensão real está no `path` e
sai de `pathinfo($media->path, PATHINFO_EXTENSION)` sem ambiguidade. Três
fontes divergem na primeira mudança; duas já bastam.
*Consequência:* consultas por extensão passam a ser consultas por `mime_type`.
*Fronteira:* se algum dia existir um tipo cuja extensão não seja derivável do
MIME, a coluna volta com justificativa própria.

**`width` e `height` são `NOT NULL`, não *nullable*.**
*Decisão:* dimensões obrigatórias.
*Motivo:* *nullable* só faz sentido se a biblioteca aceitar arquivos sem
dimensão. A primeira versão aceita **exclusivamente imagens raster**, e o
pipeline sempre produz uma imagem decodificada — se não produzir, não existe
registro. Uma coluna *nullable* que nunca recebe `null` é um convite a
consumidores defensivos sem motivo.
*Consequência:* admitir no futuro um tipo sem dimensões (SVG, PDF) exige
migration e decisão explícita — que é exatamente o efeito desejado.

**`size` é `INT UNSIGNED`, não `BIGINT`.**
*Decisão:* `unsignedInteger`, capaz de 0 a 4.294.967.295 bytes (~4 GB).
*Motivo:* o contrato limita o upload a 5 MB e a biblioteca é de imagens; um
`BIGINT` aqui reservaria o dobro do espaço para uma faixa que o próprio
contrato torna inalcançável.
*Consequência:* elevar o limite acima de 4 GB — o que exigiria mudar tudo o
mais nesta subfase — pediria também esta migration.

**`UNIQUE (disk, path)`.**
*Decisão:* índice único composto.
*Motivo:* mesma filosofia já adotada em `pages.slug` — o serviço gera um nome
com componente aleatório e verifica, mas **só o banco fecha a corrida** entre
gerar e inserir. Dois registros apontando para o mesmo arquivo produziriam uma
exclusão que apaga o arquivo do outro.
*Custo:* `(32 + 255) × 4` bytes em utf8mb4 = 1.148 bytes, dentro do limite de
3.072 bytes de índice do InnoDB no MySQL 8.4.

**Nenhum índice adicional.**
A ordenação padrão da biblioteca é `id DESC` (ver *Consulta e paginação*), que
usa a chave primária. Não há `index` em `created_at`, `mime_type` nem
`original_name`: não existe consulta que os filtre no escopo desta subfase.

**`timestamps()` mantidos** por consistência com `pages` e `site_settings`,
ainda que a mídia seja imutável após a criação — `updated_at` normalmente será
igual a `created_at`.

**Explicitamente fora do schema**, por ausência de requisito concreto:

```text
extension    metadata JSON   folder_id   collection   status
caption      title           alt_text    user_id      uuid       hash
deleted_at   disk_url        variants    parent_id
```

- `alt_text` e `caption`: texto alternativo é propriedade **do uso**, não do
  arquivo — a mesma imagem descreve coisas diferentes num banner e num logo.
  Quando um consumidor real precisar, ele decide onde guardar.
- `hash`: serviria para deduplicação, que ninguém pediu.
- `user_id`: autoria depende da Fase 3.
- `folder_id`, `collection`, `status`: organização e ciclo de vida que o
  contrato atual não tem.
- `deleted_at`: ver *SoftDeletes*.

---

##### Disk e path

**Disk — decisão:** `public` na implementação inicial, definido em **um único
lugar** (constante do `MediaService`), e **persistido em cada registro**.

*Motivo:* o disco padrão da aplicação é `local`
(`.env.example` → `FILESYSTEM_DISK=local`), e no Laravel 12 o disco `local`
aponta para `storage/app/private`. Confiar no padrão colocaria as imagens num
diretório privado, servido apenas por rota autenticada — o oposto do que a
biblioteca precisa. O disco é, portanto, **sempre explícito**, nunca herdado.

*Motivo de centralizar:* espalhar o literal `'public'` por Service, Controller,
Blade e testes faz uma futura troca de disco virar caça ao literal. Uma
constante no `MediaService` resolve, no mesmo espírito em que o `ThemeService`
concentra chaves e defaults — **sem** criar `config/media.php` nem variável de
ambiente nova, que seriam configuração antes de haver o que configurar.

*Motivo de persistir:* `media.disk` guardado por registro é o que permite uma
migração futura de backend sem reescrever histórico. Registros antigos
continuam resolvendo pelo disco em que foram gravados.

*Consequência:* leitura e exclusão sempre usam `$media->disk`, nunca a
constante.

**S3 não é implementado nesta fase.** O disco existe em `config/filesystems.php`
desde o esqueleto do Laravel, sem credenciais e sem uso. A arquitetura apenas
**não impede** a migração; não a executa e não a testa.

**Path — decisão:**

```text
media/{YYYY}/{MM}/{nome-gerado}.{ext}
```

Exemplo:

```text
media/2026/09/01K4T7WQZ8N3B6MJX5F2VHRA9DC.jpg
```

*Motivo do particionamento por ano/mês:* mantém a quantidade de entradas por
diretório limitada e previsível, torna o armazenamento navegável e não depende
de nenhum dado controlado pelo usuário.

*Motivo de `{ext}` vir da saída:* a extensão é derivada do **formato
efetivamente codificado**, não da extensão enviada pelo cliente.

**Nome físico — decisão:** gerado pelo sistema, opaco, com componente
aleatório — um ULID (`Str::ulid()`) atende: 26 caracteres, alfabeto
`[0-9A-HJKMNP-TV-Z]`, ordenável por tempo, sem colisão prática.

> O ULID aqui é **nome de arquivo**, não identidade. A identidade continua sendo
> `Media.id`. Nenhum consumidor referencia o nome.

*O nome enviado pelo usuário nunca compõe o path* — nem cru, nem *slugificado*.

```text
"Minha Logo Final (2).PNG"   →  apenas metadado em original_name
```

*Motivo:* qualquer derivação do nome do usuário reintroduz três problemas de
uma vez — colisão entre uploads homônimos, caracteres problemáticos no sistema
de arquivos e superfície de *path traversal*. Um nome gerado não tem nenhum dos
três, e o nome original continua disponível para o administrador reconhecer o
arquivo na grid.

*Fronteira:* `original_name` é texto controlado pelo usuário. É escapado ao ser
exibido, é truncado ao limite da coluna e **nunca** é usado para montar caminho,
URL, cabeçalho ou nome de download.

---

##### URL — derivada, nunca persistida

**Decisão:** não existe coluna de URL.

```php
Storage::disk($media->disk)->url($media->path)
```

*Motivo:* URL é função do disco e da configuração (`APP_URL`, `AWS_URL`,
domínio, CDN futura). Persisti-la congelaria o valor de um ambiente e faria
todo registro antigo apontar para o lugar errado assim que qualquer um deles
mudasse.

*Consequência:* trocar `APP_URL` ou o disco corrige toda a biblioteca de uma
vez, sem migration de dados.

*Fronteira:* a derivação depende do link `public/storage` existir — ver
*Pré-requisitos de ambiente*.

*Nota operacional:* `docker/nginx.conf` já serve `png|jpg|jpeg|gif|ico|svg` com
`expires 30d` e `Cache-Control: public, immutable`. Isso é **seguro** com o
contrato de nome adotado, porque um path nunca é reescrito: cada upload gera um
nome novo, e a exclusão não recicla o anterior. `webp` não está nessa regex de
cache agressivo. Como o gate da F2.7-B já foi cumprido, arquivos WebP são hoje
servidos pelo `location /`, de forma funcional, porém sem o `Cache-Control:
public, immutable` de 30 dias aplicado aos formatos listados nessa regex.
Ajustar a lista é opcional e pertence à implementação, não a este contrato.

---

##### Tipos de arquivo aceitos

A biblioteca chama-se "de mídia", mas os consumidores conhecidos da Fase 2 —
logo, favicon e banners — são todos **imagens visuais**. A primeira versão é
restrita a **imagens raster**:

| Tipo | MIME | Decisão |
| --- | --- | --- |
| JPEG | `image/jpeg` | ✅ aceito |
| PNG | `image/png` | ✅ aceito |
| WebP | `image/webp` | ⚠️ **só é aceito depois do gate técnico da F2.7-B** (ver abaixo) |
| GIF | `image/gif` | ❌ rejeitado nesta versão |
| SVG | `image/svg+xml` | ❌ fora do escopo inicial |
| AVIF, HEIC, BMP, TIFF, ICO | — | ❌ fora |
| PDF, ZIP, Office, vídeo, áudio | — | ❌ fora |

**WebP — aceito somente depois do gate técnico da F2.7-B.**
*Decisão:* `image/webp` pertence ao escopo planejado da F2.7-B, mas **não é
aceito enquanto os quatro passos do gate não estiverem cumpridos** — bibliotecas
no Docker, GD recompilado, `gd_info()['WebP Support'] === true` comprovado e uma
codificação WebP real passando pelo Intervention. O gate é responsabilidade da
própria F2.7-B, não de terceiros. Detalhamento em *Pré-requisitos de ambiente*.
*Consequência:* até lá, um upload `image/webp` é **rejeitado pela validação**,
como qualquer outro tipo não suportado — nunca aceito para falhar depois no
*encoder*.
*Fronteira:* **JPEG e PNG não dependem deste gate.**

**GIF — decisão explícita: rejeitado.**
*Motivo:* o GD do container lê e cria GIF, e o Intervention traz
`intervention/gif`, então a rejeição **não** é uma limitação técnica — é uma
decisão de contrato. Aceitar GIF obrigaria a decidir agora o que fazer com
animação: preservar todos os quadros (e então o *resize* e a compressão precisam
valer quadro a quadro, com custo de memória multiplicado), achatar para o
primeiro quadro (e entregar silenciosamente algo diferente do que foi enviado)
ou rejeitar apenas os animados (validação que exige inspecionar a estrutura do
arquivo). Nenhum consumidor conhecido precisa de animação.
*Consequência:* GIF é rejeitado na validação, com mensagem clara, e **não** é
aceito por omissão.
*Fronteira:* se um requisito real de animação aparecer, o GIF entra com política
de animação própria — não como efeito colateral.

**SVG — decisão explícita: fora do escopo inicial.**
*Motivo:* SVG é um documento XML que pode conter `<script>`, `<foreignObject>`,
entidades externas e referências remotas. Tratá-lo como "mais um formato de
imagem" o serviria diretamente do domínio da loja, com XSS armazenado como
resultado. Um SVG seguro exige contrato próprio — sanitização dedicada,
possivelmente servir com `Content-Disposition`/CSP específicos — que não é o
contrato de imagem raster desta subfase. O GD, além disso, não decodifica SVG:
não há sequer pipeline em que ele caiba hoje.
*Consequência:* upload de SVG é rejeitado pela validação de MIME.
*Fronteira e risco residual reconhecido:* favicons modernos costumam ser
`.ico` ou `.svg`. Com este contrato, a **F2.3-C terá apenas PNG** como formato
de favicon vindo da biblioteca. PNG é aceito por todos os navegadores atuais
via `<link rel="icon" type="image/png">`, então a F2.3-C é viável — mas se ela
exigir `.ico` ou `.svg`, isso será um requisito **novo**, dela, e reabrirá esta
decisão com justificativa própria. A F2.7 não antecipa esse requisito.

**Validação por MIME real, não por extensão.**
*Decisão:* o tipo aceito é decidido pelo conteúdo do arquivo, validado no
servidor.
*Motivo:* a extensão e o `Content-Type` do formulário são fornecidos pelo
cliente e podem mentir. `arquivo.php` renomeado para `arquivo.jpg` precisa ser
rejeitado.
*Como:* regras `image` + `mimetypes:` do Laravel, que usam a detecção de
`fileinfo` (extensão confirmada carregada no container) sobre o arquivo
temporário. `mimes:` sozinho não basta — ele decide por extensão.
*Reforço:* mesmo passando na validação, o arquivo ainda precisa ser
**decodificado com sucesso** pelo Intervention. Um arquivo que não decodifica
não vira mídia. Essa é a segunda barreira, e a decisiva.

---

##### Limite de upload

**Decisão:** **5 MB por arquivo**, validado na aplicação (`max:5120`, em KB).

*Motivo:* cabe com folga nos consumidores conhecidos — um logo é da ordem de
dezenas de KB, um favicon menos ainda, e um banner de 2000 px em JPEG q85 fica
tipicamente entre 200 e 800 KB. Ao mesmo tempo, 5 MB acomoda o que o
administrador realisticamente carrega como *entrada*: uma foto de celular ou um
PNG exportado de ferramenta de design.

*Fronteira:* o limite é sobre o **arquivo enviado**, antes do processamento. O
arquivo armazenado costuma ser sensivelmente menor, e `media.size` registra o
armazenado, não o enviado.

*Não é limite de infraestrutura:* PHP e nginx aceitam 100 MB. Recusar acima de
5 MB é decisão de produto, e o erro precisa ser de validação amigável — não um
413 do nginx nem um POST truncado pelo PHP.

**Guarda adicional de dimensões de entrada.**
*Decisão:* rejeitar imagens acima de **6000 × 6000 px** na validação, antes de
decodificar.
*Motivo:* isto é uma proteção contra *decompression bomb*, e é independente do
limite de bytes. O GD decodifica para bitmap cru a ~4 bytes por pixel, e uma
imagem de 12.000 × 12.000 px cabe folgadamente em 5 MB comprimida — o limite de
bytes, sozinho, não limita pixels.
*Como:* a regra `dimensions:max_width=6000,max_height=6000` lê apenas o
cabeçalho da imagem (via `getimagesize`), sem decodificá-la — barato e anterior
ao risco.

> **Por que 6000 e não 8000.** O buffer decodificado **não é o único consumo de
> memória da requisição**. Durante o processamento coexistem, em graus variados:
> o buffer decodificado, as estruturas internas do GD, o resultado de
> `orient()`, a imagem redimensionada, o *encoder* e o binário de saída — além
> do próprio runtime de PHP, Laravel e Intervention. Uma conta de pico único
> (`8000 × 8000 × 4 ≈ 256 MB`) **não é prova suficiente de segurança** contra o
> `memory_limit = 512M`, porque trata como isolado um consumo que é
> concorrente. 6000 × 6000 reduz o pico do buffer a ~144 MB e deixa margem real
> para tudo o mais que vive na mesma requisição.

*Consequência:* 6000 × 6000 px continua muito acima da necessidade concreta dos
consumidores conhecidos — logo, favicon e banners —, cuja saída é limitada a
2000 px no maior lado de qualquer forma.

**Contrato de upload, consolidado:**

```text
arquivo enviado  ≤ 5 MB
largura          ≤ 6000 px
altura           ≤ 6000 px
saída            ≤ 2000 px no maior lado
proporção preservada
sem upscale
```

**Upload único — decisão:** `1 request → 1 arquivo`. Sem upload múltiplo, sem
*drag-and-drop*, sem envio assíncrono. Um único arquivo mantém a semântica de
falha trivial: ou a requisição criou uma mídia, ou não criou nenhuma. Upload
múltiplo forçaria decidir agora o que fazer quando 3 de 5 arquivos falham.

---

##### Processamento de imagem

"Processamento/compressão" é substituído por comportamento testável. O pipeline
é **único** e vale para todo upload aceito:

```text
UploadedFile
   → decodifica (Intervention, driver GD)
   → orient()                      corrige orientação a partir do EXIF
   → scaleDown(2000, 2000)         reduz se preciso; nunca amplia
   → encode(<encoder do formato de origem>)
   → grava no disco
   → mede size/width/height do RESULTADO
```

**Dimensão máxima — decisão:** maior lado ≤ **2000 px**, proporção preservada.

*Motivo:* 2000 px cobre um banner *full-width* em telas de alta densidade sem
guardar arquivos de câmera. Verificado no container com a API instalada:

```text
4000 × 1000  →  2000 × 500     (redimensionada, proporção preservada)
2000 × 2000  →  2000 × 2000    (exatamente no limite: inalterada)
 300 ×  200  →   300 × 200     (menor que o limite: sem upscale)
```

**Upscale — decisão:** nunca. `scaleDown()` só reduz; ampliar uma imagem
pequena inventaria pixels e aumentaria o arquivo sem acrescentar informação. É
a razão de o contrato usar `scaleDown()` e **não** `scale()` ou `resize()`.

**Orientação — decisão:** `orient()` aplicado **antes** de medir e redimensionar.

*Motivo:* fotos de celular chegam com a rotação em metadado EXIF. Sem
`orient()`, `width()`/`height()` reportariam os lados trocados, o *resize*
usaria o eixo errado e a imagem sairia deitada. A extensão `exif` está carregada
no container — confirmado.

*Consequência:* após `orient()` a rotação está aplicada aos pixels, e o EXIF
deixa de ser necessário. A recodificação descarta os metadados originais,
inclusive **GPS** — efeito colateral desejável de privacidade, já que a mídia é
servida publicamente.

**Encoding por formato — o formato é preservado, não convertido.**

| Formato de entrada | Encoder | Parâmetros |
| --- | --- | --- |
| JPEG | `JpegEncoder` | `quality: 85` |
| WebP | `WebpEncoder` | `quality: 85` — **só depois do gate técnico da F2.7-B** |
| PNG | `PngEncoder` | **sem parâmetro de qualidade** |

> **Correção de contrato:** "qualidade ≈ 85" **não se aplica ao PNG**. O
> `PngEncoder` da versão 4.3.2 recebe apenas `interlaced` e `indexed` — não
> existe `quality`. PNG é um formato sem perdas, e o único botão disponível
> seria `indexed: true`, que quantiza para 256 cores.

**Decisão para PNG:** `PngEncoder` com os padrões (`interlaced: false`,
`indexed: false`).
*Motivo:* `indexed: true` destruiria gradientes e transparência suave — que é
exatamente o caso de um logo, o primeiro consumidor previsto.
*Consequência, declarada sem eufemismo:* para PNG, "compressão" significa apenas
o ganho do redimensionamento e da recodificação. Um PNG fotográfico grande
continuará grande. A alternativa — converter PNG em JPEG — é rejeitada abaixo.

**Conversão de formato — decisão: não há.**
*Motivo:* converter tudo para JPEG destruiria o canal alfa, e um logo sobre
fundo transparente viraria um logo sobre fundo preto — quebrando o consumidor
mais provável. Converter tudo para WebP seria atraente em tamanho, mas depende
do gate técnico da F2.7-B e surpreenderia o administrador, que
receberia de volta um formato diferente do que enviou.
*Consequência:* `media.mime_type` do registro é sempre igual ao MIME validado
na entrada.
*Fronteira:* conversão automática pode ser reavaliada quando houver medida real
de custo de armazenamento ou banda — não por antecipação.

**Transparência — decisão:** preservada, como consequência de não haver
conversão. PNG e WebP mantêm o canal alfa; JPEG não tem alfa e nunca é o destino
de uma imagem que tinha. A pergunta "o que fazer com transparência ao converter
para JPEG" **não existe** neste contrato.

**Imagem menor que o limite — decisão:** ainda assim é decodificada, orientada e
recodificada.
*Motivo:* o pipeline precisa ser de caminho único. Recodificar é o que garante
que o arquivo armazenado é uma imagem válida, com orientação aplicada, sem
metadados do original, e cujas `size`/`width`/`height` gravadas descrevem
exatamente o que está no disco.
*Consequência, declarada:* um JPEG pequeno já otimizado a q95 pode sair
ligeiramente menor e um pouco mais suave; um já salvo a q60 pode sair
ligeiramente maior. Aceita-se essa variação em troca de um único caminho de
código e de um registro que nunca mente sobre o arquivo.

**Original × versão processada — decisão: apenas a versão processada é
armazenada.**
*Motivo:* nenhum consumidor conhecido precisa do original; guardá-lo dobraria o
armazenamento e criaria um segundo ciclo de vida sem dono — quem o exclui,
quando, e o que acontece se ele sumir e a derivada não.
*Consequência, declarada sem eufemismo:* **o upload é irreversível.** O arquivo
original do administrador não é recuperável a partir da biblioteca, e a
interface administrativa deve dizê-lo. Reprocessamento futuro **não é
prometido** — não há de onde reprocessar.
*Fronteira:* nada de *thumbnails* múltiplos, *responsive images*, variantes,
derivados, conversão assíncrona ou pipeline de filas. A grid administrativa
exibe a própria imagem, restringida por CSS.

---

##### SoftDeletes — decisão: não

**Decisão:** `Media` **não** usa `SoftDeletes`. Não há `deleted_at`.

*Motivo:* `SoftDeletes` obrigaria a definir agora lixeira, `restore`, política de
retenção do arquivo físico, `purge`, e — o pior — a semântica de uma mídia
"excluída mas ainda referenciada". Nada disso está no contrato.

*Contraste com `Page`, que usa `SoftDeletes`:* lá, o motivo é concreto e
documentado — o `slug` é endereço público e precisa continuar **reservado**
depois da exclusão, para que uma URL antiga não passe a servir outro conteúdo.
A mídia não tem esse problema: seu path é opaco, gerado e **nunca reciclado**.
O motivo que justifica `SoftDeletes` em `pages` simplesmente não existe aqui.

*Agravante:* uma mídia soft-deleted cujo arquivo já foi apagado seria um
registro que mente — e obrigaria toda consulta e todo verificador de uso a
decidir se a considera ou não.

*Consequência:* a exclusão da F2.7 é exclusão real, do registro e do arquivo, e
só acontece quando a mídia **não está em uso**.

---

##### Camadas

```text
Admin Controller
      ↓
Form Request
      ↓
MediaService
      ↓
Media (Eloquent)  ·  Laravel Filesystem  ·  Intervention Image
```

Controller fino, no padrão já estabelecido por `PageController`: nenhuma regra
de negócio, nenhum acesso direto ao Eloquent, nenhum `Storage::` e nenhum
`ImageManager` na camada HTTP.

**`MediaService` — superfície planejada:**

```text
paginate(int $perPage = 24): LengthAwarePaginator
url(Media $media): string
store(UploadedFile $file): Media
delete(Media $media): void
```

Distribuídas entre as subfases: `paginate()` e `url()` na F2.7-A, `store()` na
F2.7-B, `delete()` na F2.7-C. Assinaturas exatas são decisão da implementação;
o contrato é o comportamento.

O `MediaService` pode usar Eloquent diretamente, como fazem `PageService`,
`SiteSettingService` e `ThemeService`.

> **Repository não é necessário para a F2.7.**

Não serão criados `MediaRepository`, `MediaRepositoryInterface` nem
`EloquentMediaRepository`. As consultas previstas são uma listagem paginada e
uma busca por chave primária; um repositório aqui seria abstração prematura,
pela mesma diretriz já aplicada à F2.4.

**Exceção de domínio — decisão:** uma exceção dedicada para mídia em uso,
conceitualmente `MediaInUseException`.
*Motivo:* diverge do precedente da F2.4, que usa `InvalidArgumentException` para
violação de contrato — e diverge com razão. O argumento passado a `delete()` é
perfeitamente válido; o que impede a operação é o **estado** do sistema. Além
disso, o Controller precisa distinguir *este* caso para exibir a mensagem certa,
e capturar `RuntimeException` genérica engoliria erros não relacionados.
*Consequência:* o Controller captura exatamente essa exceção e devolve mensagem
administrativa; qualquer outra falha continua propagando.

---

##### Mídia em uso — a decisão central

O critério que justifica esta subfase existir separada é **"excluir mídia em uso
é impedido"**. A dificuldade não é a checagem: é implementá-la **sem que a
infraestrutura conheça seus consumidores**.

> **Proibido:** `MediaService` referenciar `Banner`, `SiteSetting`, `Product`,
> `Category` ou qualquer consumidor. Isso inverteria a direção de dependência e
> faria a F2.7 depender de módulos que ainda não existem.

**Decisão: um registro de verificadores, pequeno e concreto — não uma
hierarquia de interfaces.**

Conceitualmente, uma única classe (nomeação final segundo a convenção do
projeto, por exemplo `MediaUsageRegistry`):

```text
register(string $rotulo, Closure $verificador): void
usages(Media $media): array<string>    -- rótulos de quem usa
isInUse(Media $media): bool
```

```text
MediaService
     ↓
registro de verificadores de uso   (vazio na F2.7)
     ↑
consumidores se registram quando existirem   (F2.3-C, F2.5, …)
```

*Motivo de ser um registro, e não uma consulta direta:* é o menor mecanismo que
inverte a dependência. O consumidor conhece a mídia; a mídia não conhece o
consumidor.

*Motivo de ser uma classe só, com `Closure`, e não interface + implementações:*
o projeto já rejeitou abstração antecipada em `PageRepository`, e a mesma régua
se aplica. Com zero consumidores, uma interface `MediaUsageChecker` mais um
*registry* mais um *provider* seriam três tipos para expressar uma lista vazia.
Uma `Closure` com rótulo entrega a mesma inversão em uma classe.

*Motivo do rótulo:* a mensagem administrativa precisa dizer **por que** a
exclusão foi impedida — "esta imagem está em uso: Logo do site" é acionável;
"não é possível excluir" não é.

*Consequência:* introduzir uma interface depois é aditivo e não quebra
consumidores já registrados. Se dois ou três consumidores reais mostrarem que a
`Closure` ficou apertada, a interface entra então, com motivo observado.

**Lifetime do registro — decisão obrigatória, não detalhe de implementação**

> O conjunto de verificadores registrados **vive em uma instância compartilhada**
> do serviço/registro durante o ciclo da aplicação/requisição. O objeto em que os
> consumidores chamam `register()` **deve ser o mesmo estado lógico** consultado
> pelo `MediaService` em `isInUse()`.

*Motivo:* sem essa regra, a implementação mais natural — instanciar o registro
onde ele é necessário — produziria objetos transitórios independentes: o
consumidor registraria seu verificador em uma instância e o `MediaService`
consultaria outra, vazia. O resultado seria a pior falha possível deste
contrato: **mídia em uso apagada silenciosamente**, sem erro, sem log e com a
suíte verde — porque um teste que registra e consulta na mesma instância passaria
mesmo assim.

*Consequência:* consumidores futuros poderão registrar seus verificadores durante
o **bootstrap da aplicação**, e o registro estará populado quando a exclusão
consultar.

```text
bootstrap / provider
        ↓
registro compartilhado de usos
        ↑
F2.3-C / F2.5 / consumidores futuros

MediaService
        ↓
consulta esse MESMO registro
```

*Fronteira:* isto define **estado compartilhado**, não mecanismo. A F2.7 **não**
define provider concreto, **não** implementa *container binding* e não escolhe
entre singleton do container, propriedade estática ou outra forma — a decisão é
da implementação, desde que o requisito acima seja satisfeito e verificável.

O `MediaService` continua sem conhecer `Banner`, `SiteSetting`, `Product`, logo
ou favicon: compartilhar a instância não é o mesmo que conhecer quem registrou.

**Comportamento com zero consumidores — e é assim que a F2.7 nasce:**

```text
registro vazio  →  isInUse() == false  →  toda mídia é excluível
```

Isso é **correto**, não uma lacuna: se ninguém referencia mídia, nenhuma mídia
está em uso. E é plenamente testável agora:

- registro vazio permite excluir;
- um verificador falso registrado devolvendo `true` impede a exclusão;
- um verificador falso devolvendo `false` não impede;
- dois verificadores, um deles positivo, impedem;
- a mensagem administrativa cita o rótulo do verificador que impediu;
- **um verificador registrado fora do `MediaService` — como um consumidor faria
  no bootstrap — é visto por `isInUse()`**, comprovando a instância
  compartilhada.

Nenhum desses testes menciona logo, favicon ou banner.

**Barreira de banco — contrato para os consumidores, declarado por eles.**

A F2.7 **não cria** chaves estrangeiras: não há tabela consumidora. Ela registra
a obrigação, no mesmo espírito do `UNIQUE(slug)` da F2.4 — verificação na
aplicação, fechamento no banco:

> Consumidor que tiver **coluna própria** de referência (por exemplo
> `banners.media_id`) deve declarar, na **sua** migration,
> `foreign('media_id')->references('id')->on('media')->restrictOnDelete()`.

*Motivo:* entre consultar o registro e apagar a linha existe uma janela. Sob a
operação de administrador único da Fase 2 a janela é estreita, mas a `FK
RESTRICT` a fecha de graça.

**Assimetria reconhecida, e importante:** a F2.3-C guarda a referência de logo e
favicon em `site_settings`, uma tabela genérica de chave/valor — que **não pode**
receber uma FK para `media`. Para esse consumidor, o registro de verificadores é
a **única** barreira, e a janela de corrida permanece. Está registrado como risco
residual aceito, e não é escondido atrás de uma promessa de integridade que a
modelagem não sustenta.

**Obrigação recíproca dos consumidores:** um consumidor cuja referência aponte
para mídia inexistente deve degradar graciosamente — não renderizar o logo, em
vez de quebrar a página. Como cada um faz isso é contrato **dele**, definido na
sua própria subfase.

---

##### Exclusão e consistência entre banco e filesystem

> Banco e sistema de arquivos **não compartilham transação**. Este contrato não
> promete atomicidade — declara qual estado é preferível quando algo falha.

**Ordem decidida — registro primeiro, arquivo depois:**

```text
1. verificar uso   →  em uso?  aborta, nada é tocado
2. apagar o REGISTRO   (dentro de transação)
3. apagar o ARQUIVO    (após o commit, melhor esforço)
```

*Motivo — e é o inverso da ordem intuitiva:* comparados os dois modos de falha,
um é claramente pior.

- *Arquivo primeiro:* se o passo do banco falhar, sobra um **registro órfão**.
  Ele aparece na grid, exibe imagem quebrada, e um consumidor futuro pode
  selecioná-lo. O banco passa a mentir sobre a existência do arquivo.
- *Registro primeiro:* se o passo do arquivo falhar, sobra um **arquivo órfão**.
  Ele é invisível, não é referenciável por ninguém — nenhum registro aponta para
  ele e o nome nunca é reciclado — e custa apenas bytes.

Um arquivo órfão desperdiça espaço. Um registro órfão corrompe a interface e o
modelo. A ordem escolhida é a que satisfaz literalmente o critério **"falha do
Filesystem não deixa o banco mentir sobre uma exclusão bem-sucedida"**: quando o
administrador vê "excluída", o registro realmente não existe mais.

**Comportamento por cenário:**

| Cenário | Comportamento contratado |
| --- | --- |
| Mídia em uso | Nada é excluído. Erro administrativo citando quem usa. |
| Caminho feliz | Registro e arquivo removidos; sucesso ao administrador. |
| Arquivo já ausente | Sucesso. `Storage::delete()` sobre arquivo inexistente devolve `true` — verificado no container. Não é erro: o estado desejado já vigora. |
| Filesystem falha ao apagar | Registro **já** foi removido. Reporta sucesso, registra `warning` no log com `disk`, `path` e `media.id`. Arquivo órfão aceito. |
| Falha ao remover o registro | A transação reverte, o arquivo **ainda não foi tocado**, a exceção propaga. Estado consistente. |
| Registro existe, arquivo inconsistente | A grid exibe imagem quebrada; a exclusão funciona normalmente e limpa o registro. |

*Nota técnica:* o disco `public` é configurado com `'throw' => false`, então
`Storage::disk('public')->delete()` **devolve `false`** em vez de lançar. O
contrato exige verificar o retorno — ignorá-lo perderia a falha em silêncio.

**Consistência na criação (F2.7-B), pela mesma lógica invertida:**

```text
1. valida (MIME, tamanho, dimensões de entrada)
2. decodifica e processa            → falhou? nada foi gravado, nada persistido
3. grava o ARQUIVO                  → falhou? nada persistido
4. cria o REGISTRO                  → falhou? apaga o arquivo (melhor esforço)
```

*Consequência:* **nenhuma `Media` inválida é criada** — o registro só nasce
depois de o arquivo existir, e `size`/`width`/`height` são medidos do resultado
codificado, nunca do upload.

**Limite de consistência conhecido, declarado:** entre o passo 3 e o passo 4 da
criação, e entre o commit e a remoção física da exclusão, existem janelas em que
arquivo e registro podem divergir. O contrato reduz cada janela ao mínimo e
escolhe, em cada uma, o lado cujo resíduo é inofensivo (arquivo órfão). **Não
há compensação distribuída, não há fila de reconciliação e não há varredura de
órfãos** — seriam sistemas próprios, para um problema que hoje custa bytes.

---

##### Consulta e paginação

**Decisão:** a biblioteca é paginada desde a primeira versão.

*Motivo:* uma grid de imagens sem limite carrega todos os arquivos da biblioteca
em uma requisição. Diferente de uma listagem textual, o custo cresce em bytes
transferidos e em imagens decodificadas pelo navegador. Deixar para depois é
dívida evitável, e `PageService::paginate()` já provou o padrão.

```text
MediaService::paginate(int $perPage = 24): LengthAwarePaginator
```

*Motivo de 24:* divide exatamente por 2, 3, 4 e 6 colunas, então a última linha
da grid nunca fica órfã em nenhum *breakpoint*.

**Ordenação padrão — decisão:** `id DESC`, e nada mais.

*Motivo:* mídia é imutável após a criação, então `id` autoincremental já é a
ordem cronológica inversa — mais recente primeiro. Ordenar por `id` é
**determinístico sem desempate** e usa a chave primária, dispensando índice
extra. É deliberadamente diferente de `PageService::paginate()`, que ordena por
`updated_at` com desempate por `id` — lá a diferença importa porque páginas são
editadas; aqui não são.

**Sem busca, sem filtros, sem ordenação configurável** nesta versão.

---

##### Rotas administrativas

```text
GET    /admin/midias             admin.media.index
POST   /admin/midias             admin.media.store
DELETE /admin/midias/{media}     admin.media.destroy
```

Convenção confirmada em `routes/web.php`: **segmento de URL em português**
(`configuracoes`, `paginas`), **nome de rota em inglês** (`admin.settings.*`,
`admin.pages.*`). `admin.media.*` segue o padrão — e `media` é plural em si
mesmo, sem virar `medias`.

Entram no grupo já existente `Route::middleware('auth')->prefix('admin')->name('admin.')`.

**Middleware — decisão:** somente `auth`, durante toda a Fase 2.
Sem policies, sem roles, sem permissions, sem `Gate`, sem autorização granular —
isso permanece na Fase 3, exatamente como em F2.3 e F2.4.

**Não são criadas** `create`, `edit`, `update` nem `show`. O upload acontece na
própria `index`, não há edição de metadados no contrato, e não há tela de
detalhe. Rotas sem caso de uso são superfície morta.

**Binding — decisão:** `{media}` resolve por `Media.id`, o padrão do Laravel. Sem
`getRouteKeyName()` customizado — igual ao que a F2.4-B decidiu para `{page}`.

---

##### Interface administrativa

**Decisão:** Blade *server-side* simples, no layout administrativo da F2.2.

Sem Livewire, sem Alpine, sem JavaScript de upload — coerente com o preview
*server-side* da F2.3-B e com o `textarea` da F2.4-B.

**Grid** — por item:

```text
preview visual   (a própria imagem, restringida por CSS)
nome original    (escapado)
dimensões        (width × height)
tipo             (rótulo derivado de mime_type)
tamanho          (bytes formatados)
data             (created_at)
ação de exclusão
```

O preview usa a imagem armazenada com dimensões limitadas por CSS. **Não** há
*thumbnail* derivado: gerar derivadas exigiria decidir seu ciclo de vida, sua
exclusão e seu reprocessamento — tudo fora do escopo.

**Upload:** formulário com `<input type="file">` e
`enctype="multipart/form-data"`, um arquivo por envio, na própria `index`.

**Estado vazio** e **feedback de sucesso/erro** no padrão já usado pela listagem
de páginas.

**Navegação:** item "Mídia" na sidebar e breadcrumb `Dashboard / Mídia`, no
padrão da F2.2-C. Como em toda subfase anterior, **o link só é adicionado quando
a rota realmente existir** — portanto durante a implementação da F2.7-C, e não
antes.

**Não entram nesta versão:** Livewire, JavaScript complexo, *drag-and-drop*,
*cropper*, edição de imagem, upload múltiplo, pastas, *tags*, *infinite scroll*,
modal global, busca avançada e **seletor global de mídia**.

> O seletor que a F2.3-C ou a F2.5 vierem a precisar será desenhado **quando o
> primeiro consumidor for implementado**, com o caso de uso real à vista. A F2.7
> não o antecipa: um seletor sem consumidor seria projetado no escuro.

---

##### Segurança

- **Tipo decidido por MIME validado no servidor**, nunca pela extensão ou pelo
  `Content-Type` enviado pelo cliente.
- **Decodificação bem-sucedida é a barreira final:** o que não decodifica como
  imagem não vira mídia, mesmo que passe na validação.
- **O nome original nunca compõe path**, nem cru nem normalizado; é apenas
  metadado, escapado na exibição.
- **O path é gerado pelo sistema**, com componente aleatório e alfabeto
  restrito — não há entrada do usuário na formação do caminho, portanto não há
  superfície de *path traversal*.
- **Nada do que é enviado é executado.** Arquivos ficam sob
  `storage/app/public/media/`, servidos como estáticos; nenhum `.php` sobrevive
  à validação de MIME, e o `location ~ \.php$` do nginx exige `try_files $uri
  =404` — mas a barreira que vale é a validação, não a configuração do servidor.
- **Limite de tamanho:** 5 MB por arquivo.
- **Limite de dimensões de entrada:** 6000 × 6000 px, verificado antes da
  decodificação, contra *decompression bomb*.
- **SVG fora do escopo**, pelo motivo já registrado.
- **Nada de arquivo privado exposto por engano:** o disco é explícito e público
  por decisão; não há caminho em que um arquivo do disco `local`
  (`storage/app/private`) seja publicado pela biblioteca.
- **Metadados EXIF, inclusive GPS, são descartados** na recodificação.

> A F2.7 **não** é antivírus nem *scanner* de malware. Varredura de conteúdo
> malicioso não é requisito e não será implementada.

---

##### Divisão interna — F2.7-A → F2.7-B → F2.7-C

A F2.7 é executada em três subfases internas, incrementais e testáveis
isoladamente. A divisão é **documental e organizacional**: não altera o contrato
acima, não antecipa implementação e não promove A/B/C a subfases independentes
da Fase 2. A F2.7 continua sendo **uma** subfase da Fase 2.

```text
F2.7-A → F2.7-B → F2.7-C
```

| Subfase | Status | Entrega principal | Depende de |
| --- | --- | --- | --- |
| F2.7-A — Domínio, persistência e storage | ✅ Concluída | Model `Media`, migration, identidade, política de disk/path, `MediaService` base e URL derivada | F2.2 |
| F2.7-B — Upload e processamento | ✅ Concluída | Form Request, upload único, validação de MIME/tamanho/dimensões, pipeline do Intervention Image e persistência coordenada | F2.7-A |
| F2.7-C — Biblioteca administrativa e exclusão protegida | ✅ Concluída | Controller, rotas, grid paginada, sidebar, exclusão e verificação de uso | F2.7-B |

**Por que dividir:** as três concentram riscos de natureza distinta — modelagem
e política de armazenamento, processamento de arquivo binário vindo de fora, e
exclusão com consistência entre dois sistemas de persistência. São os mesmos
motivos que justificaram dividir a F2.4, e a fronteira aqui é ainda mais nítida:
**a F2.7-A é inteiramente testável sem HTTP e sem upload**, criando registros
diretamente e verificando derivação de URL, ordenação, paginação e restrições de
schema.

**A F2.7 só é encerrada após a F2.7-C.** Uma subfase posterior não começa
automaticamente ao término da anterior.

Estado atual da divisão interna: **F2.7-A** (commit `8811b75`), **F2.7-B**
(commit `29fdacb`) e **F2.7-C** (commit `eec2d6c`) concluídas em 2026-09-06.
A F2.7 está ✅ concluída; a dependência técnica da F2.3-C foi satisfeita e ela
foi concluída em 2026-09-06, seguida pela F2.5, concluída em 2026-09-07. A
F2.6 foi concluída em 2026-11-02.

---

##### F2.7-A — Domínio, persistência e storage ✅ Concluída

**Concluída e validada em 2026-09-06.**
Commit: `8811b757c6b6f744854df5aedaaddc0a5cf46ba1`
(`feat(fase-2): adiciona fundacao da biblioteca de midia`)

Validação: 41 testes focados / 99 assertions; 264 testes / 759 assertions na
suíte completa; Pint sem violações (67 arquivos); `composer validate` válido;
`composer audit` sem vulnerabilidades conhecidas; `git diff --check` limpo.

**Objetivo:** estabelecer a entidade `Media`, sua identidade e a política de
armazenamento **antes** de existir upload. Se o schema, a identidade ou a
política de disk/path estiverem errados aqui, nenhuma tela corrige depois.

**Dependências:** F2.2 (satisfeita).

**Gate operacional desta subfase — `storage:link` ✅ cumprido**

O disco `public` aponta para `storage/app/public`, a URL é derivada por
`Storage::disk('public')->url(...)` e o link já estava previsto em
`config/filesystems.php` — mas `public/storage` **não existia fisicamente** no
ambiente. Nada de filesystem foi redesenhado e nenhuma rota própria de entrega
de arquivos foi criada; o que faltava era executar:

```bash
php artisan storage:link
```

Executado no container `app`, produziu o link
`public/storage → /app/storage/app/public`. O comando é idempotente e o link
permanece **fora do versionamento** (`.gitignore`), portanto cada instalação
precisa repeti-lo.

**Critério de aceite operacional — cumprido no Docker real, nos quatro passos:**

```text
1. arquivo de prova (PNG 1×1) gravado no disk public          → ok
2. URL resolvida: http://localhost/storage/f27a-gate-proof.png → ok
3. GET pelo nginx: HTTP 200, Content-Type image/png, 70 bytes  → ok
4. arquivo de prova removido; a mesma URL passou a devolver 404 → ok
```

Cadeia comprovada de ponta a ponta:

```text
storage/app/public  →  public/storage  →  nginx  →  HTTP 200
```

> `Storage::fake('public')` serve aos testes de storage, mas **não comprova que
> o symlink público existe em uma instalação real** — ele substitui o disco, e a
> suíte fica verde com o link ausente. Por isso este gate é verificação de
> ambiente, e não teste da suíte: nenhum dos 41 testes focados toca o disco
> real.

**Entregáveis planejados**

- [x] Model `Media` (sem `SoftDeletes`, conforme decidido)
- [x] Migration `media` conforme o schema contratado, com `UNIQUE (disk, path)`
- [x] Casts e configuração do model necessários ao contrato
- [x] Constante única do disco de mídia no `MediaService` — sem `config/media.php` e sem variável de ambiente nova
- [x] Política de geração de path `media/{YYYY}/{MM}/{nome-gerado}.{ext}` no `MediaService`
- [x] Geração do nome físico opaco, sem qualquer derivação do nome enviado
- [x] `MediaService::url()` derivando a URL de `disk` + `path`
- [x] `MediaService::paginate()` com ordenação `id DESC`
- [x] Factory de `Media`, se os testes exigirem
- [x] `php artisan storage:link` executado no ambiente e documentado no README/INSTALACAO_RAPIDA

**Testes / critério de aceite planejados**

- [x] `Media` é criada com `disk`, `path`, `original_name`, `mime_type`, `size`, `width` e `height` corretos
- [x] `Media.id` é a identidade e não depende de `path`, nome ou URL
- [x] Alterar `path` não altera `Media.id`
- [x] A URL é **derivada** de `disk` + `path`, e não existe coluna de URL
- [x] Trocar `APP_URL` muda a URL derivada sem migration de dados
- [x] `disk` e `path` são preservados exatamente como gravados
- [x] Dois registros com o mesmo `disk` + `path` são rejeitados pelo banco
- [x] O path gerado segue `media/{YYYY}/{MM}/…` e não contém nenhum fragmento do nome enviado
- [x] O nome físico gerado não contém `/`, `\`, `..` nem caractere fora do alfabeto previsto
- [x] O disco usado é explícito e **não** o padrão da aplicação (`local`)
- [x] `paginate()` respeita o tamanho de página e ordena por `id DESC` de forma determinística
- [x] `width` e `height` são obrigatórios — registro sem dimensões é rejeitado
- [x] Campos não suportados não são persistidos
- [x] Nenhuma rota, Controller, Form Request ou Blade é criado nesta subfase
- [x] **Gate operacional cumprido no Docker real, pelos quatro passos:** arquivo de prova escrito no disk `public`, URL resolvida por `Storage::disk('public')->url(...)`, acesso HTTP por `/storage/...` confirmado e arquivo de prova removido
- [x] Registrado que `Storage::fake('public')` não comprova o symlink — o gate é verificação de ambiente, não teste da suíte
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Resultado entregue**

Oito arquivos no commit técnico — seis novos:

```text
app/Models/Media.php
app/Services/MediaService.php
database/factories/MediaFactory.php
database/migrations/2026_09_06_120000_create_media_table.php
tests/Feature/MediaTest.php
tests/Feature/MediaServiceTest.php
```

e dois modificados:

```text
README.md
docs/INSTALACAO_RAPIDA.md
```

Schema confirmado no MySQL 8.4 do ambiente Docker, com `up()`, rollback e
reaplicação executados — a migration entrou como batch próprio, então o
rollback removeu **apenas** a tabela `media`, sem tocar nas fases anteriores:

```text
id             BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
disk           VARCHAR(32) NOT NULL
path           VARCHAR(255) NOT NULL
original_name  VARCHAR(255) NOT NULL
mime_type      VARCHAR(128) NOT NULL
size           INT UNSIGNED NOT NULL
width          INT UNSIGNED NOT NULL
height         INT UNSIGNED NOT NULL
created_at
updated_at
UNIQUE KEY media_disk_path_unique (disk, path)
```

Comportamento validado:

- a tabela é `media`, não `medias` — o Eloquent a resolve sozinho, e nenhum
  `$table` redundante foi declarado;
- `Media.id` é `BIGINT` autoincremental e permanece estável quando o `path`
  muda; a numeração **contígua não é exigida**, porque `AUTO_INCREMENT` abre
  lacunas legítimas após rollback ou insert abortado;
- `Media` **não** usa `SoftDeletes` e o schema não tem `deleted_at`,
  `extension`, coluna de URL, `metadata`, `user_id` nem índice extra;
- `size`, `width` e `height` são lidos como inteiros pelo cast do model;
- `width` e `height` são recusados pelo banco quando ausentes;
- `UNIQUE (disk, path)` é composto: o mesmo caminho em discos distintos é
  aceito, o mesmo par não;
- campos não suportados são descartados pelo `fill()` e não viram atributo;
- o disco de gravação é `public`, explícito, e nunca o padrão da aplicação
  (`local`, que aponta para `storage/app/private`);
- `url()` resolve pelo disco **do registro**, não pela constante da classe, e
  acompanha a configuração do ambiente sem que o registro seja tocado;
- o path segue `media/{YYYY}/{MM}/{ULID}.{ext}`, com a data vinda do relógio da
  aplicação — congelado nos testes, nunca dependente da data da máquina;
- `paginate()` devolve 24 itens por padrão, ordenados por `id DESC`, de forma
  determinística mesmo quando os timestamps coincidem.

**Decisões da implementação**

- **`MediaService::DISK`** é o nome concreto da constante do disco. O contrato
  admitia `MEDIA_DISK` "ou equivalente coerente com o padrão real da classe", e
  `MediaService::MEDIA_DISK` gaguejaria. É pública porque a F2.7-B precisará
  dela e os testes a verificam diretamente. Não foram criados `config/media.php`
  nem variável de ambiente.
- **`generatePath(string $extension): string`** recebe apenas a extensão. A
  allowlist `jpg`/`png`/`webp` é **defesa da API de path**, não política de
  upload: ela impede que `../php`, `foo/bar` ou `jpg?x` alterem o diretório de
  destino. Uma extensão canônica por formato — `jpeg` é recusado de propósito,
  para que o mesmo formato não conviva sob dois nomes no armazenamento.
- **WebP continua não aceito em upload.** A presença de `webp` na allowlist de
  path não antecipa nada: a aceitação de `image/webp` pertence à F2.7-B e
  depende do gate técnico do GD.
- **ULID é apenas nome físico**, gerado por `Str::ulid()` — 26 caracteres do
  alfabeto `[0-9A-HJKMNP-TV-Z]`. A identidade continua sendo `Media.id`.
- **`MediaFactory` foi criada** porque os testes de paginação e identidade
  ficam melhores com ela. Monta apenas a linha da tabela: não grava arquivo,
  não executa upload, não chama Intervention Image e não toca o filesystem. O
  path das fixtures é montado na própria factory, de propósito — o teste que
  verifica a geração de path exercita o `MediaService`, não uma cópia sua.

**Cobertura por mutation checks**

As invariantes não foram apenas testadas: cada teste foi confrontado com o
defeito que deveria pegar, e a produção restaurada byte a byte depois.

| Mutação aplicada | Testes que falharam |
| --- | --- |
| `orderByDesc('id')` → `orderBy('id')` | ordenação e determinismo da paginação |
| `Storage::disk($media->disk)` → disco fixo | URL segue o disco do registro |
| `UNIQUE (disk, path)` removida da migration | unicidade composta |
| Allowlist de extensão desativada | as 12 extensões inseguras |
| `width`/`height` tornados *nullable* | dimensões obrigatórias |
| Nome físico com fragmento do nome hostil | formato do path, opacidade e independência de `original_name` |
| `Media` com `$keyType='string'`, `$incrementing=false` | identidade e estabilidade sob troca de path |

**Fora do escopo da F2.7-A:** upload HTTP, Form Request, Controller, rotas,
Blade, Intervention Image, exclusão e verificação de uso. Nenhum deles foi
criado — a busca por `UploadedFile`, `ImageManager`, `MediaController`,
`MediaUsage` e `MediaInUseException` no commit não retorna implementação, apenas
comentários que delimitam escopo.

**Bloqueadores / decisões pendentes:** nenhum. No encerramento da F2.7-A, as
etapas seguintes eram F2.7-B e F2.7-C; ambas foram posteriormente concluídas
em 2026-09-06.

---

##### F2.7-B — Upload e processamento ✅ Concluída

**Concluída e validada em 2026-09-06.**
Commit: `29fdacb8f9a5e8d1de3cf26f2d8811bad83eb136`
(`feat(fase-2): adiciona upload e processamento da biblioteca de midia`)

Publicado em `main` e **verificado remotamente de forma independente** antes
deste fechamento documental.

Validação: 34 testes focados / 148 assertions da F2.7-B — 17 / 29 do Form
Request e 17 / 119 do upload; 41 testes / 99 assertions da F2.7-A sem
regressão; 75 testes / 247 assertions no conjunto de mídia; 298 testes / 907
assertions na suíte completa; Pint sem violações (71 arquivos);
`composer validate` válido; `composer audit` sem vulnerabilidades conhecidas;
`git diff --check` limpo.

**Objetivo:** transformar um `UploadedFile` em uma `Media` válida, com pipeline
de imagem determinístico e consistência entre arquivo e registro.

**Dependências:** **F2.7-A.**

**Gate técnico de infraestrutura — ✅ cumprido nos quatro passos**

O WebP dependia de uma alteração de infraestrutura que a **própria F2.7-B**
executou:

```text
1. libwebp 1.6.0-r0 e libwebp-dev 1.6.0-r0 no docker/Dockerfile   → ok
2. GD recompilado com --with-webp (JPEG e FreeType preservados)   → ok
3. gd_info()['WebP Support'] === true; php -i → WebP Support => enabled → ok
4. WebpEncoder(quality: 85) produzindo WebP real                  → ok
```

O passo 4 não se contentou com a presença da biblioteca: a codificação foi
executada e o resultado conferido como WebP verdadeiro — `mediaType`
`image/webp`, assinatura `RIFF`/`WEBP`, redecodificável pelo Intervention e
reconhecido por `getimagesizefromstring()` como `IMAGETYPE_WEBP`.

O diff no `docker/Dockerfile` foi de **três linhas** — `libwebp` no runtime,
`libwebp-dev` nas build deps e `--with-webp` no `docker-php-ext-configure gd`.
Alpine, PHP, demais bibliotecas, entrypoint, nginx e `php.ini` não foram
tocados.

**JPEG e PNG nunca dependeram deste gate**, e há teste que o comprova.

**Entregáveis planejados**

- [x] Form Request de upload, com validação de MIME real, tamanho e dimensões de entrada
- [x] Passos 1 e 2 do gate: bibliotecas WebP no `docker/Dockerfile` e GD recompilado com `--with-webp`
- [x] Passo 3 do gate: `gd_info()['WebP Support'] === true` comprovado no ambiente
- [x] Passo 4 do gate: codificação WebP real pelo Intervention Image passando
- [x] `image/webp` habilitado na validação e no *encoder* **somente após os quatro passos** — ou removido do contrato
- [x] `MediaService::store(UploadedFile $file): Media`
- [x] Instanciação explícita do `ImageManager` com driver GD (sem facade, sem *bridge* Laravel)
- [x] Pipeline `orient()` → `scaleDown(2000, 2000)` → `encode(<encoder do formato>)`
- [x] Encoders por formato: JPEG q85, WebP q85, PNG com padrões (sem `quality`)
- [x] Gravação no disco pelo Laravel Filesystem
- [x] `size`, `width` e `height` medidos do **resultado codificado**
- [x] Limpeza do arquivo em caso de falha ao criar o registro

**Testes / critério de aceite planejados**

- [x] Upload de JPEG válido cria arquivo e registro
- [x] Upload de PNG válido cria arquivo e registro
- [x] Com o gate cumprido, upload de WebP válido cria arquivo e registro
- [x] **Sem o gate cumprido, upload de WebP é rejeitado pela validação** — nunca aceito para falhar depois no *encoder*
- [x] JPEG e PNG funcionam independentemente do estado do gate
- [x] GIF é **rejeitado**, com mensagem de validação
- [x] SVG é rejeitado
- [x] PDF/ZIP/documento/vídeo/áudio são rejeitados
- [x] Arquivo não-imagem renomeado com extensão de imagem é rejeitado pela validação de MIME real
- [x] Arquivo acima de 5 MB é rejeitado
- [x] Imagem acima de 6000 × 6000 px é rejeitada antes da decodificação
- [x] Um `request` aceita exatamente um arquivo
- [x] Imagem maior que 2000 px é reduzida, com proporção preservada
- [x] Imagem não quadrada mantém a proporção (ex.: 4000 × 1000 → 2000 × 500)
- [x] Imagem exatamente em 2000 px permanece inalterada
- [x] Imagem menor que 2000 px **não** sofre upscale
- [x] `width`/`height` gravados correspondem ao arquivo armazenado, não ao enviado
- [x] `size` gravado corresponde ao arquivo armazenado
- [x] `mime_type` gravado é igual ao MIME validado — não há conversão de formato
- [x] PNG com transparência preserva o canal alfa
- [x] Imagem com orientação EXIF é gravada já rotacionada, com dimensões coerentes
- [x] Metadados EXIF não sobrevivem à recodificação
- [x] O nome original não influencia o path gravado
- [x] Falha de processamento **não** cria registro nem arquivo
- [x] Falha de gravação no disco **não** cria registro
- [x] Falha ao criar o registro remove o arquivo já gravado
- [x] Nenhuma `Media` inválida existe após qualquer caminho de falha
- [x] Nenhuma rota, Controller ou Blade é criado nesta subfase
- [x] O comportamento entregue pela F2.7-A permanece inalterado
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Resultado entregue**

Oito arquivos no commit técnico — cinco novos:

```text
app/Http/Requests/Admin/StoreMediaRequest.php
app/Services/ImageCapabilities.php
tests/Feature/StoreMediaRequestTest.php
tests/Feature/MediaUploadTest.php
tests/Fixtures/exif-orientation-6.jpg
```

e três modificados:

```text
app/Services/MediaService.php
docker/Dockerfile
tests/Feature/MediaServiceTest.php
```

Estatística do commit técnico: **8 arquivos, 1.038 inserções, 5 remoções**.

**Barreira de entrada — `StoreMediaRequest`**

`App\Http\Requests\Admin\StoreMediaRequest`, com campo singular `file`:

```text
required
file
image
mimetypes:<tipos suportados no runtime>
max:5120                                     (5 MB)
dimensions:max_width=6000,max_height=6000
```

A regra `file` recusa array, então **um request carrega exatamente um
arquivo** — upload múltiplo continua fora do escopo. O Form Request não criou
rota nem Controller: ele fica pronto para a F2.7-C consumir.

**MIME real, nunca o que o cliente afirma**

A decisão de tipo vem do conteúdo, via `fileinfo`:

```text
usa      → UploadedFile::getMimeType()
ignora   → getClientMimeType(), getClientOriginalExtension(), nome do arquivo
```

Comprovado com um arquivo PHP nomeado `shell.jpg` e enviado com
`Content-Type: image/jpeg`: `getClientMimeType()` devolve `image/jpeg`, mas
`getMimeType()` devolve `text/x-php`, e a validação recusa.

> Os casos de tipo foram deliberadamente testados com `UploadedFile` **real**,
> e não com `UploadedFile::fake()`. O fake sobrescreve `getMimeType()` para
> derivar do **nome** do arquivo (`MimeType::from($this->name)`), o que faria a
> regra `mimetypes` passar por um motivo que não existe em produção. A
> descoberta veio de um teste que falhou, e mudou a estratégia de prova.

**Limites de entrada**

```text
arquivo enviado  ≤ 5 MB      (max:5120, em KB)
largura          ≤ 6000 px
altura           ≤ 6000 px
```

A guarda de dimensões acontece **na validação**, antes de o arquivo chegar ao
pipeline do Intervention: `dimensions` lê apenas o cabeçalho da imagem, sem
decodificá-la, que é o que a torna útil contra *decompression bomb*. Os limites
de infraestrutura permanecem deliberadamente acima (`upload_max_filesize`,
`post_max_size` e `client_max_body_size` em 100M), para que o excesso vire erro
de validação amigável em vez de 413 do servidor ou POST truncado.

**Tipos suportados**

```text
image/jpeg   sempre
image/png    sempre
image/webp   somente quando o runtime realmente suporta WebP
```

A aceitação de WebP **não é incondicional**: ela deriva da capacidade real do
GD. Num runtime sem WebP, JPEG e PNG continuam funcionando e `image/webp` é
rejeitado ainda na validação.

**`ImageCapabilities` — capacidade lida do runtime**

```text
App\Services\ImageCapabilities::supportsWebp(): bool
  → (gd_info()['WebP Support'] ?? false) === true
```

Sem `.env`, sem `WEBP_ENABLED`, sem *feature flag* e sem `config/media.php`:
uma flag manual poderia afirmar um suporte que a imagem não tem, e o erro só
apareceria no meio de um upload — como um `Error` do PHP
(`Call to undefined function imagewebp()`), que nenhuma validação
interceptaria. A classe é um objeto, e não um método estático, para poder ser
substituída no container e permitir testar o cenário em que o WebP **não** está
disponível, sem depender da máquina que roda a suíte.

`MediaService::supportedMimeTypes()` é a fonte central consultada tanto pelo
Form Request quanto por `store()`, de modo que a barreira HTTP e a do serviço
nunca divirjam sobre quais formatos existem.

**`MediaService` — o que a F2.7-B acrescentou**

```php
public function store(UploadedFile $file): Media
```

`generatePath()`, `url()` e `paginate()`, fundados pela F2.7-A, permaneceram
**intactos**. `delete()` não existe: pertence à F2.7-C.

**Pipeline**

```text
MIME real
  → decodeSplFileInfo()
  → orient()
  → scaleDown(2000, 2000)
  → encode(<encoder do formato de origem>)
  → Storage::disk(DISK)->put()
  → Media::create()
```

**Orientação sob controle da aplicação**

```php
new ImageManager(Driver::class, autoOrientation: false)
```

*Decisão:* a auto-orientação do Intervention é **desabilitada**, e `orient()`
passa a ser quem aplica a rotação, antes do redimensionamento.

*Motivo:* o `Config::$autoOrientation` da 4.3.2 vem `true`, e com ele o
decodificador já orientava a imagem sozinho — o resultado era correto, mas
dependia de um default da biblioteca que poderia mudar numa atualização sem que
nada aqui acusasse. Com `autoOrientation: false`, a ordem do pipeline é
responsabilidade explícita do nosso código.

*Consequência:* a chamada a `orient()` é **load-bearing**, e não redundante —
removê-la quebra os testes de EXIF.

**Redimensionamento**

```text
maior lado ≤ 2000 px, proporção preservada, sem upscale

4000 × 1000  →  2000 × 500
2000 × 2000  →  2000 × 2000
 300 ×  200  →   300 × 200
```

`scaleDown()` — e não `scale()` ou `resize()` — porque só ele reduz sem nunca
ampliar e sem distorcer a proporção.

**Encoders — o formato de entrada é preservado**

```text
image/jpeg  →  JpegEncoder(quality: 85)  →  .jpg
image/png   →  PngEncoder()              →  .png
image/webp  →  WebpEncoder(quality: 85)  →  .webp
```

O PNG **não** recebe `quality`, porque o `PngEncoder` da 4.3.2 não tem esse
parâmetro. **Não há conversão automática de formato**: `media.mime_type` é
sempre igual ao MIME validado na entrada.

**Transparência PNG** — comprovada no arquivo efetivamente armazenado, e não
assumida a partir do encoder: o pixel enviado transparente é lido de volta com
alfa 127, e o opaco com alfa 0.

**EXIF e orientação**

A fixture `tests/Fixtures/exif-orientation-6.jpg` (1.153 bytes) é uma imagem
120 × 60 com `Orientation = 6`, `Make`, `Model` e coordenadas GPS. Depois do
pipeline, o arquivo armazenado é fisicamente **60 × 120** e os metadados —
`Make`, `Model`, `GPSLatitude`, `GPSLatitudeRef` — **não sobrevivem à
recodificação**. A imagem não depende mais da tag EXIF para aparecer orientada:
um visualizador que a ignore a renderiza corretamente, e o descarte do GPS é um
efeito colateral desejável de privacidade, já que a mídia é servida
publicamente.

**Metadados persistidos**

```text
original_name  →  metadado administrativo apenas
path           →  media/YYYY/MM/ULID.ext
extensão       →  derivada do MIME real, nunca da extensão do cliente
size           →  strlen(bytes codificados)
width/height   →  dimensões da imagem processada
```

`original_name` não influencia diretório, nome físico nem extensão. Um nome
hostil como `../../Minha Foto Final (2) ###.JpEg` sobrevive apenas como
metadado — já sem o `../../`, que o próprio Symfony descarta ao normalizar — e
o caminho gerado é conferido por expressão exaustiva, sem asserção
probabilística contra substrings que pudessem surgir num ULID.

`size`, `width` e `height` descrevem o **arquivo realmente armazenado**, não o
upload: as asserções confrontam o registro contra os bytes lidos de volta do
disco.

**Consistência na criação**

```text
1. valida                → falhou? nada acontece
2. decodifica e processa → falhou? nenhum arquivo, nenhuma Media
3. grava o ARQUIVO       → put() === false? nenhuma Media
4. cria o REGISTRO       → falhou? remove o arquivo (melhor esforço) e propaga
```

A `Media` só nasce **depois** de o arquivo existir. O retorno de
`Storage::put()` é verificado explicitamente, e isso importa porque o disco
`public` usa `throw => false`: ignorá-lo criaria um registro apontando para um
arquivo ausente. A limpeza compensatória é **melhor esforço** — não há fila,
job nem tabela de compensação, e a exceção original continua sendo a falha
principal.

> **Limite de consistência, declarado:** banco e sistema de arquivos não
> compartilham transação. Se `Media::create()` falhar **e** a remoção
> compensatória também falhar, um arquivo órfão pode permanecer — invisível e
> não referenciável, porque nenhum registro aponta para ele e o nome nunca é
> reciclado. Esse resíduo é aceito por esta arquitetura.

**Cobertura por mutation checks**

Cada invariante foi confrontada com o defeito que deveria pegar; todas as
mutações foram integralmente revertidas, e nenhuma delas está no código.

| Mutação aplicada | Testes que falharam |
| --- | --- |
| `scaleDown` → `scale` (permite upscale) | 4, incl. imagem pequena sem upscale |
| JPEG codificado com `PngEncoder` | 3 |
| Mapa MIME→extensão: `image/jpeg` → `png` | 2 |
| `size` do upload em vez do resultado codificado | 7 |
| Remoção da limpeza após falha do banco | limpeza do arquivo já gravado |
| Retorno `false` do `put()` ignorado | falha de gravação não cria registro |
| `capability = false` ainda aceitando `image/webp` | 2 (serviço e Form Request) |
| Remoção de `orient()` | 2 de EXIF — `120 × 60` em vez de `60 × 120` |

> **Sobre a ordem `orient()` × `scaleDown()`:** ela é contratada e está
> implementada, mas **não é observável** por mutação. Com uma caixa quadrada
> (`2000, 2000`), rotação de 90° e escala uniforme comutam — inverter os dois
> produz exatamente o mesmo resultado. Forçar cobertura sobre comportamentos
> equivalentes geraria um teste frágil sem valor. A mutação que importa é
> `orient()` presente × ausente, e essa passou a falhar depois do hardening que
> desligou a auto-orientação.

**Ambiente**

Após o rebuild da imagem `app`, os 7 serviços seguiram `running`, com `app`,
`mysql`, `redis`, `nginx` e `mailpit` `healthy`. O link `public/storage`
sobreviveu ao rebuild, apontando corretamente para `storage/app/public`, e o
acesso HTTP foi reconfirmado com 200 — não foi necessário executar
`storage:link` de novo. O gate operacional do symlink continua pertencendo à
F2.7-A.

**Fora do escopo da F2.7-B:** Controller, rotas, grid, exclusão, verificação de
uso, sidebar e breadcrumbs — nada disso foi criado. Também permanecem fora:
upload múltiplo, *drag-and-drop*, *cropper*, edição de imagem, *thumbnails*,
*responsive images*, variantes, filas, processamento assíncrono, preservação do
original, S3 e CDN operacionais, PDF, vídeo, áudio, SVG, GIF, AVIF, HEIC,
documentos, seletor reutilizável, consumidores e papéis/policies.

**Bloqueadores / decisões pendentes:** nenhum. No fechamento da F2.7-B, a
etapa seguinte era a F2.7-C; ela foi posteriormente concluída em 2026-09-06 no
commit `eec2d6c44b2bc7310538d585207ee6869cf2dda3`.

---

##### F2.7-C — Biblioteca administrativa e exclusão protegida ✅ Concluída

**Concluída e validada em 2026-09-06.** Commit técnico:
`eec2d6c44b2bc7310538d585207ee6869cf2dda3`
(`feat(fase-2): adiciona biblioteca administrativa e exclusao protegida de midia`).

Entregou `MediaUsageRegistry` compartilhado por singleton, `MediaInUseException`,
`MediaService::delete()` e `MediaController` com as rotas autenticadas
`admin.media.index`, `admin.media.store` e `admin.media.destroy`. A biblioteca
Blade usa paginação de 24 itens em `id DESC`, upload pelo `StoreMediaRequest`,
URLs derivadas, escaping de `original_name`, sidebar Mídia e breadcrumb
Dashboard / Mídia.

Na exclusão, mídia em uso é bloqueada; mídia livre tem o registro removido em
transação e commit antes da tentativa física. Arquivo ausente é sucesso; retorno
`false` ou exception no Filesystem registra warning e mantém a Media excluída.
Falha de banco propaga e não toca o Filesystem. O risco residual aceito é um
arquivo órfão após falha física pós-commit.

Validação: 12 testes / 51 assertions da F2.7-C; regressão A/B com 247
assertions; conjunto A+B+C com 298 assertions; suíte completa 310 testes / 958
assertions (exit 0), MySQL 8.4.11, Pint PASS (75 arquivos), `composer validate`
PASS, `composer audit` sem advisories, `npm run build` PASS e `git diff --check`
limpo. Mutations confirmaram a proteção de uso, ordem DB→Filesystem, remoção
física, ausência de compensação pós-falha e singleton compartilhado.

**Objetivo:** entregar a operação administrativa da biblioteca e a exclusão
protegida — o critério que justifica a F2.7 existir como subfase própria.

**Dependências:** **F2.7-B.**

**Entregáveis planejados**

- [x] Controller administrativo de mídia, fino, sobre o `MediaService`
- [x] Rotas `admin.media.index`, `admin.media.store` e `admin.media.destroy`, somente com `auth`
- [x] Blade de listagem com grid paginada, preview, metadados e estado vazio
- [x] Formulário de upload de arquivo único na própria `index`
- [x] Registro de verificadores de uso, com `register()`, `usages()` e `isInUse()`
- [x] Instância **compartilhada** do registro durante o ciclo da aplicação/requisição — quem chama `register()` e quem consulta `isInUse()` veem o mesmo estado lógico
- [x] `MediaService::delete()` na ordem contratada: verificar uso → registro → arquivo
- [x] Exceção dedicada para mídia em uso
- [x] Log de `warning` quando o Filesystem falhar ao remover o arquivo
- [x] Mensagens administrativas de sucesso e de bloqueio, citando quem usa a mídia
- [x] Item "Mídia" na sidebar e breadcrumb — somente agora, quando a rota existir

**Testes / critério de aceite planejados**

- [x] Guest é redirecionado em `index`, `store` e `destroy`
- [x] Usuário autenticado acessa a biblioteca
- [x] A grid exibe os itens esperados
- [x] A paginação funciona e a ordenação padrão é determinística
- [x] Estado vazio é exibido quando não há mídia
- [x] Upload válido pela rota administrativa cria a mídia e dá feedback
- [x] Upload inválido retorna erro de validação, sem criar mídia
- [x] Mídia livre é excluída: registro e arquivo somem
- [x] **Mídia em uso não é excluída** — nem o registro, nem o arquivo
- [x] A mensagem de bloqueio informa o administrador e cita o rótulo do consumidor
- [x] Com **zero verificadores registrados**, toda mídia é excluível
- [x] Um verificador registrado **fora** do `MediaService`, como faria um consumidor no bootstrap, é enxergado por `isInUse()` — a instância é compartilhada, não transitória
- [x] Um verificador registrado devolvendo `true` impede a exclusão
- [x] Um verificador registrado devolvendo `false` não impede
- [x] Com dois verificadores, um positivo basta para impedir
- [x] Arquivo físico já ausente: a exclusão conclui com sucesso
- [x] Falha do Filesystem ao remover: o registro **já** foi removido e o sucesso reportado é verdadeiro
- [x] Falha ao remover o registro: nada é removido e o arquivo permanece intacto
- [x] Nenhum verificador de logo, favicon, banner, produto ou categoria é implementado
- [x] O `MediaService` não referencia nenhum model consumidor
- [x] Nenhuma autorização da Fase 3 é antecipada
- [x] Nenhuma funcionalidade da F2.3-C ou da F2.5 é antecipada
- [x] O comportamento entregue por F2.7-A e F2.7-B permanece inalterado
- [x] Suíte completa permanece verde
- [x] Pint passa
- [x] `git diff --check` passa

**Fora do escopo da F2.7-C:** seletor global de mídia, edição de metadados,
*tags*, pastas, busca, autorização granular e qualquer consumidor concreto.

---

##### Fora do escopo

Vale para a F2.7 inteira — A, B e C.

**Outras subfases:** F2.3-C, logo e favicon; F2.5 e banners; F2.6 e menus;
produtos, categorias e galeria de produto (Fase 4).

**Tipos:** SVG, GIF, documentos, PDF, vídeo, áudio, anexos genéricos, integração
com `Page` e conteúdo do editor.

**Processamento:** *thumbnails* múltiplos, *responsive images*, variantes,
conversão de formato, conversão assíncrona, filas, otimização assíncrona,
*cropper* e edição de imagem.

**Interface:** upload múltiplo, *drag-and-drop*, pastas, *tags*, busca avançada,
seletor global de mídia, WYSIWYG e Livewire.

**Arquitetura:** `MediaRepository` e variações, `SoftDeletes`, S3 operacional,
CDN, REST API pública de mídia, auditoria persistente, *marketplace* e
*multi-tenancy* — o projeto é *single-store*, e não existem `seller_id`,
`merchant_id`, mídia por vendedor ou storage por *tenant*.

**Fase 3:** papéis, permissões, policies e autoria de mídia por usuário.

---

##### Riscos residuais reconhecidos

1. **WebP depende da imagem Docker, e o gate foi cumprido pela F2.7-B em
   2026-09-06.** A aceitação continua derivando da capacidade real do runtime
   (`ImageCapabilities::supportsWebp()`): num ambiente cuja imagem não tenha
   sido reconstruída com `--with-webp`, `image/webp` volta a ser rejeitado pela
   validação, e JPEG e PNG seguem funcionando. É degradação silenciosa por
   decisão — o administrador só percebe pela mensagem de validação.
2. **`public/storage` é estado de ambiente, não do repositório.** O gate da
   F2.7-A foi cumprido em 2026-09-06, mas o link não é versionado: **cada nova
   instalação precisa repetir `php artisan storage:link`**, e a suíte não
   detecta a ausência porque `Storage::fake('public')` substitui o disco real.
   Documentado no README e na instalação rápida.
3. **A normalização da extensão ficou a cargo da F2.7-B e está resolvida:** o
   mapa MIME → extensão canônica (`image/jpeg` → `jpg`) alimenta
   `MediaService::generatePath()`, de modo que `jpeg` nunca chega lá. Qualquer
   consumidor futuro que chame `generatePath()` diretamente precisa respeitar a
   mesma forma canônica.
4. **`MediaFactory` replica o formato do path** como fixture. Se o contrato de
   path mudar, a factory precisa acompanhar. É deliberado: o teste da geração de
   path exercita o `MediaService`, não uma cópia sua.
5. **A F2.3-C não terá barreira de banco** contra exclusão de mídia em uso: a
   referência mora em `site_settings`, chave/valor, onde não cabe FK. Restam o
   registro de verificadores e uma janela de corrida estreita.
6. **Favicon em `.ico` ou `.svg` não é suportado** por este contrato. Se a
   F2.3-C exigir, será requisito novo dela.
7. **O upload é irreversível:** o original não é preservado e não há
   reprocessamento.
8. **Arquivos órfãos podem se acumular** após falhas do Filesystem. Não há
   varredura de reconciliação — decisão consciente.
9. **Recodificação sempre acontece**, mesmo em imagens pequenas já otimizadas,
   com variação possível de tamanho e qualidade em ambos os sentidos.

---

**Bloqueadores / decisões pendentes:** nenhuma decisão arquitetural pendente. A
dependência da F2.2 está satisfeita. Dos dois **gates de ambiente**, cada um com
dono dentro da própria F2.7, **ambos já cumpridos**:

- **gate operacional da F2.7-A — ✅ cumprido em 2026-09-06.**
  `php artisan storage:link` executado e a cadeia até HTTP 200 verificada no
  Docker real pelo roteiro de quatro passos. Permanece como estado de ambiente
  a repetir em cada instalação;
- **gate técnico da F2.7-B — ✅ cumprido em 2026-09-06.** Suporte a WebP no GD
  comprovado nos quatro passos: `libwebp`/`libwebp-dev` no `Dockerfile`, GD
  recompilado com `--with-webp`, `gd_info()['WebP Support'] === true` e uma
  codificação WebP real pelo Intervention. A aceitação continua derivando da
  capacidade do runtime, e **JPEG e PNG nunca dependeram dele**.

**Estado da F2.7:** ✅ concluída — F2.7-A ✅, F2.7-B ✅, F2.7-C ✅. As duas
consumidoras que aguardavam este fechamento já seguiram: a **F2.3-C** foi
concluída em 2026-09-06 e a **F2.5** em 2026-09-07; a F2.6 continua na ordem
operacional existente.

---

#### Notas Técnicas da Fase 2

Preservadas da versão anterior deste Roadmap:

- `SiteSetting` com cache Redis (TTL de 5 minutos) — F2.1
- Intervention/Image para processamento de imagens — F2.7. Já é dependência
  **direta** (`intervention/image ^4.3`, instalado `4.3.2`); a F2.7 não instala
  pacote algum. O *bridge* `intervention/image-laravel` **não** está instalado:
  não existe facade `Image` nem `config/image.php`, e o `ImageManager` é
  instanciado explicitamente com o driver GD. `ImageManager::gd()` e
  `Image::make()` não existem nessa versão — são API de versões anteriores.
- Campos nativos de cor no formulário Blade, com preview server-side — F2.3-B
- Middleware `auth` para proteger as rotas administrativas — F2.2; autorização
  granular permanece na Fase 3
- Auditoria persistente de alterações administrativas **saiu do escopo
  obrigatório da F2.3**. Se vier a ser necessária, receberá contrato próprio em
  etapa futura, preferencialmente após a consolidação de usuários, papéis e
  permissões na Fase 3.

Acrescentadas pela auditoria arquitetural da F2.7 (2026-09-06), todas
verificadas no repositório e no ambiente Docker:

- O disco padrão da aplicação é `local` (`.env.example` →
  `FILESYSTEM_DISK=local`) e, no Laravel 12, o `local` aponta para
  `storage/app/private`. Qualquer código que grave arquivo público precisa
  **nomear o disco explicitamente** — herdar o padrão publicaria no lugar
  errado. É por isso que a F2.7 fixa `public` numa constante única e persiste
  `media.disk` por registro.
- `public/storage` **não existe** no repositório nem no container, e está em
  `.gitignore`. `Storage::disk('public')->url()` monta a URL correta, mas ela
  responde 404 até que `php artisan storage:link` seja executado. A suíte não
  detecta a ausência, porque `Storage::fake('public')` substitui o disco —
  daí o gate operacional da F2.7-A ser verificação de ambiente, não teste.
- O GD da imagem atual **tem suporte a WebP**: `docker/Dockerfile` instala
  `libwebp` e `libwebp-dev`, recompila GD com `--with-webp`,
  `gd_info()['WebP Support'] === true` e uma codificação WebP real pelo
  Intervention foram comprovados pela F2.7-B. A aceitação de `image/webp`
  continua derivando da capability real do runtime; em outro ambiente sem esse
  suporte, o formato é rejeitado pela validação.
- `docker/php.ini` (`upload_max_filesize`/`post_max_size` de 100M,
  `memory_limit` de 512M) e `docker/nginx.conf` (`client_max_body_size 100M`)
  já acomodam upload com folga: limites menores são decisão de aplicação, não
  de infraestrutura.

#### Bloqueadores da Fase 2

- Nenhum bloqueador arquitetural pendente. A **F2.2 — Fundação do Admin** foi
  concluída (A, B e C) e liberou as subfases que dependiam dela. Estado atual:
  a **F2.4 está concluída**, a **F2.7 está concluída** (A, B e C em
  2026-09-06) e a **F2.3 está encerrada**, com a F2.3-C concluída na mesma
  data. A **F2.5 foi concluída em 2026-09-07** (F2.5-A, F2.5-B e F2.5-C), e a
  **F2.6 foi concluída em 2026-11-02**, incluindo consulta pública, integração
  e hardening. A Fase 2 segue em desenvolvimento por outros itens do roadmap.
- A autorização granular permanece na Fase 3. Durante toda a Fase 2, qualquer
  usuário autenticado acessa `/admin`.
- **Gates de ambiente da F2.7 — não são bloqueadores arquiteturais, mas são
  tarefas das próprias subfases, com dono definido:**
  - **Gate operacional da F2.7-A: ✅ cumprido em 2026-09-06.**
    `php artisan storage:link` foi executado no container e a cadeia
    `storage/app/public → public/storage → nginx → HTTP 200` foi comprovada
    pelos quatro passos, com o arquivo de prova removido ao final. Continua
    sendo **estado de ambiente**: o link não é versionado, então cada nova
    instalação precisa repetir o comando — e a suíte não detecta a ausência,
    porque usa `Storage::fake('public')`. Documentado no README e na instalação
    rápida;
  - **Gate técnico da F2.7-B: ✅ cumprido em 2026-09-06.** O GD ganhou suporte
    a WebP — `libwebp`/`libwebp-dev` no `docker/Dockerfile`, recompilação com
    `--with-webp`, `gd_info()['WebP Support'] === true` comprovado e uma
    codificação WebP real pelo Intervention Image. A aceitação de `image/webp`
    continua condicionada à capacidade do runtime: numa imagem sem esse
    suporte, o formato volta a ser rejeitado pela validação em vez de quebrar
    em execução. JPEG e PNG nunca dependeram deste gate.

#### Dependências

- ✅ Fase 1 (concluída)

#### Próximo Passo
→ A F2.6 foi concluída em 2026-11-02. A Fase 2 continua em desenvolvimento
enquanto houver outras entregas planejadas; consulte o resumo geral para o
estado atual. A Fase 3 permanece planejada.

A arquitetura da F2.5 foi fechada antes da implementação, em `d7937f3`, e a da
F2.6 em 2026-09-07, como nas subfases anteriores.

---

### Fase 3 — Autenticação, Roles e Permissions ⏳ PLANEJADO

**Status:** ⏳ **Planejado**  
**Duração Estimada:** Semana 2-3 (2026-09-17 → 2026-09-24)  
**Responsável:** TBD  

#### Entregáveis
- [ ] **Expansão e consolidação do Laravel Fortify iniciado na F2.2-A**
  - [ ] Registro de clientes
  - [ ] Recuperação de senha
  - [ ] Confirmação de email

- [ ] **Spatie/laravel-permission Configurado**
  - [ ] Migration para roles e permissions
  - [ ] Seeders para roles padrão (admin, gerente, editor, operador, customer)
  - [ ] 30+ permissions granulares (ver roles-permissions.json)

- [ ] **CRUD de Usuários Admin**
  - [ ] Listar usuários
  - [ ] Criar novo usuário
  - [ ] Editar usuário (dados, role)
  - [ ] Deletar usuário
  - [ ] Atribuir múltiplas roles
  - [ ] Status ativo/inativo

- [ ] **CRUD de Roles**
  - [ ] Listar roles
  - [ ] Criar novo role
  - [ ] Editar permissões de um role
  - [ ] Deletar role (se não tiver usuários)
  - [ ] Atribuir permissions com checkbox

- [ ] **Policies de Autorização**
  - [ ] UserPolicy (quem pode editar quem)
  - [ ] ProductPolicy (quem pode gerenciar)
  - [ ] OrderPolicy (quem pode visualizar)
  - [ ] PagePolicy (quem pode publicar)
  - [ ] Middleware checkAbility em controllers

- [ ] **Middlewares Customizados**
  - [ ] CheckAdmin (se é admin)
  - [ ] CheckRole (se tem role específica)
  - [ ] CheckPermission (se tem permission específica)

- [ ] **Views de Autenticação**
  - [ ] Login (com validação)
  - [ ] Registro (com validação CPF, email)
  - [ ] Reset de senha
  - [ ] Confirmação de email

#### Notas Técnicas
- User model com phone, cpf, status, role_id
- Spatie caching de permissions
- Validação de CPF (Laravel validation rule customizado)
- Email verificado obrigatório para clientes
- Hash de senhas com bcrypt

#### Roles Definidos
| Role | Descrição | Acesso |
|------|-----------|--------|
| admin | Administrador completo da plataforma | Usuários, roles, permissions, configurações e operação administrativa |
| gerente | Gestão da operação do e-commerce | Produtos, estoque, pedidos, clientes, relatórios e supervisão operacional |
| editor | Conteúdo editorial do site | Páginas, banners, menus, mídia e conteúdo editorial |
| operador | Operação cotidiana sem poderes administrativos sensíveis | Pedidos, atualização de status, estoque operacional e atendimento |
| customer | Cliente final do e-commerce | Conta, endereços, compras, carrinho, checkout e próprios pedidos |

#### Bloqueadores
- Nenhum bloqueador arquitetural pendente. A F2.2 entrega autenticação mínima
  para `/admin`; esta fase preserva a autorização definitiva, sem antecipação
  de escopo.

#### Dependências
- ✅ Fase 1 (concluída)
- ⏳ Fase 2 (deve estar concluída)

> **Fronteira definida com a F2.2.** A F2.2 entrega somente autenticação mínima
> para proteger `/admin`. Esta Fase 3 preserva o modelo definitivo de
> identidade e autorização: papéis, permissões, policies, controles granulares
> e administração de usuários e roles. Nenhum desses itens foi antecipado.

#### Próximo Passo
→ **Fase 4** (Produtos e Categorias)

---

### Fase 4 — Produtos e Categorias ⏳ Parcialmente implementada

**Status:** ⏳ **Parcialmente implementada.** E02, E02.1, E02.2 e E02.3 foram
entregues em 2026-11-02. Permanecem pendentes funções fora desse escopo, como
estoque, busca e filtros avançados, avaliações, produtos relacionados, carrinho
e componentes Livewire específicos.
**Duração Estimada:** Semana 3 (2026-09-24 → 2026-10-01)  
**Responsável:** TBD  

#### Entrega E02 — Estado verificado em 2026-11-02

- [x] Categorias e produtos com CRUD administrativo e Policies
- [x] Catálogo público, categorias, filtros por categoria, paginação e destaques
- [x] SKU automático e unicidade no banco
- [x] Preço de custo, margem desejada e sugestão de preço de venda
- [x] Promoções com ativação e datas programadas
- [x] Editor rico com sanitização no servidor e suporte a Markdown legado
- [x] Galeria persistente de até seis imagens, miniaturas, ordem e imagem principal
- [x] Zoom, lightbox, controles acessíveis e layout responsivo
- [x] Bootstrap local de administrador opt-in e DemoStorefrontSeeder opcional
- [x] Regressão automatizada: 866 aprovados, 7 testes de concorrência ignorados
- [x] Pint, build Vite e `git diff --check`

O proprietário informou validação manual do cadastro, vitrine, galeria e
responsividade em smartphone/tablet. A validação manual de instalação em um
banco novo e de concorrência em MySQL isolado continua pendente. Estes resultados
não validam deploy nem prontidão para produção.

#### Entregáveis
- [x] **Model Category**
  - [x] Migration (id, name, slug, description, is_active, sort_order)
  - [x] Relacionamento com Products (hasMany)
  - [x] Scope active() para listar ativas
  - [x] Slug automático
  - [ ] Imagem própria para categoria

- [x] **Model Product**
  - [x] Migration para categoria, mídia principal, nome, slug, SKU, descrição, preços, promoção, publicação e ordenação
  - [ ] Campos de estoque e usuário criador
  - [x] Relacionamentos com Category, mídia principal e galeria
  - [x] Scopes de ativo, visibilidade pública, destaque e ordenação
  - [x] Formatação de preço e cálculo comercial

- [x] **Galeria de produto (`product_images`)**
  - [x] Migration associativa com `media_id` e `sort_order`
  - [x] Galeria de até seis referências à biblioteca de mídia existente
  - [x] Ordenação e compatibilidade com `main_media_id`

- [x] **CRUD Admin de Categorias**
  - [x] Listar, criar e editar categorias
  - [ ] Upload de imagem própria para categoria
  - [x] Exclusão lógica preservando produtos
  - [ ] Reordenação por arrastar e soltar
  - [x] Status ativo/inativo e ordem definida no formulário

- [x] **CRUD Admin de Produtos**
  - [x] Listar produtos e filtrar por categoria
  - [x] Criar e editar produto com validação
  - [x] Selecionar imagens da biblioteca e enviar sem abandonar o formulário
  - [ ] Recorte de imagens
  - [x] Reordenar e remover associações da galeria
  - [x] Exclusão lógica do produto
  - [ ] Clonar produto
  - [ ] Importar/exportar (CSV - futuro)
  - [ ] Bulk edit de status/preço

- [x] **Listagem Pública de Produtos**
  - [x] GET /produtos com paginação e filtro por categoria
  - [ ] Filtros por preço e ordenação selecionável
  - [ ] Busca por nome/descrição
  - [x] Card de produto em grade responsiva
  - [x] Exibir apenas produtos publicados em categorias ativas

- [x] **Página de Detalhe do Produto**
  - [x] GET /produtos/{slug}
  - [x] Galeria de imagens com zoom
  - [x] Nome, SKU, categoria, preço e descrição formatada
  - [ ] Exibição de estoque
  - [ ] Botão "Adicionar ao Carrinho"
  - [ ] Avaliação média (futuro)
  - [ ] Produtos relacionados (mesma categoria)
  - [ ] Breadcrumb (Home > Categoria > Produto)

- [ ] **Componentes Livewire**
  - [ ] ProductCard (exibição em grid)
  - [ ] ProductGallery (galeria com zoom)
  - [ ] PaginatedProducts (com filtros)
  - [ ] FilterProducts (sidebar com filtros)

#### Notas Técnicas
- O serviço de mídia existente processa arquivos; categorias ainda não têm imagem própria
- Slug é resolvido pelos Services de categoria e produto
- Controle de estoque permanece pendente
- Preços comerciais são armazenados em DECIMAL; cálculos usam centavos inteiros
- SKU é único no banco e gerado pelo serviço quando omitido

#### Bloqueadores
- ❌ Nenhum

#### Dependências
- ✅ Fases 1 e 2
- ⏳ Papéis e permissões granulares da Fase 3 seguem pendentes; o escopo E02 usa a permissão explícita `can_manage_catalog` e não declara a Fase 3 concluída.

#### Próximo Passo
→ Concluir as pendências da Fase 4 antes de iniciar carrinho e checkout; esses
recursos permanecem planejados e dependem das etapas de acesso e estoque.

---

### Fase 5 — Carrinho e Checkout ⏳ Parcialmente implementada

> ⚠️ **Decisão arquitetural substituída em 2026-11-22.**
> O requisito original de autenticação obrigatória no checkout (`GET /checkout
> (autenticação obrigatória, redirecionar se not logged)`) e os modelos Cart /
> CartItem com tabela própria foram **substituídos pela decisão de Guest
> Checkout**. Ver [DECISAO_GUEST_CHECKOUT.md](./docs/DECISAO_GUEST_CHECKOUT.md).
>
> O carrinho é implementado na sessão HTTP (sem tabela de banco). Visitantes
> compram sem cadastro. Os entregáveis abaixo refletem o estado atual e o plano
> revisado. O desenvolvimento da Fase 5 prossegue como trilha GC (ver seção
> "Trilha Comercial Guest Checkout" abaixo).

**Status:** ⏳ **Parcialmente implementada** (GC-01 parcial concluído no remoto)
**Responsável:** TBD

#### Entregáveis — estado revisado

- ~~Model Cart / CartItem (tabelas de banco)~~ — **substituído por sessão**
- ~~Sincronizar sessão/login~~ — **não aplicável no Guest Checkout**

- [x] **CartService** — `app/Services/CartService.php` (commit `2fe74c1`)
  - [x] `add(productId, quantity)` com validação de estoque
  - [x] `remove(productId)`
  - [x] `setQuantity(productId, quantity)`
  - [x] `clear()`
  - [x] `subtotal()` calculado no servidor
  - [x] `lines()` com revalidação de preço e disponibilidade
  - [x] `readyForCheckout()` — bloqueia se houver item indisponível
  - [x] Limite de 10 unidades por produto

- [x] **Contador no cabeçalho** — `CartCounter` Livewire (commit `2fe74c1`)

- [x] **Página do carrinho** — `GET /carrinho` (commit `2fe74c1`)
  - [x] Listar itens com imagem, nome, preço e quantidade
  - [x] Componente `CartPage` (Livewire) com atualização e remoção
  - [x] Subtotal calculado no servidor
  - [x] Botão "Ir para Checkout"
  - [x] Aviso de item indisponível bloqueando o checkout

- [x] **Botão "Adicionar ao Carrinho"** na página de produto (commit `2fe74c1`)

- [x] **Checkout — Identificação e endereço** — `GET /finalizar-compra` (commit `7535d2e`)
  - [x] Componente `BuyerForm` (Livewire) sem autenticação obrigatória
  - [x] Campos: nome, e-mail, celular, CEP, logradouro, número, bairro, cidade, UF
  - [x] Validação no servidor
  - [x] Dados preservados na sessão
  - [ ] Cálculo de frete (GC-02)
  - [ ] Seleção de modalidade de entrega (GC-02)
  - [ ] Revisão final e pagamento (GC-05)

- [ ] **Criação de pedido** (GC-03)
- [ ] **Integração de pagamento** (GC-05)
- [ ] **Página de confirmação** (GC-06)

#### Notas Técnicas
- Carrinho na sessão: sem tabela `carts` nem `cart_items`
- Preço e estoque revalidados no servidor a cada leitura — nunca confiamos no browser
- Autenticação **não exigida** em nenhuma etapa da compra
- `user_id` em `orders` será nullable (visitantes não têm conta)

#### Bloqueadores
- Repositório local 4 commits atrás do remoto — requer `git pull` autorizado

#### Dependências
- ✅ Fase 1, 2, 4
- ⬜ Fase 3 **não é pré-requisito** — carrinho e checkout funcionam sem ela

#### Próximo Passo
→ Trilha GC-01 a GC-06 (ver seção abaixo)

---

### Fase 6 — Pedidos e Rastreamento ⏳ PLANEJADO

**Status:** ⏳ **Planejado**  
**Duração Estimada:** Semana 4-5 (2026-10-08 → 2026-10-15)  
**Responsável:** TBD  

#### Entregáveis
- [ ] **Model Order**
  - [ ] Migration (id, order_number, user_id, status, subtotal, shipping_cost, discount, total, shipping_address (JSON), notes, created_at)
  - [ ] Order number único, sequencial (ex: 2026000001, 2026000002...)
  - [ ] Relacionamentos: belongsTo(User), hasMany(OrderItem), hasMany(OrderPayment), hasMany(OrderTracking)
  - [ ] Scopes: pending(), processing(), shipped(), delivered(), cancelled()
  - [ ] Mutator para formatação de datas/valores

- [ ] **Model OrderItem**
  - [ ] Migration (id, order_id, product_id, quantity, price, subtotal)
  - [ ] Snapshot do preço (não atualiza se produto mudar de preço)
  - [ ] belongsTo(Order), belongsTo(Product)

- [ ] **Model OrderPayment**
  - [ ] Migration (id, order_id, status, method, transaction_id, paid_at)
  - [ ] Status: pending, approved, declined, refunded
  - [ ] Method: credit_card, boleto, pix, bank_transfer
  - [ ] Transaction ID para rastreamento com gateway (futura)

- [ ] **Model OrderTracking**
  - [ ] Migration (id, order_id, status, message, updated_at)
  - [ ] Timeline de status do pedido
  - [ ] Status: created, confirmed, processing, shipped, in_delivery, delivered, cancelled
  - [ ] Message customizável (ex: "Seu pedido foi despachado!")

- [ ] **OrderService** (lógica de negócio)
  - [ ] createOrder(user, cartItems, shippingAddress, notes)
  - [ ] updateOrderStatus(orderId, newStatus, message)
  - [ ] cancelOrder(orderId)
  - [ ] getOrderTimeline(orderId)
  - [ ] notifyCustomer(orderId, event) → enfileira email

- [ ] **Admin: Listagem de Pedidos**
  - [ ] GET /admin/pedidos
  - [ ] Listar todos os pedidos com status
  - [ ] Filtros: status, data, cliente
  - [ ] Buscar por número de pedido ou email
  - [ ] Ações rápidas: visualizar, atualizar status

- [ ] **Admin: Detalhe do Pedido**
  - [ ] GET /admin/pedidos/{id}
  - [ ] Exibir dados completos: cliente, items, endereço, pagamento, timeline
  - [ ] Atualizar status (dropdown com validação de fluxo)
  - [ ] Adicionar nota/rastreamento
  - [ ] Imprimir recibo/invoice
  - [ ] Cancelar pedido (com motivo)
  - [ ] Histórico de alterações

- [ ] **Público: Acompanhamento de Pedido**
  - [ ] GET /pedido/{number} (público, sem login)
    - [ ] Inserir número do pedido
    - [ ] Inserir email de cadastro
    - [ ] Validar (order_number + email do customer)
  - [ ] Exibir:
    - [ ] Status atual
    - [ ] Data do pedido
    - [ ] Items (produto, quantidade, preço)
    - [ ] Timeline completa de mudanças de status
    - [ ] Endereço de entrega
    - [ ] Método de pagamento

- [ ] **Cliente: Meus Pedidos**
  - [ ] GET /minha-conta/pedidos (autenticado)
  - [ ] Listar pedidos do cliente (pagados e pendentes)
  - [ ] Status badge por pedido
  - [ ] Link para acompanhamento
  - [ ] Paginação

- [ ] **Notificações por Email**
  - [ ] Pedido criado → email com resumo e número
  - [ ] Pagamento confirmado → aviso
  - [ ] Pedido despachado → aviso + rastreamento
  - [ ] Pedido entregue → agradecimento
  - [ ] Templates customizáveis (editável no admin)

- [ ] **Queues** (background jobs)
  - [ ] SendOrderNotificationJob
  - [ ] UpdateOrderStatusJob
  - [ ] Rodar com `php artisan queue:listen` em dev

#### Notas Técnicas
- Order number gerado com data (2026) + sequencial (000001)
- Shipping address salvo como JSON (flexível para país/cidade futura)
- OrderTracking é append-only (não editar, só adicionar)
- Email async via queues (não bloqueia request)
- Transação de banco ao criar order

#### Bloqueadores
- ❌ Nenhum

#### Dependências
- ✅ Fase 1, 2, 3, 4, 5

#### Próximo Passo
→ **Fase 7** (API Mobile - Sanctum)

---

### Fase 7 — API Mobile (REST + Sanctum) ⏳ PLANEJADO

**Status:** ⏳ **Planejado**  
**Duração Estimada:** Semana 5 (2026-10-15 → 2026-10-22)  
**Responsável:** TBD  

#### Entregáveis
- [ ] **Laravel Sanctum Configurado**
  - [ ] Token-based authentication
  - [ ] Token expiry em 30 dias
  - [ ] Refresh tokens

- [ ] **API Resources** (transformar models em JSON)
  - [ ] ProductResource (retorna product com imagens)
  - [ ] OrderResource (retorna order com items)
  - [ ] UserResource (retorna usuário sem password)

- [ ] **Endpoints de Autenticação** (/api/v1/auth)
  - [ ] POST /register → criar novo cliente
  - [ ] POST /login → retorna token
  - [ ] POST /logout → invalidar token
  - [ ] GET /me → dados do usuário autenticado
  - [ ] POST /refresh → renovar token

- [ ] **Endpoints de Produtos** (/api/v1)
  - [ ] GET /produtos → listar com filtros (category, page, limit)
  - [ ] GET /produtos/{id} → detalhe
  - [ ] Includes: images, category

- [ ] **Endpoints de Categorias** (/api/v1)
  - [ ] GET /categorias → listar todas

- [ ] **Endpoints de Carrinho** (/api/v1, autenticado)
  - [ ] GET /carrinho → ver carrinho do usuário
  - [ ] POST /carrinho/adicionar → add item (product_id, quantity)
  - [ ] POST /carrinho/remover → remove item (cart_item_id)
  - [ ] POST /carrinho/limpar → clear all
  - [ ] PATCH /carrinho/atualizar → update quantity

- [ ] **Endpoints de Checkout** (/api/v1, autenticado)
  - [ ] POST /checkout → criar order (address, payment_method, notes)
  - [ ] Retorna order_id, order_number

- [ ] **Endpoints de Pedidos** (/api/v1, autenticado)
  - [ ] GET /meus-pedidos → listar pedidos do cliente
  - [ ] GET /pedidos/{id} → detalhe do pedido
  - [ ] GET /pedidos/{id}/rastreamento → timeline

- [ ] **Endpoints de Endereços** (/api/v1, autenticado)
  - [ ] GET /enderecos → listar endereços salvos
  - [ ] POST /enderecos → criar novo
  - [ ] PATCH /enderecos/{id} → editar
  - [ ] DELETE /enderecos/{id} → deletar

- [ ] **Rate Limiting**
  - [ ] 100 requests/minuto por IP (público)
  - [ ] 1000 requests/minuto por token (autenticado)

- [ ] **Validação e Erros**
  - [ ] 400 Bad Request com detalhes de validação
  - [ ] 401 Unauthorized (token inválido/expirado)
  - [ ] 403 Forbidden (não autorizado)
  - [ ] 404 Not Found
  - [ ] 500 Internal Server Error

- [ ] **Documentação OpenAPI/Swagger**
  - [ ] Swagger UI em /api/docs
  - [ ] Especificação OpenAPI 3.0
  - [ ] Testar endpoints pelo Swagger

#### Notas Técnicas
- API versioning (/api/v1) para manutenção futura
- Bearer token authentication via Sanctum
- JSON responses estruturadas (com meta, data, errors)
- Paginação com cursor (não offset, mais escalável)
- Rate limiting via middleware

#### Exemplo de Response
```json
{
  "status": "success",
  "data": {
    "id": 1,
    "name": "Produto",
    "price": 9999,
    "images": [...]
  },
  "meta": {
    "page": 1,
    "total": 100,
    "per_page": 20
  }
}
```

#### Bloqueadores
- ❌ Nenhum

#### Dependências
- ✅ Fase 1-6

#### Próximo Passo
→ **Fase 8** (Testes e QA)

---

### Fase 8 — Testes e Qualidade ⏳ PLANEJADO

**Status:** ⏳ **Planejado**  
**Duração Estimada:** Semana 5-6 (2026-10-22 → 2026-10-29)  
**Responsável:** TBD  

#### Entregáveis
- [ ] **Testes de Autenticação**
  - [ ] Login com credenciais válidas
  - [ ] Login com credenciais inválidas
  - [ ] Logout e invalidação de token
  - [ ] Password reset flow

- [ ] **Testes CRUD de Produtos**
  - [ ] Criar produto (validação, upload de imagens)
  - [ ] Listar produtos (filtros, paginação)
  - [ ] Editar produto
  - [ ] Deletar produto
  - [ ] Listar apenas ativos (scope)

- [ ] **Testes de Carrinho**
  - [ ] Adicionar item ao carrinho
  - [ ] Remover item
  - [ ] Atualizar quantidade
  - [ ] Validar estoque
  - [ ] Sincronizar sessão ao login

- [ ] **Testes de Checkout**
  - [ ] Criar order com dados válidos
  - [ ] Validação de dados
  - [ ] Snapshot de preço (não mudar se produto mudar)
  - [ ] Diminuir estoque após order
  - [ ] Gerar número único

- [ ] **Testes de Permissões**
  - [ ] Admin pode acessar /admin
  - [ ] Customer não pode acessar /admin
  - [ ] Editor não pode deletar produtos
  - [ ] Policy validation

- [ ] **Testes de API**
  - [ ] Endpoints de autenticação
  - [ ] Endpoints de produtos (com e sem auth)
  - [ ] Rate limiting funciona
  - [ ] JWT token expiry

- [ ] **Testes de Banco de Dados**
  - [ ] Migrations up/down funcionam
  - [ ] Seeders populam corretamente
  - [ ] Constraints de integridade funcionam

- [ ] **Code Coverage**
  - [ ] Mínimo 70% cobertura de linhas
  - [ ] Relatório HTML gerado
  - [ ] Critérios: >= 60% controllers, >= 80% services

- [ ] **Linting e Formatação**
  - [ ] PHPStan level 5 (static analysis)
  - [ ] PHP-CS-Fixer (code formatting)
  - [ ] Psalm (type checking)

- [ ] **Testes de Segurança**
  - [ ] SQL Injection (usar Eloquent, prepared statements)
  - [ ] XSS (Blade auto-escape)
  - [ ] CSRF (tokens válidos)
  - [ ] Authorization bypass (policies)

- [ ] **Performance**
  - [ ] N+1 queries test (eager loading)
  - [ ] Cache funcionando
  - [ ] Assets minificados (Vite)

#### Notas Técnicas
- PHPUnit com SQLite em memória (testes rápidos)
- Factories para criar dados de teste
- Seeding dentro de testes
- Rollback automático após cada teste
- Testes Feature usam HTTP client
- Testes Unit usam mocking

#### Bloqueadores
- ❌ Nenhum

#### Dependências
- ✅ Fase 1-7

#### Próximo Passo
→ **Fase 9** (Deploy e Produção)

---

### Fase 9 — Deploy e Produção ⏳ PLANEJADO

**Status:** ⏳ **Planejado**  
**Duração Estimada:** Semana 6+ (2026-10-29 →)  
**Responsável:** TBD  

#### Entregáveis
- [ ] **GitHub Actions CI/CD**
  - [ ] Workflow para testes (PHPUnit + coverage)
  - [ ] Workflow para linting (PHPStan, PHP-CS-Fixer)
  - [ ] Workflow para deploy (manual)
  - [ ] Status badges no README

- [ ] **Staging Environment**
  - [ ] Setup em servidor staging
  - [ ] Environment específico (.env.staging)
  - [ ] Database separada
  - [ ] Testes pré-deploy

- [ ] **Database Migrations Seguro**
  - [ ] Migrations reversíveis
  - [ ] Backup antes de migrate em prod
  - [ ] Rollback strategy

- [ ] **Backup Automático**
  - [ ] Daily backup do database
  - [ ] Armazenamento em S3 (futuro)
  - [ ] Retenção de 30 dias

- [ ] **Monitoramento**
  - [ ] Uptime monitoring (Pingdom/Uptime Robot)
  - [ ] Error tracking (Sentry)
  - [ ] Performance monitoring (New Relic - futuro)

- [ ] **Logging Centralizado**
  - [ ] Logs estruturados (JSON)
  - [ ] Stack trace completo
  - [ ] Request/response logging (produção: apenas erros)

- [ ] **HTTPS/SSL**
  - [ ] Certificado Let's Encrypt
  - [ ] Auto-renewal
  - [ ] HSTS headers

- [ ] **Performance Tuning**
  - [ ] Database query optimization
  - [ ] CDN setup para assets
  - [ ] Gzip compression
  - [ ] HTTP/2 enabled
  - [ ] Caching headers otimizados

- [ ] **Security Hardening**
  - [ ] Remover debug info em produção
  - [ ] Configurar .env para prod
  - [ ] Rotate app key
  - [ ] Disable artisan commands em prod (via app.php config)
  - [ ] WAF rules (Cloudflare ou similar)

- [ ] **Email Production**
  - [ ] Configurar SMTP real (SendGrid, AWS SES)
  - [ ] SPF, DKIM, DMARC
  - [ ] Email templates testadas

- [ ] **Documentation**
  - [ ] Deployment guide (deployment.md)
  - [ ] Post-deploy checklist
  - [ ] Rollback procedures
  - [ ] Runbook de incidentes

#### Notas Técnicas
- GitHub Actions grátis para repositório público
- Environment secrets para API keys
- Database backup via mysqldump
- Monitoring uptime com webhook alerts

#### Bloqueadores
- ❌ Nenhum

#### Dependências
- ✅ Fase 1-8

#### Próximo Passo
→ **Pós-MVP** (Melhorias e integrações)

---

## 🛒 Trilha Comercial — Guest Checkout (GC-01 a GC-06)

> Prioridade máxima. Esta trilha é o caminho direto para a primeira venda real.
> Decisão completa em [docs/DECISAO_GUEST_CHECKOUT.md](./docs/DECISAO_GUEST_CHECKOUT.md).
> Nenhuma entrega desta trilha exige a Fase 3 (área de cliente).

---

### GC-01 — Carrinho e Identificação do Comprador ✅ Implementado

**Status:** ✅ Implementado e sincronizado com `origin/main` (sem pendência de `git pull`)  
**Commits:** `feed8a9`, `1338f80`, `2fe74c1`, `7535d2e`, `497a9ce` (GC-01.1: CEP e máscaras)

#### Entregáveis

- [x] `CartService` — carrinho de sessão com revalidação de preço e estoque
- [x] Livewire: `AddToCartButton`, `CartCounter`, `CartPage`
- [x] Rota `GET /carrinho`
- [x] Livewire: `BuyerForm` — identificação e endereço sem autenticação
- [x] `CheckoutSession` — dados do comprador na sessão
- [x] Rota `GET /finalizar-compra`
- [x] Testes: `CartServiceTest`, `CartComponentsTest`, `CartRevalidationTest`, `CheckoutBuyerTest` (922 linhas de testes)
- [x] Seeder de desenvolvimento: `StorefrontDevelopmentSeeder`, `DevelopmentAdminSeeder`
- [x] Documentação: `docs/DEV_ENV_04_AMBIENTE_DESENVOLVIMENTO.md`

#### Critérios de aceite pendentes de validação local

- [x] `composer test` passa com todos os novos testes — 1.039 passaram, 8 ignorados, segundo [GC-01.1.md](./docs/GC-01.1.md) (registro do autor, não reexecutado na revisão de 2026-12-08)
- [ ] Adicionar produto ao carrinho sem login → carrinho persiste na sessão
- [ ] Remover produto → carrinho atualizado sem reload de página
- [ ] Produto esgotado → botão desabilitado, aviso visível, checkout bloqueado
- [ ] Formulário do comprador valida e rejeita dados inválidos
- [ ] Recarregar a página do checkout mantém os dados preenchidos

---

### GC-02 — Cálculo de Frete e Seleção de Entrega 🔄 Em andamento

**Status:** 🔄 Em andamento — GC-02-B concluída; GC-02-C e GC-02-F pendentes  
**Depende de:** GC-01 (concluída); infraestrutura logística L01.1 a L01.3 (concluída)

#### Entregáveis

- [x] GC-02-B — preparação multivolume (um pacote por unidade, até 50; `docs/LOGISTICA_L01.3.md`)
- [ ] GC-02-C — `FrenetAdapter` (cotação real; requer credenciais sandbox)
- [ ] GC-02-F — `ShippingStep` (seleção de modalidade na interface)
- [ ] Integração do CEP do checkout com o `ShippingService`
- [ ] Cotação de frete via Frenet ou Melhor Envio (quando credenciais configuradas)
- [ ] Fallback para frete fixo ou "a calcular" quando provedor indisponível
- [ ] Seleção de modalidade de entrega com prazo e valor
- [ ] Recálculo antes da confirmação do pedido
- [ ] Exibição de prazo estimado de entrega
- [ ] Registro da modalidade selecionada na sessão do checkout
- [ ] Tratamento de produto sem perfil logístico configurado

#### Critérios de aceite

- [ ] Cotação de frete retorna valores reais do provedor (sandbox)
- [ ] Indisponibilidade do provedor não impede a finalização do pedido
- [ ] Prazo e valor corretos exibidos antes do pagamento
- [ ] Frete zerado para produtos digitais / retirada na loja

---

### GC-03 — Registro do Pedido 📋 Planejado

**Status:** 📋 Planejado  
**Depende de:** GC-01, GC-02

#### Entregáveis

- [ ] Migration: `orders` (`user_id` nullable, `order_number` único, dados do comprador, endereço, frete, subtotal, total, status)
- [ ] Migration: `order_items` (snapshot: `product_id`, `product_name`, `sku`, `unit_price`, `quantity`, `subtotal`)
- [ ] Migration: `order_status_history` (timeline de status)
- [ ] `Order` model com scopes de status e relacionamentos
- [ ] `OrderItem` model — snapshot imutável de preços e nomes
- [ ] `OrderService::create()` — transacional: valida estoque → reserva → cria pedido → baixa estoque → limpa carrinho
- [ ] Número de pedido único e legível (ex: `UAU-2026-000001`)
- [ ] Rota `POST /finalizar-compra` — criação do pedido
- [ ] Redirecionamento para página de confirmação
- [ ] Proteção contra submissão dupla (idempotência de sessão)

#### Critérios de aceite

- [ ] Pedido criado com `user_id = NULL` para visitante
- [ ] Snapshot do preço preservado quando o produto muda de valor
- [ ] Estoque decrementado atomicamente ao criar o pedido
- [ ] Carrinho limpo após pedido criado com sucesso
- [ ] Rollback completo se qualquer etapa falhar (produto sem estoque, DB error)
- [ ] Dois visitantes não conseguem comprar a última unidade simultaneamente

---

### GC-04 — Reservas de Estoque e Concorrência 📋 Planejado

**Status:** 📋 Planejado  
**Depende de:** GC-03, `StockService` existente (E05)

#### Entregáveis

- [ ] Campo `quantity_reserved` já existe em `product_stocks` — integrar com `OrderService`
- [ ] Reserva na criação do pedido (`pending`) — bloqueia o estoque
- [ ] Confirmação do pagamento → baixa do físico e libera reserva
- [ ] Cancelamento do pedido → libera reserva
- [ ] Expiração automática de reservas sem pagamento (job agendado)
- [ ] `lockForUpdate` em `product_stocks` durante a reserva
- [ ] Idempotência: mesmo pedido não reserva duas vezes

#### Critérios de aceite

- [ ] Duas sessões simultâneas tentando comprar a última unidade → apenas uma tem sucesso
- [ ] Pedido cancelado libera o estoque para nova venda
- [ ] Reserva expirada após X horas libera automaticamente

---

### GC-05 — Pagamento (Pix via Mercado Pago) 📋 Planejado

**Status:** 📋 Planejado  
**Depende de:** GC-03

#### Entregáveis

- [ ] Integração com Mercado Pago SDK (PHP)
- [ ] Criação de cobrança Pix associada ao pedido
- [ ] Exibição do QR Code e copia-e-cola ao comprador
- [ ] Polling de status (via AJAX) ou page refresh com timer
- [ ] Webhook `POST /webhook/mercadopago` com validação de assinatura
- [ ] Atualização de status do pedido ao receber confirmação
- [ ] Idempotência: mesmo evento de pagamento não confirma duas vezes
- [ ] Expiração de Pix (30 minutos)
- [ ] Tratamento de falhas de comunicação com o provedor
- [ ] `OrderPayment` model com `external_id`, `status`, `paid_at`
- [ ] Logs auditáveis (sem expor dados sensíveis)
- [ ] Credenciais em variáveis de ambiente (nunca no código)
- [ ] Testes iniciais em sandbox antes de produção

#### Critérios de aceite

- [ ] QR Code gerado e exibido ao visitante após confirmação do pedido
- [ ] Pagamento simulado em sandbox → pedido atualizado para `paid`
- [ ] Webhook com assinatura inválida → rejeitado (HTTP 403)
- [ ] Pagamento não confirmado após 30 min → pedido expira, estoque liberado
- [ ] Nenhuma informação sensível de pagamento armazenada além do necessário

---

### GC-06 — Pós-Venda, E-mails e Acompanhamento 📋 Planejado

**Status:** 📋 Planejado  
**Depende de:** GC-03, GC-05

#### Entregáveis

- [ ] E-mail de pedido criado (número, itens, total, link de acompanhamento)
- [ ] E-mail de pagamento confirmado
- [ ] E-mail de pedido despachado (com código de rastreio)
- [ ] Página pública de consulta de pedido: `GET /pedido/{token}` — dupla verificação (número + e-mail)
- [ ] Token seguro de consulta (não expor apenas o número sequencial)
- [ ] Timeline de status do pedido para o comprador
- [ ] Admin: listagem de pedidos com filtros (status, data, número)
- [ ] Admin: detalhe do pedido com itens, pagamento e histórico
- [ ] Admin: atualização manual de status (processando → despachado → entregue)
- [ ] Convite opcional de cadastro por e-mail após compra confirmada
- [ ] Link seguro de criação de conta (token único, 72h de validade)

#### Critérios de aceite

- [ ] Visitante recebe e-mail de confirmação em até 5 minutos após o pedido
- [ ] Consulta de pedido por número + e-mail retorna status sem expor dados de terceiros
- [ ] Admin consegue registrar expedição com código de rastreio
- [ ] Convite de cadastro funciona sem vínculo automático por e-mail coincidente

---

## 🚀 Pós-MVP — Roadmap Futuro

### Sprint 2.1 — Integrações de Pagamento
**Status:** 📋 Planejado (após v1.0)

- [ ] Mercado Pago integration
  - [ ] Webhook para confirmação de pagamento
  - [ ] Atualizar order status automaticamente
  - [ ] Suporte para boleto e cartão

- [ ] Stripe integration (futuro)
  - [ ] Checkout via Stripe
  - [ ] Webhooks

- [ ] Pix (Bradesco/Banco24h - futuro)

- [ ] Cupons de Desconto
  - [ ] Model Coupon (code, discount_amount, usage_limit)
  - [ ] Validar cupom no checkout
  - [ ] Aplicar desconto ao order total

### Sprint 2.2 — Inteligência de Cliente
**Status:** 📋 Planejado (após v1.0)

- [ ] Analytics Básico
  - [ ] Dashboard de vendas (últimos 7/30 dias)
  - [ ] Produto mais vendido
  - [ ] Receita total
  - [ ] Número de pedidos

- [ ] Relatórios Administrativos
  - [ ] Vendas por período (CSV export)
  - [ ] Produtos mais vendidos
  - [ ] Clientes com mais compras
  - [ ] Taxa de conversão

- [ ] Recommendations
  - [ ] Produtos relacionados (algoritmo simples)
  - [ ] "Você pode gostar" (baseado em compras similares)

### Sprint 2.3 — Otimizações
**Status:** 📋 Planejado (após v1.0)

- [ ] Cache L2
  - [ ] Query cache com Redis
  - [ ] Fragment cache em views

- [ ] CDN de Imagens
  - [ ] Cloudinary ou Imgix integration
  - [ ] Lazy loading automático

- [ ] Worker de Filas
  - [ ] Redis queue em produção
  - [ ] Supervisor para manter processo vivo

### Sprint 3.1 — Wishlist & Avaliações
**Status:** 📋 Planejado

- [ ] Wishlist (favoritos)
  - [ ] Model Wishlist
  - [ ] Compartilhável via link
  
- [ ] Avaliações de Produtos
  - [ ] Rating (1-5 estrelas)
  - [ ] Comentários
  - [ ] Moderação

---

## 📊 Métricas de Sucesso

| Métrica | Target | Atual | Status |
|---------|--------|-------|--------|
| Cobertura de Testes | 70%+ | - | 🔄 Em andamento |
| Performance (FCP) | < 1.5s | - | 📋 Planejado |
| Performance (LCP) | < 2.5s | - | 📋 Planejado |
| Uptime | 99%+ | - | 📋 Planejado |
| Tempo de Checkout | < 2 min | - | 📋 Planejado |
| Mobile Score (Lighthouse) | 85+ | - | 📋 Planejado |
| SEO Score (Lighthouse) | 90+ | - | 📋 Planejado |

---

## 📅 Timeline Completa

```
Setembro 2026
├── 04-10: Fase 1 — Docker + Laravel ✅ [CONCLUÍDA]
├── 10-17: Fase 2 — CMS & Admin ⏳
├── 17-24: Fase 3 — Auth & Roles ⏳
└── 24-30: Fase 4 — Produtos ⏳

Outubro 2026
├── 01-08: Fase 5 — Carrinho ⏳
├── 08-15: Fase 6 — Pedidos ⏳
├── 15-22: Fase 7 — API Mobile ⏳
├── 22-29: Fase 8 — Testes ⏳
└── 29+  : Fase 9 — Deploy ⏳

Pós-MVP (Novembro+)
├── Sprint 2.1 — Pagamentos
├── Sprint 2.2 — Analytics
└── Sprint 2.3 — Otimizações
```

---

## 🔗 Como Acompanhar

### 1. **GitHub Issues**
Cada tarefa da roadmap tem uma issue correspondente tagada com `fase-X` (fase-1, fase-2, etc) e tipo (feature, bug, docs).

### 2. **GitHub Projects**
Board com colunas: Backlog → Todo → In Progress → In Review → Done

### 3. **Este Arquivo**
Atualizado toda segunda-feira com progresso real.

### 4. **Releases**
- `v0.1` → Fase 1 concluída
- `v0.2` → Fase 2 concluída
- ...
- `v1.0` → MVP completo (Fase 9)

---

## ⚠️ Bloqueadores Conhecidos

- ✅ **F2.1 — Fundação do CMS:** concluída.
- ✅ **F2.2 — Fundação do Admin:** concluída (A, B e C).
- ✅ **F2.4 — Páginas Estáticas:** concluída.
- ✅ **F2.7 — Biblioteca de Mídia:** concluída integralmente em 2026-09-06
  (F2.7-A, F2.7-B e F2.7-C). Nenhum bloqueador arquitetural conhecido para a
  próxima etapa: a dependência técnica da F2.3-C foi satisfeita e ela já foi
  concluída, encerrando a F2.3. A autorização granular permanece na Fase 3.
- ✅ **F2.5 — Banners:** concluída em 2026-09-07, com F2.5-A e F2.5-B em
  2026-09-06 e F2.5-C em 2026-09-07. A F2.6 vem depois dela. Nenhum bloqueador
  conhecido.
- ✅ **F2.6 — Menus:** concluída em 2026-11-02 (F2.6-A em 2026-09-07, F2.6-B
  em 2026-09-08, F2.6-C em 2026-11-02). Nenhum bloqueador conhecido.
- ⚠️ **Prazo do MVP comercial:** a data de 2026-12-13 está em risco (ver Status
  Geral). Não há bloqueador técnico, mas faltam GC-02-C a GC-06.
- ⚠️ **Credenciais sandbox da Frenet** (e, depois, do Mercado Pago): necessárias
  para GC-02-C e GC-05. Dependem de ação do proprietário.

---

## 📝 Últimas Atualizações

- **2026-09-04:** Criação inicial do ROADMAP
- **2026-09-04:** Fase 1a — infraestrutura Docker concluída e validada ✅
- **2026-09-04:** Varredura de fidelidade na documentação: itens que estavam
  marcados como prontos sem existir no repositório (Laravel, migrations,
  seeders, Vite, Livewire) foram revertidos para pendente
- **2026-09-04:** Fase 1b — Laravel 12.69.1, Livewire 4.4.3, Vite 7 e
  TailwindCSS 4 instalados; migrations iniciais aplicadas; `composer test`
  passando. Fase 1 concluída ✅
- **2026-09-04:** F2.1-A concluída — persistência e contrato de SiteSetting.
  Commit: `5c9194a9e50a6cbaa13df950de0beee3a4d936d3`
- **2026-09-04:** F2.1-B concluída — SiteSettingService, cache Redis com TTL
  de 5 minutos e invalidação explícita. Commit: `db113a0255791b35f2a8fb88081b6afe95c2f663`
- **2026-09-04:** F2.1-C concluída — hardening e testes de regressão da
  fundação de SiteSetting. Commit: `d79f83c77b20947b4565eb52f99f2ae3273ebb2b`
- **2026-09-04:** Decisão arquitetural da F2.2 resolvida — autenticação mínima
  para `/admin` na F2.2; autorização granular permanece na Fase 3. F2.2 pronta
  para implementação.
- **2026-09-04:** Modelo de negócio explicitado como e-commerce próprio
  single-store; marketplace e lojistas terceiros estão fora do escopo. A role
  `lojista` foi substituída por `operador` no planejamento da Fase 3.
- **2026-09-04:** F2.2 decomposta em F2.2-A (Fortify mínimo + autenticação),
  F2.2-B (layout administrativo e navegação) e F2.2-C (dashboard, navegação
  ativa e hardening), permitindo evolução incremental sem antecipar a Fase 3.
- **2026-09-04:** F2.2-A concluída e validada — Fortify mínimo, login/logout e
  proteção de `/admin` por middleware `auth`. Commit:
  `bf175ec9a1e3068bf3d67ee1f051c8a07ad3434a`. A F2.2 segue em desenvolvimento
  até a conclusão de F2.2-B e F2.2-C.
- **2026-09-04:** F2.2-B concluída e validada — layout administrativo único,
  sidebar, topbar, breadcrumbs e migração de `/admin` para o layout, com
  responsividade básica sem JavaScript. Commit:
  `a178dd8d6fa865433f6fe407b223ca98d276a96d`. A F2.2 segue em desenvolvimento
  até a conclusão da F2.2-C.
- **2026-09-04:** F2.2-C concluída e validada — dashboard estrutural,
  navegação ativa e testes de hardening de autenticação, layout e navegação.
  Commit: `359bdf16afe4d97ff7982e49de85c866491f85d7`.
- **2026-09-04:** **F2.2 — Fundação do Admin encerrada** com as três subfases
  concluídas e validadas. A dependência que bloqueava F2.3, F2.4 e F2.7 está
  satisfeita; as três ficam liberadas para início. Próxima subfase: F2.3 —
  Configurações Globais.
- **2026-09-04:** F2.3-A concluída e validada — configurações gerais do CMS
  (nome, email de suporte, telefone e endereço) sobre `SiteSettingService`, que
  ganhou `setMany()` transacional. Commit:
  `07ce5221669af5b150393c2d57525057f97e1e4e`. 64 testes / 197 assertions.
  Próxima subfase: F2.3-B — Tema e cores.
- **2026-09-04:** F2.3-B — Tema e cores concluída. Commit técnico:
  `98244c3028d9e087669c8c8826ea1ba13bed29ef`. Três cores configuráveis em
  `#RRGGBB` sobre o `ThemeService`, persistidas por
  `SiteSettingService::setMany()`, expostas como CSS variables de runtime, com
  preview server-side e integração mínima ao frontend público. Validação: 96
  testes / 307 assertions. Próxima subfase planejada: F2.4 — Páginas Estáticas.
- **2026-09-04:** F2.4 — contrato arquitetural definido antes da
  implementação: `Page` com identidade `BIGINT` estável; slug único, editável e
  mutável; rota pública `/paginas/{slug}`; estados `draft`/`published`;
  conteúdo Markdown com renderização segura; `SoftDeletes`; SEO mínimo; preview
  administrativo compartilhando o renderer; `PageService` sem Repository; e
  integração futura com a F2.6 pela identidade da página. **A F2.4 permanece
  planejada e não iniciada** — nenhum código foi escrito.
- **2026-09-05:** F2.4 reorganizada documentalmente em três subfases
  internas — F2.4-A (fundação de domínio e persistência), F2.4-B
  (administração e CRUD) e F2.4-C (publicação, Markdown, preview e SEO) —, com
  contratos arquiteturais compartilhados extraídos para uma seção única. Na
  revisão da divisão, a responsabilidade do `PageService` foi corrigida: seu
  **núcleo** pertence à F2.4-A, onde ficam as invariantes de entidade e de
  slug que precisam ser testadas antes de existir interface; a F2.4-B consome
  esse serviço e pode estendê-lo com consultas administrativas compatíveis, sem
  duplicar regras no Controller, no Form Request, em Observer ou no Model.
  Nenhuma decisão arquitetural nova foi introduzida e **nenhuma implementação
  foi iniciada**: a F2.4 e as três subfases permanecem 📋 planejadas, com todos
  os itens em `[ ]`. A sequência global da Fase 2 permanece inalterada e a F2.6
  continua dependendo da F2.4 completa.
- **2026-09-05:** F2.4-A — Fundação de domínio e persistência concluída.
  Commit técnico: `253315872d6eda3d6b45e2ce3db9d319e2adcce0`. Entrega o model
  `Page`, a migration `pages`, o enum `PageStatus`, `SoftDeletes` e o núcleo do
  `PageService` com as invariantes de slug — geração, normalização, colisão
  determinística, limite de 255 e reserva do slug de páginas soft-deleted —,
  tudo exercitado sem HTTP. Validação: 47 testes focados / 93 assertions e 143
  testes / 400 assertions na suíte completa. **A F2.4 passa a ⏳ em
  desenvolvimento**: F2.4-B e F2.4-C continuam planejadas, e a F2.6 segue
  bloqueada até a F2.4 completa. Próxima etapa: F2.4-B — Administração e CRUD.
- **2026-09-05:** F2.4-B — Administração e CRUD concluída. Commit técnico:
  `232af8c8485a102552fc156fb490146790525811`. CRUD administrativo de páginas
  estáticas com Controller fino, `StorePageRequest`/`UpdatePageRequest`,
  integração integral ao `PageService`, listagem paginada com estado vazio,
  criação, edição, exclusão lógica por `SoftDeletes`, sidebar, breadcrumbs e
  testes de integração. A única extensão do serviço foi `paginate()`, para que
  a listagem não consultasse o Eloquent a partir do Controller; nenhuma
  invariante da F2.4-A mudou. Validação: 32 testes / 152 assertions da F2.4-B,
  47 testes / 93 assertions da F2.4-A sem regressão e 175 testes / 551
  assertions na suíte completa. **A F2.4-C permanece planejada**, a F2.4
  continua em desenvolvimento e a F2.6 segue bloqueada até a F2.4 completa.
- **2026-09-05:** F2.4-C — Publicação, Markdown, preview e SEO concluída.
  Commit técnico: `f650c18ece6a52491ad2b2105a8dc4bca26acb6c`. Declara
  `league/commonmark` como dependência direta e entrega o `PageContentRenderer`
  com HTML cru removido, links inseguros bloqueados e profundidade limitada;
  `PageService::findPublishedBySlug()` expondo apenas páginas publicadas; a
  rota pública `/paginas/{slug}` com 404 para rascunho, excluída logicamente e
  slug inexistente — inclusive para visitante autenticado; preview
  administrativo por `Page.id` protegido por `auth`, compartilhando renderer e
  parcial com a página pública; e SEO mínimo com `meta_title`, fallback para
  `title` e meta description opcional, ambos escapados. Validação: 48 testes /
  107 assertions da F2.4-C e 223 testes / 660 assertions na suíte completa.
- **2026-09-05:** **F2.4 — Páginas Estáticas encerrada**, com as três subfases
  concluídas e validadas — F2.4-A (`2533158`), F2.4-B (`232af8c`) e F2.4-C
  (`f650c18`). A dependência da F2.6 em relação à F2.4 fica **satisfeita**, o
  que não a antecipa na ordem de execução: a próxima etapa planejada é a **F2.7
  — Biblioteca de Mídia**, seguida de F2.3-C, F2.5 e só então F2.6.
- **2026-09-06:** F2.7 — auditoria arquitetural documental concluída sobre o
  HEAD `9ab0629`, confrontando o contrato anterior com o código realmente
  existente no repositório. O entregável genérico — "upload", "armazenamento",
  "processamento/compressão" — foi substituído por contrato testável, e a
  subfase foi dividida em **F2.7-A** (domínio, persistência e storage),
  **F2.7-B** (upload e processamento) e **F2.7-C** (biblioteca administrativa e
  exclusão protegida). Decisões fechadas: identidade em `Media.id` `BIGINT`;
  schema `media` **sem** `extension`, **sem** `SoftDeletes`, com `width`/`height`
  obrigatórios e `UNIQUE (disk, path)`; disco `public` explícito, centralizado e
  persistido por registro; path `media/{YYYY}/{MM}/{nome-gerado}.{ext}` com nome
  opaco independente do arquivo enviado; URL sempre **derivada**, nunca
  persistida; tipos restritos a JPEG e PNG, com WebP dentro do escopo da F2.7-B
  mas **inaceitável até que o gate técnico dela seja cumprido** (bibliotecas no
  Docker, GD recompilado, `gd_info()['WebP Support'] === true` comprovado e uma
  codificação WebP real passando), **GIF explicitamente rejeitado** e SVG fora
  do escopo; limite de 5 MB somado a guarda de **6000 × 6000 px** contra
  *decompression bomb* — 6000 e não 8000 porque o buffer decodificado não é o
  único consumo de memória concorrente da requisição;
  pipeline `orient()` → `scaleDown(2000, 2000)` → *encode* por formato, sem
  conversão e sem *upscale*; apenas a versão processada é armazenada; exclusão
  na ordem **registro primeiro, arquivo depois**, com os limites de consistência
  entre banco e filesystem declarados em vez de atomicidade prometida; e
  verificação de "mídia em uso" por um registro de verificadores **de instância
  compartilhada** — o mesmo estado lógico em que os consumidores chamam
  `register()` é o consultado pelo `MediaService` em `isInUse()` —, preservando
  as direções `F2.7 → F2.3-C` e `F2.7 → F2.5` e funcionando com **zero
  consumidores**. Sem Repository. A auditoria também converteu os dois achados
  de ambiente em **gates com dono**: o operacional da F2.7-A (`storage:link`,
  com roteiro de verificação no Docker real, já que `Storage::fake()` não
  comprova o symlink) e o técnico da F2.7-B (suporte a WebP no GD, em quatro
  passos); e corrigiu o contrato de compressão de PNG, cujo *encoder* na versão
  instalada **não possui** parâmetro de qualidade. **A F2.7 permanece 📋
  planejada e não iniciada**:
  nenhum código foi escrito, nenhuma migration criada e nenhum pacote instalado;
  F2.7-A, F2.7-B e F2.7-C nascem 📋 planejadas, com todos os itens em `[ ]`. A
  ordem global da Fase 2 permanece inalterada.
- **2026-09-06:** F2.7-A — Domínio, persistência e storage concluída. Commit
  técnico: `8811b757c6b6f744854df5aedaaddc0a5cf46ba1`. Entrega o model `Media`
  com identidade `BIGINT` estável e sem `SoftDeletes`, a migration `media` com
  `UNIQUE (disk, path)` e dimensões obrigatórias, e o núcleo do `MediaService`:
  disco `public` explícito numa constante única, geração de path
  `media/{YYYY}/{MM}/{ULID}.{ext}` com nome físico opaco e allowlist de extensão
  como defesa contra *path traversal*, URL derivada do disco gravado em cada
  registro e paginação de 24 itens em `id DESC`. Acompanham uma `MediaFactory`
  sem efeitos colaterais no filesystem e a documentação operacional do
  `storage:link` no README e na instalação rápida. O **gate operacional da
  F2.7-A foi cumprido no Docker real**: `storage:link` executado, arquivo de
  prova gravado no disco `public`, URL resolvida, `HTTP 200` confirmado por
  `/storage/...` e arquivo removido ao final — verificação de ambiente, já que
  `Storage::fake('public')` não comprova o symlink. A migration foi validada
  contra o MySQL 8.4 com `up()`, rollback e reaplicação, sem tocar nas fases
  anteriores. Validação: 41 testes focados / 99 assertions e 264 testes / 759
  assertions na suíte completa, com sete *mutation checks* confirmando que os
  testes pegam os defeitos que deveriam; Pint sem violações, `composer validate`
  válido e `composer audit` sem vulnerabilidades. **A F2.7 passa a ⏳ em
  desenvolvimento**: F2.7-B e F2.7-C continuam 📋 planejadas, e a F2.3-C e a
  F2.5 seguem aguardando a F2.7 **completa** — a conclusão da F2.7-A não as
  libera. Nada de upload, processamento de imagem, interface administrativa ou
  exclusão foi antecipado, e o gate técnico do WebP continua pendente na
  F2.7-B. Próxima etapa: **F2.7-B — Upload e processamento**.
- **2026-09-06:** F2.7-B — Upload e processamento concluída. Commit técnico:
  `29fdacb8f9a5e8d1de3cf26f2d8811bad83eb136`, publicado em `main` e verificado
  remotamente. Entrega o `StoreMediaRequest` com upload de **um único arquivo**
  validado por **MIME real** do conteúdo — nunca pela extensão ou pelo
  `Content-Type` do cliente —, limite de 5 MB e guarda de 6000 × 6000 px
  aplicada na validação, antes da decodificação. O `MediaService` ganhou
  `store(UploadedFile): Media`, com pipeline `decodeSplFileInfo()` →
  `orient()` → `scaleDown(2000, 2000)` → `encode()` → `Storage::put()` →
  `Media::create()`, preservando `generatePath()`, `url()` e `paginate()` da
  F2.7-A. O **gate técnico do WebP foi cumprido nos quatro passos** —
  `libwebp`/`libwebp-dev` no `Dockerfile`, GD recompilado com `--with-webp`,
  `gd_info()['WebP Support'] === true` e uma codificação WebP real pelo
  Intervention —, e a aceitação de `image/webp` passou a derivar da capacidade
  do runtime por `ImageCapabilities`, sem env nem *feature flag*. A orientação
  ficou sob controle explícito da aplicação: o `ImageManager` é instanciado com
  `autoOrientation: false` para que `orient()` seja quem aplica a rotação, e o
  arquivo armazenado sai fisicamente orientado, com EXIF e GPS descartados na
  recodificação. `size`, `width` e `height` descrevem o arquivo realmente
  gravado, o formato de entrada é preservado sem conversão, e a criação segue a
  ordem arquivo → registro, com remoção compensatória de melhor esforço se a
  persistência falhar. Validação: 34 testes / 148 assertions da F2.7-B, 41
  testes / 99 assertions da F2.7-A sem regressão, 298 testes / 907 assertions na
  suíte completa; Pint, `composer validate`, `composer audit` e
  `git diff --check` verdes; oito mutation checks confirmando resize, encoder,
  extensão, `size`, cleanup, filesystem, capability de WebP e orientação. **A
  F2.7 permanece ⏳ em desenvolvimento** — a F2.7-C não foi iniciada, e nem a
  F2.3-C nem a F2.5 são liberadas por esta conclusão: ambas continuam
  aguardando o encerramento completo da F2.7. Próxima etapa: **F2.7-C —
  Biblioteca administrativa e exclusão protegida**.
- **2026-09-06:** **F2.3-C — Logo e favicon concluída, encerrando a F2.3.**
  Commits técnicos: `b63f14dacef95d4d31a0483925dbfe098190f922`
  (`feat(fase-2): adiciona logo e favicon com protecao de midia`) e
  `ad248d1b2db265754d13c7bd4186d7fc24d1902b`
  (`fix(fase-2): restringe favicon da identidade visual a PNG`) — o segundo foi
  correção residual contratual, alinhando o favicon ao contrato de PNG que já
  estava documentado antes da implementação. Entrega o `VisualIdentityService`
  como camada autoritativa, com as chaves `site.logo_media_id` e
  `site.favicon_media_id` guardando **`Media.id`** — `type = integer` quando há
  seleção, `type = null` quando não há —, nunca caminho nem URL; a URL é sempre
  derivada da mídia pela infraestrutura da F2.7, e uma referência órfã degrada
  para ausência em vez de quebrar o storefront. Logo e favicon são persistidos
  numa única chamada a `SiteSettingService::setMany()`, reutilizando a
  atomicidade já existente. A tela administrativa
  `/admin/configuracoes/identidade-visual` entrou com dois `select`
  server-side, sem upload próprio, Livewire, Alpine, modal ou seletor global, e
  "Identidade visual" passou a integrar a navegação de Configurações. No
  storefront, a logo vira `<img>` com fallback textual preservado, e o
  `<link rel="icon">` só é emitido quando há favicon resolvido. A logo aceita
  JPEG, PNG e WebP; **o favicon aceita somente `image/png`** — restrição do
  consumidor, decidida pelo `mime_type` gravado pela F2.7, que segue aceitando
  os três formatos, sem `.ico`, sem SVG e sem conversão automática. Os
  consumidores `Logo do site` e `Favicon do site` foram registrados no
  `MediaUsageRegistry`, que permanece genérico: mídia em uso não pode ser
  excluída, a mesma mídia pode acumular os dois usos, e trocar ou limpar a
  referência libera a anterior. Validação: 365 testes / 1110 assertions na
  suíte completa e 218 / 685 nas regressões focadas, contra o MySQL 8.4 real;
  Pint, `composer validate`, `composer audit`, `npm run build` e
  `git diff --check` verdes; mutation checks manuais de A a G, com destaque
  para F (quebra da gravação conjunta) e G (remoção da restrição PNG). Nenhuma
  migration criada. **A F2.3 está encerrada** com A, B e C concluídas; a Fase 2
  segue ⏳ em desenvolvimento, e a próxima etapa operacional é a **F2.5 —
  Banners**, seguida da F2.6 — nenhuma das duas iniciada.
- **2026-09-06:** **F2.5-A — Domínio, persistência e Service Layer concluída**,
  iniciando a F2.5. Commit técnico
  `f7fb5437776afb525ea1fa3b708feb4da086d4a3`
  (`feat(banners): implementa dominio e service da F2.5-A`), sobre o contrato
  arquitetural congelado em `d7937f3`. Entrega a migration `banners` com o
  schema contratado — `sort_order INT UNSIGNED NOT NULL` sem default,
  `is_active BOOLEAN NOT NULL DEFAULT FALSE`, FK `media_id → media.id` com
  `ON DELETE RESTRICT`, índice `(position, is_active, sort_order)` e **sem**
  `UNIQUE (position, sort_order)` —, o enum `BannerPosition` com `hero`,
  `sidebar` e `footer`, o model `Banner` sem `SoftDeletes` referenciando
  `Media.id` (nunca `path` nem URL) e o `BannerService` como camada
  autoritativa, com `create()`, `update()`, `delete()` e
  `orderedForPosition()`. A ordem é contextual à posição: criação anexa ao fim
  com `MAX(sort_order) + 1`, posição vazia começa em `1`, atualizar sem trocar
  de posição preserva a ordem e trocar de posição move para o fim do destino;
  a consulta usa `sort_order ASC, id ASC`. A atomicidade veio de
  **`MAX` como locking read + `DB::transaction(..., 3)` + captura da posição
  persistida no `update()`**, validada no MySQL canônico em `REPEATABLE READ`
  com sessões concorrentes reais, sem nenhuma duplicata de `sort_order`. O
  `link_url` é opcional e normalizado — vazio vira `null`, `trim` antes de
  validar, sem inventar protocolo —, aceitando apenas caminho interno iniciado
  por `/` ou URL `http`/`https` com host válido. O consumidor **`Banner`** foi
  registrado no `MediaUsageRegistry`, que permanece genérico, com a FK como
  segunda barreira; excluir um banner remove somente o banner. Validação: 105
  testes / 152 assertions focados e 470 / 1262 na suíte completa, contra o
  MySQL 8.4.11 real; Pint, `composer validate`, `composer audit` e
  `git diff --check` verdes. **Sem interface administrativa, sem consulta
  pública e sem alteração da home** — F2.5-B e F2.5-C seguem 📋 planejadas, a
  F2.5 continua ⏳ em desenvolvimento e a Fase 2 também.
- **2026-09-06:** **F2.5-B — Administração e ordenação concluída.** Commit
  técnico `a369ce85953edfa46639d347e085a51f1c2c1d69`
  (`feat(banners): implementa administracao e ordenacao da F2.5-B`). Entrega o
  CRUD administrativo com Controller, Form Requests e Blade, seleção de mídia
  existente e ordenação por `moveUp()`/`moveDown()` dentro de cada `position`.
  A concorrência move/move, move/create e entre posições foi validada no MySQL
  8.4.11 em `REPEATABLE READ`, sem duplicatas permanentes nem estado parcial;
  a suíte completa passou com 541 testes / 1495 assertions. A F2.5 permanece ⏳
  em desenvolvimento e a próxima etapa é a F2.5-C; a F2.6 continua planejada.
- **2026-09-07:** **F2.5-C — Consulta pública, integração e hardening
  concluída, encerrando a F2.5 — Banners.** Commit técnico
  `55dff08d8f002f27d2cfd1c359ed8df8d3f8b3fd`
  (`feat(banners): integra consulta publica da F2.5-C`). Entrega
  `BannerService::activeForPosition()` — `with('media')`, `position`,
  `is_active = true` e `sort_order ASC, id ASC` —, preservando
  `orderedForPosition()` como consulta de domínio e administração, com ativos e
  inativos, e **sem cache**. A integração pública é uma só, `hero → home`: a
  home comercial foi preservada, a URL vem de `MediaService::url()`, o
  `alt_text` vem do próprio `Banner` e o link envolve a imagem apenas quando
  existe. `sidebar` e `footer` continuam sem superfície pública. Validação: 287
  testes / 773 assertions focados, 226 / 797 nas regressões administrativas e
  569 / 1583 na suíte completa contra o MySQL 8.4.11 em `REPEATABLE-READ`, sem
  falhas — +28 testes e +88 assertions sobre o baseline de 541 / 1495; Pint,
  `composer validate --strict`, `composer audit`, `npm run build` e
  `git diff --check` verdes. Com A, B e C concluídas, a **F2.5 está
  concluída**; a Fase 2 permanece ⏳ em desenvolvimento e a próxima etapa é a
  **F2.6 — Menus**.
- **2026-09-07:** **F2.6 — auditoria arquitetural documental concluída**, antes
  de qualquer código. A F2.6 foi dividida em **F2.6-A → F2.6-B → F2.6-C** e o
  contrato fechou: `Menu` com identidade técnica em `code` — único, no formato
  canônico e **imutável** — e `MenuItem` com rótulo, tipo, ordem e estado;
  destino por **enum `MenuItemType` (`page`/`url`)**, sem polimorfismo, com
  `page_id` e `url` mutuamente exclusivos; vínculo interno por **`Page.id`**,
  nunca pelo slug, com a URL resolvida da página atual; hierarquia em
  **adjacency list** (`parent_id`), com `RESTRICT` no pai, `RESTRICT` do menu
  para seus itens — e exclusão transacional explícita da árvore pelo
  `MenuService`, das folhas para as raízes, em vez de cascade — e proteção
  contra ciclos no `MenuService`; ordenação por
  **grupo de irmãos `(menu_id, parent_id)`** com `sort_order ASC, id ASC`, sem
  `UNIQUE`, reaproveitando `lockForUpdate()` e `DB::transaction(..., 3)`;
  consulta pública por `code` com publicabilidade herdada dos ancestrais e
  árvore montada em memória, **sem N+1 recursivo**; integração mínima
  **`main` → header do `layouts.app`** pelo View Composer já existente, com
  ausência do `main` degradando sem quebrar; **sem cache**, sem polimorfismo,
  sem `MenuLocation`, sem `SoftDeletes` e sem pacote novo. A F2.6 permanece
  📋 planejada e **não iniciada**; a próxima etapa é a **F2.6-A**.
- **2026-09-07:** **F2.6-A — Domínio, persistência, hierarquia e Service Layer
  concluída.** Commit técnico `30df68e6ad90ef10997812df6d402b192fd17ff9`
  (`feat(menus): implementa dominio e persistencia da F2.6-A`). Entrega as
  migrations `menus` e `menu_items` — três FKs em `RESTRICT`, índice
  `(menu_id, parent_id, sort_order)`, `sort_order` sem default e sem `UNIQUE` de
  ordem —, os models `Menu` e `MenuItem` sem `SoftDeletes`, o enum
  `MenuItemType` (`page`/`url`) e o `MenuService` como camada autoritativa:
  `code` único, canônico e imutável, destinos mutuamente exclusivos, contrato de
  URL segura, proteção contra ciclos e pai de outro menu, ordenação por grupo de
  irmãos e exclusão do menu das folhas para as raízes em uma transação. A
  concorrência foi validada com **dois processos reais e simultâneos**, 20
  iterações em cada um dos quatro cenários, no MySQL 8.4.11 em
  `REPEATABLE READ`, sem nenhuma ordem duplicada; a atomicidade, por escrita
  parcial real desfeita pelo rollback do InnoDB. Validação: 153 testes / 389
  assertions no foco e 722 / 1972 na suíte completa; Pint,
  `composer validate --strict`, `composer audit`, `npm run build` e
  `git diff --check` verdes. **Sem interface administrativa, sem consulta
  pública e sem alteração do layout** — F2.6-B e F2.6-C seguem 📋 planejadas, a
  F2.6 passa a ⏳ em desenvolvimento e a Fase 2 também.
- **2026-09-08:** **F2.6-B — Administração, CRUD e ordenação concluída.** Commit
  técnico `503b7f14c4fe282bcde1a9d982f834464de906b1`
  (`feat(menus): implementa administracao e ordenacao da F2.6-B`), sobre o
  `63c7baa`. Entrega um `MenuController` único para menus e itens, quatro Form
  Requests, sete Blades e catorze rotas sob `/admin/menus`, todas protegidas
  somente por `auth`. Toda escrita passa pelo `MenuService`, estendido apenas
  para a ordenação administrativa com `reorderSiblings()`, `moveItemUp()` e
  `moveItemDown()`: a reordenação bloqueia primeiro a linha do menu, valida a
  sequência inteira do grupo `(menu_id, parent_id)` **antes da primeira
  escrita** — recusando id repetido, inexistente, de outro menu, de outro pai,
  conjunto incompleto ou com sobra — e normaliza para `1..N`. `code` continua
  imutável na edição, `menu_id` e `sort_order` não vêm do formulário, o destino
  `page`/`url` é validado condicionalmente com a `Page` selecionada
  *server-side* por `Page.id`, e as rotas aninhadas conferem explicitamente o
  pertencimento do item ao menu, com `404`. Exceções de domínio —
  `InvalidArgumentException` e o `RuntimeException` de árvore inconsistente —
  viram feedback PT-BR com input preservado, nunca erro 500. **Drag-and-drop
  não foi implementado**: o requisito era condicional e a ordenação oficial é
  mover para cima/baixo, sem JavaScript. Validação: 242 testes / 695 assertions
  no foco em MySQL e 811 / 2277 na suíte completa; 805 verdes + 6 MySQL-only
  ignorados em SQLite; sete mutations dirigidas, todas detectadas e revertidas;
  Pint e `git diff --check` verdes. **Sem consulta pública, sem integração no
  header, sem cache e sem alteração do `layouts.app`** — a F2.6-C segue
  📋 planejada, a F2.6 permanece ⏳ em desenvolvimento e a Fase 2 também.
- **2026-12-08:** **Revisão de status e sincronização documental.** Confirmado
  que `main` local e `origin/main` estão em `497a9ce`, sem alterações pendentes.
  Corrigido o estado da trilha de guest checkout: GC-01 concluída (carrinho,
  identificação, CEP automático e máscaras, commits até `497a9ce`), sem
  pendência de `git pull`; GC-02-B concluída (preparação multivolume, commit
  `5edd461`); GC-02-C (`FrenetAdapter`) e GC-02-F (`ShippingStep`) pendentes.
  F2.6 — Menus marcada como concluída (A, B e C), conforme o próprio registro
  de 2026-11-02. A data estimada do MVP comercial (2026-12-13) foi marcada como
  em risco e precisa ser replanejada. Registro do autor em `GC-01.1.md`: 1.039
  testes passaram; esta revisão não reexecutou a suíte.
- *Próxima revisão: 2026-12-15*

---

## 🙋 Questões Frequentes

**P: Quanto tempo para MVP completo?**  
R: Aproximadamente 30 dias (4 semanas) até Fase 8 concluída.

**P: Posso usar em produção agora?**  
R: Não. O ambiente de desenvolvimento já roda a aplicação e as fundações do
CMS (F2.1) e do painel administrativo (F2.2) estão concluídas, mas a Fase 2
segue em desenvolvimento até o encerramento formal, já que a **F2.6 — Menus**
foi concluída em 2026-11-02. O carrinho e a identificação do comprador (GC-01)
já existem, mas o fluxo de compra ainda não gera pedidos nem recebe pagamento.
A preparação para produção continua prevista para as próximas fases.

**P: Preciso implementar tudo?**  
R: Não. Priorize as fases 1-6 para MVP. Fases 7-9 são para release.

**P: Como colaborar?**  
R: Veja [CONTRIBUTING.md](./CONTRIBUTING.md)

---

**Última atualização:** 2026-12-08

**Próxima revisão:** 2026-12-15
