# 🚀 TaskFlow - Task & Todo Management System

[![Laravel](https://img.shields.io/badge/Laravel-v12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-v8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Vite](https://img.shields.io/badge/Vite-v7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

> **TaskFlow** is a modern, lightweight, and intuitive Task Management web application built with **Laravel 12**, **Tailwind CSS 4**, and **Vite**. It allows users to efficiently create, manage, track, and complete daily tasks.

---

## 📌 Project Overview

TaskFlow serves as an end-to-end task tracking solution designed with a clean architecture:
- **Full CRUD Capabilities**: Add new tasks with detailed descriptions, inspect task details, update information, and remove completed/outdated tasks.
- **Task Completion Status**: Mark tasks as completed with a single click (`completed: true/false`).
- **Modern UI**: Styled with **Tailwind CSS 4** and responsive layouts built using **Laravel Blade** components.
- **Concurrent Dev Environment**: Run Laravel backend server, Vite asset watcher, queue listeners, and logs simultaneously using a single command (`composer run dev`).

---

## ✨ Key Features

- 📝 **Create Tasks**: Add new tasks with title and detailed description validation.
- 📋 **Task Overview**: Interactive dashboard listing all pending and finished tasks.
- 🔍 **Detailed Task View**: Inspect task specifics and timestamps.
- ✏️ **Edit & Update**: Seamlessly edit existing task details.
- ✅ **One-Click Completion**: Quickly toggle task status to completed.
- 🗑️ **Delete Tasks**: Remove unwanted tasks instantly.
- ⚡ **Ultra-Fast Asset Compilation**: Powered by **Vite 7** & **Tailwind CSS 4**.

---

## 🛠️ Tech Stack

- **Backend:** PHP `^8.2`, Laravel `^12.0`
- **Frontend & Styling:** Blade Templating, Tailwind CSS `^4.0`, Vite `^7.0`
- **Database:** MySQL / PostgreSQL / SQLite
- **Database Model:** `Todo` (`title`, `details`, `completed`)
- **Controller:** `TodoController`

---

## 📂 Project Architecture & Routes

```text
TaskFlow/
├── app/
│   ├── Http/Controllers/
│   │   └── TodoController.php       # Handles CRUD & completion logic
│   └── Models/
│       └── Todo.php                 # Eloquent Model for Todos
├── database/
│   └── migrations/
│       └── 2026_07_30_060328_create_todos_table.php
├── resources/
│   └── views/
│       ├── layouts/                 # Base layout wrappers
│       └── todos/
│           ├── index.blade.php      # Main Task List view
│           ├── create.blade.php     # Add Task form
│           ├── edit.blade.php       # Edit Task form
│           └── show.blade.php       # Task Details view
└── routes/
    └── web.php                      # Application routes
```

### Application Routes
| Method | URI | Route Name | Action | Description |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/todos` | `todos.index` | `index` | List all tasks |
| `GET` | `/create` | `todos.create` | `create` | Display create task form |
| `POST` | `/store` | `todos.store` | `store` | Save new task to database |
| `GET` | `/todos/show{id}` | `todos.show` | `show` | Show specific task details |
| `GET` | `/todos/edit{id}` | `todos.edit` | `edit` | Display edit task form |
| `POST` | `/todos/update{id}`| `todos.update` | `update` | Save updated task details |
| `GET` | `/todos/destroy{id}`| `todos.destroy` | `destroy` | Delete a task |
| `GET` | `/todos/completed{id}`| `todos.complete`| `completed`| Mark task as completed |

---

## 📋 Prerequisites

Ensure your development environment meets the following requirements:

- **PHP**: `>= 8.2`
- **Composer**: `>= 2.x`
- **Node.js**: `>= 18.x` & **NPM**: `>= 9.x`
- **Database**: MySQL `>= 8.0` or SQLite

---

## 🚀 Quick Start & Installation

Follow these steps to run TaskFlow locally:

### 1️⃣ Clone the Repository
```bash
git clone https://github.com/your-username/TaskFlow.git
cd TaskFlow
```

### 2️⃣ Install Dependencies
```bash
composer install
npm install
```

### 3️⃣ Environment Setup
Copy `.env.example` to `.env` and generate an app key:
```bash
cp .env.example .env
php artisan key:generate
```

### 4️⃣ Database Configuration & Migration
Update your database configuration in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```
Run the migrations to create the `todos` table:
```bash
php artisan migrate
```

### 5️⃣ Run the Application
Run all development servers concurrently:
```bash
composer run dev
```
*Alternatively, run in separate terminals:*
```bash
php artisan serve
npm run dev
```

Visit the application in your browser: **`http://127.0.0.1:8000/todos`** 🎉

---

## 🔐 Environment Variables

| Variable | Description | Default Value |
| :--- | :--- | :--- |
| `APP_NAME` | Name of the Application | `TaskFlow` |
| `APP_ENV` | Application Environment | `local` |
| `APP_URL` | Application Base URL | `http://127.0.0.1:8000` |
| `DB_CONNECTION` | Database Driver | `mysql` |
| `DB_DATABASE` | Database Name | `taskflow` |

---

## 🤝 Contributing

Contributions are welcome! Feel free to open issues or submit pull requests.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License & Author

- **Author:** Developed with ❤️ by [Animash Roy](https://github.com/AnimashRoy)
- **License:** Open-source software licensed under the [MIT License](LICENSE).
