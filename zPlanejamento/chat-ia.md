# Chat com IA

Chat em que o usuário pergunta como resolver um problema e a IA responde só com o que está na documentação. A base mistura docs do Chamados.TI e arquivos que o admin envia. Onde o chat vai morar ainda está em aberto.

## Como funciona

1. O admin cadastra ou envia um documento.
2. O sistema parte o texto em trechos e grava no banco.
3. O usuário escreve a pergunta.
4. A busca pega os trechos mais próximos da pergunta.
5. A IA recebe a pergunta e esses trechos, e responde citando a fonte.
6. Se a documentação não cobrir o assunto, a resposta diz que não encontrou.

Busca + modelo de linguagem. Sem treinar modelo próprio.

## Primeiro recorte

- Tela de chat para usuário autenticado
- Tela de admin para enviar, listar e remover documentos
- Markdown e texto; PDF se a extração for simples
- Resposta com as fontes
- Chave da API no `.env`
- Histórico curto da conversa

## Fora agora

- Abrir chamado a partir do chat
- Voz, widget público, vários idiomas
- Modelo próprio
- Busca em anexos de tarefas e no histórico

## Se ficar neste repositório

- Item no menu para os três perfis
- Cadastro de documentos só para `ADMIN`, em `/register`
- Tabelas novas no Postgres
- Controller + service no padrão atual
- View Blade, CSS via `@vite`, textos em português
- Fila depois, se a indexação de PDF ficar lenta

Stack sugerida: API compatível com OpenAI; `pgvector` no Postgres se o chat ficar neste banco.

## Ordem

1. Decidir se o chat fica no Chamados.TI ou em outro projeto.
2. Escrever 5 a 10 perguntas reais e a documentação mínima que deveria respondê-las.
3. Índice e uma resposta de ponta a ponta, ainda sem tela.
4. Tela de chat e tela de admin.
5. Recusar pergunta fora da documentação e mostrar a fonte.
6. Teste de feature: usuário pergunta e recebe resposta baseada no documento cadastrado.
