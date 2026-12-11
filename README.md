# Lumire Hair

Aplicação web de e-commerce para uma loja de produtos capilares, desenvolvida em **PHP** seguindo a arquitetura **MVC (Model-View-Controller)**, com persistência em **PostgreSQL**.

O sistema apresenta o catálogo de produtos a partir do banco de dados, gerencia um carrinho de compras por sessão e simula o fluxo de pagamento até a confirmação do pedido.

---

## Sumário

- [Funcionalidades](#funcionalidades)
- [Tecnologias](#tecnologias)
- [Arquitetura](#arquitetura)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Requisitos](#requisitos)
- [Instalação e execução](#instalação-e-execução)
- [Banco de dados](#banco-de-dados)
- [Rotas](#rotas)
- [Observações](#observações)

---

## Funcionalidades

| Módulo | Recursos |
|---|---|
| **Catálogo** | Listagem dos produtos cadastrados no banco, com imagem, descrição e preço |
| **Carrinho** | Adicionar produtos, alterar quantidades, remover itens e esvaziar o carrinho |
| **Pagamento** | Formulário de pagamento com resumo do pedido e valor total |
| **Confirmação** | Tela de pedido aprovado, com limpeza automática do carrinho |
| **Interface** | Contador de itens no menu e layout responsivo para desktop, tablet e celular |

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Back-end | PHP 8 (PDO) |
| Banco de dados | PostgreSQL |
| Front-end | HTML5 e CSS3 (Flexbox, Grid e media queries) |
| Servidor de desenvolvimento | Servidor embutido do PHP |

## Arquitetura

O projeto separa as responsabilidades em três camadas:

- **Model:** regras de negócio e acesso aos dados.
  - `Model` centraliza a conexão com o banco via PDO.
  - `Produto` realiza as consultas ao catálogo; a busca por id usa consulta preparada.
  - `Carrinho` gerencia os itens armazenados na sessão e calcula subtotais e total.
- **View:** templates HTML responsáveis pela apresentação. Todas as páginas compartilham o mesmo cabeçalho e rodapé (`views/layout`).
- **Controller:** recebe as requisições, aciona os models e define qual view será exibida.

### Fluxo de uma requisição

```
Navegador ──> index.php ──> Controller ──> Model ──> PostgreSQL / Sessão
                                │
                                └──> View ──> HTML de resposta
```

1. Toda requisição passa pelo `index.php` (front controller), que lê o parâmetro `rota` da URL.
2. O controller correspondente é instanciado e o método da ação é executado.
3. O controller consulta os models e carrega a view com os dados.
4. Ações que alteram o carrinho (POST) terminam com um redirecionamento para a página do carrinho, evitando o reenvio do formulário ao atualizar a página.

## Estrutura do projeto

```
luminare/
├── index.php                      # Front controller e roteamento
├── app/
│   ├── controllers/
│   │   ├── HomeController.php      # Página inicial
│   │   ├── CarrinhoController.php  # Ações do carrinho
│   │   └── PagamentoController.php # Pagamento e confirmação
│   ├── models/
│   │   ├── Model.php               # Conexão com o banco (PDO)
│   │   ├── Produto.php             # Consultas de produtos
│   │   └── Carrinho.php            # Regras do carrinho (sessão)
│   └── views/
│       ├── layout/
│       │   ├── topo.php            # Cabeçalho e menu
│       │   └── rodape.php          # Rodapé
│       ├── home.php
│       ├── carrinho.php
│       ├── pagamento.php
│       └── confirmacao.php
├── css/
│   └── estilo.css                  # Estilos e regras responsivas
└── img/                            # Imagens do site e dos produtos
```

## Requisitos

- PHP 8.0 ou superior, com a extensão **pdo_pgsql** habilitada
- PostgreSQL 13 ou superior
- Navegador web atualizado

Para habilitar a extensão, remova o `;` da linha abaixo no `php.ini`:

```ini
extension=pdo_pgsql
```

## Instalação e execução

**1. Obtenha o projeto** e acesse a pasta:

```bash
cd luminare
```

**2. Crie o banco de dados:**

```bash
psql -U postgres -c "CREATE DATABASE lumire;"
```

**3. Crie a tabela e os dados iniciais** executando o script da seção [Banco de dados](#banco-de-dados).

**4. Configure a conexão** em `app/models/Model.php`:

```php
return new PDO('pgsql:host=localhost;port=5432;dbname=lumire', 'usuario', 'senha');
```

**5. Inicie o servidor:**

```bash
php -S localhost:8000
```

**6. Acesse** `http://localhost:8000` no navegador.

## Banco de dados

### Modelo

Tabela **`produtos`**

| Coluna | Tipo | Restrição | Descrição |
|---|---|---|---|
| `id` | `SERIAL` | `PRIMARY KEY` | Identificador do produto |
| `nome` | `VARCHAR(100)` | `NOT NULL` | Nome do produto |
| `descricao` | `TEXT` | | Descrição exibida no card |
| `preco` | `NUMERIC(10,2)` | `NOT NULL` | Preço em reais |
| `imagem` | `VARCHAR(255)` | | Caminho da imagem |

### Script

```sql
CREATE TABLE produtos (
    id        SERIAL PRIMARY KEY,
    nome      VARCHAR(100)  NOT NULL,
    descricao TEXT,
    preco     NUMERIC(10,2) NOT NULL,
    imagem    VARCHAR(255)
);

INSERT INTO produtos (nome, descricao, preco, imagem) VALUES
('Óleo Capilar',       'Ajuda a reduzir o frizz e deixa os fios mais brilhantes.', 49.90, 'img/prod_oleo.jpg'),
('Máscara Hidratante', 'Hidratação prática para cabelos secos e sem vida.',        59.90, 'img/prod_mascara.jpg'),
('Sérum Capilar',      'Proteção leve para cuidar das pontas durante o dia.',      54.90, 'img/prod_serum.jpg');
```

O carrinho não usa tabela: os itens ficam na sessão do PHP, no formato `id do produto => quantidade`.

## Rotas

| Método | Rota | Controller | Descrição |
|---|---|---|---|
| GET | `index.php` | `HomeController@index` | Página inicial com o catálogo |
| GET | `?rota=carrinho` | `CarrinhoController@index` | Exibe o carrinho |
| POST | `?rota=carrinho/adicionar` | `CarrinhoController@adicionar` | Adiciona um produto |
| POST | `?rota=carrinho/atualizar` | `CarrinhoController@atualizar` | Altera a quantidade de um item |
| POST | `?rota=carrinho/remover` | `CarrinhoController@remover` | Remove um item |
| POST | `?rota=carrinho/limpar` | `CarrinhoController@limpar` | Esvazia o carrinho |
| GET | `?rota=pagamento` | `PagamentoController@index` | Tela de pagamento |
| POST | `?rota=pagamento/pagar` | `PagamentoController@pagar` | Confirma o pedido |

Qualquer rota não reconhecida direciona para a página inicial.

## Observações

- O pagamento é **simulado**: os dados informados no formulário não são armazenados nem enviados a nenhum serviço.
- O projeto tem fins acadêmicos e foi mantido propositalmente simples, sem frameworks ou bibliotecas externas.
