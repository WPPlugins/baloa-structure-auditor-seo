=== Baloa Structure Auditor for SEO ===
Contributors:      bbaloa
Donate link:       https://paypal.me/brianbaloa
Tags:              seo, schema, structured-data, technical-seo, core-web-vitals
Requires at least: 6.0
Tested up to:      6.7
Requires PHP:      8.0
Stable tag:        3.0.5
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Advanced SEO analysis: HTML structure, schema validation, AEO/GEO optimization,
Core Web Vitals, and AI visibility checks for modern search engines.

== Description ==

Baloa Structure Auditor for SEO is a technical SEO audit tool built for developers,
agencies, and advanced WordPress users who need more than basic meta tag checks.

= Core Features (Free Version) =

* **HTML Structure Analysis** — Heading hierarchy, semantic issues, and content structure.
* **Schema.org Inspector** — Basic JSON-LD structure audits and metadata checks.
* **Meta Tags Inspector** — Title, description, OG, Twitter Cards, canonical, and robots tags.
* **Links & Image Alt Analyzer** — Internal/external links, broken link detection, and alt tags.
* **Readability Analysis** — Content readability scoring adapted for SEO context.
* **Keyword Analyzer** — Keyword presence, density, and positioning checks.
* **Local Expert Recommendations** — Smart local diagnostic checks computed entirely on your server.
* **Basic AEO Analyzer** — Detects question headings, FAQ Schema, and basic Q&A structure.
* **Basic GEO Analyzer** — Checks geographical metadata, LocalBusiness NAP consistency, and local E-E-A-T trust signals.
* **Basic LLM Checker** — Validates the presence of llms.txt/llms-full.txt and basic robots.txt AI user-agent rules.
* **Basic Core Web Vitals** — Measures mobile performance using Google PageSpeed API (caches query results for 24 hours).
* **Auditing History** — Track and compare technical SEO score evolution over time.
* **Schema Builder (JSON-LD)** — Manual JSON-LD editor with validation, saving, and frontend injection.

= Premium Features (Available in PRO) =

* **One-Click Auto-Fixes** — Instant automatic fixing of structural and metadata issues.
* **AI Recommendations Panel ("TIP IA")** — Advanced integration with OpenAI, Claude, and Gemini APIs.
* **Advanced GEO & LLM Optimization** — Simulates generative engine search visibility and dynamically generates llms.txt contents.
* **Advanced AEO Analyzer** — Deep scoring and AI-driven question-and-answer rewriting recommendations.
* **Advanced Core Web Vitals** — Simultaneous, unlimited mobile and desktop audits with metric history and no 24-hour rate limit.
* **Semantic Schema Graphing** — Dynamic Schema.org JSON-LD generation with entity networks.
* **Auditing History** — Track and compare technical SEO score evolution over time.
* **Sitemap Batch Analyzer** — Audit multiple URLs at once from your XML sitemaps in the background.
* **Scheduled Re-Analysis** — Periodic automatic auditing of your content with email alerts.
* **Changes & Reversion Control** — Single-click rollback of all applied optimizations.
* **PDF Report Exports** — High-quality, client-ready PDF reporting.

= Why Baloa Structure Auditor for SEO? =

Most SEO plugins focus on content. Baloa Structure Auditor for SEO focuses on technical
structure — the layer that determines how search engines and AI systems parse,
understand, and rank your content.

Particularly relevant for:
- Sites targeting AI-powered search (Perplexity, ChatGPT, Gemini)
- Technical SEO audits
- Schema and structured data validation
- Agencies managing multiple sites

= Privacy, Local Execution & External Connections =

We highly value your data privacy. The Free version operates 100% locally on your WordPress server. All local diagnostic tips from our local rules database are processed locally without sending any data to external servers.

In the PRO version, optional integration with cloud AI services (OpenAI GPT-4o, Anthropic Claude 3.5 Sonnet, and Google Gemini 1.5 Pro) is available. If configured with your own API keys, only the plain-text content of the post or page being analyzed is transmitted to these APIs for analysis. No database credentials, admin details, passwords, or personal user data are ever sent.

