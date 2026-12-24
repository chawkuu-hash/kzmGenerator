# Ko Zaw Mg မီးစက် — Android REST API Documentation

**Base URL:** `https://fgk.ije.mybluehost.me/website_29befbdc/api/`  
**Format:** JSON (`Content-Type: application/json; charset=utf-8`)  
**Auth:** Bearer Token (`Authorization: Bearer <token>`)

---

## 1. Health & Directory
- `GET /api/index.php` — API status and available endpoints.

## 2. Public Catalog & Home
- `GET /api/home.php`  
  Returns `stats`, `categories` (`home`, `biz`, `ind`), `featured` generators (with absolute `image_url`), and `contact` info.
- `GET /api/generators.php`  
  Query params: `q`, `type` (`sale|rent|want_to_sell`), `brand`, `range` (`home|biz|ind`), `status` (`In Stock|Rented|Sold|Consignment`), `phase`, `page` (default `1`), `limit` (default `20`, max `50`).  
  Returns `total`, `page`, `total_pages`, `brands`, and `items`.
- `GET /api/generator_detail.php?id={id}`  
  Returns full `generator` specs, `load_capacities` (`aircon`, `motor`), `appliances` array, `gallery` (list of absolute image URLs), `is_favorite`, and `related` generators.

## 3. kVA Load Calculator
- `GET` or `POST /api/calculator.php`  
  Params: `ac_1`, `ac_15`, `ac_2`, `ac_25`, `ac_3`, `mt_1`, `mt_15`, `mt_2`, `mt_25`, `mt_3`, `extra_kw`  
  Returns `running_kw`, `recommended_kva`, `matches_count`, and matching `matches` generators.

## 4. User Authentication
- `POST /api/auth.php?action=signup`  
  Body: `{ "full_name": "...", "phone": "09...", "email": "...", "location": "...", "password": "...", "device_name": "Android" }`  
  Returns `201`: `{ "ok": true, "token": "...", "user": { ... } }`
- `POST /api/auth.php?action=login`  
  Body: `{ "identifier": "09...", "password": "...", "device_name": "Android" }`  
  Returns `200`: `{ "ok": true, "token": "...", "user": { ... } }`
- `POST /api/auth.php?action=logout` (Header: `Authorization: Bearer <token>`)

## 5. User Profile, Favorites & Inquiries
- `GET /api/profile.php` (Bearer required) — Returns `user` and `stats` (`favorites_count`, `inquiries_count`).
- `POST /api/profile.php` (Bearer required) — Update `full_name`, `phone`, `email`, `location`, `bio`, `avatar_color`.
- `POST /api/profile.php?action=change_password` (Bearer required) — Body: `{ "current_password": "...", "new_password": "..." }`.
- `GET /api/favorites.php` (Bearer required) — List saved generators.
- `POST /api/favorites.php` (Bearer required) — Body: `{ "generator_id": 12 }` -> `{ "ok": true, "saved": true }`.
- `POST /api/inquiries.php` (Public or Bearer) — Body: `{ "customer_name": "...", "phone": "...", "inquiry_type": "ဝယ်ယူရန်", "generator_id": 12, "kzm_no": "638", "location": "...", "message": "..." }`.
- `GET /api/inquiries.php` (Bearer required) — List user's own inquiries & status.

## 6. Admin API
- `POST /api/admin.php?action=login` — Body: `{ "username": "...", "password": "..." }` -> returns Admin `token`.
- `GET /api/admin.php?action=dashboard` (Admin Bearer) — KPI stats & brand counts.
- `GET /api/admin.php?action=inquiries&status=New` (Admin Bearer)
- `POST /api/admin.php?action=inquiry_status` (Admin Bearer) — `{ "id": 1, "status": "Done" }`
- `POST /api/admin.php?action=inquiry_delete` (Admin Bearer) — `{ "id": 1 }`
- `GET /api/admin.php?action=users&q=...` (Admin Bearer)
- `POST /api/admin.php?action=user_toggle` (Admin Bearer) — `{ "id": 1 }`
- `POST /api/admin.php?action=user_delete` (Admin Bearer) — `{ "id": 1 }`
- `POST /api/admin.php?action=generator_status` (Admin Bearer) — `{ "id": 1, "status": "Rented" }`
- `POST /api/admin.php?action=generator_delete` (Admin Bearer) — `{ "id": 1 }`
- `POST /api/admin.php?action=generator_save` (Admin Bearer, JSON or Multipart with `photo`)
