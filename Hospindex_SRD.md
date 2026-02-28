# Hospindex

## Hospital & Doctor Discovery Platform

------------------------------------------------------------------------

# 1. Vision

Hospindex is a hybrid Laravel + Vue web application that enables users
to discover hospitals and doctors based on location, accepted medical
insurance, and medical specialties.

The system is designed to demonstrate: - Clean Architecture principles -
Hybrid SSR + SPA frontend design - Full-text search integration -
Observability & monitoring - Modern authentication patterns -
Containerized deployment

------------------------------------------------------------------------

# 2. Goals

-   Provide searchable directory of hospitals and doctors
-   Enable filtering by city, district, insurance, and specialty
-   Allow users to save favorites
-   Provide admin management dashboard
-   Demonstrate production-style architecture

------------------------------------------------------------------------

# 3. Scope (V1)

## Included Features

### Public Users

-   Search doctors
-   Search hospitals
-   Filter by:
    -   City
    -   District
    -   Insurance
    -   Specialty
-   View doctor profile
-   View hospital profile

### Authenticated Users

-   Register / Login (Laravel Sanctum SPA mode)
-   Save favorite doctors/hospitals
-   View saved favorites

### Admin Users

-   CRUD Doctors
-   CRUD Hospitals
-   CRUD Specialties
-   CRUD Insurances
-   Assign relationships:
    -   Doctors ↔ Hospitals (Many-to-Many)
    -   Doctors ↔ Specialties (Many-to-Many)
    -   Hospitals ↔ Insurances (Many-to-Many)
-   Activate/Deactivate records

------------------------------------------------------------------------

# 4. Architecture

## 4.1 Backend Architecture

Laravel MVC with Clean Architecture-inspired structure:

app/ ├── Domain/ ├── Application/ ├── Infrastructure/ └── Interfaces/

### Domain Layer

-   Entities
-   Business rules
-   Policies

### Application Layer

-   Use Cases
-   DTOs
-   Services

### Infrastructure Layer

-   Eloquent repositories
-   Meilisearch integration
-   Prometheus metrics exporter
-   Logging adapters

### Interface Layer

-   Controllers
-   API Routes
-   Request validation
-   Resources

------------------------------------------------------------------------

# 5. Frontend Architecture

## Public Area (SSR - Blade)

-   Home
-   Search pages
-   Doctor & Hospital profiles

## Authenticated Area (Vue SPA)

-   Mounted at /dashboard
-   Handles:
    -   Favorites
    -   Advanced search
    -   Admin panel
    -   CRUD operations
-   Communicates via /api/\* endpoints

------------------------------------------------------------------------

# 6. Technology Stack

Backend: - Laravel - Laravel Sanctum - Laravel Scout - SQLite

Frontend: - Blade (SSR) - Vue 3 (SPA root for dashboard) - Vite

Search: - Meilisearch

Observability: - Prometheus - Grafana - Structured JSON logging

Containerization: - Docker - Nginx - PHP-FPM - Node - Meilisearch -
Prometheus - Grafana

------------------------------------------------------------------------

# 7. Data Model

## Doctor

-   id
-   first_name
-   last_name
-   bio
-   city
-   district
-   is_active
-   soft deletes

Relations: - belongsToMany Hospitals - belongsToMany Specialties -
morphMany Favorites

## Hospital

-   id
-   name
-   description
-   city
-   district
-   is_active
-   soft deletes

Relations: - belongsToMany Doctors - belongsToMany Insurances -
morphMany Favorites

## Insurance

-   id
-   name
-   code
-   is_active

## Specialty

-   id
-   name
-   description

## User

-   id
-   name
-   email
-   password
-   role (ADMIN / USER)

## Favorites (Polymorphic)

-   id
-   user_id
-   favoritable_id
-   favoritable_type
-   timestamps

------------------------------------------------------------------------

# 8. Search Strategy

## Indexed in Meilisearch

### Doctor Index

Indexed Fields: - first_name - last_name - bio - city - district -
specialties.name - hospitals.name

Filterable Fields: - city - district - specialty_id - hospital_id

### Hospital Index

Indexed Fields: - name - description - city - district -
insurances.name - doctors.name

Filterable Fields: - city - district - insurance_id

------------------------------------------------------------------------

# 9. API Endpoints

Auth: POST /api/register POST /api/login POST /api/logout

Search: GET /api/doctors GET /api/hospitals GET /api/doctors/{id} GET
/api/hospitals/{id}

Favorites: POST /api/favorites/{type}/{id} DELETE
/api/favorites/{type}/{id}

Admin: POST /api/admin/doctors POST /api/admin/hospitals POST
/api/admin/specialties POST /api/admin/insurances

------------------------------------------------------------------------

# 10. Observability

## Metrics (Prometheus)

-   http_requests_total
-   http_request_duration_seconds
-   search_requests_total
-   search_failures_total
-   db_query_duration_seconds

## Health Endpoints

-   /health
-   /health/db
-   /health/search

## Logging

-   JSON structured logs
-   request_id middleware
-   slow query logging

------------------------------------------------------------------------

# 11. Non-Functional Requirements

-   Soft deletes for critical entities
-   Pagination on all list endpoints
-   Sorting support
-   Policy-based authorization
-   Dockerized environment
-   Seeded demo data
-   Clean code structure

------------------------------------------------------------------------

# 12. Milestones

Phase 1: Project Setup - Docker environment - Laravel installation -
Sanctum configuration

Phase 2: Core Domain - Migrations - Relationships - Policies

Phase 3: Search Integration - Scout setup - Meilisearch configuration -
Indexing strategy

Phase 4: Vue Dashboard - SPA setup - Auth flow - Favorites

Phase 5: Observability - Prometheus setup - Health endpoints - Logging
improvements

Phase 6: Final Testing & Documentation

------------------------------------------------------------------------

# 13. Future Enhancements

-   Geolocation-based ranking
-   Appointment booking
-   Reviews & ratings
-   Caching layer (Redis)
-   CI/CD pipeline
-   Cloud deployment
-   Role-based granular permissions

------------------------------------------------------------------------

# End of Document