To provide its complete auditing capabilities, the plugin may perform outgoing HTTP requests to the following external services:
1. **Google PageSpeed Insights API**: Used (optionally, only if PageSpeed API key is set or requested) to query Core Web Vitals performance scores.
2. **Google Web Cache**: Used strictly as a fallback mechanism to fetch the public HTML structure of the target URL when direct local requests are blocked by firewalls or security plugins. No personal data or credentials are sent.
3. **OpenAI API**: Used optionally if OpenAI API key is configured by the admin to fetch premium GPT-4o recommendations. (Privacy Policy: https://openai.com/policies/privacy-policy)
4. **Anthropic Claude API**: Used optionally if Claude API key is configured by the admin to fetch Claude 3.5 Sonnet recommendations. (Privacy Policy: https://www.anthropic.com/legal/privacy)
5. **Google Gemini API**: Used optionally if Gemini API key is configured by the admin to fetch Gemini 1.5 Pro recommendations. (Privacy Policy: https://policies.google.com/privacy)

All operations are transparent, public, and do not require third-party registration or accounts.

== Installation ==

1. Upload the plugin to `/wp-content/plugins/`
2. Activate through the Plugins menu
3. Go to SEO Inspector in the admin menu
4. Optionally add a Google PageSpeed API key in Settings for Core Web Vitals

== Frequently Asked Questions ==

= Do I need an API key? =
No. All features work without an API key. A Google PageSpeed API key is optional
and only required for Core Web Vitals analysis.

= Does it work with any theme? =
Yes. Baloa Structure Auditor for SEO analyzes the rendered HTML of any URL, regardless
of theme or page builder.

= Is it compatible with Yoast, RankMath, or other SEO plugins? =
Yes. It complements existing SEO plugins by providing structural analysis
that meta-focused plugins do not cover.

= Can I analyze URLs outside my WordPress site? =
Yes. You can analyze any public URL from the admin dashboard, making it useful
for competitor analysis and client audits.

= What data does the plugin store? =
The plugin stores analysis results in WordPress transients (temporary cache) and optionally in post meta for history tracking. No personal user data, admin credentials, or API keys are ever transmitted externally.

= Does the plugin make external API connections? =
Yes, but only for specific, transparent operations:
1. Google PageSpeed API: When Core Web Vitals analysis is enabled, the target URL is sent to Google's public API to retrieve performance scores.
2. Local AI Recommendations (TIP IA): By default, all recommendations from our three virtual experts (UI/UX, SEO-GEO-AEO, and WordPress Architect) are computed 100% LOCALLY on your server.
3. Optional Cloud AI Services: Baloa acts as an advanced orchestrator. It extracts, parses, and structures your site's DOM context. If configured by the administrator with a custom API key (BYOK - Bring Your Own Key), Baloa sends this highly contextualized prompt directly to OpenAI, Anthropic Claude, or Google Gemini. This ensures highest-quality semantic analysis while guaranteeing 100% privacy, as your data and keys never pass through our servers.
4. Target URL Fetching: The plugin fetches the HTML of target URLs (using standard WordPress HTTP APIs) to audit and evaluate their structures locally.

== Changelog ==

= 3.0.5 =
* Overview Dashboard Redesign: Rediseño visual del Hero de estado con widget hexagonal compacto para la puntuación SEO, panel central de estado general y tarjetas métricas críticas/advertencias en columna lateral.
* Component Refactoring & Modular Views: Refactorización y desacoplamiento de vistas y controladores JavaScript para los módulos de AEO, SEO Structure, MetaTags, Schema, Readability, Images y Links.
* UI/UX Enhancements: Mejoras de diseño responsivo, estandarización de componentes de tarjetas y optimización de flujos interactivos.

= 3.0.4 =
* Evaluation & Test Release: Intermediate build consolidating modular asset splitting and deep AEO diagnostic capabilities.
* Modular Architecture: Separated UI handlers into dedicated standalone modules (admin-aeo.js, admin-images.js, admin-links.js, admin-metatags.js, admin-readability.js, admin-schema.js, admin-seostructure.js).
* AEO & Grounding Engine: Integrated advanced claim extraction, evidence verification, and source grounding services into the PRO suite.
* Stepper Diagnostic Flow: Restructured admin dashboard template with enhanced responsive stepper controls, dynamic check catalogs, and icon rendering.
* Hardening & Security: Refined input sanitization, nonces, and DOM utility parsers across all analysis endpoints.

= 3.0.3 =
* Stepper Diagnostic Workflow: Integrated the Single Dynamic Screen Stepper Workflow with dedicated module screens (Metatags, SEO Structure, DOM Analysis, Content Architecture).
* Owl Mascot Reactive Animations: Added multi-frame animated owl reaction sets reflecting real-time audit health and status.
* Narrative Context Engine: Enhanced HTMLInspector and Bookman architecture to analyze intro framing, domain context, and core answer AEO blocks.
* Smart Sourcing & AI Recommendations: Added SmartSourcingService and multi-provider contextual prompts for OpenAI, Claude, and Gemini.
* UI/UX Enhancements: Refined problem cards, auto-fix action buttons, responsive stepper navigation, and component styling.
* Performance & Stability: Enhanced type safety and null handling across AnalysisContext, DOMUtils, and Pro analyzers.

= 3.0.0 =
* UI/UX Redesign: Introduced the Single Dynamic Screen Stepper Workflow for structural SEO audits with interactive forward/backward step controls.
* Book Architecture Analysis: Upgraded HTMLInspector with the Semantic Narrative Structure engine (checking Intro Framing, Domain Context, and Core Answer AEO Blocks).
* Interactive Re-evaluation: Live simulation of AI Perception and structure status upon applying fixes.

= 2.9.0 =
* Major Refactoring: Redesigned underlying architecture to be fully object-oriented and non-static (`AnalyzerInterface`).
* Performance: Replaced synchronous analysis with full async background processing (`Action Scheduler` ready) using a rapid polling system.
* Fetcher Optimization: Deprecated file_get_contents and curl fallbacks; all requests now exclusively use native, secure `wp_remote_get`.
* Smart Caching: Added Transients-based caching layer for Auto-Fix checking, reducing DB footprint for optimized sites to zero.
* Privacy & BYOK: Enhanced PRO settings UI to transparently highlight Bring-Your-Own-Key benefits and data safety during semantic audits.

= 2.8.0 =
* Completed the PRO analyzers suite: 100% of all analysis modules now have a Premium version.
* Added PRO HTMLInspector: Advanced DOM depth analysis and Text-to-HTML ratio calculations.
* Added PRO SchemaChecker: Semantic Entity Graph validation and AEO Conversational Schema detection.
* Added PRO LinksAnalyzer: Link Equity loss detection and exact-match Anchor Text over-optimization checks.
* Added PRO ImageAnalyzer: CLS (Cumulative Layout Shift) prevention checks and Semantic ALT Keyword Stuffing detection.
* Added PRO MetaTagsAnalyzer: Predictive CTR analysis (Power Words & CTAs) and Intent Synchronization scoring.
* Added PRO ReadabilityAnalyzer: Gunning Fog Index calculation and AI Chunking structurization checks.
* All PRO features are seamlessly injected via Clean Architecture (HookRegistry) with zero impact on Free users.
* Completely removed legacy locked visual UI components from the Free version to comply strictly with WordPress.org guidelines.

= 2.7.2 =
* Fixed WordPress Coding Standards (PHPCS) unescaped output errors for SVG elements generated by Icon::render().
* Normalized mixed line endings in admin-page.php.
* Ignored non-prefixed global variable warnings in partial templates logo.php and mascot.php.
* Added strict types declaration to Icon.php class.

= 2.7.1 =
* Replaced animated owl mascot (admin-mascot.js) with static idle pose image in the admin header.
* Removed the blink state machine and JS frame-swapper; the mascot partial now renders a static PNG.
* Cleaned up orphan JS runtime that was not used by any admin callers.

= 2.6.0 =
* Replaced local mock licensing system with real remote license validation via License Manager for WooCommerce.
* Added FreeLicenseProvider as default provider in the base plugin (no constant-based bypass).
* Added `baloa_structure_auditor_seo_license_provider` filter for PRO add-on to override the license provider.
* Moved license settings UI from base plugin to PRO add-on (Configuracion > Licencia).
* Removed deprecated `LocalLicenseProvider` and `BALOA_STRUCTURE_AUDITOR_SEO_PRO_ENABLED` constant check.
* PRO add-on now validates licenses against a remote Baloa License Server Proxy with HMAC-signed build tokens.
* Added daily cron revalidation with 30-day mandatory revalidation window and 7-day grace period for network failures.
* Added site binding (1 license = 1 domain) with automatic site_mismatch detection.
* Added auto-update mechanism for the PRO add-on via the license server proxy.
* Updated uninstall.php to clean up all PRO license options on plugin removal.

= 2.5.0 =
* Opened AEO/GEO/LLMs/CWV dedicated module views to Free users (navigation tabs + JS gate removed).
* Opened Auditing History to Free: snapshots saved on every manual analysis with score trend tracking.
* Opened Schema Builder (JSON-LD manual editor + validation + frontend injection) to Free.
* Moved SchemaGeneratorService and HistoryService from Pro namespace to shared src/Services/.
* Added PDF Report Exports to Premium features list in readme (previously only in PRO readme).
* Gated Reversion submenu to premium-only (meaningless without Auto-Fix).
* Added get_history AJAX endpoint in Free Handlers for history retrieval.
* Updated readme-pro.txt with Competitor Gap Analysis entry.

= 2.3.0 =
* Fixed ArgumentCountError in CoreWebVitals: use ModuleResult::error() and ::skipped() for missing required args.
* Added declare(strict_types=1) to all PHP source files.
* Wrapped admin strings with esc_html__()/esc_attr__() for proper i18n escaping.
* Removed unsafe phpcs:ignore directives from templates.
* Refactored functions exceeding 20-line target for better maintainability.
* Added defensive type checks in AnalysisService and ScoringEngine.
* Enhanced error logging in AnalysisHandlers.
* Added agent tools: Architecture Scanner, Release Readiness Checker, Debug Detective, and Orchestrator.
* Added pre-commit git hook for BAGP compliance.

= 2.2.0 =
* Decoupled PRO and Free features, moving all proprietary PRO code into src/Pro.
* Added ContentQualityAnalyzer for content quality and readability checks.
* Modularized AJAX handlers and removed licensing configuration from the Free core plugin.
* Centralized Baloa assets and established cleaner folder structures.

= 2.1.2 =
* Centralized licensing configuration and verification into the PRO version.
* Removed license settings fields from the Free version admin interface.

= 2.1.1 =
* Removed local test keys and constants, enforcing secure license verification.
* Refactored dashboard navigation layout using dynamic WordPress filters, improving separation between Free and PRO modules.

= 2.1.0 =
* Completed migration from jQuery DOM manipulation to Alpine.js state-driven rendering for Baloa SEO Auditor dashboard.
* Resolved Alpine.js dashboard initialization reference errors and script enqueuing race conditions.

= 2.0.0 =
* Restructured codebase using Clean Architecture & Domain-Driven Design (DDD) patterns for better maintainability and decoupled layers.
* Introduced GEO Analyzer to audit and optimize visibility for Generative Engine Optimization (GEO/LLM).
* Modularized AJAX handlers into granular specialized components for improved security and performance.
* Added telemetry monitoring and dynamic Schema.org (JSON-LD) generation capabilities.
* Hardened security across all administration screens, forms, and AJAX endpoints via strict sanitization, output escaping, and nonces.
* Expanded unit tests and integration tests to verify new architectural components.

= 1.9.0 =
* Renamed main plugin file to baloa-structure-auditor-seo.php for WordPress.org compliance.
* Extracted inline JavaScript and CSS from Settings, Glossary, and Reversion panels into separate enqueued asset files.
* Externalized action plan styles (action-plan.css/js) and PDF report styles (pdf-report.css) to optimize asset loading.
* Standardized text-domain translations to 'baloa-structure-auditor-seo' globally across all classes, AJAX endpoints, and templates.
* Hardened nonces, request validation, and localized parameters inside admin panels.

= 1.8.0 =
* Compliance updates for WordPress Plugin Check standards.
* Sanitized input variables using filter_input() across all AJAX handlers.
* Hardened data escaping, output sanitization, and DB queries across administrative panels.
* Refactored system error logs to use a secure, centralized logging infrastructure.
* Improved cleanup during plugin uninstallation.

= 1.7.0 =
* Standardized text domain from 'seo-si' to 'baloa-structure-auditor-seo' for full compatibility.
* Implemented transient caching for scheduled posts in SchedulerService to boost performance.
* Strengthened Ajax Handlers security, nonces, and capability checks.
* Added translators notes and positional parameter support for i18n translations.
* Added strict output escaping and sanitization in administration templates and setup/teardown hooks.
* Ensured secure option and transient cleaning on uninstall.php.

= 1.6.0 =
* Introduced a dedicated AI Recommendations Panel ("TIP IA") showing smart, actionable technical tips.
* Implemented an extensible AIManager and AIProviderInterface architecture to support custom and external AI engines in the future.
* Designed a premium, modern, and interactive glassmorphic UI for recommendations.
* Added AJAX handler to fetch recommendations asynchronously.

= 1.5.0 =
* Introduced a dedicated Reversion Engine allowing granular or bulk rolls-back of applied SEO metadata, custom URL overrides, and structural fixes.
* Implemented Single-Click Bulk Auto-Fixes to automatically resolve multiple issues simultaneously from the central post/page list.
* Solved CSS alignment issues in the admin panel by widening the diagnostic problem container layout and fixing inline display of action triggers.

= 1.4.0 =
* Implemented dynamic Auto-Fix visibility, displaying the "Auto-fix" button only when an automated solution is available.
* Integrated WordPress Post Quick Wins to execute multiple SEO optimizations on native posts and pages directly from the central dashboard.
* Added real-time problem search and priority filter chips (All, Critical, Warnings) to the dashboard for faster diagnostics.
* Polished overall dark theme layouts, CSS variables, and alignment across the admin dashboard.

= 1.3.0 =
* Completely redesigned the exported SEO report with a premium, enterprise-grade visual identity.
* Added radial SVG gauge for global score and mini-gauge indicators for each analysis category.
* Implemented dual-theme system (Dark/Light) with interactive toggle button and system preference detection.
* Replaced text emojis with clean SVG vector icons for pass, warning, and fail states.
* Added horizontal performance bars to Core Web Vitals metrics table.
* Redesigned badges as pill-shaped elements with semantic color borders.
* Upgraded typography to Outfit (headings) + Inter (body) for a modern, premium feel.
* Optimized print/PDF output with dedicated light-theme, high-contrast @media print styles and page-break control.

= 1.2.0 =
* Added Sitemap Explorer & Batch Analyzer to scan wp-sitemap.xml and process URLs sequentially in the background.
* Implemented SPA-style view routing and localStorage double-state caching for persistent navigation.
* Added "Detail & Fix" hot restoration to deep-analyze discovered pages with one click.

= 1.1.0 =
* Added dynamic structural fixer engine (Output Buffering & DOM Rewriting) with wrap and replace strategies.
* Implemented Global Theme System (Light, Dark, Auto-System) with CSS variables.
* Completely removed inline styles from Glossary page and refactored Settings to premium glassmorphic theme.

= 1.0.0 =
* Initial public release
* HTML structure, schema, meta tags, CWV, AEO, GEO, links analysis
* Score history per post
* Batch analysis dashboard
* REST API endpoint
* Scheduled analysis with email alerts

== Upgrade Notice ==

= 2.3.0 =
Security hardening, strict types enforcement, i18n escaping fixes, and new agent tooling for automated release pipelines.

= 2.2.0 =
Physical separation of Free and PRO code, optimized AJAX endpoints, and added content quality checks.

= 2.1.2 =
Centralized licensing configuration and settings into the PRO version.

= 2.1.1 =
Enforced secure license checks and decoupled dashboard navigation via dynamic hook filters.

= 2.1.0 =
Complete migration to Alpine.js state-driven rendering and initialization race condition fixes.

= 2.0.0 =
Major upgrade implementing Clean Architecture, GEO analysis, modular AJAX handlers, and enhanced security hardening.

= 1.9.0 =
WordPress.org standards compliance: main file renaming, extraction of inline assets to separate files, global text-domain standardization, and improved script security.

= 1.8.0 =
WordPress Plugin Check standards compliance, enhanced input sanitization, and administrative panel security hardening.

= 1.7.0 =
Security hardening, text domain standardization, translation improvements, and transient query caching in the scheduling engine.

= 1.6.0 =
Dedicated AI Recommendations Panel ("TIP IA") with an extensible AI provider architecture, real-time AJAX fetching, and premium UI/UX.

= 1.5.0 =
Granular rollback reversion engine, single-click bulk auto-fixes, and refined CSS responsive button layouts.

= 1.4.0 =
Premium UX updates, dynamic Auto-Fix visibility, instant problem filtering/search, and post quick-wins integration.

= 1.3.0 =
Premium redesign of the exported SEO report with SVG gauges, dual-theme toggle, vector icons, and optimized PDF output.

= 1.2.0 =
Added Sitemap Explorer & Batch Analyzer with persistent localStorage caching.

= 1.1.0 =
Added structural auto-fixer and global dark/light/system theme options.

= 1.0.0 =
Initial release.

== Screenshots ==

1. Main Dashboard / General Overview: A comprehensive diagnostic panel displaying the global SEO score, readability analysis, AI/LLM visibility checks, and a real-time list of prioritized issues with single-click auto-fixes.
2. Sitemap Explorer & Batch Analyzer: A bulk diagnostic interface that discovers pages via the wp-sitemap.xml, performs sequential background analyses with an interactive progress bar, and exports results to CSV.
3. AI Recommendations Panel ("TIP IA"): Displays collaborative, actionable technical recommendations from a virtual expert group (UI-UX, Technical SEO, and WordPress Architect) with step-by-step implementation guides.
4. Changes & Reversion Control Panel: A secure management interface that logs all active optimizations, letting you perform granular single-click rollbacks or execute a bulk database purge to safely restore the site to its original state.


== External Services ==

This plugin relies on the following third-party services to perform advanced audits and generate AI recommendations:

1. Google PageSpeed Insights API (https://www.googleapis.com/pagespeedonline/v5/runPagespeed)
   - What is sent: The analyzed page URL is sent to Google's API. If configured, an optional API Key is sent to bypass default rate limits.
   - Purpose: To retrieve performance, accessibility, best practices, and SEO scores (Core Web Vitals).
   - Terms of Use: https://developers.google.com/speed/docs/insights/v5/get-started
   - Privacy Policy: https://policies.google.com/privacy

2. Google Web Cache (https://webcache.googleusercontent.com/search)
   - What is sent: The target URL (safely rawurlencoded) is sent to query Google's public cache if direct HTML fetching fails or gets blocked by WAFs.
   - Purpose: Fallback mechanism to parse HTML structure when local server fetches are blocked.
   - Privacy Policy: https://policies.google.com/privacy

3. OpenAI API (https://api.openai.com/v1/chat/completions)
   - What is sent: The analyzed URL and local technical diagnostic scores (no private database credentials, admin details, passwords, or personal user data are ever sent).
   - Purpose: Used optionally to fetch premium GPT-4o recommendations if configured by the administrator with their own API key.
   - Terms of Use: https://openai.com/policies/terms-of-use
   - Privacy Policy: https://openai.com/policies/privacy-policy

4. Anthropic Claude API (https://api.anthropic.com/v1/messages)
   - What is sent: The analyzed URL and local technical diagnostic scores (no private database credentials, admin details, passwords, or personal user data are ever sent).
   - Purpose: Used optionally to fetch premium Claude 3.5 Sonnet recommendations if configured by the administrator with their own API key.
   - Terms of Use: https://www.anthropic.com/legal/terms
   - Privacy Policy: https://www.anthropic.com/legal/privacy

5. Google Gemini API (https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-pro:generateContent)
   - What is sent: The analyzed URL and local technical diagnostic scores (no private database credentials, admin details, passwords, or personal user data are ever sent).
   - Purpose: Used optionally to fetch premium Gemini 1.5 Pro recommendations if configured by the administrator with their own API key.
   - Terms of Use: https://developers.google.com/terms
   - Privacy Policy: https://policies.google.com/privacy


