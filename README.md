# uTorrent Azul - Loja de Jogos

Projeto final de Programação Web: loja virtual de jogos feita em PHP 8 com MySQL, usando PDO, orientação a objetos e MVC. É a continuação do projeto parcial (que tinha só os CRUDs de Games e Usuários) reorganizado e com as funcionalidades da entrega final.

## Integrantes

- Maria Fernanda
- (adicionar os demais integrantes, se houver)

## Tema da loja

Loja de jogos para PC e consoles (PS5, Xbox e Switch).

## Descrição do sistema

**Vitrine (pública):** mostra um jogo em destaque, o catálogo com paginação, busca pelo nome e filtro por categoria. Cada jogo tem uma página de detalhes. O visitante pode montar o carrinho sem conta, mas para fechar o pedido precisa entrar ou se cadastrar. Depois de comprar, o cliente acompanha seus pedidos em "Meus pedidos".

**Painel administrativo:** acesso só para a equipe da loja, com dois perfis:

- **Admin:** acesso a tudo, inclusive cadastrar e remover pessoas da equipe.
- **Gerente:** cuida de jogos, categorias, clientes, pedidos e relatório, mas não mexe na equipe.

O cadastro feito pela loja cria apenas **clientes**. Usuários da equipe só podem ser criados por um admin dentro do painel.

## O que mudou em relação ao projeto parcial

| Projeto parcial | Versão final |
|---|---|
| Cada tela era um arquivo PHP acessado direto | Um único ponto de entrada (`index.php`) com roteador |
| Conexão com `global $pdo` | Classe `Database` (PDO) usada pela classe base `Model` |
| Categoria era um texto dentro de `games` | Tabela `categorias` com chave estrangeira |
| CRUD de Games e Usuários | CRUD de Usuário, Cliente, Categoria, Game e Pedido |
| Senhas do seed em SHA256 | Todas as senhas com `password_hash()` |
| Excluir era um link GET | Excluir é um POST com token CSRF |
| Sem carrinho / pedidos | Carrinho, pedidos com controle de estoque, "Meus pedidos" |

O visual (tema escuro azul, cards, sidebar do painel) e as imagens dos jogos foram mantidos.

## Tecnologias utilizadas

- PHP 8 (testado no PHP 8.2 do XAMPP)
- MySQL / MariaDB
- PDO com prepared statements
- HTML, CSS e JavaScript puro
- Apache (XAMPP)
- Git e GitHub

## Estrutura (MVC)

```
loja_games/
├── index.php            ponto único de entrada (sessão, CSRF, autoload, roteador)
├── app/
│   ├── routes.php       tabela de rotas
│   ├── config/          configurações (banco, limites)
│   ├── core/            Router, Database, Model, Controller, Auth, Csrf, Upload, helpers
│   ├── models/          Usuario, Cliente, Categoria, Game, Pedido, TentativaLogin
│   ├── controllers/     um controller para cada parte do sistema
│   └── views/           layouts (loja, admin, login) e telas
├── public/
│   ├── css/             loja.css, admin.css, login.css
│   ├── js/              validacao.js, main.js (painel), loja.js
│   └── imagens/games/   capas dos jogos
├── database/
│   └── utorrent_azul.sql
└── docs/                diagramas, planejamento da Etapa 1 e prints
```

As URLs seguem o formato `index.php?url=caminho`. Exemplo: `index.php?url=admin/games/editar/3` chama `GameController->editar(3)`. As rotas ficam todas em `app/routes.php`.

## Diagrama de classes

![Diagrama de classes](docs/diagrama_classes.png)

## Modelo do banco de dados

![Modelo do banco](docs/modelo_banco.png)

Relacionamentos:

- `games.categoria_id` → `categorias.id`
- `pedidos.cliente_id` → `clientes.id`
- `itens_pedido.pedido_id` → `pedidos.id` (apaga em cascata)
- `itens_pedido.game_id` → `games.id`

A tabela `tentativas_login` guarda as senhas erradas por e-mail, para o bloqueio de login.

## Como instalar e executar

