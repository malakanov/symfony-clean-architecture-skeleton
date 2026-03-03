# Symfony Docker Project

[Читать на русском](README.ru.md)

## Description
This project is a modern web application built on the **Symfony 8** framework and running under **FrankenPHP**. The project is fully dockerized for ease of development and deployment.

## Architecture

### Tech Stack
*   **PHP**: 8.4
*   **Framework**: Symfony 8.0
*   **Server**: FrankenPHP (Caddy server)
*   **Database**: PostgreSQL
*   **Message Broker**: RabbitMQ
*   **API Docs**: Swagger (zircote)
*   **Admin Panel**: EasyAdmin Bundle

### Code Structure
The project follows **Clean Architecture** and **DDD** (Domain-Driven Design) principles, separating code into layers:

Architectural dependencies are controlled using **Deptrac**, which prevents unwanted dependencies between layers.

*   **src/Domain**: The core of business logic. Contains entities, repository interfaces, DTOs, and events. This layer does not depend on the framework or external libraries.
*   **src/Application**: The application layer. Contains Use Cases, event handlers, and services implementing business rules.
*   **src/Infrastructure**: The infrastructure layer. Contains implementations of domain interfaces (repositories), controllers, security configuration, console commands, and framework-specific code.

## Deployment and Usage

A `Makefile` is used to manage the project. Ensure you have **Docker** and **Docker Compose** installed.

### First Run (Initialization)
To fully initialize the project (build containers, start, create database, and apply migrations), run the command:
```bash
make init
```

### Main Commands

#### Container Management
*   `make build`: Build Docker images.
*   `make up`: Start containers in the background.
*   `make down`: Stop containers and remove volumes.
*   `make logs`: View real-time logs.
*   `make bash`: Enter the PHP container (bash).

#### Database
*   `make db-dev`: Full reset of the development database (drop, create, migrate).
*   `make db-test`: Full reset of the test database.
*   `make db-migrate`: Execute database migrations.

#### Testing and Code Quality
*   `make test`: Run tests (PHPUnit).
*   `make cs`: Check code style (PHP-CS-Fixer).
*   `make cs-fix`: Automatically fix code style.
*   `make rector`: Check code with Rector (analysis).
*   `make rector-fix`: Automatically fix code with Rector.
*   `make stan`: Run static analyzer (PHPStan).
*   `make deptrac`: Analyze architecture (Deptrac).
*   `make deptrac-debug`: Debug layer assignment.
*   `make mr`: Run all code quality checks.
*   `make consume`: Start the worker to process RabbitMQ messages.

## Access to Services
After starting (`make up` or `make init`), services will be available at the following addresses:
*   **Web App**: https://localhost (or http://localhost:8888)
*   **API Docs**: https://localhost:8888/docs/api/v1
*   **Admin Panel**: https://localhost:8888/admin
