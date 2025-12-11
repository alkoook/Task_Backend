Task Manager API (Laravel 12)

Simple REST API for managing user tasks.

Features

Authentication using Laravel Sanctum

CRUD operations

Each user accesses only their own tasks

Status: pending / in_progress / done

Pagination (5 items per page)

Setup
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve


API URL:

http://127.0.0.1:8000/api

Test User
email: test@example.com
password: 00000000

Authentication

Login endpoint:

POST /api/login


Use returned token:

Authorization: Bearer <token>

Endpoints
Method	URL	Description
POST	/login	Login
GET	/tasks	List (paginated)
POST	/tasks	Create
GET	/tasks/{id}	Show
PUT	/tasks/{id}	Update
DELETE	/tasks/{id}	Delete