# Planejamento

Verificar fluxo.

- Aplicar testes unitários
- Criar CI/CD
- Criar container Docker para rodar as dependências
- Filas
- Disaster recovery

## Fluxo de funcionamento

Três perfis de acesso:

- **Usuário:** só cria tarefas e vê o dashboard
- **Suporte:** acessa tudo, menos a opção Cadastros
- **Admin:** acessa tudo

## Disaster recovery

Backup e restauração já ensaiada.

- **RPO** — quanto tempo você aceita perder. WAL do Postgres não deixa perder nada. Ou backup diário.
- **RTO** — quanto tempo até voltar. Script de restore resolve em horas. VPS de réplica resolve em minutos.

## Padronização para os outros projetos

Estimativa para este repositório virar o molde: cerca de 2 semanas de trabalho focado. Do segundo projeto em diante, o esqueleto copia em 1 a 2 dias; o que resta é teste e deploy daquele sistema.

| Item | No piloto | Vira padrão como | Tempo | OK |
|---|---|---|---|---|
| Testes | Suíte mínima do fluxo real: login, os 3 perfis (usuário, suporte, admin) e criar/mudar status de tarefa | `phpunit.xml`, banco de teste e 2–3 testes de exemplo como modelo. A suíte em si não se copia | 3–4 dias | |
| CI | GitHub Actions que sobe o Postgres, roda a suíte e falha o PR se o teste quebrar | Um workflow só, igual em todo repo | 1 dia | |
| CD | Deploy num alvo só (por exemplo VPS via SSH: `git pull`, `migrate`, build dos assets, reload do worker) | O workflow é igual; host, caminho e segredos mudam por projeto | 1–2 dias | |
| Filas | Redis, `QUEUE_CONNECTION=redis`, um job de verdade (e-mail ou histórico) e o processo do worker documentado | Compose + comando do worker + unit de serviço (systemd ou Supervisor) | 1–2 dias | |
| Disaster recovery | `pg_dump` diário + cópia do `storage` para fora da máquina, script de restore e um ensaio numa cópia limpa | Os dois scripts e uma página de procedimento. RPO de 24 h e RTO de horas. WAL e réplica ficam fora deste padrão | 1–2 dias | |
| Docker das dependências | `docker-compose` com Postgres e Redis (a app continua no Herd ou no PHP do servidor) | O mesmo arquivo, só mudam nome do banco e portas | 1 dia | |

Soma: 8 a 12 dias úteis. Com o primeiro ensaio de restore e o pipeline quebrando na primeira vez, conte 2 semanas de calendário.

Fora deste prazo, de propósito:

- Cobertura larga de todo CRUD. O padrão é o fluxo que não pode quebrar ter teste.
- Réplica quente do Postgres e RTO de minutos.
- Vários ambientes (staging e produção) com aprovação manual. Um ambiente já fixa o molde.

Ordem: testes → CI → CD → filas → disaster recovery → Docker por último. O script de restore só vira padrão depois de um ensaio.

A partir do terceiro projeto, o encaixe leva cerca de meio dia, mais o tempo dos testes da regra daquele sistema.
