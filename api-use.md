# Ko Zaw Mg မီးစက် — Android / Mobile API အသုံးပြုနည်း (`api-use.md`)

**Base URL:** `https://fgk.ije.mybluehost.me/website_29befbdc/api/`  
**API Version:** `1.2.2`  
**Response Format:** JSON (`UTF-8`, Myanmar Unicode supported)

---

## ၁။ အရေးကြီးသော Headers နှင့် Authentication

API ခေါ်ဆိုမှုတိုင်းတွင် အောက်ပါ Header များ ထည့်သွင်းပေးပါ (Bluehost WAF / ModSecurity အဆင်ပြေစေရန် `Accept` နှင့် `User-Agent` ထည့်ပေးရန် အကြံပြုပါသည်):

```http
Accept: application/json
Content-Type: application/json
User-Agent: KzmGeneratorAndroid/1.0 (Android)
```

Login ဝင်ပြီးမှ အသုံးပြုရမည့် API များတွင် Bearer Token ထည့်သွင်းပါ:

```http
Authorization: Bearer <YOUR_TOKEN_HERE>
```

---

## ၂။ Public & Catalog APIs (Token မလိုပါ)

### 2.1 API Status & Directory
- **GET** `/api/index.php`

### 2.2 Home Screen Data
- **GET** `/api/home.php`
- (Optional Bearer Token ထည့်ပါက `is_favorite` true/false မှန်ကန်စွာ ပါဝင်မည်)
- **Response Example:**
```json
{
  "ok": true,
  "stats": {
    "total_generators": 49,
    "in_stock": 49,
    "brands": 30,
    "with_photo": 39
  },
  "listing_categories": [
    { "key": "sale", "title": "ရောင်းရန်မီးစက်များ", "count": 49 },
    { "key": "rent", "title": "ငှားရန်မီးစက်များ", "count": 49 },
    { "key": "want_to_sell", "title": "ရောင်းချလိုသော မီးစက်များ", "count": 0 }
  ],
  "categories": [
    { "key": "home", "title": "အိမ်သုံး / ဆိုင်သုံး", "range": "3 - 16 kVA" },
    { "key": "biz", "title": "လုပ်ငန်းသုံး / ရုံးသုံး", "range": "17 - 35 kVA" },
    { "key": "ind", "title": "စက်ရုံသုံး / ဟိုတယ်သုံး", "range": "36 - 100+ kVA" }
  ],
  "featured": [ ... ],
  "contact": {
    "site_name": "Ko Zaw Mg မီးစက်",
    "logo_url": "https://fgk.ije.mybluehost.me/website_29befbdc/assets/images/logo.png",
    "logo_dark_url": "https://fgk.ije.mybluehost.me/website_29befbdc/assets/images/logo-dark.png",
    "logo_mark_url": "https://fgk.ije.mybluehost.me/website_29befbdc/assets/images/logo-mark.png",
    "app_icon_url": "https://fgk.ije.mybluehost.me/website_29befbdc/assets/images/icon-512.png",
    "phone": "...",
    "viber": "...",
    "address": "..."
  }
}
```

### 2.3 Generators List, Search & Filter
- **GET** `/api/generators.php`
- **Query Parameters:**
  - `q`: ရှာဖွေရန် (KZM No, Brand, Model, Engine, kVA)
  - `type`: `sale` (ရောင်းရန်) | `rent` (ငှားရန်) | `want_to_sell` (ရောင်းချလိုသော)
  - `brand`: Brand အမည် (ဥပမာ `Denyo`, `Cummins`)
  - `range`: `home` (3–16 kVA) | `biz` (17–35 kVA) | `ind` (36+ kVA)
  - `status`: `In Stock` | `Rented` | `Sold` | `Consignment`
  - `phase`: `single` | `3`
  - `photo`: `1` ထည့်ပါက ဓာတ်ပုံပါရှိသော မီးစက်များသာ ပြသမည်
  - `page`: စာမျက်နှာနံပါတ် (default `1`)
  - `limit`: တစ်မျက်နှာလျှင် အရေအတွက် (default `20`, max `50`)
- **Example:** `GET /api/generators.php?type=sale&brand=Denyo&photo=1&page=1&limit=10`

