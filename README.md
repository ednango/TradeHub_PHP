# TradeHub / Kết Nối Giao Thương Backend

This repository contains the Laravel backend API for the TradeHub marketplace platform. The workspace also includes a frontend client built with Vite and React, located in [KetNoiGiaoThuong-Client_v2/KetNoiGiaoThuong-Client](KetNoiGiaoThuong-Client_v2/KetNoiGiaoThuong-Client). It provides the core services for listing discovery, bookmarking, chat, inquiries, auctions, social interactions, and support features.

## Overview

The project focuses on the marketplace-related modules of the application:

- Discovery and public listings
- Nearby listing search
- Bookmarks
- Internal chat and contact messages
- Inquiry submissions
- Auctions and bids
- Likes and comments
- FAQ and support tickets

Other modules such as orders, payments, shipping, or contracts are outside the scope of this README and are not covered in the setup instructions below.

## Technology Stack

- PHP 8.x
- Laravel 9.x
- MySQL 8
- Docker / Docker Compose
- Laravel Sanctum for API authentication

## Requirements

- Docker Desktop
- Git
- VS Code (recommended)

## Quick Start with Docker

1. Start Docker Desktop.
2. Open a terminal in the backend project root (the folder containing composer.json).
3. Build and start the containers:

```powershell
docker compose up -d --build
```

4. Install PHP dependencies:

```powershell
docker compose run --rm app composer install --no-interaction --prefer-dist
```

5. Clear configuration and generate the application key:

```powershell
docker compose run --rm app php artisan config:clear
docker compose run --rm app php artisan key:generate
```

6. Run database migrations and seed the initial data:

```powershell
docker compose exec app php artisan migrate --seed
```

### Access URLs

- API: http://localhost:8010
- Adminer (database UI): http://localhost:8081

## Environment Configuration

The default environment values are configured for local Docker usage:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3307
DB_DATABASE=tradehub
DB_USERNAME=duy
DB_PASSWORD=duy1580@
```

## Default Test Account

A seeded user is available for API testing:

- Email: duy@example.com
- Password: duy1580@

## Main API Endpoints

### Discovery

- GET /api/discovery/search
- GET /api/discovery/nearby
- GET /api/listings

### Bookmarks

- POST /api/bookmarks
- GET /api/discovery/bookmarks
- DELETE /api/bookmarks/{id}

### Chat

- POST /api/chat/messages
- GET /api/chat/messages

### Inquiries

- POST /api/inquiries

### Auctions

- GET /api/auctions
- GET /api/auctions/{id}
- POST /api/auctions/{id}/bids

### Social Interactions

- POST /api/social/listings/{id}/like
- GET /api/social/listings/{id}/comments
- POST /api/social/listings/{id}/comments

### Support and FAQ

- GET /api/support/faqs
- POST /api/support/tickets
- GET /api/support/tickets
- GET /api/support/tickets/{id}
- POST /api/support/tickets/{id}/reply

## Useful Commands

```powershell
docker compose down
docker compose logs -f app
docker compose exec app php artisan migrate
docker compose exec app php artisan tinker
```

## Troubleshooting

- If containers fail to start, make sure Docker Desktop is running.
- If dependency installation fails, rerun the build step.
- If database errors occur, verify the environment variables and run the migrations again.
- To inspect the database, open Adminer at http://localhost:8081.
