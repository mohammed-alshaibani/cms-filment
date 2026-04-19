# Simplified Corporate CMS Implementation Tasks

## Phase 1: Environment & Scaffolding
- `[x]` Scaffold Laravel application (`Alwalh`) via Composer
- `[x]` Configure SQLite database & run base migrations
- `[x]` Install and configure Filament v5 (Panels, AdminPanelProvider)
- `[x]` Setup Tailwind CSS + Alpine.js

## Phase 2: Core Admin & Security + Content Structure
- `[x]` Install Filament Shield (RBAC) + spatie/laravel-permission
- `[x]` Install spatie/laravel-settings for global configuration
- `[x]` Install spatie/laravel-translatable for multilingual fields
- `[x]` Install ralphjsmit/laravel-seo for SEO metadata
- `[x]` Create all 12 database migrations (categories, pages, services, portfolio, blog, posts, vacancies, applications, faqs, contacts, subscribers, settings)
- `[x]` Run all migrations successfully
- `[x]` Create all 11 Eloquent Models with relationships, SoftDeletes, and HasTranslations traits
- `[x]` Generate all 11 Filament Resources (Category, Page, Service, PortfolioItem, BlogCategory, Post, Vacancy, JobApplication, Faq, ContactMessage, Subscriber)

## Phase 3: Data Architecture & Extensions
- `[ ]` Database migrations for all models with `SoftDeletes`
- `[ ]` Configure `spatie/laravel-translatable` for multilingual fields (Post, Service, etc.)
- `[ ]` Setup Spatie Media Library with responsive image optimizations (WebP)
- `[ ]` Integrate `ralphjsmit/laravel-seo` for model-level metadata

## Phase 4: Administrative Resource Development
- `[ ]` **Pages:** Hierarchical structure + Dynamic Block Builder
- `[ ]` **Services:** Categories, pricing, and detail management
- `[ ]` **Portfolio:** Project grid, client attribution, and gallery management
- `[ ]` **Media Center/Blog:** Category/Tag system and post scheduling
- `[ ]` **Careers:** Job postings and Applicant tracking (Resume downloads)
- `[ ]` **FAQ:** Categorized Q&A system
- `[ ]` **Lead Triage:** Inbox for contact messages with status tracking
- `[ ]` **Newsletters:** Subscriber list management and export

## Phase 5: Frontend Core Development
- `[ ]` Build Master Layout with dynamic LTR/RTL support
- `[ ]` Implement Dark/Light Mode toggle logic (Vanilla JS)
- `[ ]` Design responsive Navigation (Desktop/Mobile) and footer
- `[ ]` Setup Multilingual routing and Language Switcher
- `[ ]` Build Global Search Engine Modal (Vanilla JS + Eloquent Search)

## Phase 6: Frontend Page Implementation
- `[ ]` **Homepage:** Hero slider, dynamic blocks (Trust grid, testimonials, stats)
- `[ ]` **About Us:** Vision/Mission, Team profiles, and History
- `[ ]` **Service & Projects:** List views and detailed item views
- `[ ]` **Blog & News:** Article grid, Reading view with social share
- `[ ]` **Careers & Contact:** Application forms, Google Maps integration, and branch info
- `[ ]` **Legal:** Privacy Policy and Terms of Use views

## Phase 7: Interactivity & Marketing
- `[ ]` Floating WhatsApp/Quick Chat widget
- `[ ]` Newsletter subscription form (Standard Blade submission with redirect)
- `[ ]` ReCAPTCHA v3 integration on all public forms
- `[ ]` Integration of Analytics (GA4, GTM, FB Pixel) via Settings control

## Phase 8: Optimization & Launch Prep
- `[ ]` Implement lazy loading and image source set optimizations
- `[ ]` Performance audit (Lighthouse scores, asset minification)
- `[ ]` Security audit (Headers, XSS/CSRF verification)
- `[ ]` Final deployment configuration