### 2.4 Generator Detail (Specs + Rental Rates + Notes + Multi-Photo Gallery)
- **GET** `/api/generator_detail.php?id=1`
- **Returns:** `generator` (full specs, `price`, `rental_rate_day`, `rental_rate_month`, `notes`, `load_capacities.aircon`, `load_capacities.motor`, `appliances`, `gallery` array of full image URLs, `gallery_items` `[{ "id", "image_url" }]`, `is_favorite`) နှင့် `related` array.

### 2.5 kVA Load Calculator
- **GET** or **POST** `/api/calculator.php`
- **Params / Body:** `ac_1`, `ac_15`, `ac_2`, `ac_25`, `ac_3`, `mt_1`, `mt_15`, `mt_2`, `mt_25`, `mt_3`, `extra_kw`
- **Example:** `GET /api/calculator.php?ac_15=2&ac_2=1&mt_1=1&extra_kw=0.5`
- **Response:**
```json
{
  "ok": true,
  "running_kw": 5.85,
  "recommended_kva": 12.0,
  "matches_count": 10,
  "matches": [ ... ]
}
```

---

## ၃။ User Auth, Profile, Favorites & Inquiries APIs

### 3.1 Sign Up
- **POST** `/api/auth.php?action=signup`
```json
{
  "full_name": "ဦးကျော်ဇင်",
  "phone": "09791234567",
  "email": "kyaw@example.com",
  "location": "ရန်ကုန်",
  "password": "password123",
  "device_name": "Samsung Galaxy S24"
}
```
- **Response (`201`):** `{ "ok": true, "token": "64_char_hex_token", "user": { ... } }`

### 3.2 Login
- **POST** `/api/auth.php?action=login`
```json
{
  "identifier": "09791234567",
  "password": "password123",
  "device_name": "Android App"
}
```
- **Response (`200`):** `{ "ok": true, "token": "...", "user": { ... } }`

### 3.3 Logout
- **POST** `/api/auth.php?action=logout` *(Header: `Authorization: Bearer <token>`)*

### 3.4 User Profile (Get / Update / Change Password)
- **GET** `/api/profile.php` *(Bearer Required)* → `user` + `stats` (`favorites_count`, `inquiries_count`)
- **POST** `/api/profile.php` *(Bearer Required)*:
```json
{
  "full_name": "ဦးကျော်ဇင်",
  "phone": "09791234567",
  "email": "kyaw@example.com",
  "location": "လှိုင်သာယာ",
  "bio": "စားသောက်ဆိုင်လုပ်ငန်း",
  "avatar_color": "#f59e0b"
}
```
- **POST** `/api/profile.php?action=change_password` *(Bearer Required)*:
```json
{
  "current_password": "oldpassword",
  "new_password": "newpassword123"
}
```

### 3.5 Favorites (Saved Generators)
- **GET** `/api/favorites.php` *(Bearer Required)* → သိမ်းဆည်းထားသော မီးစက်စာရင်း
- **POST** `/api/favorites.php` *(Bearer Required)*:
```json
{ "generator_id": 12 }
```
- **Response:** `{ "ok": true, "generator_id": 12, "saved": true }`

### 3.6 Inquiries — အရောင်း Form / အငှား Form သီးသန့်စီ ပေးပို့ခြင်း
- **POST** `/api/inquiries.php` *(Public သို့မဟုတ် Bearer Token)*:

**၁။ အရောင်း / ဝယ်ယူရန် Form (`form_kind = "sale"`):**
```json
{
  "form_kind": "sale",
  "sale_subtype": "ဝယ်ယူရန်",
  "customer_name": "ဦးကျော်ဇင်",
  "phone": "09791234567",
  "generator_id": 12,
  "kzm_no": "638",
  "needed_kva": "Denyo 25 kVA",
  "budget_or_price": "သိန်း ၁၅၀ ဝန်းကျင်",
  "location": "ရန်ကုန်",
  "message": "ဈေးနှုန်းနှင့် ပို့ဆောင်ခ မေးမြန်းလိုပါသည်"
}
```

