# Проєкт Laravel: everyDollarDiary

Цей README описує, як встановити та запустити проєкт Laravel `everyDollarDiary` з нуля.

---

## 1. Вимоги

- PHP 8.2+
- Composer 2.x
- Node.js + npm/yarn
- Docker & Docker Compose (для локального середовища)
- MySQL або SQLite (залежно від налаштувань `.env`)

---

## 2. Клонування репозиторію та встановлення залежностей

```bash
composer install
npm install
php artisan key:generate
cp .env.example .env



DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=everydollardiary
DB_USERNAME=root
DB_PASSWORD=

php artisan migrate

docker-compose up -d

php artisan start:parse-all-trustpilot-sources - команда для запуску парсинга
```

## 3. Користувацький доступ

Після встановлення та запуску проєкту потрібно зареєструватися або використати тестовий акаунт:

- Email: `test@gmail.com`
- Password: `123456789`

## 4. Залежності проекту

Основні пакети

- laravel/framework ^12.0
- inertiajs/inertia-laravel ^2.0
- laravel/sanctum ^4.0
- laravel/tinker ^2.10.1
- danog/madelineproto ^8.5
- tightenco/ziggy ^2.0
- symfony/css-selector ^7.3
- symfony/dom-crawler ^7.3

Пакети для розробки

- laravel/breeze ^2.3
- laravel/pail ^1.2.2
- laravel/pint ^1.13
- fakerphp/faker ^1.23
- mockery/mockery ^1.6
- nunomaduro/collision ^8.6
- phpunit/phpunit ^11.5.3

## 5. Парсинг URL та завантаження файлів

У проєкті є можливість:

1. **Завантажувати файл формату `.txt`** зі списком сторінок для парсингу.
2. **Запускати окремо парсинг кожного URL** з проєкту.

> Для цього потрібно переконатися, що в Laravel запущені черги:

```bash
php artisan queue:work
```

## 6. Імпорт бази даних

Дамп бази даних у корені проєкту (`everyDollarDiary.sql`), його можна імпортувати командою:

```bash
mysql -u <DB_USERNAME> -p <DB_DATABASE> < everyDollarDiary.sql
