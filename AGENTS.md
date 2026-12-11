# Horizonte — instruções do projeto

ERP financeiro multi-empresa (Laravel 12 + Inertia 2 + React 19 + TypeScript + Tailwind 4, MySQL 8). Esta seção é do projeto; o bloco `<laravel-boost-guidelines>` abaixo é gerado pelo Laravel Boost (`boost:update`) e não deve ser editado à mão.

## Mapa

- Produto e escopo: `PRODUCT.md`. Glossário do domínio: `CONTEXT.md` (use os termos dele). Decisões: `docs/adr/`.
- Estrutura e camadas: `docs/architecture.md` e a skill `estrutura-padrao`. Interface: `docs/design.md`.
- Ambiente local: `docs/onboarding.md`. Checks e revisão: `docs/quality.md`. Ferramentas, versões e evidências: `docs/setup.md`.
- Regras com glob: `.ai/rules/index.md` (ler antes de editar). Specs e issues: `.scratch/<feature>/`.

## Comandos

Comandos PHP rodam dentro do container `laravel_app`, porque a máquina local não tem PHP. Exemplo completo: `podman exec -w /var/www/html/projetos/horizonte laravel_app composer test`.

- Testes: `composer test` (ou `php artisan test --compact --filter=Nome`). Pint: `vendor/bin/pint --dirty --format agent`.
- Check PHP: `composer check` (Pint `--test` + testes).
- Check front, na máquina local, fora do container: `npm run check` = `lint:check` + `lint:typed` + `types` + `quality:verify` + `build`.
- `npm run lint` e `npm run format` reescrevem arquivos; use as variantes `:check` para verificar.

## Acordos de trabalho

- Todo pedido que muda o repositório, inclusive ajuste pequeno ou incremental, começa pela skill `fluxo-harness` (intake → critério de aceite → implementação → checks e revisão → documentação → entrega). Os acordos abaixo são o que ela aplica.
- O `fluxo-harness` é a porta de entrada e a trilha **Leve**. Feature ou correção com regra segue a trilha **Padrão** da skill `harness-horizonte` (Architect → Spec → Coder → Hardening estático → teste em tela → Entrega → Limpeza, com artefato e gate por fase em `.scratch/<issue>-<demanda>/`); dinheiro, Empresa/isolamento, autenticação, Painel Administrativo, upload ou tela nova grande seguem a trilha **Completa**, com todas as fases e revisão independente.
- **Teste em tela é obrigatório em todas as trilhas** — Leve, Padrão e Completa. O que muda é a profundidade: ação alterada conferida na tela (Leve), roteiro inteiro do critério de aceite (Padrão), roteiro mais handoffs no destino e persistência conferida (Completa). Mudança de backend que alimenta uma tela testa a tela consumidora. Só fica sem teste em tela o que comprovadamente não tem superfície visual, com a dispensa registrada na entrega.
- Leia instruções e código relevante antes de editar; separe fato observado, suposição e decisão.
- Defina critério de aceite e o comando que prova antes de implementar. Correção de bug começa reproduzindo e termina com teste de regressão quando viável.
- Menor mudança completa; reuse padrões, componentes e dependências existentes. Não enfraqueça validação, autorização, testes ou regras de lint para passar um check.
- Atualize o documento responsável junto com a mudança (comando, schema, fronteira, configuração). Lição recorrente vira regra em `.ai/rules` via `record-rule`, não nota pessoal.
- Pergunta de status não interrompe trabalho autorizado. Um bloqueio para só o que depende dele. Handoff é contexto, não prova: confira checkout, arquivos e processos antes de retomar. Trabalho multi-sessão inacabado ganha um handoff curto em `.scratch/<feature>/` (objetivo, estado verificado, checks, pendências, próximo passo).
- Publicar, push, migrations em banco real, custos e ações destrutivas exigem autorização explícita. Ferramenta instalada não concede permissão.

## Ferramentas e skills

