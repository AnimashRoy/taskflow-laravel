# 🚀 TaskFlow

A simple and responsive Task Management application built with **Laravel 12**, **Tailwind CSS 4**, and **Vite**. TaskFlow allows users to create, update, manage, and organize their daily tasks through a clean and easy-to-use interface.

---

## Features

* Create new tasks
* View all tasks in a single dashboard
* See task details
* Edit existing tasks
* Mark tasks as completed
* Delete tasks
* Responsive interface built with Tailwind CSS
* Input validation using Laravel

---

## Tech Stack

| Technology   | Version                     |
| ------------ | --------------------------- |
| Laravel      | 12.x                        |
| PHP          | 8.2+                        |
| Tailwind CSS | 4.x                         |
| Vite         | 7.x                         |
| Blade        | Laravel Templating          |
| Database     | MySQL / SQLite / PostgreSQL |

---

## Project Structure

```text
app/
├── Http/
│   └── Controllers/
│       └── TodoController.php
├── Models/
│   └── Todo.php

database/
└── migrations/

resources/
└── views/
    ├── layouts/
    └── todos/
        ├── index.blade.php
        ├── create.blade.php
        ├── edit.blade.php
        └── show.blade.php

routes/
└── web.php
```

---

## Routes

| Method | Route                  | Purpose                |
| ------ | ---------------------- | ---------------------- |
| GET    | `/todos`               | Show all tasks         |
| GET    | `/create`              | Task creation form     |
| POST   | `/store`               | Store a new task       |
| GET    | `/todos/show{id}`      | View task details      |
| GET    | `/todos/edit{id}`      | Edit form              |
| POST   | `/todos/update{id}`    | Update task            |
| GET    | `/todos/destroy{id}`   | Delete task            |
| GET    | `/todos/completed{id}` | Mark task as completed |

---

## Installation

Clone the repository.

```bash
git clone https://github.com/your-username/TaskFlow.git
cd TaskFlow
```

Install dependencies.

```bash
composer install
npm install
```

Copy the environment file.

```bash
cp .env.example .env
```

Generate the application key.

```bash
php artisan key:generate
```

Configure your database inside the `.env` file.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskflow
DB_USERNAME=root
DB_PASSWORD=
```

Run the migration.

```bash
php artisan migrate
```

Start the development server.

```bash
composer run dev
```

Or run them separately.

```bash
php artisan serve
npm run dev
```

Visit:

```
http://127.0.0.1:8000/todos
```

---

## Database

The application uses a single **todos** table.

| Column     | Type        |
| ---------- | ----------- |
| id         | Primary Key |
| title      | String      |
| details    | Text        |
| completed  | Boolean     |
| created_at | Timestamp   |
| updated_at | Timestamp   |

---

## Future Improvements

Some features planned for future versions:

* User Authentication
* Categories
* Due Dates
* Search & Filter
* Task Priority
* Dark Mode
* Drag & Drop Task Sorting

---

## Contributing

Contributions are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Commit your changes.
4. Push the branch.
5. Open a Pull Request.

---

## License

This project is licensed under the MIT License.

---

## Author

**Animash Roy**

GitHub: https://github.com/AnimashRoy
