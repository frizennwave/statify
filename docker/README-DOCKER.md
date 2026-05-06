# 🐳 Docker Deployment — Statify

A complete guide to running Statify using Docker.

## File Structure

```
statify/
├── docker/
│   ├── Dockerfile
│   ├── entrypoint.sh
│   └── supervisord.conf
├── docker-compose.yml
├── .dockerignore
├── .env                ← created from .env.example
├── app/
├── resources/
└── ...
```

## Getting Started

### 1. Create your .env file

```bash
cp .env.example .env
```

Update `.env` as needed. At minimum, review these values:

```env
APP_NAME=Statify
APP_ENV=production
APP_KEY=                   # auto-generated on first container start
APP_DEBUG=false
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite       # default, no changes needed for local use
```

> ⚠️ Never commit `.env` to Git — it is already excluded in `.gitignore`.

### 2. Build and run

```bash
docker compose up --build
```

The first run may take a few minutes to download the base image, install dependencies, and build assets.

### 3. Open in your browser

```
http://localhost:8000
```

---

## How .env works with Docker

`docker-compose.yml` uses `env_file: .env`, which automatically passes all variables from your `.env` file into the container as environment variables. There is no need to duplicate configuration inside `docker-compose.yml`.

---

## Useful Commands

```bash
# Run in the background
docker compose up -d --build

# Follow logs
docker compose logs -f

# Stop the container
docker compose down

# Open a shell inside the container
docker compose exec app bash

# Run an Artisan command
docker compose exec app php artisan migrate:fresh --seed

# Full rebuild (removes volumes too)
docker compose down -v
docker compose up --build
```

---

## Notes

- **Database** — SQLite is stored in a Docker volume and persists across container restarts.
- **APP_KEY** — automatically generated if empty on the first container start.
- **Queue Worker** — runs automatically in the background via Supervisor.
- **Port** — the app runs on port `8000`. Change it in `docker-compose.yml` if there is a conflict.

---

## Using MySQL Instead

Update your `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=statify
DB_USERNAME=statify
DB_PASSWORD=secret
```

Add a MySQL service to `docker-compose.yml`:

```yaml
  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: statify
      MYSQL_USER: statify
      MYSQL_PASSWORD: secret
      MYSQL_ROOT_PASSWORD: root
    volumes:
      - mysql_data:/var/lib/mysql

volumes:
  mysql_data:
```

Also add `pdo_mysql` to the `docker-php-ext-install` section in `docker/Dockerfile`.
