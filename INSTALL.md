## Criando projeto do zero

### 1 - Criar diretorio do projeto
```sh
mkdir abc
cd abc
```

### 2 - Criar o projeto com o laravel (versao 11)

```sh
composer create-project laravel/laravel . "11.*"
```

### 3 - Instalar as dependencias do projeto

```sh
composer require barryvdh/laravel-dompdf guzzlehttp/guzzle simplesoftwareio/simple-qrcode kreait/laravel-firebase harrygulliford/laravel-firebird
```

### 4 - Configurar para trabalhar em modelo REST API

#### OBS: responder "no" na pergunta 

```sh
php artisan install:api
```

## Se tiver migration

```sh
php artisan migrate
```

## Para criar nova tabela no banco
### Obs: nome da tabela deve ser no plural, padrao do ORM

```sh
php artisan make:migration create_produtos_table
php artisan migrate
```

## Criando o Model

```sh
php artisan make:model Produto
```

## Criando os Models do Projeto

```sh
php artisan make:model KbbProductsDetail
php artisan make:model KbbProducts
php artisan make:model PreAtendimento
php artisan make:model TbCfopSis
php artisan make:model TbCidadeSis
php artisan make:model TbCliente
php artisan make:model TbCliNome
php artisan make:model TbCliPf
php artisan make:model TbCliPj
php artisan make:model TbCsosnSis
php artisan make:model TbCstSis
php artisan make:model TbEstoque
php artisan make:model TbFuncionario
php artisan make:model TbNfe
php artisan make:model TbNfVendaGenId
php artisan make:model TbNfVenda
php artisan make:model TbNfvItem
php artisan make:model TbOsAssinatura
php artisan make:model TbOsBackup
php artisan make:model TbOsControl
php artisan make:model TbOsItem
php artisan make:model TbOsNome
php artisan make:model TbOsObjetoOs
php artisan make:model TbOs
php artisan make:model TbOsStatus
php artisan make:model TbVisitante
php artisan make:model Tecnico
php artisan make:model VClientesResumo
php artisan make:model VEstoque
php artisan make:model VFuncionarios
php artisan make:model VFuncTecnico
php artisan make:model VOsObjeto
php artisan make:model VOs
```

## Criando os Controllers do Projeto

```sh
php artisan make:controller Api/ClienteController
php artisan make:controller Api/EstoqueProdutoController
php artisan make:controller Api/FuncionarioController
php artisan make:controller Api/LoginController
php artisan make:controller Api/MailController
php artisan make:controller Api/ModeloProdutoController
php artisan make:controller Api/NotaFiscalController
php artisan make:controller Api/OrdemDeServicoController
php artisan make:controller Api/PreAtendimentoController
php artisan make:controller Api/ProdutoController
php artisan make:controller Api/PublicController
php artisan make:controller Api/StatusController
php artisan make:controller Api/VisitantesController

```

## Subindo o servidor

```sh
php artisan serve
```

## Listando as rotas

```sh
php artisan route:list
```

## Debug

### Debug Oficial Laravel

```sh
composer require laravel/telescope --dev
php artisan telescope:install

```

```sh
Acesse em http://localhost:8000/telescope
```

### Debug Visual

```sh
composer require barryvdh/laravel-debugbar --dev
```