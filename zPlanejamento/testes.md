# Testes

Começar pelos testes de feature do fluxo que não pode quebrar: login, os três perfis e criar/mudar status de tarefa. Cobertura de todo CRUD fica de fora.

## Base

1. Banco separado `tickets_testing` (PostgreSQL). Os testes com `RefreshDatabase` apagam tabelas; não usar o banco `tickets`.
2. Apontar `phpunit.xml` para esse banco. SQLite em memória não combina com os `enum` das migrations.
3. Rodar `php artisan test`.
4. Criar factories de `Project`, `Category` e `Task`. `UserFactory` já existe; os grupos nascem na migration.

## Ordem

1. **Login** — sucesso, senha errada, usuário inativo.
2. **Perfis** — usuário comum toma 403 no quadro; suporte entra no quadro; admin abre histórico. Cadastros hoje só somem no menu; o backend ainda não bloqueia todas as rotas de `/register`.
3. **Tarefa** — criar (`open`), atribuir (`in_progress`), resolver, fechar. Usuário comum não muda status no quadro.
4. **Regras de model** — `User::canDeleteTask()`, `Task::isVisibleTo()`, `TaskStatsService::resolutionRate()`.

## Pastas

- `tests/Feature/` — rotas, login, permissão, tarefa.
- `tests/Unit/` — métodos de model e service, depois do fluxo HTTP.

Cada teste: prepara dados, age, confere status HTTP e/ou registro no banco.
