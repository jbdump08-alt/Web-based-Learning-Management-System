# Web-based Learning Management System

## Production setup

Use PHP 8.2 or newer and a Laravel-compatible host. Set the website's document
root to this project's `public` directory; do not expose the project root.
Keep the production `.env`, database, and uploaded files outside Git.

1. Install the Composer dependencies and build the frontend assets (`npm run build`)
   in an environment with Node.js. Deploy the resulting `public/build` directory.
2. Configure a production `.env`, including `APP_ENV=production`,
   `APP_DEBUG=false`, the HTTPS `APP_URL`, database credentials, and mail settings.
   Generate `APP_KEY` once for a new installation with `php artisan key:generate`.
   Do not regenerate the key on an existing installation.
3. Back up the database before updates, then run `php artisan migrate --force`.
   Ensure `storage` and `bootstrap/cache` are writable, and run
   `php artisan storage:link` to serve public uploads.
   After moving a checkout, verify that `public/storage` points to this project's
   `storage/app/public`. On Windows, inspect it with
   `Get-Item -Force public\storage | Format-List LinkType,Target`. If it is a
   broken junction, remove only that junction with
   `[System.IO.Directory]::Delete((Join-Path (Get-Location) 'public\storage'))`
   and run `php artisan storage:link` again. Do not delete the uploads directory.
4. Create the first administrator interactively with
   `php artisan lms:create-admin`. The password prompts are hidden. Administrators
   can create other administrators from the user management page. Students and
   instructors can still register publicly.
5. Configure HTTPS and secure session cookies (`SESSION_SECURE_COOKIE=true`).
   Configure a queue worker for `QUEUE_CONNECTION=database`, or deliberately use
   `QUEUE_CONNECTION=sync` if the host cannot run a worker and synchronous
   processing is acceptable.

Do not run the sample seeder in production: it creates accounts with a known
development password. If it was run before, remove or secure those accounts.
Back up both the database and uploaded files before deploying updates.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
