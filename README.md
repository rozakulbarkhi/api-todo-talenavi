# Todo API Talenavi 📝

A lightweight Todo management API built with Laravel. This is a simple API without authentication that provides basic todo management, Excel reporting, and chart analytics.

## 🚀 Features

-   **Create Todos**: Add new todo items with title, assignee, due date, time tracking, status, and priority
-   **Excel Reports**: Generate and download filtered Excel reports
-   **Chart Analytics**: Get statistical summaries for status, priority, and assignee data
-   **Data Validation**: Input validation with helpful error messages
-   **Simple Design**: No authentication required - straightforward API endpoints

## 🛠️ Tech Stack

-   **Framework**: Laravel 12.x
-   **Database**: MySQL/PostgreSQL (configurable)
-   **Excel Export**: Maatwebsite/Laravel-Excel
-   **Validation**: Laravel Form Requests
-   **Response Format**: JSON

## 📦 Installation

### Prerequisites

-   PHP 8.2 or higher
-   Composer
-   MySQL/PostgreSQL database

### Setup Steps

1. **Clone and install**

    ```bash
    git clone <repository-url>
    cd api-todo-talenavi
    composer install
    ```

2. **Environment setup**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

3. **Database setup**

    ```bash
    # Configure database in .env file
    php artisan migrate
    ```

4. **Start server**
    ```bash
    php artisan serve
    ```

## 🔗 API Endpoints

### Base URL: `http://localhost:8000/api/todo`

### 1. Create Todo

**POST** `/api/todo`

**Required Fields:**

-   `title` (string, max 255): Todo title
-   `due_date` (date, YYYY-MM-DD): Must be today or future date

**Optional Fields:**

-   `assignee` (string, max 255): Person assigned
-   `time_tracked` (number): Hours tracked
-   `status` (string): `pending`, `open`, `in_progress`, `completed`
-   `priority` (string): `low`, `medium`, `high`

**Example Request:**

```json
{
    "title": "Complete project documentation",
    "assignee": "John Doe",
    "due_date": "2024-12-31",
    "time_tracked": 2.5,
    "status": "pending",
    "priority": "high"
}
```

**Response:**

```json
{
    "success": true,
    "message": "Create todo successfully",
    "data": {
        "id": "01HXXX...",
        "title": "Complete project documentation",
        "assignee": "John Doe",
        "due_date": "2024-12-31",
        "time_tracked": 2.5,
        "status": "pending",
        "priority": "high",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z"
    }
}
```

### 2. Generate Excel Report

**GET** `/api/todo/report`

Downloads an Excel file with filtered todo data.

**Filter Parameters (all optional):**

-   `title`: Partial title search
-   `assignee`: Comma-separated assignee names
-   `start`: Start date (YYYY-MM-DD)
-   `end`: End date (YYYY-MM-DD)
-   `min`: Minimum time tracked
-   `max`: Maximum time tracked
-   `status`: Comma-separated status values
-   `priority`: Comma-separated priority values

**Example:**

```
GET /api/todo/report?assignee=John,Jane&status=pending,in_progress&start=2024-01-01
```

### 3. Chart Data

**GET** `/api/todo/chart?type={type}`

**Required Parameter:**

-   `type`: `status`, `priority`, or `assignee`

**Status Summary:**

```bash
GET /api/todo/chart?type=status
```

```json
{
    "success": true,
    "message": "Status summary generated successfully",
    "data": {
        "status_summary": {
            "pending": 4,
            "open": 0,
            "in_progress": 0,
            "completed": 0
        }
    }
}
```

**Priority Summary:**

```bash
GET /api/todo/chart?type=priority
```

```json
{
    "success": true,
    "message": "Priority summary generated successfully",
    "data": {
        "priority_summary": {
            "low": 1,
            "medium": 1,
            "high": 2
        }
    }
}
```

**Assignee Summary:**

```bash
GET /api/todo/chart?type=assignee
```

```json
{
    "success": true,
    "message": "Assignee summary generated successfully",
    "data": {
        "john_doe": {
            "total_todos": 3,
            "total_pending_todos": 2,
            "total_timetracked_completed_todos": 5.5
        }
    }
}
```

## 📊 Data Structure

**Todo Model:**

-   `id`: ULID string
-   `title`: Required string (max 255)
-   `assignee`: Optional string (max 255)
-   `due_date`: Required date (today or future)
-   `time_tracked`: Optional float (hours)
-   `status`: Optional enum (pending, open, in_progress, completed)
-   `priority`: Optional enum (low, medium, high)
-   `created_at` / `updated_at`: Timestamps

## 🧪 Quick Testing

**Create a todo:**

```bash
curl -X POST http://localhost:8000/api/todo \
  -H "Content-Type: application/json" \
  -d '{"title":"Test Todo","due_date":"2024-12-31","priority":"high"}'
```

**Get status chart:**

```bash
curl "http://localhost:8000/api/todo/chart?type=status"
```

**Download report:**

```bash
curl "http://localhost:8000/api/todo/report" -o todos.xlsx
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🔗 Link

-   **Postman Collection**: [View Collection](https://rozakulbarkhi.postman.co/workspace/My-Workspace~6d2b7cbe-0dad-4435-88c7-2744c0f4e77b/request/48583641-2f25369c-7e3c-48c8-bdf1-cf35c56a2eff?action=share&creator=48583641&active-environment=48583641-6b9fa81d-ae2c-49ad-a3fd-9fa8db1f9844)

---

**Built with ❤️ using Laravel**
