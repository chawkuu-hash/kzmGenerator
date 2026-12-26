# Ko Zaw Mg မီးစက် — Android REST API Documentation (`v1.2.2`)

**Base URL:** `https://fgk.ije.mybluehost.me/website_29befbdc/api/`  
**Format:** JSON (`Content-Type: application/json; charset=utf-8`)  
**Auth:** Bearer Token (`Authorization: Bearer <token>`)

---

## 1. Health, Brand Assets & Directory
- `GET /api/index.php` — API status (`version: 1.2.2`), official brand URLs (`logo_url`, `logo_dark_url`, `logo_mark_url`, `app_icon_url`), and available endpoints.

## 2. Public Catalog & Home
- `GET /api/home.php`  
  Returns `stats`, `listing_categories` (`sale`, `rent`, `want_to_sell` with live counts), `categories` (`home`: 3–16 kVA, `biz`: 17–35 kVA, `ind`: 36–100+ kVA), `featured` generators (with `price`, `rental_rate_day`, `rental_rate_month`, `image_url`), and `contact` info (including `logo_url`, `logo_dark_url`, `logo_mark_url`, `app_icon_url`).
- `GET /api/generators.php`  
  Query params: `q`, `type` (`sale|rent|want_to_sell`), `brand`, `range` (`home|biz|ind`), `status` (`In Stock|Rented|Sold|Consignment`), `phase`, `photo` (`1` for photo-only), `page` (default `1`), `limit` (default `20`, max `50`).  
  Returns `total`, `page`, `total_pages`, `brands`, and `items`.
- `GET /api/generator_detail.php?id={id}`  
  Returns full `generator` specs (including `price`, `rental_rate_day`, `rental_rate_month`, `notes`), `load_capacities` (`aircon`, `motor`), `appliances` array, `gallery` (list of absolute image URLs), `gallery_items` (`[{ "id": 1, "image_url": "..." }]`), `is_favorite`, and `related` generators.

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

## 5. User Profile, Favorites & Separate Sale / Rental Form Inquiries
- `GET /api/profile.php` (Bearer required) — Returns `user` and `stats` (`favorites_count`, `inquiries_count`).
- `POST /api/profile.php` (Bearer required) — Update `full_name`, `phone`, `email`, `location`, `bio`, `avatar_color`.
- `POST /api/profile.php?action=change_password` (Bearer required) — Body: `{ "current_password": "...", "new_password": "..." }`.
- `GET /api/favorites.php` (Bearer required) — List saved generators.
- `POST /api/favorites.php` (Bearer required) — Body: `{ "generator_id": 12 }` -> `{ "ok": true, "saved": true }` (`404` if generator does not exist).
- `POST /api/inquiries.php` (Public or Bearer) — Supports separate **Sale Form** (`form_kind: "sale"`), **Rental Form** (`form_kind: "rent"`), and **Want-to-Sell Form** (`form_kind: "sell"`):
  - **Sale Form Body:** `{ "form_kind": "sale", "sale_subtype": "ဝယ်ယူရန်", "customer_name": "...", "phone": "09...", "generator_id": 12, "kzm_no": "638", "needed_kva": "25 kVA", "budget_or_price": "သိန်း ၁၅၀", "location": "...", "message": "..." }`
  - **Rental Form Body:** `{ "form_kind": "rent", "customer_name": "...", "phone": "09...", "generator_id": 12, "kzm_no": "611", "needed_kva": "45 kVA", "rental_plan": "လစဉ်ငှား", "rental_qty": "၃ လ", "rental_start_date": "2026-12-28", "location": "...", "message": "..." }`
  - **Want-to-Sell Form Body:** `{ "form_kind": "sell", "customer_name": "...", "phone": "09...", "needed_kva": "Denyo 25 kVA", "budget_or_price": "သိန်း ၁၈၀", "location": "...", "message": "..." }`
- `GET /api/inquiries.php` (Bearer required) — List user's own inquiries (including `rental_start_date`, `rental_duration`, `needed_kva`, `budget_or_price`, and `status`).

## 6. Admin API
- `POST /api/admin.php?action=login` — Body: `{ "username": "...", "password": "..." }` -> returns Admin `token`.
- `GET /api/admin.php?action=dashboard` (Admin Bearer) — KPI stats, `listing_counts`, `inquiry_type_counts` & `brand_counts`.
- `GET /api/admin.php?action=inquiries&type=ငှားရမ်းရန်&status=New` (Admin Bearer)
- `POST /api/admin.php?action=inquiry_status` (Admin Bearer) — `{ "id": 1, "status": "Done" }`
- `POST /api/admin.php?action=inquiry_delete` (Admin Bearer) — `{ "id": 1 }`
- `GET /api/admin.php?action=users&q=...` (Admin Bearer)
- `POST /api/admin.php?action=user_toggle` (Admin Bearer) — `{ "id": 1 }`
- `POST /api/admin.php?action=user_delete` (Admin Bearer) — `{ "id": 1 }`
- `POST /api/admin.php?action=generator_status` (Admin Bearer) — `{ "id": 1, "status": "Rented" }`
- `POST /api/admin.php?action=generator_listing_type` (Admin Bearer) — `{ "id": 1, "listing_type": "ငှားရန်" }`
- `POST /api/admin.php?action=generator_save` (Admin Bearer, JSON or Multipart with `photo` + `gallery_photos[]` + `notes` + `price` + `rental_rate_day` + `rental_rate_month`)
- `POST /api/admin.php?action=gallery_upload` (Admin Bearer, Multipart `generator_id` + `gallery_photos[]`)
- `POST /api/admin.php?action=gallery_delete` (Admin Bearer) — `{ "id": 7 }`
- `POST /api/admin.php?action=generator_delete` (Admin Bearer) — `{ "id": 1 }` (cleans up cover & gallery photo files safely)
- `GET /api/backup.php?type=excel_photos` or `?type=db` (Admin Bearer)
