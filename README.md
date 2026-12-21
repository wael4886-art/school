# Madrasati School Finance

Laravel application for school income, expenses, students, tuition payments, teacher salaries, and administrator-approved accounts.

## Local run

1. Copy `.env.example` to `.env`.
2. Run `php artisan key:generate`.
3. Run `php artisan migrate` and `php artisan db:seed --class=AdminSeeder`.
4. Start with `php artisan serve`.

## InfinityFree deployment

See [DEPLOY-INFINITYFREE.md](DEPLOY-INFINITYFREE.md). The upload ZIP omits `.env` and the local SQLite database. Create a MySQL database on InfinityFree, enable HTTPS, set a fresh production `.env`, upload the project into `htdocs`, then open `/setup/admin` once to migrate the tables and create the first administrator.