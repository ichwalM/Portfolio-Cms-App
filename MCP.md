# MCP (Model Context Protocol) — Ichwal CMS (Backend) → Frontend Portfolio

Dokumen ini adalah single source of truth untuk frontend developer yang akan membangun aplikasi portfolio (frontend) yang mengonsumsi API dari project Laravel ini (Ichwal CMS).

Tanggal: 2026-05-10

---

## 0) Ringkasan Arsitektur Project (Backend)

### Stack
- Backend: Laravel 11 (PHP 8.2+)
- Auth API: API Key via middleware `api.key`
- Storage file: `public` disk (URL publik lewat `/storage/...`)
- Admin/CMS UI: Blade + Tailwind (untuk dashboard pengelolaan konten)
- Build tooling: Vite (untuk assets dashboard)

### Struktur Direktori yang Relevan
- API routes: [api.php](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/routes/api.php)
- API controllers:
  - [PortfolioApiController](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php)
  - [ContactController](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/ContactController.php)
  - [VisitApiController](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/VisitApiController.php)
  - [WallAppApiController](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/WallAppApiController.php)
- API key middleware: [CheckApiKey](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Middleware/CheckApiKey.php)
- CORS config: [cors.php](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/config/cors.php)
- Data models (Eloquent): [app/Models](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Models)
- Database schema (migrations): [database/migrations](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/database/migrations)

### Konsep Data (High-level)
- Konten portfolio disimpan di tabel:
  - `profiles`, `projects`, `skills`, `experiences`, `blogs`, `abouts`, `certificates`, `wall_apps`
- Tracking traffic:
  - `visits` (IP + user agent)
- Form pengunjung:
  - `contact_messages` (menyimpan pesan kontak)
- Publikasi konten:
  - `projects` dan `blogs` hanya tampil di API jika `published_at` tidak null.

---

## 1) Spesifikasi Teknis API untuk Frontend

### 1.1 Base URL
- Base URL (v1): `${BACKEND_ORIGIN}/api/v1`
  - Contoh local: `http://localhost:8000/api/v1`
- Asset publik (gambar/icon): `${BACKEND_ORIGIN}/storage/<path>`
  - API sudah mengembalikan URL absolut via `asset('storage/...')`.

### 1.2 Data Format Standards
- Semua endpoint memakai JSON.
- Rekomendasi header:
  - `Accept: application/json`
  - `Content-Type: application/json` (wajib untuk POST `/contact`; untuk POST `/visits` opsional tapi disarankan)

### 1.3 Authentication Requirements
Semua endpoint v1 (kecuali yang disebut berbeda) membutuhkan API Key.

Cara mengirim API Key (pilih salah satu):
1) Header:
   - `X-API-KEY: <YOUR_API_KEY>`
2) Query parameter:
   - `?api_key=<YOUR_API_KEY>`

