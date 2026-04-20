# Implementation Tasks

## Phase 1: Initial Setup & Architecture
- [x] Initialize Laravel project and configure environment variables.
- [x] Set up database (MySQL) and run initial migrations.
- [x] Install and configure Laravel Filament for the admin panel.
- [x] Configure basic authentication, admin user role, and default permissions.
- [x] Set up global application settings scaffolding.

## Phase 2: Core Modules (Backend Resources)
### 1. Dependency Installation
- [x] Install `spatie/laravel-medialibrary` for centralized media management.
- [x] Install `spatie/laravel-translatable` for multi-language support.
- [x] Install `filament/spatie-laravel-translatable-plugin` for Filament translations.
- [x] Install `ralphjsmit/laravel-seo` for SEO metadata management.
- [x] Install `spatie/laravel-settings` for global site configurations.

### 2. Database Schema & Models
- [x] **Pages & Layout:** Create `pages` table, model, and seeders (fields: title, slug, content, is_visible).
- [x] **Services & Portfolio:** 
  - [x] Create `categories` table and model.
  - [x] Create `services` table and model (fields: title, slug, description, icon, is_active).
  - [x] Create `portfolio_items` table and model (fields: title, slug, client_name, completion_date, description, is_published).
- [x] **Blog & Media:**
  - [x] Create `blog_categories` table and model.
  - [x] Create `posts` table and model (fields: title, slug, content, published_at, category_id, author_id).
- [x] **Careers (HR):**
  - [x] Create `jobs` table and model (fields: title, description, location, type, is_active).
  - [x] Create `job_applications` table and model (fields: job_id, name, email, resume_path, message).
- [x] **FAQ & Support:**
  - [x] Create `faqs` table and model (fields: question, answer, is_visible, sort_order).
- [x] **Leads & Pipeline:**
  - [x] Create `contact_messages` table and model (fields: name, email, subject, message, status).
  - [x] Create `subscribers` table and model (fields: email, is_active).

### 3. Filament Resources
- [ ] Generate Translatable Forms for all applicable resources to support Arabic/English.
- [ ] Integrate `SpatieMediaLibraryFileUpload` for media/image management.
- [ ] Inject SEO fields for public-facing models (Pages, Services, Blog, Portfolio).
- [ ] Implement custom blocks in `app/Filament/Blocks/` for the dynamic Page Builder.
- [x] Implement Soft Deletes for `Page`, `Service`, `PortfolioItem`, `Post`, and `Job` models.

## Phase 3: Frontend / API Layer
- [ ] Configure API routes for resources (Pages, Services, Portfolio, Blog, Careers, FAQs).
- [ ] Set up API JsonResources for consistent data formatting.
- [ ] Handle localization (Arabic/English) in API responses.
- [ ] Implement frontend application (e.g., Next.js, Vue) to consume API endpoints.
- [ ] Create frontend pages: Home, About, Services, Portfolio, Blog, Careers, FAQ, Contact.
- [ ] Implement form submissions for Contact Messages and Job Applications via frontend.

## Phase 4: Verification & Deployment
- [x] Run automated database schema and initial seeder tests (`php artisan migrate:fresh --seed`).
- [ ] Manually verify all Filament admin modules (sidebar items, CRUD operations).
- [ ] Test media upload capabilities and WebP optimizations.
- [ ] Verify block building mechanics for the page builder.
- [ ] Set up staging environment.
- [ ] Configure domain routing and deploy application to production.
