# Nelios Technical Exercise

Headless WordPress backend with a custom `item` post type and a Next.js App Router frontend with responsive filtering.

## Run

```bash
docker compose up --build
```

- Frontend: http://localhost:3000
- WordPress: http://localhost:8080
- WordPress admin: http://localhost:8080/wp-admin
- Admin user: `admin`
- Admin password: `admin`

## Stop

```bash
docker compose down
```

## Reset / Cleanup

```bash
docker compose down -v
```

The WordPress seed runs through `wp-cli` and activates `wordpress/plugins/nelios-items`, which registers the custom post type, taxonomies, REST endpoint, and demo content used by the frontend.

If port `8080` is already in use, run with another WordPress port:

```bash
WORDPRESS_PORT=8081 docker compose up --build
```

If port `3000` is also in use:

```bash
WORDPRESS_PORT=8081 FRONTEND_PORT=3001 docker compose up --build
```
