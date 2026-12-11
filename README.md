# Web Technologies Final Project

## Student details

- **Name:** Poorna Chandra P H
- **Register number:** 24UG00368
- **Course:** ECS303 — Web Technologies (B.Tech. CSE, Semester V)
- **School:** School of Engineering, Chanakya University
- **Faculty / Course Coordinator:** Ganesh H S (`ganesh.vf@chanakyauniversity.edu.in`)

## Project overview

This is a small news archive built with CodeIgniter 4 and MySQL. Visitors can read and search articles, register, and log in. Logged-in users can add, edit, or delete articles. The project also has two simple JSON endpoints for reading articles.

The application uses CodeIgniter's MVC structure: routes direct requests to controllers, models read and write database records, and views render the pages.

## Technologies

- PHP and CodeIgniter 4
- MySQL / MariaDB
- XAMPP
- HTML

## Main features

- News archive on the home page and individual article pages
- Article search by title or summary
- Registration and login with hashed passwords
- Profile page for the signed-in user
- Basic article create, read, update, and delete pages
- Read-only JSON API for articles
- CSRF-protected forms and escaped article output

## Routes

| Route | Purpose |
|---|---|
| `/` | News archive |
| `/about` | About page |
| `/article/{slug}` | Read an article |
| `/search?q=word` | Search articles |
| `/register` | Create an account |
| `/login` | Sign in |
| `/profile` | View your account details (login required) |
| `/articles/new` | Add an article (login required) |
| `/articles/{id}/edit` | Edit an article (login required) |
| `POST /articles/{id}/delete` | Delete an article (login required) |
| `/api/articles` | Get all articles as JSON |
| `/api/articles/{id}` | Get one article as JSON |

Example API requests:

```text
http://localhost:8080/api/articles
http://localhost:8080/api/articles/1
```

## Database

Create a database named `final_project_db`. CodeIgniter migrations create the `users` and `articles` tables. The database seeder adds five sample articles and a demo account.

The users table stores a full name, email address, password hash, and account creation time. The articles table stores a title, unique URL slug, summary, body, and creation time.

## Run locally with XAMPP

Start **MySQL** in the XAMPP Control Panel. Apache is not required when using CodeIgniter's development server.

Open a terminal in the project folder and run:

```powershell
Copy-Item env .env
& C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS final_project_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
composer install
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Open [http://localhost:8080](http://localhost:8080). Keep the terminal open while using the site. Press `Ctrl+C` to stop the server.

The `.env` file is local configuration and is excluded from Git. The included `env` template uses the default XAMPP MySQL account (`root`, with no password). Update its database settings if your local MySQL account is different.

## Demo account

- **Email:** `demo@example.com`
- **Password:** `Demo@123`

## Project structure

```text
app/
  Config/              Routes, database, and filter settings
  Controllers/         Page, account, article, and API controllers
  Database/
    Migrations/        Users and articles table definitions
    Seeds/             Demo account and sample articles
  Filters/             Login-required route filter
  Models/              User and article database models
  Views/               Archive, article, account, and form pages
public/                 CodeIgniter web entry point
tests/                  CodeIgniter test scaffolding
writable/                Logs, sessions, cache, and uploads
composer.json           PHP dependency definitions
composer.lock           Locked dependency versions
env                     Environment template
spark                   CodeIgniter command-line tool
```

## Reference

The course project structure was reviewed alongside [Web_Tech_Final](https://github.com/bns85/Web_Tech_Final). This project has its own controllers, models, routes, pages, and sample content.
