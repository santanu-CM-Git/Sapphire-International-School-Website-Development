# Sapphire International School — Website Case Study

A multi-campus school website built on **Laravel 12** with a custom **CMS / page builder**. Content editors manage pages, menus, events, and settings from an admin panel; the public site renders campus-specific pages from database-backed templates and JSON content.

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Technology Stack](#technology-stack)
3. [High-Level Architecture](#high-level-architecture)
4. [How the Website Works](#how-the-website-works)
5. [Multi-Campus Routing](#multi-campus-routing)
6. [CMS & Page Builder](#cms--page-builder)
7. [Data Model](#data-model)
8. [Frontend Rendering](#frontend-rendering)
9. [Admin Panel](#admin-panel)
10. [Key Features](#key-features)
11. [Project Structure](#project-structure)
12. [Local Setup](#local-setup)
13. [Request Flow Example](#request-flow-example)

---

## Project Overview

**Sapphire International School** operates three campus sites from one Laravel application:

| Campus | URL slug | Example entry |
|--------|----------|----------------|
| Noida | `noida` | `/noida/` → redirects to `/noida/home` |
| Crossings Republik | `crossings-republik` | `/crossings-republik/` → `/crossings-republik/home` |
| Anand Vihar, Delhi | `anand-vihar-delhi` | `/anand-vihar-delhi/` → `/anand-vihar-delhi/home` |

The root URL (`/`) shows a **landing page** where visitors choose a campus. Each campus shares the same codebase but has its own pages, menus, events, and header/footer settings.

---

## Technology Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.2+, Laravel 12 |
| Database | MySQL (pages, menus, events, settings stored as JSON where needed) |
| Auth & roles | Laravel auth + Spatie Laravel Permission |
| Views | Blade templates |
| Assets | Static CSS/JS in `public/frontend/`, Vite + Tailwind for Laravel defaults |
| File uploads | Laravel `storage` (public disk linked via `php artisan storage:link`) |
| Caching | Database cache for site settings (`Cache::rememberForever`) |

---

## High-Level Architecture

```mermaid
flowchart TB
    subgraph Public["Public site"]
        L[Landing /]
        CMS["/{school_slug}/{slug}"]
        FC[FrontendController]
        BLADE[Blade frontend views]
    end

    subgraph Admin["Admin panel /admin/*"]
        PB[PageBuilder]
        MC[Menu / Settings / Events]
        AUTH[Auth + CheckRole middleware]
    end

    subgraph Data["Database"]
        P[(pages)]
        T[(templates)]
        S[(schools)]
        M[(menus / sub_menus)]
        E[(events)]
        SET[(settings)]
    end

    L --> FC
    CMS --> FC
    FC --> P
    FC --> T
    FC --> M
    FC --> E
    FC --> SET
    FC --> BLADE

    AUTH --> PB
    AUTH --> MC
    PB --> P
    PB --> T
```

**Core idea:** Pages are not hard-coded PHP routes for every URL. A **catch-all route** loads a `Page` record by `school_slug` + `slug`, picks a **template**, and renders the matching Blade view with JSON `content` from the database.

---

## How the Website Works

### 1. Visitor hits a URL

Routes are defined in `routes/web.php`. Order matters: specific routes (blogs, calendar, FAQ) are registered **before** the CMS catch-all.

| Route pattern | Handler | Purpose |
|---------------|---------|---------|
| `/` | `FrontendController@landing` | Campus selector landing page |
| `/noida/`, `/crossings-republik/`, `/anand-vihar-delhi/` | `home1`, `home2`, `home3` | Redirect to campus home CMS page |
| `{school_slug}/blogs`, `{school_slug}/blog/{slug}` | Blog list & detail | Events with `category = Blog` |
| `{school_slug}/calendar` | Calendar view | Campus calendar |
| `/{school_slug}/{slug}` | `cms_pages` | **Main CMS page renderer** |
| Fallback | Custom 404 view | Last route |

### 2. `cms_pages` loads context

`FrontendController::cms_pages($school_slug, $slug)`:

1. Validates the **school** exists (`schools.slug`).
2. Loads the **page** (`pages.slug` + `pages.school_slug`) with its **template**.
3. Builds **navigation**: active `menus` and `sub_menus` for that school.
4. Loads **contact info** and **settings** (with per-campus header overrides).
5. Resolves **sidebar menu** from `sub_menus` linked to the current page slug.
6. For special slugs, loads extra data (e.g. `Story` records for `incredible-stories`, `Event` records for home).
7. Returns the Blade view named in `templates.frontend_view_file`.

### 3. Blade renders JSON content

Frontend views extend `frontend.layouts.app` (header, footer, map, modals). Page content comes from:

```php
$page->content  // cast to array on Page model
```

Example from the home template: banner, welcome blocks, galleries, and CTAs read nested keys like `$page['banner']['title']`, with images served from `asset('storage/' . $path)`.

### 4. Layout injects global pieces

`resources/views/frontend/layouts/app.blade.php`:

- SEO meta from `seo_meta` table when route is `front.cms_pages`
- Shared header/footer from partials
- Campus-specific **Noida admission popup** (`config/noida-popup.php`) when applicable
- Bootstrap, Slick, Swiper, custom CSS from `public/frontend/css/`

---

## Multi-Campus Routing

Each campus is a row in `schools` with a unique `slug`. Pages are scoped:

```
pages.school_slug = 'noida' | 'crossings-republik' | 'anand-vihar-delhi'
```

**Settings** support campus-specific keys. For Crossings and Anand Vihar, header fields use prefixes (`cross_*`, `anand_*`) merged in `prepareSettingsForSchool()` so one settings table serves all campuses.

**Menus** are also per school: `menus.school_slug` filters navigation on every frontend request.

---

## CMS & Page Builder

### Templates

A **template** defines:

- `slug` — identifier used when creating a page (e.g. `home`, `our-legacy`, `school-transport`)
- `view_file` — admin form Blade (`resources/views/admin/template/...`)
- `frontend_view_file` — public Blade (e.g. `frontend.home`)

Admin forms compose **wizard partials** (`admin/template/partial/wizard/*`) — reusable blocks for banners, content boxes, galleries, testimonials, etc. On submit, `PageBuilder::page_store` / `page_update` validates fields per template, uploads files to storage, and saves structured JSON into `pages.content`.

### Pages

| Column | Role |
|--------|------|
| `title`, `slug` | Human title and URL segment |
| `school_slug` | Campus ownership |
| `templete_id` | FK to `templates` |
| `content` | JSON: all section data for that page |
| `status` | Active / Inactive |

**Super admins** see all pages; **school admins** only see pages for their assigned school (`users.school_id`).

### Creating content (admin workflow)

1. Log in at `/login` → dashboard `/dashboard`.
2. **Templates** — define or edit template metadata (`/admin/template/...`).
3. **Pages** — create page, pick template + school, fill wizard sections, save.
4. **Menus** — link sub-menu items to `page_slug` so navigation and sidebars work.
5. **Events / Stories / SEO / Settings** — manage dynamic lists and meta separately.

---

## Data Model

```text
schools
  └── users (school_id, roles via Spatie)

templates
  └── pages (school_slug, content JSON)

menus
  └── sub_menus (page_slug → links to CMS pages)

events (category: Event | Blog | Monthly Round Up | FAQ, school_slug)
stories (incredible stories page)
settings (key/value, JSON for menus & social links)
seo_meta (school_slug + slug → title, description, JSON-LD)
contact_infos
brochure_requests
```

**Page model** (`app/Models/Page.php`):

- `content` cast to `array`
- `belongsTo` Template via `templete_id`

---

## Frontend Rendering

| Concern | Implementation |
|---------|----------------|
| Layout | `frontend.layouts.app` |
| Page body | One Blade per template (`resources/views/frontend/*.blade.php`) |
| Shared UI | `frontend/partials/*` (header, footer, banner-media, modals) |
| Styles | `public/frontend/css/custom-style.css`, `layout.css`, `responsive.css` |
| Media | Uploaded assets under `storage/app/public`, URL via `/storage/...` |
| Home extras | Events (archive/upcoming/blogs), monthly roundup — loaded only when slug/template indicates home |

Some templates differ by campus (e.g. `frontend.ananad_vihar_home` for Anand Vihar home layout).

---

## Admin Panel

Protected by `auth` + `CheckRole` middleware. Main modules:

| Module | Routes (prefix) | Purpose |
|--------|-----------------|---------|
| Schools & users | `/admin/schools`, `/admin/users` | Multi-tenant admin access |
| Page builder | `/admin/page/*`, `/admin/template/*` | CMS pages & templates |
| Menus | `/admin/menus`, `/admin/sub-menus` | Per-campus navigation |
| Events | `/admin/events` | Events, blogs, roundups, FAQ posts |
| Stories | `/admin/stories` | Incredible stories content |
| Settings | `/settings` | Logos, quick links, footer menus (JSON) |
| SEO | `/admin/seo` | Per-page meta per school |
| Contact / Brochure | `/admin/contact-info`, `/admin/brochure-requests` | Leads and contact blocks |

Entry controller for CMS logic: `app/Http/Controllers/Admin/PageBuilder.php` (~6k lines — template-specific validation and storage).

---

## Key Features

### Dynamic CMS pages

Almost all marketing pages are database-driven; no deploy needed for copy/image changes.

### Events & blogs

`Event` model powers:

- Home page event strips and blog teasers
- `/blogs` and `/blog/{slug}` listing and detail
- `/event/{id}` global event detail
- FAQ list (`category` filtered for FAQ)

### Incredible stories

Slug `incredible-stories` pulls from `stories` table (featured + ordered list), separate from page JSON.

### Brochure requests

`POST /brochure-request` stores lead data; admins export/view in brochure-requests module.

### SEO manager

`SeoMeta` records override title, description, keywords, JSON-LD, and custom head HTML per `school_slug` + `slug`.

### Noida admission popup

Configured in `config/noida-popup.php` (register URL, slide images). Included from the main layout for the Noida campus experience.

### School-specific behavior

Example: Noida `sapphire-in-news` reverses facilitator image order in the controller before render.

---

## Project Structure

```text
app/
  Http/Controllers/
    FrontendController.php      # Public site
    Admin/PageBuilder.php         # CMS create/update
    Admin/EventController.php     # Events & blogs
    StoryC.php                    # Stories CRUD
  Models/                         # Page, Template, School, Event, ...
  Http/Middleware/CheckRole.php

config/
  noida-popup.php                 # Popup slides & CTA URL

database/migrations/              # Schema + template seeds

resources/views/
  frontend/                       # Public Blade templates
  admin/template/                 # Page builder forms + wizards

public/frontend/                  # CSS, JS, images

routes/web.php                    # All web routes
```

---

## Local Setup

### Requirements

- PHP 8.2+
- Composer
- Node.js (for Vite, optional for frontend asset pipeline)
- MySQL

### Steps

```bash
# Clone and install
composer install
cp .env.example .env
php artisan key:generate

# Configure .env: DB_*, APP_URL, mail if needed
# Noida popup (optional):
# NOIDA_POPUP_REGISTER_URL=...
# NOIDA_POPUP_SLIDE_1=...

# Database
php artisan migrate
php artisan db:seed   # if seeders are used

# Storage symlink (required for uploaded images)
php artisan storage:link

# Run (dev — server + queue + vite)
composer dev
# Or separately:
php artisan serve
npm run dev
```

Default admin login depends on seeded users (check `database/seeders`).

---

## Request Flow Example

**User opens:** `https://example.com/noida/why-sapphire`

```text
1. Route: GET /{school_slug}/{slug}
   → FrontendController@cms_pages('noida', 'why-sapphire')

2. DB: School where slug = noida
        Page where school_slug = noida AND slug = why-sapphire
        Template → frontend_view_file = frontend.whySapphire

3. Load menus, settings, sub_menu sidebar for current page

4. return view('frontend.whySapphire', compact(...))

5. Blade reads $page->content['...'] and renders HTML inside layout
```

**Admin updates the same page:**

```text
GET /admin/page/{id}/edit
→ PageBuilder shows admin template form (wizard sections)
→ PUT /admin/page/{id} validates & merges uploads into content JSON
→ Next request serves updated content immediately
```

---

## Summary

| Question | Answer |
|----------|--------|
| What kind of site is this? | Multi-campus school marketing site with CMS |
| How are pages served? | Catch-all route + `Page` + `Template` + JSON `content` |
| How is content edited? | Admin page builder with template-specific forms |
| How are campuses separated? | `school_slug` on pages, menus, events, and prefixed settings |
| Where does HTML come from? | Blade templates in `resources/views/frontend/` |

This architecture keeps **one codebase** and **one admin** for three school websites while allowing each campus to maintain its own pages, navigation, and branding.

---

## License

Application code follows the project’s license terms. Laravel framework components remain under the [MIT license](https://opensource.org/licenses/MIT).
