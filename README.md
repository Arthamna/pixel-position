

# Pixel-Position

Simple platform to find a good job or post one.  
Built with Laravel and the Vite starter pack.

## Demo site
![](docs_img/image.png)

## Requirements

- Laravel
- Composer or Herd (local development server)
- Node.js + either pnpm or npm

## Setup & run

1. Install PHP dependencies:  
~~~
composer install
~~~

2. Copy the environment file and adjust as needed:  
~~~
cp .env.example .env
~~~

(Optional) Update Composer, if you encounter dependency issues:  
~~~
composer update
~~~

### Prepare the database

For SQLite: create an empty `database/database.sqlite`

Linux / macOS:  
~~~
mkdir -p database
touch database/database.sqlite
~~~

Windows (PowerShell):  
~~~
New-Item -ItemType File -Path .\database\database.sqlite
~~~

Or set up MySQL/Postgres and update `.env` accordingly.

### Frontend (open terminal A)

If using pnpm:  
~~~
pnpm install
pnpm run dev
~~~

Or if using npm:  
~~~
npm install
npm run dev
~~~

### Backend (open terminal B)

~~~
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
~~~
