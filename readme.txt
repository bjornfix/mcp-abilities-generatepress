=== MCP Abilities - GeneratePress ===
Contributors: basicus
Tags: mcp, generatepress, theme, ai, automation
Requires at least: 6.9
Tested up to: 7.2
Stable tag: 1.1.75
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

GeneratePress theme management for WordPress via MCP.

== Description ==

This add-on plugin exposes GeneratePress theme settings, elements, and GenerateBlocks settings through MCP (Model Context Protocol). Your AI assistant can adjust colors, typography, layouts, global styles, and hook elements - all through conversation.

== Abilities ==

* Theme settings (colors, typography, layout, buttons)
* Full GeneratePress, GeneratePress Premium, GenerateBlocks, and Pro control-surface discovery
* Live GeneratePress setting-key discovery and global design settings updates for typography, colors, layout, spacing, buttons, and site identity
* Typography rules and font manager (Local Font Library)
* Module status management and module settings access
* Full bounded GP/GP Premium module settings discovery and updates for any stored `generate_*_settings` option
* Native blog archive settings and featured-image size diagnostics
* Idempotent native GeneratePress Block Element upsert with exact display conditions
* GeneratePress options (read/write)
* GeneratePress theme mods (read/write for GP-relevant mods)
* WordPress Custom CSS for the active GeneratePress stylesheet (read/update/patch/clear)
* GeneratePress Elements (list/get/create/update/delete)
* Page-specific meta (read/write)
* GeneratePress cache control
* Starter Site cache inspection/clear
* Current GenerateBlocks Pro Global Styles backed by native global classes
* GenerateBlocks defaults/settings and control-surface diagnostics
* GenerateBlocks Pattern Library discovery, pattern search, and native required-Global-Style import using the same source as the editor, including custom/local libraries
* GenerateBlocks and GenerateBlocks Pro options (list/get/update for GB-owned option prefixes)
* GenerateBlocks CSS cache control
* One reusable, opt-in native GenerateBlocks grid projection shared by frontend rendering and translation publication
* Reusable Query cards with one linked, square featured-image slot whenever the card declares its summary and action roles

Part of the MCP Expose Abilities ecosystem.

== Mobile Back to Top ==

When GeneratePress has Back to Top enabled, add `[generatepress_mobile_back_to_top]` to your shared GeneratePress footer Element. On mobile, the link takes the place of the floating button.

== Installation ==