- MCPs iguais nos dois clientes: `.cursor/mcp.json` (Cursor) e `.mcp.json` (Claude Code), com `laravel-boost` e `context7`. Context7 para APIs de bibliotecas: resolva o id e consulte um conceito por vez; nunca envie segredo ou código privado. Sem ele, use a documentação oficial (`search-docs` do Boost para o ecossistema Laravel).
- Ponytail (`full`) e Caveman: regras em `.cursor/rules/` no Cursor; no Claude Code, plugins declarados em `.claude/settings.json`, junto com o Superpowers. Em rotina/feature nova, a skill `estrutura-padrao` tem precedência (intake e camadas); o Ponytail só limita escopo e tamanho do diff dentro desse fluxo — no Cursor via `.cursor/rules/ponytail.mdc`, no Claude via este arquivo (`CLAUDE.md` importa `AGENTS.md`). RTK e Graphify dependem da máquina; estado em `docs/setup.md`.
- Skills ficam em `.agents/skills/` e `.cursor/skills/`; `.claude/skills/` só tem links para elas. Destaques: `vercel-react-best-practices` e `vercel-composition-patterns` ao escrever React; `web-design-guidelines` e `shadcn` ao mexer em UI (`components.json`, base Radix); `writing-guidelines` ao revisar docs; `vercel-react-view-transitions` só quando pedirem transições; `differential-review` em diffs sensíveis (auth, Empresa, admin, dinheiro); `find-skills` quando faltar capacidade concreta.
- Navegador: use a ferramenta de browser do cliente (no Cursor, o browser embutido) contra o ambiente local (`http://localhost:8080`), nunca produção.

## Delegação e revisão

- Delegue só quando isolar contexto, especializar ou paralelizar tarefas independentes compensar. Modelo mais leve para busca/inventário; capacidade maior para segurança, dados e revisão crítica.
- Cada tarefa delegada recebe objetivo, arquivos permitidos, critérios e checks. Um escritor por arquivo; lockfiles, configs compartilhadas e git ficam com o coordenador. Revisores são somente leitura.
- Mudança não trivial recebe revisão independente do diff exato e de chamadores/testes ligados; termina quando achados relevantes estão resolvidos ou justificados e os checks passam.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.3. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record durable rules with `record-rule` so the next agent or teammate inherits them instead of working them out again. Pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Always use `record-rule`, never your native memory or notes tool — native memory is personal and session-scoped; only `.ai/rules` is shared with the team and persists in the repo.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Test every code change by adding or updating a test.
- Run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== inertia-laravel/core rules ===

# Inertia

- Inertia creates fully client-side rendered SPAs without modern SPA complexity, leveraging existing server-side patterns.
- Components live in `resources/js/pages` (unless specified in `vite.config.js`). Use `Inertia::render()` for server-side routing instead of Blade views.
- ALWAYS use `search-docs` tool for version-specific Inertia documentation and updated code examples.
- IMPORTANT: Activate `inertia-react-development` when working with Inertia client-side patterns.

# Inertia v2

- Use all Inertia features from v1 and v2. Check the documentation before making changes to ensure the correct approach.
- New features: deferred props, infinite scroll, merging props, polling, prefetching, once props, flash data.
- When using deferred props, add an empty state with a pulsing or animated skeleton.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== laravel/v12 rules ===

# Laravel 12

- CRITICAL: ALWAYS use `search-docs` tool for version-specific Laravel documentation and updated code examples.
- Since Laravel 11, Laravel has a new streamlined file structure which this project uses.

## Laravel 12 Structure

- In Laravel 12, middleware are no longer registered in `app/Http/Kernel.php`.
- Middleware are configured declaratively in `bootstrap/app.php` using `Application::configure()->withMiddleware()`.
- `bootstrap/app.php` is the file to register middleware, exceptions, and routing files.
- `bootstrap/providers.php` contains application specific service providers.
- The `app/Console/Kernel.php` file no longer exists; use `bootstrap/app.php` or `routes/console.php` for console configuration.
- Console commands in `app/Console/Commands/` are automatically available and do not require manual registration.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel 12 allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.
- After the feature tests pass, ask the user to run the complete suite with `php artisan test --compact`.

=== inertia-react/core rules ===

# Inertia + React

- IMPORTANT: Activate `inertia-react-development` when working with Inertia React client-side patterns.

</laravel-boost-guidelines>

## Agent skills

### Issue tracker

Issues and specs live as local markdown files under `.scratch/<feature>/`. See `docs/agents/issue-tracker.md`.

### Triage labels

Default vocabulary: `needs-triage`, `needs-info`, `ready-for-agent`, `ready-for-human`, `wontfix`, recorded as a `Status:` line in each issue file. See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: one `CONTEXT.md` and `docs/adr/` at the repo root. See `docs/agents/domain.md`.
