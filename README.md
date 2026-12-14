# Alojamento Local

**Trabalho Prático 01 – Programação Web - Servidor I**

## Identificação

- **Nome:** Miguel Alexandre Silva Gaio
- **Número:** [a22508873]
- **Curso:** CTESP Desenvolvimento para Web e Dispositivos Móveis
- **Tema:** 3 – Alojamento Local

## Sobre o projeto

Este projeto consiste numa aplicação web desenvolvida em Laravel, com o objetivo de apresentar alojamentos locais em diferentes cidades de Portugal.

A aplicação permite consultar alojamentos, visualizar os seus detalhes e procurar alojamentos através da tipologia.

## Funcionalidades

- Listagem de alojamentos.
- Filtro por tipologia (T0, T1, T2 e T3).
- Consulta dos detalhes de cada alojamento.
- Consulta das cidades e dos respetivos alojamentos.
- Relação entre cidades e alojamentos.

## Tecnologias utilizadas

- PHP
- Laravel
- MySQL
- HTML
- CSS
- Blade

## Base de dados

O projeto utiliza uma base de dados MySQL com duas tabelas principais:

- `cidades`
- `alojamentos`

A tabela alojamentos está relacionada com a tabela cidades através de uma relação 1:N.

## Como instalar e executar

1. Clonar o repositório:

```bash
git clone https://github.com/miguelsilvagaio-source/alojamento-local
```

2. Entrar na pasta do projeto:

```bash
cd alojamento-local
```

3. Instalar as dependências:

```bash
composer install
```

4. Criar o ficheiro `.env`:

```bash
copy .env.example .env
```

5. Configurar a ligação MySQL no ficheiro `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alojamento_local
DB_USERNAME=root
DB_PASSWORD=
```

6. Gerar a chave da aplicação:

```bash
php artisan key:generate
```

7. Criar a base de dados MySQL com o nome `alojamento_local`.

8. Executar as migrations e os seeders:

```bash
php artisan migrate:fresh --seed
```

9. Iniciar o servidor:

```bash
php artisan serve
```

10. Abrir no navegador:

```text
http://127.0.0.1:8000
```

## Utilização de Inteligência Artificial

Foi utilizada a ferramenta ChatGPT como apoio ao desenvolvimento do projeto, nomeadamente na compreensão de código e resolução de erros.
