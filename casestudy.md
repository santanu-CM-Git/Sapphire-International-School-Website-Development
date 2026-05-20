# Sapphire International School case study

## About project

Sapphire International School is a modern, multi-campus school website built on **Laravel 12** with a custom CMS and page builder. The project delivers one unified platform for three campuses—Noida, Crossings Republik, and Anand Vihar, Delhi—each with its own pages, navigation, events, and branding. Instead of maintaining three separate sites, the application uses a single codebase where content editors manage marketing pages, blogs, stories, and settings from an admin panel without touching code.

## Problem

The primary challenge was running **three distinct school websites** from one product while keeping content easy to update. Each campus needed unique home pages, menus, header logos, quick links, and dozens of informational pages (admissions, curriculum, safety, transport, grievances, and more). A traditional approach—hard-coded routes and Blade files per page—would mean every copy or image change required a developer deploy.

Additional pain points included:

- **Inconsistent multi-site management:** Separate WordPress or static sites would triple maintenance, hosting, and update risk.
- **Complex page layouts:** Many pages share patterns (banners, content boxes, galleries, testimonials) but differ in structure; duplicating HTML across campuses was not scalable.
- **Dynamic content:** Home pages need live events, blogs, monthly roundups, and FAQ lists tied to each school slug.
- **SEO and performance:** Each campus page needs its own meta titles, descriptions, and JSON-LD without slowing the public site.
- **Responsive and campus-specific UI:** Mobile layouts, campus-specific admission popups (e.g. Noida), and per-school header/footer settings had to work reliably across all templates.

## Technology stack

- **Platform:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL with JSON content storage for CMS pages
- **Frontend:** Blade templates, Bootstrap 5, jQuery, Slick Carousel, Swiper, custom CSS (`public/frontend/css/`)
- **Admin:** Custom page builder (`PageBuilder`), wizard-based form partials, Spatie Laravel Permission
- **Auth & roles:** Laravel authentication with super-admin and school-scoped admin access
- **Assets:** Laravel storage (public disk) for uploaded images and videos
- **Caching:** Database-backed cache for site-wide settings

## The client

A premium international school group requiring a **professional, multi-page digital presence** for three Delhi NCR campuses. The client needed parents and prospects to browse campus-specific information, events, blogs, and admission funnels on desktop and mobile—while internal teams could update banners, copy, galleries, and menus without developer involvement for every change.

## The solution

- **Multi-campus CMS architecture:** One Laravel app serves all campuses via `school_slug` on pages, menus, and events. A root landing page lets visitors choose Noida, Crossings Republik, or Anand Vihar; each campus home redirects into the CMS (`/{school_slug}/home`).
- **Template-based page builder:** Reusable admin “wizard” blocks (banners, content boxes, image grids, galleries, testimonials, FAQs) compose page-specific forms. Saved content is stored as structured JSON on the `pages` table and rendered by matching frontend Blade views.
- **Catch-all dynamic routing:** A single `FrontendController::cms_pages` route loads the correct page, template, navigation, settings, and sidebar menu—eliminating hundreds of hard-coded routes.
- **Per-campus settings engine:** Header logos, contact numbers, quick links, and footer menus use base settings plus campus-prefixed overrides (`cross_*`, `anand_*`) merged at runtime for consistent branding per school.
- **Integrated content modules:** Events and blogs (with school filtering), incredible stories, brochure request forms, calendar, FAQ lists, and an SEO manager (`seo_meta` per school + slug) keep dynamic and static content in one system.
- **Campus-specific enhancements:** Config-driven Noida admission popup, Anand Vihar dedicated home template, and targeted controller logic (e.g. content ordering for specific pages) without forking the entire codebase.

## Result

- **Single codebase, three live campuses:** Reduced operational overhead—one deploy updates all schools while each campus keeps independent pages and navigation.
- **Non-technical content control:** Marketing and admin staff edit pages, upload media, and manage menus through `/admin` without code changes for routine updates.
- **Scalable page templates:** New page types are added by registering a template (admin form + frontend view); existing wizard partials are reused across dozens of pages.
- **Faster iteration on campaigns:** Banners, welcome sections, and CTAs on home and inner pages update from the page builder; events and blogs surface automatically on home and listing routes.
- **Reliable multi-device experience:** Shared layout (`frontend.layouts.app`), responsive CSS, and structured Blade partials deliver consistent header, footer, and content blocks across all campuses and page types.
- **SEO-ready per page:** Dedicated SEO records override titles, descriptions, keywords, and JSON-LD per campus URL, supporting discoverability for admissions and program pages.