Sumber kebenaran implementasi auth: [CheckApiKey](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Middleware/CheckApiKey.php#L16-L31)

Catatan penting untuk frontend publik:
- API Key tidak bisa benar-benar “rahasia” jika dipakai langsung dari browser.
- Opsi aman:
  - Pakai BFF/proxy server-side (mis. Next.js API routes / server middleware) untuk menyuntikkan API key.
  - Atau jadikan API key “public read-only key” dan kompensasikan dengan rate limit + pembatasan origin + monitoring.

### 1.4 Error Handling & Status Codes (Kontrak)

#### 401 Unauthorized (API key missing/invalid)
Respons dari middleware (format pasti dari code):
```json
{
  "message": "API Key check failed: Key not provided"
}
```
atau
```json
{
  "message": "API Key check failed: Invalid Key"
}
```

#### 404 Not Found
Terjadi jika resource slug tidak ditemukan atau tidak published.
- Format error untuk 404 bawaan Laravel bisa bervariasi tergantung environment, tetapi minimal `HTTP 404`.

#### 422 Unprocessable Entity (validation)
Khusus `POST /contact` (format pasti dari code: [ContactRequest](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Requests/ContactRequest.php#L37-L45)):
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "field": ["..."]
  }
}
```

#### 500 Internal Server Error
Kemungkinan terjadi pada `POST /contact` (format pasti dari code: [ContactController](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/ContactController.php#L22-L29)):
```json
{
  "success": false,
  "message": "Failed to send message. Please try again later."
}
```

#### 200 OK / 201 Created
- 200: default untuk GET dan `POST /contact` jika sukses
- 201: `POST /visits` jika sukses

### 1.5 Rate Limiting & Throttling Rules

Status saat ini di codebase:
- Tidak ada konfigurasi rate limit eksplisit untuk endpoint `/api/v1/*` (tidak ada middleware throttle khusus yang dipasang pada group v1).

Kontrak yang harus diikuti frontend (client-side throttling) agar aman dan tidak spam:
1) `POST /visits`
   - Panggil maksimal 1x per session (atau 1x per 24 jam per device) menggunakan localStorage key.
2) `POST /contact`
   - Disable tombol submit selama request berlangsung.
   - Cooldown minimal 10–30 detik setelah sukses untuk mencegah double submit.
3) Semua GET endpoint
   - Cache hasil (in-memory + persist optional) minimal 5 menit.
   - Gunakan stale-while-revalidate untuk UX cepat.

Jika backend ingin menerapkan rate limit server-side (opsional, rekomendasi produksi):
- Terapkan aturan konservatif: mis. `GET` 120 req/min/IP, `POST /contact` 10 req/min/IP, `POST /visits` 60 req/min/IP.
- Frontend harus tetap handle kemungkinan `429 Too Many Requests` dengan exponential backoff.

---

## 1.6 Daftar Semua API Endpoint (Authoritative)

Sumber kebenaran: [routes/api.php](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/routes/api.php)

### Public Portfolio API (API Key required)
- GET `/api/v1/profile`
- GET `/api/v1/projects`
- GET `/api/v1/projects/{slug}`
- GET `/api/v1/skills`
- GET `/api/v1/experiences`
- GET `/api/v1/posts`
- GET `/api/v1/posts/{slug}`
- GET `/api/v1/about`
- GET `/api/v1/certificates`
- GET `/api/v1/wall-apps`
- POST `/api/v1/visits`
- POST `/api/v1/contact`

### Authenticated User (Sanctum)
- GET `/api/user` (requires `auth:sanctum`)

---

## 1.7 Endpoint Specs (Request/Response)

Di bawah ini adalah spesifikasi berdasarkan implementasi controller saat ini.

### GET `/profile`
Controller: [getProfile](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L10-L17)

Auth:
- API Key required

Request:
- Query: none
- Body: none

Response 200 (JSON object | bisa `null` jika belum ada data profile):
```json
{
  "id": 1,
  "name": "string",
  "bio": "string|null",
  "hero_image": "https://<origin>/storage/<path>|null",
  "resume_link": "string|null",
  "social_links": {
    "github": "string",
    "linkedin": "string"
  },
  "email": "string|null",
  "open_work": true,
  "created_at": "2026-01-22T10:30:00.000000Z",
  "updated_at": "2026-01-22T10:30:00.000000Z"
}
```

Frontend notes:
- `social_links` adalah object bebas (key-value), render sebagai ikon/link jika ada.
- `hero_image` sudah absolut; jangan prepend baseURL lagi.

---

### GET `/projects`
Controller: [getProjects](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L19-L33)

Auth:
- API Key required

Query parameters:
- `page` (integer, default 1)
- `per_page` tidak didukung saat ini (backend fixed `paginate(10)`).

Response 200 (Laravel paginator object):
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "title": "string",
      "slug": "string",
      "description": "string|null",
      "thumbnail": "https://<origin>/storage/<path>|null",
      "tech_stack": ["string"],
      "demo_url": "string|null",
      "github_url": "string|null",
      "published_at": "2026-01-20T10:30:00.000000Z",
      "created_at": "2026-01-20T10:30:00.000000Z",
      "updated_at": "2026-01-20T10:30:00.000000Z"
    }
  ],
  "first_page_url": "https://<origin>/api/v1/projects?page=1",
  "from": 1,
  "last_page": 5,
  "last_page_url": "https://<origin>/api/v1/projects?page=5",
  "links": [
    { "url": null, "label": "&laquo; Previous", "active": false },
    { "url": "https://<origin>/api/v1/projects?page=1", "label": "1", "active": true }
  ],
  "next_page_url": "https://<origin>/api/v1/projects?page=2",
  "path": "https://<origin>/api/v1/projects",
  "per_page": 10,
  "prev_page_url": null,
  "to": 10,
  "total": 50
}
```

Status codes:
- 200 OK
- 401 Unauthorized

---

### GET `/projects/{slug}`
Controller: [getProject](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L35-L46)

Auth:
- API Key required

Path params:
- `slug` (string)

Response 200:
```json
{
  "id": 1,
  "title": "string",
  "slug": "string",
  "description": "string|null",
  "thumbnail": "https://<origin>/storage/<path>|null",
  "tech_stack": ["string"],
  "demo_url": "string|null",
  "github_url": "string|null",
  "published_at": "2026-01-20T10:30:00.000000Z",
  "created_at": "2026-01-20T10:30:00.000000Z",
  "updated_at": "2026-01-20T10:30:00.000000Z"
}
```

Status codes:
- 200 OK
- 401 Unauthorized
- 404 Not Found (slug tidak ada / belum published)

---

### GET `/skills`
Controller: [getSkills](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L48-L62)

Auth:
- API Key required

Response 200 (object keyed by category):
```json
{
  "Backend": [
    {
      "id": 1,
      "name": "string",
      "icon": "https://<origin>/storage/<path>|null",
      "category": "Backend",
      "proficiency": 80,
      "created_at": "2026-01-22T10:30:00.000000Z",
      "updated_at": "2026-01-22T10:30:00.000000Z"
    }
  ],
  "Frontend": []
}
```

Frontend notes:
- `proficiency` adalah integer 0–100 (lihat validasi dashboard: [SkillController](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Dashboard/SkillController.php#L26-L31)).

---

### GET `/experiences`
Controller: [getExperiences](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L64-L68)

Auth:
- API Key required

Response 200 (array):
```json
[
  {
    "id": 1,
    "company": "string",
    "role": "string",
    "start_date": "2025-12-30",
    "end_date": "2026-01-02|null",
    "description": "string|null",
    "created_at": "2026-01-22T10:30:00.000000Z",
    "updated_at": "2026-01-22T10:30:00.000000Z"
  }
]
```

---

### GET `/posts`
Controller: [getPosts](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L70-L89)

Auth:
- API Key required

Query parameters:
- `page` (integer, default 1)
- `per_page` tidak didukung saat ini (backend fixed `paginate(10)`).

Response 200 (Laravel paginator object):
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "title": "string",
      "slug": "string",
      "content": "string",
      "thumbnail": "https://<origin>/storage/<path>|null",
      "additional_photos": ["https://<origin>/storage/<path>"],
      "published_at": "2026-01-20T10:30:00.000000Z",
      "created_at": "2026-01-20T10:30:00.000000Z",
      "updated_at": "2026-01-20T10:30:00.000000Z"
    }
  ],
  "per_page": 10,
  "total": 50
}
```

Frontend notes:
- `content` bisa berisi Markdown/HTML sesuai konten yang ditulis di CMS.

---

### GET `/posts/{slug}`
Controller: [getPost](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L91-L108)

Auth:
- API Key required

Response 200:
```json
{
  "id": 1,
  "title": "string",
  "slug": "string",
  "content": "string",
  "thumbnail": "https://<origin>/storage/<path>|null",
  "additional_photos": ["https://<origin>/storage/<path>"],
  "published_at": "2026-01-20T10:30:00.000000Z",
  "created_at": "2026-01-20T10:30:00.000000Z",
  "updated_at": "2026-01-20T10:30:00.000000Z"
}
```

Status codes:
- 200 OK
- 401 Unauthorized
- 404 Not Found

---

### GET `/about`
Controller: [getAbout](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L110-L122)

Auth:
- API Key required

Response 200 (shape khusus, bukan raw model):
```json
{
  "about_photo": "https://<origin>/storage/<path>|null",
  "about_deskripsi": "string|null",
  "about_univ": "string|null",
  "GPA": "3.89|null"
}
```

---

### GET `/certificates`
Controller: [getCertificates](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/PortfolioApiController.php#L124-L144)

Auth:
- API Key required

Response 200 (array, mapped):
```json
[
  {
    "id": 1,
    "title": "string",
    "issuer": "string",
    "issue_date": "2026-01-01|null",
    "credential_id": "string|null",
    "credential_url": "string|null",
    "image": "https://<origin>/storage/<path>|null"
  }
]
```

Frontend notes:
- Secara database `issue_date` bertipe year (lihat migration), tetapi API saat ini memformat `Y-m-d` sehingga bisa tampil `YYYY-01-01`. Untuk UI, tampilkan hanya tahunnya (`issue_date.slice(0,4)`).

---

### GET `/wall-apps`
Controller: [index](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/WallAppApiController.php#L11-L26)

Auth:
- API Key required

Response 200:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "string",
      "url": "string",
      "icon": "https://<origin>/storage/<path>",
      "description": "string|null",
      "created_at": "2026-04-29T14:30:00.000000Z",
      "updated_at": "2026-04-29T14:30:00.000000Z"
    }
  ]
}
```

---

### POST `/visits`
Controller: [store](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/VisitApiController.php#L11-L19)

Auth:
- API Key required

Request:
- Body: kosong (server mengambil `ip` dan `userAgent`)

Response 201:
```json
{ "message": "Visit recorded" }
```

---

### POST `/contact`
Controller: [store](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Controllers/Api/ContactController.php#L13-L30)
Validation: [ContactRequest](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/app/Http/Requests/ContactRequest.php#L24-L31)

Auth:
- API Key required

Request body (JSON):
```json
{
  "name": "string (required, max 255)",
  "email": "string (required, email, max 255)",
  "subject": "string (optional, max 255)",
  "message": "string (required, max 5000)"
}
```

Response 200 (success):
```json
{
  "success": true,
  "message": "Your message has been sent successfully."
}
```

Response 422 (validation):
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

Response 500:
```json
{
  "success": false,
  "message": "Failed to send message. Please try again later."
}
```

---

## 2) Komponen Frontend yang Perlu Dibangun (Portfolio App)

Bagian ini bersifat preskriptif agar bisa langsung “vibe coding” tanpa ambigu.

### 2.1 Halaman & Sections

Minimal routes (SPA):
- `/` (Home)
  - Hero (Profile)
  - Highlights (Skills ringkas)
  - Featured Projects (ambil 3–6 dari `/projects`)
  - Experience preview
  - Contact CTA
- `/about`
  - About content (`/about`)
  - Education/GPA
  - Link resume
- `/projects`
  - Projects list (paginated)
  - Filter client-side by tech (dari `tech_stack`)
- `/projects/:slug`
  - Project detail (dari `/projects/{slug}`)
- `/blog`
  - Posts list (paginated)
- `/blog/:slug`
  - Post detail (dari `/posts/{slug}`)
- `/certificates`
  - Certificates grid/list (dari `/certificates`)
- `/wall-apps` (opsional, bisa jadi section di Home)
  - Wall apps list (dari `/wall-apps`)
- `/contact`
  - Contact form (POST `/contact`)

Tambahan:
- `/404` atau catch-all (Not Found UI).

### 2.2 UI/UX Requirements & Design System

Prinsip:
- Mobile-first, cepat, aksesibel, SEO-friendly.
- Semua data dari API harus punya loading state + empty state + error state.

Tokens (minimum):
- Typography:
  - Heading: 3 level (H1/H2/H3)
  - Body: 2 level (normal/muted)
- Spacing scale: 4, 8, 12, 16, 24, 32, 48
- Radius: 8, 12, 16
- Shadows: 1–2 level

Komponen UI reusable (wajib):
- `Button` (primary/secondary/ghost, disabled, loading)
- `Link` (external indicator)
- `Card` (ProjectCard, PostCard, CertificateCard, WallAppCard)
- `Badge` (Tech tag)
- `Section` (title + subtitle + content)
- `Skeleton` (list/detail)
- `ErrorState` (retry)
- `EmptyState`
- `Pagination` (untuk paginator Laravel)
- `Modal` (opsional untuk preview gambar certificate)

Konten images:
- Semua image dari API adalah URL absolut. Gunakan `loading="lazy"` dan fallback.

### 2.3 State Management Requirements

State yang disarankan:
- Server state (data API): query caching + revalidation
  - Cache time: 5 menit untuk portfolio data
  - Stale time: 1 menit untuk list
- UI state (local):
  - Theme (light/dark) optional
  - Filter projects (chips)
  - Pagination current page (sync ke query string)

Pola implementasi:
- Buat layer `apiClient` tunggal (baseURL + API key injection + error normalization).
- Buat hooks/services per resource:
  - `useProfile`, `useProjects`, `useProject(slug)`, `usePosts`, `usePost(slug)`, `useSkills`, `useExperiences`, `useAbout`, `useCertificates`, `useWallApps`.

### 2.4 Routing Configuration

SPA route map:
- `/` → HomePage
- `/about` → AboutPage
- `/projects` → ProjectsPage
- `/projects/:slug` → ProjectDetailPage
- `/blog` → BlogListPage
- `/blog/:slug` → BlogDetailPage
- `/certificates` → CertificatesPage
- `/contact` → ContactPage
- `*` → NotFoundPage

SEO note:
- Jika memakai SSR/SSG (rekomendasi untuk portfolio), gunakan route yang sama, tetapi fetch data server-side agar API key tidak bocor (lihat bagian Security).

### 2.5 Component Hierarchy (Recommended)

App shell:
- `App`
  - `Providers` (router, query cache, theme)
  - `Layout`
    - `Header` (nav)
    - `Main`
      - `RouteOutlet`
    - `Footer`

Pages:
- `HomePage`
  - `HeroSection` (GET `/profile`)
  - `SkillsSection` (GET `/skills`)
  - `FeaturedProjectsSection` (GET `/projects`)
  - `ExperienceSection` (GET `/experiences`)
  - `WallAppsSection` (GET `/wall-apps`, optional)
  - `ContactCTA`
- `ProjectsPage`
  - `ProjectsFilterBar` (client-side)
  - `ProjectGrid`
  - `Pagination`
- `ProjectDetailPage`
  - `ProjectHeader`
  - `TechStackBadges`
  - `ProjectLinks` (demo_url/github_url)
- `BlogListPage`
  - `PostList`
  - `Pagination`
- `BlogDetailPage`
  - `PostHeader`
  - `PostContentRenderer` (Markdown/HTML)
  - `PostGallery` (additional_photos)
- `ContactPage`
  - `ContactForm` (POST `/contact`)

---

## 3) Integration Guidelines (Frontend ↔ Backend)

### 3.1 Base URL Configuration

Gunakan satu konstanta:
- `API_BASE_URL = ${FRONTEND_ENV.API_URL}/api/v1` atau langsung `${FRONTEND_ENV.API_BASE_URL}`

Rekomendasi:
- Simpan sebagai env var:
  - `VITE_API_ORIGIN` (contoh: `https://cms.domain.com`)
  - Lalu bentuk `VITE_API_BASE_URL = ${VITE_API_ORIGIN}/api/v1`

### 3.2 Environment Variables yang Dibutuhkan (Frontend)

Minimum:
- `VITE_API_BASE_URL` = `https://<origin>/api/v1`
- `VITE_API_KEY` = `<api_key>` (hanya jika frontend boleh menyimpan key di client)

Jika memakai proxy/BFF (direkomendasikan):
- Frontend tidak butuh `VITE_API_KEY`
- Backend-for-frontend menyimpan `API_KEY` di server environment.

### 3.3 CORS Policy & Security Considerations

Sumber CORS: [cors.php](file:///media/ichwal/New%20Volume/Projects/Portfolio-Ichwal/Ichwal-Cms/config/cors.php#L18-L40)

Kontrak:
- Origin frontend harus masuk whitelist `allowed_origins` agar browser bisa akses API langsung.
- `supports_credentials=false` (tidak pakai cookies untuk API publik).

Security checklist untuk frontend:
- Jangan log API key / response sensitif.
- Selalu set `Accept: application/json`.
- Handle 401 dengan UI yang jelas (mis. “Configuration error”).
- Untuk render `content` blog:
  - Jika format HTML, lakukan sanitization sebelum render (hindari XSS).
  - Jika Markdown, gunakan renderer yang aman (disable raw HTML atau sanitasi output).

### 3.4 Testing Endpoints & Staging Setup

Local backend:
- `APP_URL=http://localhost:8000`
- Pastikan storage publik:
  - Jalankan `php artisan storage:link` agar `/storage/...` bisa diakses.

Staging backend:
- Gunakan origin terpisah, mis. `https://staging-cms.domain.com`
- Buat API key khusus staging (rotate berkala)
- Pastikan staging origin frontend masuk CORS allowed list.

Smoke test checklist (frontend):
- GET `/profile` sukses + gambar hero tampil jika ada
- GET `/projects` pagination jalan
- GET `/projects/{slug}` 404 handling OK
- GET `/posts` + render content aman
- POST `/contact` (sukses, validasi 422)
- POST `/visits` dipanggil hanya sekali per session

---

## 4) Kontrak Tipe Data (Opsional, untuk TypeScript)

Jika frontend memakai TypeScript, tipe berikut bisa dipakai langsung.

```ts
export type ApiKeyAuth = {
  apiKey: string;
};

export type Profile = {
  id: number;
  name: string;
  bio: string | null;
  hero_image: string | null;
  resume_link: string | null;
  social_links: Record<string, string> | null;
  email: string | null;
  open_work: boolean;
  created_at: string;
  updated_at: string;
} | null;

export type Project = {
  id: number;
  title: string;
  slug: string;
  description: string | null;
  thumbnail: string | null;
  tech_stack: string[] | null;
  demo_url: string | null;
  github_url: string | null;
  published_at: string | null;
  created_at: string;
  updated_at: string;
};

export type Skill = {
  id: number;
  name: string;
  icon: string | null;
  category: string;
  proficiency: number;
  created_at: string;
  updated_at: string;
};

export type SkillsByCategory = Record<string, Skill[]>;

export type Experience = {
  id: number;
  company: string;
  role: string;
  start_date: string;
  end_date: string | null;
  description: string | null;
  created_at: string;
  updated_at: string;
};

export type BlogPost = {
  id: number;
  title: string;
  slug: string;
  content: string;
  thumbnail: string | null;
  additional_photos: string[] | null;
  published_at: string | null;
  created_at: string;
  updated_at: string;
};

export type About = {
  about_photo: string | null;
  about_deskripsi: string | null;
  about_univ: string | null;
  GPA: string | null;
};

export type Certificate = {
  id: number;
  title: string;
  issuer: string;
  issue_date: string | null;
  credential_id: string | null;
  credential_url: string | null;
  image: string | null;
};

export type WallApp = {
  id: number;
  name: string;
  url: string;
  icon: string;
  description: string | null;
  created_at: string;
  updated_at: string;
};

export type WallAppsResponse = {
  success: true;
  data: WallApp[];
};

export type LaravelPaginator<T> = {
  current_page: number;
  data: T[];
  first_page_url: string | null;
  from: number | null;
  last_page: number;
  last_page_url: string | null;
  links: Array<{ url: string | null; label: string; active: boolean }>;
  next_page_url: string | null;
  path: string;
  per_page: number;
  prev_page_url: string | null;
  to: number | null;
  total: number;
};

export type ContactPayload = {
  name: string;
  email: string;
  subject?: string;
  message: string;
};

export type ContactSuccess = {
  success: true;
  message: string;
};

export type ContactValidationError = {
  success: false;
  message: "The given data was invalid.";
  errors: Record<string, string[]>;
};
```

