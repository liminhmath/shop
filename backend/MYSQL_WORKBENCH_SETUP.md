# MySQL Workbench Setup

MySQL Workbench is a database client. The data is stored in the MySQL server from `docker-compose.yml`.

## Start MySQL

From this project folder:

```powershell
docker compose up -d
```

## Connect From MySQL Workbench

Create a new connection:

- Connection Name: `Shop Online Docker`
- Hostname: `127.0.0.1`
- Port: `3307`
- Username: `root`
- Password: `root`
- Default Schema: `actionlogisco_db`

Click `Test Connection`, then `OK`.

## Current Project Tables

The dashboard already stores data in:

- `admin_users`
- `site_settings`
- `categories`
- `products`
- `banners`
- `nav_menus`

## Import Full Shop Concept Schema

If you want the extra e-commerce tables from `Database concept.txt`, import:

```text
src/database/workbench_shop_schema.sql
```

In MySQL Workbench:

1. Open your `Shop Online Docker` connection.
2. Select schema `actionlogisco_db`.
3. Go to `File > Open SQL Script`.
4. Choose `src/database/workbench_shop_schema.sql`.
5. Click the lightning/run button.
