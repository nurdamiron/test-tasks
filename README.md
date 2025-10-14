# Task API - REST API for Task Management

A REST API for task management built with Symfony 6.4, PostgreSQL, and JWT authentication.

## Features

### Core Functionality
- REST API endpoints for CRUD operations on tasks
- JWT authentication and authorization
- Input validation
- Error logging
- PostgreSQL database with Doctrine ORM

### Additional Features
- Task list pagination
- Status filtering
- Secure password hashing
- Data sanitization
- JWT authentication

## Quick Start

### Requirements
- PHP 8.1+ with extensions: pdo, pdo_pgsql, json, mbstring, openssl, curl
- Composer
- Docker and Docker Compose
- Git

### Installation

```bash
# 1. Clone the repository
git clone <your-repo-url>
cd task-test

# 2. Run installation script
chmod +x install.sh
./install.sh

# 3. Start the server
./start.sh
```

The API will be available at http://127.0.0.1:8000

**Note:** To use a different port (e.g., 8080), edit `start.sh` and change the port in the `php -S` command.

### Management Commands

```bash
./start.sh   # Start API server (also starts database if not running)
./stop.sh    # Stop server and database
```

## API Testing

```bash
# Register
curl -X POST http://127.0.0.1:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email": "test@example.com", "password": "SecurePass123!", "username": "testuser"}'

# Login
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "test@example.com", "password": "SecurePass123!"}'

# Create task
curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -d '{"title": "New task", "description": "Description", "status": "pending"}'

# Get tasks
curl -X GET "http://127.0.0.1:8000/api/tasks?page=1&limit=5" \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## API Endpoints

### Authentication

**POST /api/auth/register** - Register new user
```json
{
  "email": "user@example.com",
  "password": "SecurePass123!",
  "username": "username"
}
```

**POST /api/auth/login** - Login
```json
{
  "email": "user@example.com",
  "password": "SecurePass123!"
}
```

### Task Management

**GET /api/tasks** - Get task list
```
Authorization: Bearer <jwt_token>
Query params: page, limit, status
```

**GET /api/tasks/{id}** - Get task by ID
```
Authorization: Bearer <jwt_token>
```

**POST /api/tasks** - Create task
```
Authorization: Bearer <jwt_token>
Content-Type: application/json

{
  "title": "Task title",
  "description": "Task description",
  "status": "pending"
}
```

**PUT /api/tasks/{id}** - Update task
```
Authorization: Bearer <jwt_token>
Content-Type: application/json

{
  "title": "Updated title",
  "description": "Updated description",
  "status": "in_progress"
}
```

**DELETE /api/tasks/{id}** - Delete task
```
Authorization: Bearer <jwt_token>
```

## Postman Collection

Import `Task_API.postman_collection.json` into Postman for API testing. The collection includes:
- Automatic JWT token saving
- Grouped sections (Authentication, Tasks, Error Cases)
- Examples for all endpoints
- Error test cases

## Architecture

```
src/
├── Controller/          # API controllers
├── Entity/              # Data models
├── Repository/          # Database operations
├── Service/             # Business logic
├── DTO/                 # Data Transfer Objects
├── Validator/           # Custom validators
└── Exception/           # Custom exceptions
```

## Security

- JWT token authentication
- Input validation
- XSS protection
- Secure logging (sensitive data redaction)
- Password hashing

## Task Statuses

- `pending` - Task created
- `in_progress` - Task in progress
- `completed` - Task completed

## Testing

Run all tests:

```bash
./vendor/bin/phpunit
```

Run specific test suite:

```bash
./vendor/bin/phpunit tests/Entity        # Entity tests
./vendor/bin/phpunit tests/Service       # Service tests
./vendor/bin/phpunit tests/Controller    # Controller tests
```

Run with detailed output:

```bash
./vendor/bin/phpunit --testdox
```

### Test Coverage

- **Entity Tests** - Task entity validation and methods (5 tests)
- **Service Tests** - TaskService CRUD operations (6 tests)
- **Controller Tests** - Business logic and validation (5 tests)

**Total: 16 tests, 61 assertions**

## Useful Commands

```bash
# Clear cache
php bin/console cache:clear

# View routes
php bin/console debug:router

# Migration status
php bin/console doctrine:migrations:status

# Run migrations
php bin/console doctrine:migrations:migrate

# View logs
tail -f var/log/dev.log
```

## Troubleshooting

**JWT Token not found** - Make sure you're sending the `Authorization: Bearer <token>` header

**Database connection failed** - Check that PostgreSQL is running (`docker compose up -d`)

**JWT keys not found** - Regenerate keys (see step 3 in Manual Installation)

**Migration failed** - Make sure database is created (`php bin/console doctrine:database:create`)

