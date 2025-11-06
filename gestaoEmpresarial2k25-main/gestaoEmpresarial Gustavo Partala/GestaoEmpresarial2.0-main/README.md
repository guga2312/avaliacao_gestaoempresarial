# gestao_empresarial

Projeto Laravel com:

-   Migrations e Models de **clientes** e **produtos**
-   Cadastro de clientes com **ViaCEP (JS)** e validações
-   Área admin: cadastro/listagem de **produtos** com upload de imagem (Storage público)
-   Página pública de produto

## Como rodar

1. composer install
2. cp .env.example .env # (Windows: Copy-Item .env.example .env)
3. Ajustar credenciais do MySQL em `.env`
4. php artisan key:generate
5. php artisan migrate
6. npm i && npm run dev
7. php artisan storage:link
8. php artisan serve

## Fontes de Pesquisa

### Documentação

-   **Laravel Docs – Validation** — https://laravel.com/docs/12.x/validation — (validação, regra `unique`)
-   **Laravel Docs – Migrations** — https://laravel.com/docs/12.x/migrations — (tipos de coluna, índices)
-   **Laravel Docs – Filesystem** — https://laravel.com/docs/12.x/filesystem — (storage público e `storage:link`)
-   **ViaCEP – Webservice** — https://viacep.com.br/ — (endpoint `/ws/{cep}/json/`)