**၂။ အငှား Form (`form_kind = "rent"`):**
```json
{
  "form_kind": "rent",
  "customer_name": "ဦးကျော်ဇင် (ဆောက်လုပ်ရေး)",
  "phone": "09791234567",
  "generator_id": 2,
  "kzm_no": "611",
  "needed_kva": "45 – 60 kVA",
  "rental_plan": "လစဉ်ငှား (Monthly)",
  "rental_qty": "၃ လ",
  "rental_start_date": "2026-12-28",
  "location": "မရမ်းကုန်း ဆောက်လုပ်ရေးဆိုဒ်",
  "message": "မီးကြိုး ပေ ၁၀၀ လိုအပ်ပါသည်"
}
```

**၃။ မီးစက် ပြန်ရောင်းချရန် Form (`form_kind = "sell"`):**
```json
{
  "form_kind": "sell",
  "customer_name": "ဦးကျော်ဇင်",
  "phone": "09791234567",
  "needed_kva": "Denyo 25 kVA (Isuzu Engine)",
  "budget_or_price": "သိန်း ၁၈၀ (ညှိနှိုင်း)",
  "location": "တောင်ဒဂုံ စက်မှုဇုန်",
  "message": "Running hours 3200 နာရီ၊ အင်ဂျင်အော်ရီဂျင်နယ်"
}
```
- **GET** `/api/inquiries.php` *(Bearer Required)* → မိမိပေးပို့ထားသော အရောင်း/အငှား မေးမြန်းချက် မှတ်တမ်းများ (`rental_start_date`, `rental_duration`, `needed_kva`, `budget_or_price`, `status` အပြည့်အစုံ ပါဝင်သည်)

---

## ၄။ Admin APIs (Admin Bearer Token လိုအပ်ပါသည်)

### 4.1 Admin Login
- **POST** `/api/admin.php?action=login`
```json
{
  "username": "admin",
  "password": "YOUR_ADMIN_PASSWORD",
  "device_name": "Admin Android"
}
```

### 4.2 Admin Dashboard Stats (Buy / Sell / Rent Breakdown ပါဝင်)
- **GET** `/api/admin.php?action=dashboard`
- **Returns:** `stats`, `listing_counts` (`ရောင်း / ငှား`, `ရောင်းရန်`, `ငှားရန်`, `ရောင်းချလိုသော`), `inquiry_type_counts` (`ဝယ်ယူရန်`, `ငှားရမ်းရန်`, `ရောင်းချရန်`, `လဲလှယ်ရန်`), `brand_counts`.

### 4.3 Admin Inquiries Management
- **GET** `/api/admin.php?action=inquiries&type=ဝယ်ယူရန်&status=New`
- **POST** `/api/admin.php?action=inquiry_status` → `{ "id": 5, "status": "In Progress" }` (`New` | `In Progress` | `Done`)
- **POST** `/api/admin.php?action=inquiry_delete` → `{ "id": 5 }`

### 4.4 Admin Users Management
- **GET** `/api/admin.php?action=users&q=09`
- **POST** `/api/admin.php?action=user_toggle` → `{ "id": 3 }` (Active ↔ Suspended)
- **POST** `/api/admin.php?action=user_delete` → `{ "id": 3 }`

### 4.5 Admin Generators Management
- **POST** `/api/admin.php?action=generator_status` → `{ "id": 12, "status": "Rented" }`
- **POST** `/api/admin.php?action=generator_listing_type` → `{ "id": 12, "listing_type": "ရောင်းရန်" }`
- **POST** `/api/admin.php?action=generator_save` (JSON သို့မဟုတ် Multipart `photo` + `gallery_photos[]` + `notes` + `price` + `rental_rate_day` + `rental_rate_month` ဖြင့် Create/Update)
- **POST** `/api/admin.php?action=gallery_upload` (Multipart `generator_id` + `gallery_photos[]` ဖြင့် အပိုဓာတ်ပုံများစွာ တင်ရန်)
- **POST** `/api/admin.php?action=generator_delete` → `{ "id": 12 }` (Server ပေါ်ရှိ cover နှင့် gallery ပုံဖိုင်များပါ ဘေးကင်းစွာ တွဲဖျက်ပေးသည်)
- **POST** `/api/admin.php?action=gallery_delete` → `{ "id": 7 }`

