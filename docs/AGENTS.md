# Project: Management Barang App

Inventory Management System with FIFO, Batch, and Expired Date tracking.

## Stack
- **Framework:** CodeIgniter 4 v4.4.8 (PHP 8.0.30)
- **Database:** MySQL 8+ via XAMPP
- **Auth:** JWT (firebase/php-jwt v7.0.5) for API, Session for Web
- **UI:** Tailwind CSS (CDN), server-side rendered, vanilla JS fetch API
- **Server:** PHP built-in (`localhost:8080`)

## Common Commands
```bash
# Start dev server
cd public && php -S localhost:8080

# Run migrations
php spark migrate

# Rollback & re-run all migrations
php spark migrate:rollback -b 0 && php spark migrate

# Seed database
php spark db:seed AppSeeder
```

## Database
- **Name:** `management_barang` (14 tables)
- **Tables:** user, kategori, satuan, supplier, barang, barang_masuk, barang_masuk_detail, stok_batch, permintaan, permintaan_detail, stok_keluar, stok_keluar_detail, stok_keluar_batch, notifikasi
- **Seeder users:** admin/admin123 (purchase), staff/staff123 (staff), owner/owner123 (owner)

## Key Config
- `.env` file overrides config (DB creds, JWT secret, session path)
- Session save path: `C:\Users\ihatr\AppData\Local\Temp` (to avoid OneDrive permission issues)
- JWT config in `app/Config/JWT.php`
- Routes in `app/Config/Routes.php` — organized by web vs API groups

## Architecture
- **API:** `app/Controllers/Api/` — JWT auth via `JWTAuth` filter, RBAC via `RBAC` filter
- **Web:** `app/Controllers/Login.php`, `Dashboard.php` — Session auth via `SessionAuth` filter
- **Models:** `app/Models/` — 13 models with getWithRelations() join methods
- **Services:** `app/Services/` — FIFOService, BatchService, ExpiredService, StokService
- **Filters:** `app/Filters/` — JWTAuth, RBAC, SessionAuth, Cors
- **Helpers:** `app/Helpers/` — jwt_helper, api_helper, auth_helper (getUserData/setUserData)
- **Views:** `app/Views/` — auth, dashboard, master, barang_masuk, permintaan, stok_keluar, stok_batch, expired, laporan

## Auth Flow
1. API: POST `/api/v1/auth/login` → JWT token → sent via `Authorization: Bearer <token>` header
2. Web: POST `/login` → session created → stored in PHP session
3. `JWTAuth` filter sets `$GLOBALS['_auth_user']` via `setUserData()` helper
4. `RBAC` filter reads user data via `getUserData()`; falls back to re-decoding JWT if not set
5. Web controllers use `SessionAuth` filter + `session()` helper

## FIFO Flow
1. Staff creates permintaan (`POST /api/v1/permintaan`) → status: pending
2. Purchase processes (`PUT .../proses`) → diproses
3. Purchase approves (`PUT .../setuju`) → disetujui
4. Purchase creates stok_keluar (`POST /api/v1/stok_keluar` with `id_permintaan`) → FIFOService takes from oldest batch first

## RBAC Roles
| Role     | Permissions                                    |
|----------|------------------------------------------------|
| purchase | Full CRUD on master data, transaksi, laporan   |
| staff    | Read master data, create/view permintaan       |
| owner    | Read-only on master data, transaksi, laporan   |

## Known Issues / Gotchas
- `ExceptionHandler` is `final` in CI4 v4.4.8 — cannot extend; error views are standalone HTML
- `$GLOBALS` used for passing auth data between filters (PHP 8.0 compatible)
- JSON body decoded as stdClass objects by CI4 — use `is_array($item) ? $item['key'] : $item->key` pattern
- Session save path moved from `writable/session` to system temp dir (OneDrive permission issue)
- PHP background job (`Start-Job`) may terminate after inactivity — restart periodically
