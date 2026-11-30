# Etapa 1 - Planejamento, modelagem e banco de dados

**Projeto:** uTorrent Azul - Loja de Jogos
**Aluna:** Maria Fernanda

## 1. Tema

Loja virtual de jogos para PC e consoles. O projeto parte do trabalho parcial (CRUD de Games e Usuários com login) e evolui para a versão final com 5 classes.

## 2. Descrição do sistema

O sistema tem uma vitrine pública e um painel administrativo.

Na vitrine o visitante vê o destaque da semana, navega pelo catálogo (com paginação), busca jogos pelo nome, filtra por categoria e abre a página de cada jogo. Ele pode colocar jogos no carrinho sem ter conta, mas para finalizar o pedido precisa entrar ou se cadastrar como cliente. O cliente escolhe a forma de pagamento (Pix, cartão ou boleto) e depois acompanha o status em "Meus pedidos".

No painel, a equipe da loja gerencia jogos, categorias, clientes e pedidos, vê o dashboard e tira o relatório de vendas. O administrador também gerencia a equipe.

### Atores

| Ator | O que pode fazer |
|---|---|
| Visitante | Ver vitrine, buscar, filtrar, ver jogo, montar carrinho, criar conta |
| Cliente | Tudo do visitante + finalizar pedido e ver os próprios pedidos |
| Gerente | Painel: jogos, categorias, clientes, pedidos, dashboard e relatório |
| Admin | Tudo do gerente + gerenciar usuários da equipe |

## 3. Regras de negócio

| Nº | Regra |
|---|---|
| RN01 | O cadastro feito pela loja cria apenas clientes. Usuários da equipe só são criados por um admin no painel. |
| RN02 | O painel só pode ser acessado por usuários da equipe logados. Clientes não entram no painel. |
| RN03 | Somente o perfil admin pode cadastrar, editar e excluir usuários da equipe. |
| RN04 | Um usuário não pode excluir a própria conta nem remover o próprio perfil de admin. O sistema mantém pelo menos um admin. |
| RN05 | Senhas são salvas com `password_hash()` e têm no mínimo 6 caracteres. |
| RN06 | Depois de 5 senhas erradas seguidas para o mesmo e-mail, o login fica bloqueado por 15 minutos. |
| RN07 | Não podem existir dois clientes ou dois usuários com o mesmo e-mail, nem duas categorias com o mesmo nome. |
| RN08 | Todo jogo pertence a uma categoria e a uma plataforma (PC, PS5, Xbox ou Switch). |
| RN09 | O preço do jogo deve ser maior que zero e o estoque não pode ser negativo. |
| RN10 | Não é possível comprar mais unidades do que há em estoque. Jogo com estoque 0 aparece como "Esgotado". |
| RN11 | Para finalizar a compra o cliente precisa estar logado. |
| RN12 | Ao criar um pedido o estoque de cada jogo é baixado. Se algum item não tiver estoque, o pedido inteiro é cancelado (transação). |
| RN13 | O pedido guarda o preço unitário do momento da compra. |
| RN14 | Status do pedido: pendente, pago, enviado, entregue e cancelado. Ao cancelar, os jogos voltam para o estoque. Pedido cancelado não pode ser reaberto. |
| RN15 | Excluir um pedido que não estava cancelado também devolve os jogos ao estoque. |
| RN16 | Não é possível excluir: categoria com jogos, jogo que já foi vendido e cliente que tem pedidos. |
| RN17 | Imagem do jogo: somente JPG, PNG ou WEBP, até 2MB, e o arquivo precisa ser uma imagem de verdade. |
| RN18 | Todo formulário enviado por POST precisa ter o token CSRF da sessão. |

## 4. Classes principais (CRUD)

1. **Usuario** - equipe da loja (admin / gerente)
2. **Cliente** - quem compra na loja
3. **Categoria** - gênero do jogo
4. **Game** - jogos à venda
5. **Pedido** - compras, com os itens

Classe de apoio: **TentativaLogin** (controle do bloqueio de login).

## 5. Diagrama de classes UML

![Diagrama de classes](diagrama_classes.png)

Código do diagrama (Mermaid): `diagrama_classes.mmd`.

## 6. Modelo do banco de dados

![Modelo do banco](modelo_banco.png)

- Uma **categoria** tem vários **games** (1:N).
- Um **cliente** faz vários **pedidos** (1:N).
- **Pedidos** e **games** têm relação N:N, resolvida pela tabela **itens_pedido** (com quantidade e preço unitário).
- **tentativas_login** não se relaciona com as outras: guarda as tentativas por e-mail.

## 7. Script SQL

Arquivo: `database/utorrent_azul.sql`

- Criação do banco `utorrent_azul` (utf8mb4)
- 7 tabelas com chave primária
- Chaves estrangeiras: `fk_games_categoria`, `fk_pedidos_cliente`, `fk_itens_pedido`, `fk_itens_game`
- Campos `UNIQUE` em e-mails e nome da categoria
- Dados de teste: 3 usuários (2 admins e 1 gerente), 4 clientes, 7 categorias, 12 jogos e 8 pedidos com itens