### 4.6 Admin Backup Download (Excel+Photo `.xlsx` & SQLite `.db`)
- **GET** `/api/backup.php?type=excel_photos` *(Admin Bearer)* → ဓာတ်ပုံများ embed ပါဝင်သော `.xlsx` ဖိုင် download
- **GET** `/api/backup.php?type=db` *(Admin Bearer)* → SQLite `.db` ဖိုင် download

---

## ၅။ Android (Kotlin + Retrofit 2 + OkHttp) ချိတ်ဆက်နည်း ဥပမာ

### `ApiClient.kt`
```kotlin
object ApiClient {
    private const val BASE_URL = "https://fgk.ije.mybluehost.me/website_29befbdc/api/"

    fun create(tokenProvider: () -> String?): KzmApiService {
        val client = OkHttpClient.Builder()
            .addInterceptor { chain ->
                val reqBuilder = chain.request().newBuilder()
                    .header("Accept", "application/json")
                    .header("User-Agent", "KzmGeneratorAndroid/1.0 (Android)")
                tokenProvider()?.let { token ->
                    reqBuilder.header("Authorization", "Bearer $token")
                }
                chain.proceed(reqBuilder.build())
            }
            .build()

        return Retrofit.Builder()
            .baseUrl(BASE_URL)
            .client(client)
            .addConverterFactory(GsonConverterFactory.create())
            .build()
            .create(KzmApiService::class.java)
    }
}
```

### `KzmApiService.kt`
```kotlin
interface KzmApiService {
    @GET("home.php")
    suspend fun getHome(): HomeResponse

    @GET("generators.php")
    suspend fun getGenerators(
        @Query("type") type: String? = null, // sale, rent, want_to_sell
        @Query("q") query: String? = null,
        @Query("brand") brand: String? = null,
        @Query("range") range: String? = null,
        @Query("page") page: Int = 1,
        @Query("limit") limit: Int = 20
    ): GeneratorListResponse

    @GET("generator_detail.php")
    suspend fun getGeneratorDetail(@Query("id") id: Int): GeneratorDetailResponse

    @POST("auth.php?action=login")
    suspend fun login(@Body body: LoginRequest): AuthResponse

    @POST("auth.php?action=signup")
    suspend fun signup(@Body body: SignupRequest): AuthResponse

    @GET("profile.php")
    suspend fun getProfile(): ProfileResponse

    @POST("favorites.php")
    suspend fun toggleFavorite(@Body body: Map<String, Int>): FavoriteToggleResponse

    @POST("inquiries.php")
    suspend fun submitInquiry(@Body body: InquiryRequest): BaseResponse
}
```

---

## ၆။ cURL ဖြင့် အမြန်စမ်းသပ်နည်း

```bash
# 1. Home API
curl -H "Accept: application/json" \
     -A "KzmGeneratorAndroid/1.0 (Android)" \
     "https://fgk.ije.mybluehost.me/website_29befbdc/api/home.php"

# 2. Generators (Sale only)
curl -H "Accept: application/json" \
     -A "KzmGeneratorAndroid/1.0 (Android)" \
     "https://fgk.ije.mybluehost.me/website_29befbdc/api/generators.php?type=sale&limit=5"

# 3. User Login
curl -X POST \
     -H "Accept: application/json" \
     -H "Content-Type: application/json" \
     -A "KzmGeneratorAndroid/1.0 (Android)" \
     -d '{"identifier":"09791234567","password":"password123"}' \
     "https://fgk.ije.mybluehost.me/website_29befbdc/api/auth.php?action=login"
```

---

## ၇။ HTTP Status Codes

| Code | အဓိပ္ပါယ် |
| :--- | :--- |
| `200` | အောင်မြင်သည် (`"ok": true`) |
| `201` | အသစ်ဖန်တီးမှု အောင်မြင်သည် (Sign Up, Inquiry, Generator Create) |
| `400` | Request parameters မမှန်ကန်ပါ |
| `401` | Bearer Token မပါဝင်ခြင်း သို့မဟုတ် သက်တမ်းကုန်ခြင်း |
| `403` | အကောင့် Suspend ဖြစ်နေခြင်း |
| `404` | မီးစက် သို့မဟုတ် Data မတွေ့ပါ |
| `409` | ဖုန်းနံပါတ်/Email ရှိပြီးသား ဖြစ်နေခြင်း |
| `422` | Form Validation မအောင်မြင်ခြင်း |
