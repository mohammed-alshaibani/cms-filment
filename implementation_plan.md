# Implementation Plan - Phase 2: Core Modules (Backend Resources)

This phase focuses on building the data backbone and administrative interface for the CMS content modules. We will use Laravel and Filament to create a robust management system for Pages, Services, Portfolio, Blog, Careers, FAQ, and Leads.

## User Review Required

> [!IMPORTANT]
> This phase involves creating over 10 database tables. Please review the schema below to ensure all required fields for your specific business logic are included.

## Proposed Changes

### 1. Dependency Installation
We need to install the core plugins that power our "Rich Media", "SEO", and "Multilingual" features.
- [NEW] `spatie/laravel-medialibrary`: For centralized media management.
- [NEW] `spatie/laravel-translatable`: For multi-language support.
- [NEW] `filament/spatie-laravel-translatable-plugin`: To integrate translations into Filament.
- [NEW] `ralphjsmit/laravel-seo`: For SEO metadata management.
- [NEW] `spatie/laravel-settings`: For global site configurations.

---

### 2. Database Schema & Models
We will create a series of migrations and models to support the consolidated feature set.

#### **Pages & Layout**
- **Table:** `pages`
- **Fields:** `title` (json), `slug` (unique), `content` (json/builder), `is_visible` (boolean).
- **Feature:** Dynamic Block Builder with blocks for Hero, Stats, Grid, etc.

#### **Services & Portfolio**
- **Table:** `categories` (Used for categorizing Services and Portfolio)
- **Table:** `services`
- **Fields:** `title` (json), `slug`, `description` (json), `icon`, `is_active`.
- **Table:** `portfolio_items`
- **Fields:** `title` (json), `slug`, `client_name`, `completion_date`, `description` (json), `is_published`.

#### **Blog & Media**
- **Table:** `blog_categories`
- **Table:** `posts`
- **Fields:** `title` (json), `slug`, `content` (json), `published_at`, `category_id`, `author_id`.

#### **Careers (HR)**
- **Table:** `jobs`
- **Fields:** `title` (json), `description` (json), `location` (json), `type` (enum), `is_active`.
- **Table:** `job_applications`
- **Fields:** `job_id`, `name`, `email`, `resume_path`, `message`.

#### **FAQ & Support**
- **Table:** `faqs`
- **Fields:** `question` (json), `answer` (json), `is_visible`, `sort_order`.

#### **Leads & Pipeline**
- **Table:** `contact_messages`
- **Fields:** `name`, `email`, `subject`, `message`, `status` (enum: unread, actioned).
- **Table:** `subscribers`
- **Fields:** `email`, `is_active`.

---

### 3. Filament Resources
For each model, we will generate a Filament Resource in `app/Filament/Resources/` with:
- **Translatable Forms:** Enable switching between Arabic and English.
- **Media Uploads:** Integrated `SpatieMediaLibraryFileUpload`.
- **SEO Integration:** Injected SEO fields for public-facing content.
- **Page Builder:** Custom blocks defined in `app/Filament/Blocks/`.

---

## Technical Safeguards
- **Soft Deletes:** Enabled for `Page`, `Service`, `PortfolioItem`, `Post`, and `Job` to protect against accidental deletion.
- **Media Optimization:** Configured with Spatie Media Library to use modern formats like WebP.

## Verification Plan

### Automated Tests
- Run `php artisan migrate` and verify the SQLite database schema.
- Run `php artisan db:seed` (if applicable) to test initial data population.

### Manual Verification
- Access `/admin` and verify:
  - Each module (Pages, Blog, etc.) appears in the sidebar.
  - Media uploads work and persist correct files.
  - The Page Builder allows adding/removing blocks correctly.
  - Multi-language toggles update the underlying JSON in the database.
