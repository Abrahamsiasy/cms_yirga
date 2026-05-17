# Database migrations (manual SQL)

This project uses CodeIgniter 3 without an automated migration runner. Apply SQL files manually against your MySQL/MariaDB database.

## Product catalog

**Required:** Create the tables **before** opening **Product Management** in the admin panel. If you see `Error Number: 1146` and *Table '…tbl_catalog_*' doesn't exist*, you have not run the migration on this database (e.g. database name `multix` must receive the SQL below).

### Clean reset (drop + recreate)

If tables exist but you want a fresh catalog schema (or to fix a bad state):

1. Back up your database.
2. Run **`000_drop_catalog_tables.sql`**, then **`001_catalog_tables.sql`** (same order, same database).

```bash
mysql -u YOUR_USER -p multix < database/migrations/000_drop_catalog_tables.sql
mysql -u YOUR_USER -p multix < database/migrations/001_catalog_tables.sql
```

### First-time install (create only)

1. Back up your database.
2. Run **`001_catalog_tables.sql`** on the database in `application/config/database.php`:

```bash
mysql -u YOUR_USER -p multix < database/migrations/001_catalog_tables.sql
```

Or in **phpMyAdmin**: select the database → **Import** → `001_catalog_tables.sql` → Go.

3. **Menu link (Products in header):** import **`002_catalog_menu.sql`**. That adds a **Products** row to **Admin → Menu** (default **Hide**; set to **Show** to display `/products` in the navigation). It also adds the `PRODUCTS` language string for the label.

```bash
mysql -u YOUR_USER -p multix < database/migrations/002_catalog_menu.sql
```

4. Optionally load sample data (edit `@LANG := 1` in the seed file if your default language id differs). The seed is **idempotent**: you can re-run it; existing rows with the same `lang_id` + slug are updated instead of causing duplicate-key errors.

Import the **entire** `database/seeds/catalog_sample.sql` file. Pasting only the first `INSERT` (without `ON DUPLICATE KEY UPDATE`) will fail with duplicate key `1-acme-co` if that brand already exists.

```bash
mysql -u YOUR_USER -p YOUR_DATABASE < database/seeds/catalog_sample.sql
```

Replace `YOUR_USER` and `YOUR_DATABASE` with your credentials. On shared hosting, use phpMyAdmin **Import** for the same files.