For update notifications in WordPress, install [Devenia MCP Updater](https://downloads.devenia.com/devenia-mcp-updater.zip). The updater is optional. You choose which plugins update automatically through WordPress.

1. Install the required plugins (Abilities API, MCP Adapter)
2. Download the latest release
3. Upload via WordPress Admin → Plugins → Add New → Upload Plugin
4. Activate the plugin

== Changelog ==

= 1.1.75 =
* Use the result title for image-only featured links in GeneratePress search results. Preserve explicit labels.

= 1.1.74 =
* Use the post title for image-only links to posts in GeneratePress and GenerateBlocks archives. Preserve article images and media library descriptions.

= 1.1.73 =
* Allow independent glyph supplements for multiple document languages.

= 1.1.72 =
* Support opt-in language-specific glyph coverage from locally registered GeneratePress fonts.

= 1.1.71 =
* Preserve backslashes when saving Elements and return the latest editor content for Block Elements.

= 1.1.70 =
* Add an opt-in mobile footer link for the native GeneratePress Back to Top control.

= 1.1.67 =
* Add one dismissible Plugins-screen reminder when Devenia MCP Updater is missing or inactive, with persistent install or activate links. Automatic updates remain your choice in WordPress.

= 1.1.66 =
* Check permission to edit each attachment before regenerating its image files or metadata.

= 1.1.65 =
* Add opt-in RTL sidebar mirroring through native GeneratePress layout and WordPress widget filters, preserving stored layouts and widget assignments.
* Include native GeneratePress page-layout settings when Polylang copies a translation, without forcing two-way layout synchronization.
* Apply the native content guard to posts as well as pages.
* Accept intentional semantic Global Styles and native inline generated CSS.
* Use a compact Global Style validation index and distinguish missing or malformed style data from intentional empty styles.
* Recognise actual CSS class selectors without accepting class-like text in URLs, comments, attributes or generated content.
* Honour include_content=false throughout the Element response.

= 1.1.62 =
* Supply published native GenerateBlocks Global Style CSS through the Block Editor design-context filter.
* Recognize Global Style classes inside compound native selectors when guarding page saves.

= 1.1.61 =
* Authenticate Pattern Library style imports through the same native library seam as pattern discovery.
* Verify required Global Styles are published with generated CSS before page content can save.

= 1.1.60 =
* Add native required-Global-Style import for selected GenerateBlocks Pattern Library patterns.
* Resolve trusted style data by library pattern ID and preserve explicit site values on existing classes.
* Block MCP and Gutenberg page saves when GenerateBlocks markup references a missing native Global Style.

= 1.1.59 =
* Add native GenerateBlocks Pro Overlay Panel discovery, idempotent upsert, and menu-item mega-menu attachment abilities.
* Document compatibility through WordPress 7.1.

= 1.1.58 =
* Disable the valid core featured-image scale default so card media emits no inline object-fit style.

= 1.1.57 =
* Keep Query-card media projection semantic and delegate its visual geometry to the native GenerateBlocks Global Style owner.

= 1.1.56 =
* Support current GenerateBlocks compound Global Style selectors through the same native synchronization interface.

= 1.1.55 =
* Compile current GenerateBlocks Global Style CSS from the native style data instead of requiring callers to duplicate it.
* Synchronize selectors from one native style inventory read.

= 1.1.54 =
* Changed: Global Styles abilities now use the current GenerateBlocks Pro global-class model instead of the deprecated option-backed model.
* Changed: Global Styles mutations upsert exact native classes, support explicit deletion, and rebuild the GenerateBlocks global stylesheet.
* Fixed: Exact Global Styles perform no write, and selector lookup avoids metadata queries.

= 1.1.53 =
* Fixed: exact Block Element upserts perform no writes or cache invalidation, while changed Elements invalidate dynamic CSS without a synchronous site-wide rebuild.

= 1.1.52 =
* Fixed: targeted GenerateBlocks cache invalidation no longer performs an unrelated full-site content scan.

= 1.1.51 =
* Adds native Content Template and other GeneratePress Block Element subtypes to the reusable Element Interface.

= 1.1.50 =
* Replaced the archive-specific Element writer with one idempotent native Block Element Interface for exact GeneratePress display conditions.

= 1.1.49 =
* Keep linked Query-card media compact beside directory copy instead of stretching it across the card.

= 1.1.48 =
* Standardize Query-card inventory and detail roles so reusable child collections receive their linked featured images.

= 1.1.47 =
* Query-card images now retain their native square dimensions without covering the card text.

= 1.1.46 =
* Query-card images now stay inside their square and open the correct detail page.

= 1.1.45 =
* Project reusable card media through the native GenerateBlocks Query tree before its direct nested rendering.

= 1.1.44 =
* Added a reusable native featured-image slot to complete GenerateBlocks Query cards, with square containment and no per-card setup.

= 1.1.43 =
* Apply declared GenerateBlocks Query card-summary limits to source improvements before review, while still allowing a new summary to repair an invalid existing one.

= 1.1.42 =
* Fixed: targeted GenerateBlocks CSS refreshes preserve the upstream regeneration marker, fail closed, and restore prior files, registry state, and metadata when warming cannot complete; unsafe global destructive deletion is rejected before mutation.
* Added: a versioned Grid Projection rollout invalidates regenerable CSS registry entries once when the native projection contract changes, so existing pages rebuild with the current geometry.

= 1.1.41 =
* Preserve equal and proportional visible GenerateBlocks grid widths by distributing each row's native gutter across its percentage columns at every responsive breakpoint.

= 1.1.40 =
* Render caller-authorized request-local GenerateBlocks content with native inline CSS without mutating canonical generated-CSS caches.

= 1.1.39 =
* Supply GenerateBlocks design markers through the vendor-neutral Content Write Gate Adapter.

= 1.1.38 =
* Add an explicit-only GenerateBlocks Query card-summary contract so missing excerpts never fall back to full page content.
* Expose token-preserving visible and accessible card-action fragments to Devenia Workflow.
* Validate direct-child card inventories and bounded plain summaries through the shared projection Interface.

= 1.1.37 =
* Fixed: targeted GenerateBlocks cache invalidation now preserves unrelated registry entries, while a full clear rebuilds its warm set from authoritative published WordPress content instead of trusting regenerable cache metadata.

= 1.1.36 =
* Added: one opt-in GenerateBlocks Grid Projection Module is shared by dynamic-CSS parsing, rendered blocks, and Workflow publication, with responsive LTR/RTL native spacing and no page, language, text, ID, or CSS inference.
* Fixed: GenerateBlocks post-regeneration ownership now lives in this GP/GB adapter, and cache clearing invalidates the actual generated-post registry before optionally warming the captured post set.

= 1.1.35 =
* Fixed: multi-post GenerateBlocks CSS warming now resets shared generation time between each frontend request, so every requested post receives and verifies its own CSS file.

= 1.1.34 =
* Fixed: Page meta updates now allow native GeneratePress disable-elements keys that use the `_generate-` prefix, including per-post featured image disabling.

= 1.1.33 =
* Fixed: Pattern Library list/search responses no longer expose public key hints or preview markup by default.

= 1.1.32 =
* Fixed: Pattern Library DTO field normalization now reads GenerateBlocks library values correctly.

= 1.1.31 =
* Fixed: Pattern Library abilities now read the GenerateBlocks library registry directly so enabled, disabled, custom, and local libraries are discoverable by library ID without exposing public keys.

= 1.1.30 =
* Added: `generatepress/list-design-catalog` for the complete active GeneratePress Site Library and GenerateBlocks Pattern Library catalog, with a revisioned payload for contextual source-page design selection.
* Added: `generateblocks/list-pattern-libraries`, `generateblocks/list-pattern-categories`, and `generateblocks/search-pattern-library` for editor-native GenerateBlocks Pattern Library discovery, including custom/local design libraries by library ID.

= 1.1.29 =
* Fixed: optional-input ability callbacks now normalize null MCP input to an empty array.

= 1.1.28 =
* Fixed: optional-input ability schemas now match the PHP array transport shape used by the MCP adapter.

= 1.1.27 =
* Fixed: optional-input schema compatibility no longer passes null into array-typed ability callbacks.

= 1.1.26 =
* Fixed: optional-input GeneratePress and GenerateBlocks abilities now accept empty MCP input objects reliably.

= 1.1.25 =
* Added: `generatepress/audit-page-layout-meta` to audit page families for expected GeneratePress layout meta and optional content markers, with idempotent meta repair.

= 1.1.24 =
* Added: `generatepress/update-page-meta` now reads back requested GeneratePress page meta after writing and verifies frontend layout body classes by default for layout-sensitive updates.
* Added: optional expected/forbidden body-class checks for special GeneratePress setups without hardcoding site-specific layouts.

= 1.1.23 =
* Fixed: automatic page-layout sync now detects GenerateBlocks headline H1 blocks, not only core heading blocks.
* Fixed: `generatepress/get-settings` layout output now includes regular page, blog/archive, and single post sidebar layout defaults.

= 1.1.22 =
* Fixed: `generatepress/get-custom-css` compatibility schema is now applied to the correct ability.

= 1.1.21 =
* Fixed: `generatepress/get-custom-css` now exposes an explicit compatibility input property so MCP clients that reject empty object schemas can call it reliably.

= 1.1.20 =
* Added: `generatepress/get-custom-css`, `generatepress/update-custom-css`, `generatepress/patch-custom-css`, and `generatepress/clear-custom-css` for managing WordPress Custom CSS through the GeneratePress MCP surface.
* Added: `custom_css_post_id` to the supported theme-mod surface so Custom CSS state is visible alongside other GeneratePress customizer data.
* Added: `generatepress/list-control-surface` to discover GeneratePress, GeneratePress Premium, GenerateBlocks, and Pro control surfaces on each site.
* Added: `generatepress/list-module-settings` and expanded module settings abilities so agents can discover and update any stored `generate_*_settings` option, not only a fixed module list.
* Added: `generateblocks/list-options`, `generateblocks/get-options`, and `generateblocks/update-options` for bounded GenerateBlocks and GenerateBlocks Pro option management.

= 1.1.19 =
* Added: automatic GeneratePress headline disabling for pages whose Gutenberg content already contains an H1, preventing duplicate visible titles.
* Added: `generatepress/audit-duplicate-headlines` to find and optionally fix existing duplicate-title pages.

= 1.1.18 =
* Fixed: Updated `Tested up to` to WordPress 7.0 for Plugin Check compliance.

= 1.1.17 =
* Added: `generatepress/update-global-design-settings` typography groups for common GeneratePress surfaces beyond body/navigation/buttons/headings: `html`, `site_title`, `mobile_navigation_site_title`, `site_tagline`, `subnavigation`, `entry_meta`, `sidebar_widget_title`, `sidebar_widget_text`, `footer_widget_title`, `footer_widget_text`, and `footer_bar_text`.
* Fixed: selector-only global typography rules can now be updated through the supported typography workflow instead of raw `generate_settings.typography` option writes.

= 1.1.16 =
* Fixed: GenerateBlocks CSS generation now includes matching GeneratePress Block Element content for archive contexts, so posts-page hero/CTA Elements are styled by the page CSS file.

= 1.1.13 =
* Fixed: featured-image audit/regeneration abilities now use the supported `site` ability category so they register reliably.

= 1.1.12 =
* Added: `generatepress/list-setting-keys` to discover live GeneratePress settings, classify keys, and expose module/theme-mod/image-size control surfaces.
* Added: `generatepress/get-theme-mods` and `generatepress/update-theme-mods` for GeneratePress-relevant theme mods.
* Added: `generatepress/get-blog-archive-settings` and `generatepress/update-blog-archive-settings` for native blog archive control.
* Added: `generatepress/audit-featured-image-sizes` and `generatepress/regenerate-featured-image-sizes` for reliable native archive images.
* Added: `generateblocks/list-control-surface` for GenerateBlocks options, global styles, dynamic CSS posts, and generated CSS file status.
* Expanded: global design updates now include the spacing group.

= 1.1.11 =
* Added: `letterSpacing` support to `generatepress/update-global-design-settings` typography groups.
* Added: flat `settings` object to `generatepress/update-global-design-settings` so the global settings workflow can update any GeneratePress global setting.

= 1.1.10 =
* Added: `generatepress/update-global-design-settings` for site-wide typography, colors, layout, buttons, and site identity changes.
* Fixed: `generatepress/update-settings` now rejects global design keys and nested design-section objects instead of bypassing the global design-settings workflow.

= 1.1.9 =
* Fixed: targeted destructive GenerateBlocks cache clears now delete only the expected CSS files for the provided `post_ids`.

= 1.1.8 =
* Fixed: `generateblocks/clear-cache` now preserves per-page CSS files by default so frontend pages do not temporarily load without styling after cache maintenance.
* Fixed: GenerateBlocks CSS warming now verifies that the expected generated CSS file exists before reporting a post as warmed.

= 1.1.7 =
* Fixed: `generateblocks/clear-cache` now warms regenerated CSS files for known GenerateBlocks posts after deleting cache files, preventing frontend pages from loading without their per-page CSS.

= 1.1.6 =
* Fixed: page meta updates for GeneratePress full-width content now write the actual full-width content flag used by the theme.

= 1.1.5 =
* Fixed: zero-parameter ability schemas now avoid empty `properties` objects so MCP Adapter 0.4.x clients do not receive invalid `properties: []` JSON

= 1.1.4 =
* Fixed: `generateblocks/clear-cache` input schema now actually exposes `force` so proxy validation matches the callback

= 1.1.3 =
* Fixed: `generatepress/clear-cache` and `generateblocks/clear-cache` now accept `force` as an alias for `confirm` for client compatibility
* Fixed: cache clear abilities now reject `confirm=false` / `force=false` explicitly instead of silently proceeding

= 1.1.2 =
* Fixed: Removed hard plugin header dependency on abilities-api to avoid slug-mismatch activation blocking
* Fixed: list-elements status schema now supports any


= 1.1.1 =
* Fix: Store content in _generate_element_content meta for hook elements (was only saving to post_content)
* Change: delete-element now only moves to trash (no permanent deletion)
* Add: list-elements can filter by status (publish, draft, trash, etc)
* Add: restore-element ability to restore trashed elements

= 1.1.0 =
* Add: Module status and module settings abilities
* Add: Typography and font manager abilities
* Add: Starter Site cache inspection/clear abilities
* Update: get-settings includes typography rules and site identity
* Add: GeneratePress elements CRUD (hooks/blocks/headers/layouts)
* Add: Option listing/get/update for GeneratePress/GenerateBlocks
* Add: Theme info ability and page meta read ability
* Add: GeneratePress cache clear ability
* Update: GenerateBlocks abilities include settings option

= 1.0.4 =
* Fix: Store global_colors inside generate_settings where GP expects them (was incorrectly using separate option)

= 1.0.3 =
* Fix: Clear CSS cache after settings update to ensure changes take effect immediately

= 1.0.2 =
* Fixed permission callback for update-page-meta ability

= 1.0.1 =
* Added generatepress/update-page-meta ability for page-specific settings (disable title, sidebar, footer, etc.)

= 1.0.0 =
* Initial release
