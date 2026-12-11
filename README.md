<p align="center">
  <a href="https://mucrm.com.br">
    <img src="https://cdn.mucrm.com.br/logo-grande.png" alt="MUCRM Game Framework" width="520">
  </a>
</p>

<h1 align="center">MUCRM With Your Destiny</h1>

<p align="center">
  Plataforma web completa para servidores de With Your Destiny (WYD): site, painel do jogador,<br>
  rankings, drops, loja, doações, fórum e painel administrativo, tudo em um só projeto.
</p>

<p align="center">
  <a href="https://packagist.org/packages/devkavod/mucrm-framework"><img src="https://img.shields.io/badge/feito%20com-MUCRM%20Framework%203.x-0a6cff?style=flat-square" alt="Feito com MUCRM Framework"></a>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777bb4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/jogo-With%20Your%20Destiny-b91c1c?style=flat-square" alt="With Your Destiny">
  <img src="https://img.shields.io/badge/SQL%20Server%20%C2%B7%20MySQL%20%C2%B7%20PostgreSQL-suportados-334155?style=flat-square" alt="Bancos suportados">
  <img src="https://img.shields.io/badge/licen%C3%A7a-propriet%C3%A1ria-334155?style=flat-square" alt="Licença proprietária">
</p>

<p align="center">
  <a href="https://mucrm.com.br">Site</a> ·
  <a href="https://mucrm.com.br/docs">Documentação</a> ·
  <a href="https://github.com/devkavod/mucrm-framework">MUCRM Framework</a>
</p>

---

## Sobre

O **MUCRM With Your Destiny** é o site e o sistema de gestão para servidores de WYD da
[MUCRM](https://mucrm.com.br). Ele se conecta direto ao banco do servidor do jogo (contas,
personagens e guildas) e entrega, pronto para usar, tudo o que um servidor precisa na web:
cadastro e painel do jogador, rankings, lista de drops, loja, doações com pagamento automático,
fórum e um painel administrativo completo.

Cada recurso é um módulo independente em `app/modules`, com rotas, handlers e views próprios,
e a aparência é trocada por temas.

## Feito com o MUCRM Framework

Este projeto é construído sobre o **[MUCRM Game Framework](https://github.com/devkavod/mucrm-framework)**
([`devkavod/mucrm-framework`](https://packagist.org/packages/devkavod/mucrm-framework)), o framework
PHP da MUCRM para aplicações de jogos online. O engine fica em `vendor/` e entrega a base de tudo
o que está aqui:

- roteamento, middlewares, CSRF e rate limiting;
- ORM com relacionamentos, query builder e migrations para SQL Server, MySQL e PostgreSQL;
- views `.mucrm.php` com layouts e temas;
- filas com jobs assinados, agendador por cron e envio de e-mails;
- autenticação, tokens de API, cache, logs e a CLI `php mucrm`.

Quer criar o seu próprio projeto com o framework?

```bash
composer global require devkavod/mucrm-installer
mucrm new meu-projeto
```

## Recursos

### Para o jogador

- **Cadastro, login e recuperação de senha** por e-mail, ligados à tabela `accounts` do jogo.
- **Painel da conta** com a carteira (Doação, Rubis, Divina e Pix), a missão diária e o progresso
  da missão.
- Troca de **senha** e de **senha numérica**.
- **Minha guilda:** envio da marca (BMP) da guilda dos seus personagens direto pelo site.
- **Jogadores online**, **informações do servidor** (configuração, balanceamento e tabela de experiência) e **downloads**.

### Rankings e conteúdo do jogo

- **Rankings** de Level, Frags, Arena, Kefra, Verid, Sombra e Guildas, configuráveis em
  `config/rankings.php`.
- **Lista de drops** (`/drop`) com busca por item.
- **Hall da Fama** na home.
- **Eventos:** horários da Guerra de Torres, do Reino x Reino e da Arena, experiência global e os
  prêmios de evento por NPC.

### Comunidade e conteúdo

- **Notícias** com categorias e comentários.
- **Fórum** com seções, categorias, cargos, permissões, tags, curtidas e moderação.
- **Guia do jogo** com páginas por categoria e busca.
- **Banners** na home e janela de aviso.
- **Streamers parceiros** com código de indicação, comissão e saques.

### Economia e monetização

- **Loja** de itens e **pacotes** de moedas e VIP.
- **Doações** com **Mercado Pago** e **InfinitePay**, entrega automática e promoções.
- **Mercado e leilão** entre jogadores.
- **Câmbio** de moedas, **roleta**, **sorteios** e **Central de Prêmios**.

### Administração

- **Painel administrativo** e **painel de sub-administrador** com dashboard.
- Gestão de contas, personagens, downloads e tickets.
- Configurações do sistema, rankings, eventos e da loja pelo painel.

### Aparência

- Tema pronto: **Castle** (noite carmesim, com logo central e coluna lateral) e o tema
  **Default**.
- Temas próprios para os painéis, a tela de entrada (gate) e os e-mails.

## Requisitos

- PHP 8.1 ou superior
- Composer 2
- Extensões PHP: `pdo`, `curl`, `json`, `openssl` e o driver do banco do servidor
  (`pdo_sqlsrv` ou `pdo_dblib` para SQL Server, `pdo_mysql`, `pdo_pgsql`)
- Apache com `mod_rewrite` (ex.: XAMPP)

## Instalação

```bash
git clone https://github.com/devkavod/mucrm-wyd.git
cd mucrm-wyd
composer install
```

O domínio deve apontar para a pasta `public/` do projeto (como no Laravel). Em hospedagem que não
deixa trocar a pasta, ou no XAMPP em `htdocs/projeto`, o `.htaccess` da raiz já desvia tudo para
`public/`. No nginx, use `root /caminho/do/projeto/public;` e
`try_files $uri $uri/ /index.php?$query_string;`.

Depois, acesse `/install` no navegador e siga o instalador web: ele valida o ambiente, grava a
configuração do banco e cria as tabelas. Ao final, o instalador cria `public/install/install.lock`;
para reinstalar, remova esse arquivo.

Ao atualizar um servidor que já estava instalado, rode `php mucrm migrate` uma vez: ele renomeia
as tabelas antigas do framework (`mucrm_jobs`, `mucrm_failed_jobs`, `mucrm_api_tokens`,
`mucrm_migrations`) para os nomes atuais e roda as migrations novas.

Para tarefas agendadas e filas, configure o cron do servidor:

```cron
* * * * * cd /caminho/do/projeto && php mucrm cron:run && php mucrm jobs:run
```

## Estrutura

```
app/
  http/          Handlers do site, do painel do jogador, do admin e da API
  modules/       Módulos (loja, doações, fórum, leilão, roleta...)
  shared/        Models e jobs compartilhados (drops, experiência, config do servidor)
config/          Sistema, rankings, eventos, mapas, loja e autenticação
database/        Migrations
public/          Raiz do site: index.php, imagens, js, css e o instalador web (public/install)
routes/          Rotas do site, do jogador, do admin e da API
themes/          Temas do site, painéis, gate e e-mails
mucrm            CLI (php mucrm)
```

## Testes

```bash
vendor/bin/phpunit
```

## Créditos

Desenvolvido por **[André Junior de Souza](https://github.com/devkavod)**, criador do
MUCRM Framework e fundador da **Devkavod**.

Construído com o **[MUCRM Game Framework](https://github.com/devkavod/mucrm-framework)**.

---

<p align="center">
  <sub>© MUCRM · Todos os direitos reservados.</sub>
</p>
