---

## 📖 Table of Contents

1. [🤔 Project and API Presentation](#-project-and-api-presentation)
2. [🛠️ Prerequisites](#-prerequisites)
3. [🚀 Installation and Startup](#-installation-and-startup)
   1. [🧰 Independent Startup (Dev)](#-independent-startup-dev)
   2. [🧪 Load Demo Catalog](#-load-demo-catalog)
   3. [🌍 Global Startup (Full Orchestration)](#-global-startup-full-orchestration)
4. [🔐 Environment Variables (`.env`)](#-environment-variables-env)
5. [🐳 Docker Architecture and Security (Hardening)](#-docker-architecture-and-security-hardening)
   1. [📦 Backend and Database Services](#-backend-and-database-services)
   2. [🛡️ Applied Hardening](#-applied-hardening)
   3. [💾 Docker Volumes](#-docker-volumes)
   4. [🗂️ Repository Architecture Diagram](#-repository-architecture-diagram)
   5. [🧭 Folder Placement Diagram (`docker-compose.GLOBAL.yml`)](#-folder-placement-diagram-docker-composeglobalyml)
6. [🔄 Continuous Integration and Deployment (CI/CD)](#-continuous-integration-and-deployment-cicd)
7. [📎 Useful Commands](#-useful-commands)
8. [🌐 Authors](#-authors)
9. [🪢 Appendix](#-appendix)

## 🤔 Project and API Presentation

This repository contains the REST API of the **TheSimsDen** project, developed in **PHP 8.5 Vanilla** (based on the LTS version of the official Docker image `php:8.5-apache`)  
The base project **TheSimsDen** is a web application that shows a catalog of Sims games and allows users to create accounts, manage their profiles, and interact with content
It was originally running in full PHP (backend + frontend), but we separated frontend and backend into two repositories to follow modern web development and containerization best practices

This project was made by AMIARD Renaud who was in charge of adapting the Back-End and database part of the project, and LEFEBVRE Nino who was in charge of the translation PHP -> HTML and the data display with the API.

The API is:
- **Stateless**: each request is autonomous and does not depend on server-side session state
- **JWT secured**: authentication is handled through signed **JSON Web Tokens**
- **JSON**: communication with the frontend is exclusively in JSON over HTTP

Strict separation of responsibilities:
- this backend only handles business logic and data persistence
- the database is MariaDB and is managed by this repository
- the frontend is an independent repository `thesimsden-web-frontend`
- integration is done through API calls between frontend and backend

Internal PHP architecture:
- `Controller/` for endpoints and request orchestration
- `Repository/` for data access
- `Model/` for business entities
- `Service/` for cross-cutting business logic
- `Security/` for JWT handling and access control checks
- `Enum/` for business constants

## 🛠️ Prerequisites

To run the backend in good conditions, install:

[![Git](https://img.shields.io/badge/GIT-E44C30?style=for-the-badge&logo=git&logoColor=white)](https://git-scm.com/downloads)  
[![Docker](https://img.shields.io/badge/Docker-2496ED?logo=docker&logoColor=fff)](https://www.docker.com/products/)  
[![Docker Compose](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=fff)](https://www.docker.com/products/)

## 🚀 Installation and Startup

Clone the repository, then move to its root:

```bash
git clone <REPOSITORY_URL>
cd thesimsden-api-backend
```

### 🧰 Independent Startup (Dev)

This mode starts only the backend API and its database from this repository

From the root of `thesimsden-api-backend/`:

```bash
docker compose up -d
```

This starts:
- `backend` (PHP 8.5 + Apache)
- `database` (MariaDB)

### 🧪 Load Demo Catalog

By default, the application starts with an empty database
If you want to test the application with a pre-filled game catalog (data + images):

1. Make sure containers are running:

```bash
docker compose up -d
```

2. On Windows, double-click the demo import script

- In this repository, the script is located at `demo_data/import_demo.bat`
- You can also run it from a terminal opened in the `demo_data/` folder

Note:
- this script injects `demo_catalog.sql` into MariaDB
- it copies the related images directly into the Docker `api_uploads` volume path (`/var/www/html/public/img/games/` in the backend container)
- it then applies the proper access rights (`www-data`)

> Be sure that you put the DB password in the `demo_data/import_demo.bat` script before running it, otherwise the import will fail

### 🌍 Global Startup (Full Orchestration)

For a complete development environment (frontend + backend + database), place both repositories in a parent folder named **theSimsDen** with the file `docker-compose.GLOBAL.yml` at its root
and include the global `.env` configuration file as well

From the parent folder:

```bash
docker compose -f docker-compose.GLOBAL.yml up -d
```

This global startup launches simultaneously:
- the database
- the backend API
- the frontend

Wait a little bit for the containers to load and then you can go to your favorites web browser and then on your localhost with the ports 8080.

## 🔐 Environment Variables (`.env`)

The `.env` file contains sensitive configuration and runtime secrets

Best practices:
- the `.env` file **must not be versioned**
- a `.env.example` file is provided as a configuration template
- each environment (dev, CI, prod) must use its own secrets

Key variables to configure:
- `DATABASE_HOST` (Docker service name in the internal network: `database`)
- `MARIADB_DATABASE` (database name: `thesimsden_db`)
- `MARIADB_USER` (username: `thesimsden_user`)
- `MARIADB_PASSWORD` (user password)
- `MARIADB_ROOT_PASSWORD` (database root password)
- `JWT_SECRET` (JWT token signing secret)

Local setup example:

```bash
cp .env.example .env
```

## 🐳 Docker Architecture and Security (Hardening)

### 📦 Backend and Database Services

This repository defines two main services:

1. `backend`
   - base image `php:8.5-apache` (to serve the REST API and execute PHP code)
   - exposes the REST API (internal container port 80)
   - installs PDO/PDO MySQL extensions
   - installs Composer dependencies (including `firebase/php-jwt` for JWT handling)

2. `database`
   - automatic initialization through SQL scripts in `database/init/` (table creation, reference data insertion)

### 🛡️ Applied Hardening

Security and robustness measures visible in the Docker configuration:

- uses `COPY --from=composer` to retrieve Composer from a dedicated image
- applies `no-new-privileges:true` on the backend service
- exposes no DB port to the host in this repository Compose files
- defines explicit healthchecks on `database` and `backend`
- uses strict `depends_on` with `condition: service_healthy` to enforce startup order

### 💾 Docker Volumes

- `mariadb_data`
  - role: MariaDB data persistence
  - advantage: data is kept even after container recreation

- `api_uploads`
  - role: stores game images added by administrators
  - backend mount: `:rw` (Read-Write)
  - in global mode, the same volume is mounted read-only on the frontend side (`:ro`) for asset serving

### 🗂️ Repository Architecture Diagram

```text
thesimsden-api-backend/
|-- .env.example
|-- .gitlab-ci.yml
|-- composer.json
|-- docker-compose.yml
|-- docker-compose.GLOBAL.yml
|-- Dockerfile
|-- README.md
|-- database/
|   |-- Dockerfile
|   `-- init/
|       |-- 01_createTable_profile_pic.sql
|       |-- 02_createTable_user_account.sql
|       |-- ...
|       `-- 13_insert_pegiDescriptors.sql
|-- public/
|   `-- index.php
`-- src/
    |-- Controller/
    |-- Database/
    |-- Enum/
    |-- Model/
    |-- Repository/
    |-- Security/
    `-- Service/
```

### 🧭 Folder Placement Diagram (`docker-compose.GLOBAL.yml`)

```text
theSimsDen/
|-- docker-compose.GLOBAL.yml
|-- .env
|-- thesimsden-api-backend/
|   |-- docker-compose.yml
|   |-- Dockerfile
|   |-- database/
|   |-- public/
|   `-- src/
`-- thesimsden-web-frontend/
    |-- Dockerfile
    `-- ...
```

## 🔄 Continuous Integration and Deployment (CI/CD)

The GitLab CI pipeline is organized in 3 stages: `test`, `build`, `deploy`

### Test Stage

- **PHP Linter**
  - syntax validation with `php -l` on backend PHP files

- **Containerized communication functional test**
  - starts backend + database services
  - sends an HTTP call with `curl`
  - validates **HTTP 200** on endpoint `/reference/game-types`

### Build Stage

- builds the API image
- builds the DB image
- pushes both images to the **GitLab Container Registry**

### Deploy Stage

- executes on Debian server via Shell runner
- authenticates to the registry
- pulls new images with `docker compose pull`
- redeploys/recreates services with `docker compose up -d`

## 📎 Useful Commands

Start local mode backend + DB:

```bash
docker compose up -d
```

Stop services:

```bash
docker compose down
```

Stop and remove volumes:

```bash
docker compose down -v
```

Follow backend logs:

```bash
docker compose logs -f backend
```

Launch global orchestration from the umbrella folder:

```bash
docker compose -f docker-compose.GLOBAL.yml up -d
```

## 🌐 Authors

- [AMIARD Renaud](https://github.com/Ramiard)
- [LEFEBVRE Nino](https://github.com/Ewoukouskous)

## 🪢 Appendix

- 🗃️ [thesimsden-web-frontend Repository](https://gitlab.com/ynov-b2-thesimsden-docker/thesimsden-web-frontend)
