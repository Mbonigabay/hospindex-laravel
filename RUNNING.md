# Hospindex - Running the Application

This guide provides instructions on how to set up and run the Hospindex platform using the provided Docker environment.

## Prerequisites

- [Docker](https://www.docker.com/get-started)
- [Docker Compose](https://docs.docker.com/compose/install/)

## 1. Build and Start Services

From the project root, run:

```bash
docker-compose up -d --build
```

This will initialize:
- **App**: PHP 8.4-FPM
- **Nginx**: Web Server (Port 8000)
- **Meilisearch**: Search Engine (Port 7700)
- **Prometheus**: Metrics Collection (Port 9090)
- **Grafana**: Visualization Dashboard (Port 3000)

## 2. Initial Setup

Once the containers are running, perform these one-time setup steps:

### Set Permissions
```bash
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Generate App Key (If not already in .env)
```bash
docker-compose exec app php artisan key:generate
```

### Run Migrations
```bash
docker-compose exec app php artisan migrate
```

## 3. Accessing the Platform

| Service | URL |
| :--- | :--- |
| **Web Application** | [http://localhost:8000](http://localhost:8000) |
| **API Documentation** | [http://localhost:8000/api/documentation](http://localhost:8000/api/documentation) |
| **Meilisearch UI** | [http://localhost:7700](http://localhost:7700) |
| **Prometheus** | [http://localhost:9090](http://localhost:9090) |
| **Grafana** | [http://localhost:3000](http://localhost:3000) |

**Grafana Credentials**: `admin` / `admin`

## 4. Search Indexing

After seeding the database, you must import the data into Meilisearch:

```bash
docker-compose exec app php artisan scout:import "App\Models\Doctor"
docker-compose exec app php artisan scout:import "App\Models\Hospital"
```

## 5. Useful Commands

### Run Artisan Commands
```bash
docker-compose exec app php artisan <command>
```

### View Logs
```bash
docker-compose logs -f
```

### Stop All Services
```bash
docker-compose down
```

### Reset Database
```bash
docker-compose exec app php artisan migrate:fresh --seed
```