1. Instalar o [XAMPP](https://www.apachefriends.org/) com PHP 8.
2. Copiar a pasta `loja_games` para `C:\xampp\htdocs\`.
3. No painel do XAMPP, iniciar **Apache** e **MySQL**.
4. Abrir `http://localhost/phpmyadmin`, ir na aba **Importar** e enviar o arquivo `database/utorrent_azul.sql`. Ele cria o banco `utorrent_azul` com as tabelas e os dados de teste.
5. Acessar `http://localhost/loja_games`.

O painel fica em `http://localhost/loja_games/index.php?url=admin/login` (também tem o link "Área Administrativa" no rodapé da loja).

Se o MySQL tiver senha, alterar em `app/config/config.php`.

## Usuários de teste

| Perfil | E-mail | Senha |
|---|---|---|
| Admin | admin@gamestock.com | admin123 |
| Admin | evandro@gmail.com | admin123 |
| Gerente | gerente@gamestock.com | gerente123 |
| Cliente | pedro@gmail.com | 123456 |

Os outros clientes (`larissa@gmail.com`, `rafael@hotmail.com`, `bianca@gmail.com`) também usam `123456`.

## Funcionalidades implementadas

**Obrigatórias**

- Página inicial pública com os jogos vindos do banco
- Cadastro de cliente pela loja (nome, e-mail, telefone e senha)
- Login, logout e controle de sessão (loja e painel separados)
- Painel protegido por login
- Senhas com `password_hash()` / `password_verify()`
- CRUD completo de 5 classes: **Usuario, Cliente, Categoria, Game e Pedido**

**Extras**

1. Busca de jogos pelo nome
2. Filtro por categoria
3. Paginação do catálogo (8 jogos por página)
4. Página de detalhes do jogo
5. Upload de imagem validado (extensão, tipo real do arquivo e tamanho máximo de 2MB) com prévia
6. Carrinho de compras
7. Controle de estoque: criar pedido baixa, cancelar ou excluir devolve
8. "Meus pedidos" para o cliente
9. Dashboard com gráfico de vendas dos últimos 6 meses
10. Relatório de vendas por período, com vendas por categoria, mais vendidos e opção de imprimir
11. Validação de formulários em JavaScript e máscara de telefone
12. Proteção CSRF em todos os formulários
13. Bloqueio de login por 15 minutos depois de 5 senhas erradas
14. Dois perfis de equipe (admin e gerente)

## Regras de negócio

- O cadastro público cria somente clientes.
- Só o admin gerencia usuários da equipe; o gerente não vê esse menu.
- Ninguém pode excluir a própria conta nem tirar o próprio acesso de admin, e o sistema sempre mantém pelo menos um admin.
- E-mail de cliente e de usuário não se repetem; nome de categoria também não.
- Preço do jogo maior que zero e estoque nunca negativo.
- Não dá para comprar mais do que o estoque; jogo com estoque 0 aparece como "Esgotado".
- O pedido é gravado numa transação: se faltar estoque de um item, nada é salvo.
- O preço de cada item fica gravado no pedido; mudar o preço do jogo depois não altera pedidos antigos.
- Status do pedido: pendente, pago, enviado, entregue ou cancelado. Cancelar devolve o estoque, e um pedido cancelado não pode ser reaberto.
- Não é possível excluir categoria que tem jogos, jogo que já foi vendido ou cliente que tem pedidos.
- Depois de 5 senhas erradas seguidas, o e-mail fica bloqueado por 15 minutos.

## Prints das telas

**Vitrine**
![Vitrine](docs/prints/01-vitrine.png)

**Página do jogo**
![Jogo](docs/prints/02-pagina-do-jogo.png)

**Filtro por categoria e paginação**
![Filtro](docs/prints/03-filtro-categoria.png)
![Paginação](docs/prints/04-paginacao.png)

**Cadastro de cliente e login do painel**
![Cadastro](docs/prints/05-cadastro-cliente.png)
![Login](docs/prints/06-login-painel.png)

**Carrinho e Meus pedidos**
![Carrinho](docs/prints/07-carrinho.png)
![Meus pedidos](docs/prints/08-meus-pedidos.png)

**Dashboard e relatório de vendas**
![Dashboard](docs/prints/09-dashboard.png)
![Relatório](docs/prints/10-relatorio-vendas.png)

**CRUD de jogos**
![Jogos](docs/prints/11-crud-jogos.png)
![Editar jogo](docs/prints/12-form-jogo.png)

**Pedidos**
![Pedidos](docs/prints/13-pedidos.png)
![Novo pedido](docs/prints/14-novo-pedido.png)

**Usuários da equipe**
![Usuários](docs/prints/15-usuarios.png)

## Link do repositório

https://github.com/SEU-USUARIO/loja_games
