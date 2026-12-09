# Academica #
### A free, accessible WordPress theme for schools, colleges, universities and organisations. Its clear design is inspired by the GOV.UK Design System, it loads no fonts from outside services, and it builds a complete school or college website in a few clicks.

[View Demo](https://demo.wpzoom.com/academica/) &nbsp;·&nbsp; [Documentation](https://www.wpzoom.com/documentation/academica/) &nbsp;·&nbsp; [Download for Free](https://downloads.wordpress.org/theme/academica.latest-stable.zip) &nbsp;·&nbsp; [Academica PRO](https://www.wpzoom.com/themes/academica/)

[![Academica theme: a college homepage with a hero photo, quick links and the latest news](https://raw.githubusercontent.com/wpzoom/academica/main/screenshot.png)](https://demo.wpzoom.com/academica/)

**Contributors:** [wpzoom](https://profiles.wordpress.org/wpzoom/)  
**Requires at least:** 6.6  
**Tested up to:** 7.2  
**Requires PHP:** 7.4  
**Version:** 3.1.0  
**License:** GPLv2 or later  
**License URI:** http://www.gnu.org/licenses/gpl-2.0.html  
**Tags:** education, blog, news, two-columns, three-columns, left-sidebar, right-sidebar, accessibility-ready, block-patterns, wide-blocks, custom-logo, custom-header, custom-menu, custom-background, custom-colors, editor-style, featured-images, footer-widgets, full-width-template, sticky-post, threaded-comments, translation-ready, rtl-language-support  

## Description ##

Academica is a lightweight, accessible and privacy-friendly theme for schools, colleges, universities and public-sector organisations. It has a clean three-column layout, plain language and large, easy-to-use controls, so everyone can find what they need.

### Features ###

* **Accessible by design:** clear dotted focus outlines, large buttons, form fields and tap targets, and colour schemes that pass WCAG AA contrast
* **Fast and private:** system fonts or the bundled Inter and Atkinson Hyperlegible Next fonts, with no requests to Google or other outside services
* **Block editor ready:** theme.json with a colour palette, fluid font sizes and spacing presets, wide and full-width blocks, and ready-made patterns (hero, quick links, key figures, latest news, contact details, call to action)
* **Blog styles:** Modern (card grid with a featured post), Classic and Compact list, plus large featured images on single posts with optional sidebars
* **Layout control:** left and right sidebars, a Post Layout setting for each post, full-width and sidebar page templates
* **Footer:** four widget columns, a copyright bar with its own menu, and a footer that stays at the bottom of short pages
* **Custom logo** with SVG support and a width slider, and a header search you can show or hide
* **Quick setup:** import the demo with the free Inspiro Starter Sites plugin, or build a complete site (pages, events calendar, people directory, menu) in one click with the free Academica Companion plugin
* **Translation and RTL ready**

For more information about Academica, please go to https://wordpress.org/themes/academica/.

Please note:
Courses, a documents library, a noticeboard, member areas and nine more demos are in [Academica PRO](https://www.wpzoom.com/themes/academica/).

## Installation ##

1. In your admin panel, go to Appearance -> Themes and click the 'Add New' button.
2. Type in Academica in the search form and press the 'Enter' key on your keyboard.
3. Click on the 'Activate' button to use your new theme right away.
4. Go to Academica > Theme Dashboard to import the demo or build your site, and see the quick links to set up and customize it.
5. Go to https://www.wpzoom.com/documentation/academica/ for a guide on how to customize this theme.

## Copyright ##

Academica WordPress Theme, Copyright (C) 2013-2026 WPZOOM BV
Academica is distributed under the terms of the GNU GPL

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

Academica bundles the following third-party resources:

Pattern image (assets/images/hero-campus.jpg)
License: CC0 1.0 Universal, https://creativecommons.org/publicdomain/zero/1.0/
Source: https://stocksnap.io/photo/harbad-university-1D180509DF

Inter font (assets/fonts/inter)
Copyright 2020 The Inter Project Authors
License: SIL Open Font License 1.1, https://openfontlicense.org
Source: https://github.com/rsms/inter

Atkinson Hyperlegible Next font (assets/fonts/atkinson-hyperlegible-next)
Copyright 2020-2024 The Atkinson Hyperlegible Next Project Authors
License: SIL Open Font License 1.1, https://openfontlicense.org
Source: https://github.com/googlefonts/atkinson-hyperlegible-next

## Hooks ##

Plugins can extend Academica through these hooks instead of overriding templates. Without a plugin they print nothing and change nothing. All names use the `academica_` prefix.

### Actions ###

| Hook | Where | Since |
|---|---|---|
| `academica_before_header` | After the skip link, before `<header>`. For a top bar or alert; give the output its own labelled landmark. | 3.1.0 |
| `academica_header_inner_start` | Inside `<header>` (and the header image overlay), before the branding. | 3.1.0 |
| `academica_header_inner_end` | Inside `<header>`, after the navigation. | 3.1.0 |
| `academica_after_header` | After `</header>`, before `#wrap`. | 3.1.0 |
| `academica_before_content` | First thing inside `<main id="main">`, on every template. For a hero or slideshow (check `is_front_page()`). | 3.1.0 |
| `academica_after_content` | Last thing inside `<main>`. | 3.1.0 |
| `academica_before_footer` | After `#wrap`, before `<footer>`. For a call-to-action band. | 3.1.0 |
| `academica_after_footer` | After `</footer>`, before `wp_footer()`. | 3.1.0 |
| `academica_admin_page_tabs` | In the tab list of the Academica admin pages, after the last tab. Gets `$current`, the page being viewed. For a plugin's own tab: print `<li class="wpz-onboard_tab">` with a link, and add `ui-tabs-active ui-state-active` when it's the current page. | 3.1.0 |
| `academica_admin_quick_start` | On the Quick Start tab of the theme dashboard, after the welcome box and before Customize & Configure. Print a `<div class="theme-info-wrap">` box. | 3.1.1 |

### Filters ###

| Filter | Value | Since |
|---|---|---|
| `academica_primary_menu_args` | `wp_nav_menu()` arguments for the primary menu, e.g. a custom `walker` for a mega menu. Keep `menu_id` (`primary-menu`), which the mobile toggle uses. Not applied to the page-list fallback shown before a menu is assigned. | 3.1.0 |
| `academica_header_variants` | Array of header variant slugs, default empty. Each adds an `academica-header-{slug}` body class (e.g. `sticky`, `over-hero`). | 3.1.0 |
| `academica_header_classes` | Array of classes on the `<header>` element, default `clearfix`. | 3.1.0 |
| `academica_admin_page_slugs` | Submenu page slugs under the Academica menu that use the theme dashboard's layout and get its admin styles and scripts, default `academica-demo`, `academica-plugins`. The page prints `academica_admin_page_header()` and `academica_admin_page_footer()` around its content. | 3.1.0 |
| `academica_footer_columns` | Widget area IDs shown as footer columns 3 onwards, default `sidebar-3`, `footer-4`. Columns 1 and 2 are fixed. | 3.1.0 |
| `academica_blog_styles` | Blog style slug => label (Customize > Blog Options). The theme lays out `classic`, `compact` and `modern`; an added style shows the Classic list unless its plugin styles it. Keep `modern`, the fallback. | 3.1.0 |
| `academica_blog_style` | The blog style used for the current request (must be a key of `academica_blog_styles`). | 3.1.0 |
| `academica_post_layout_choices` | Post Layout value => label (block editor panel and Classic Editor box). An added value shows like Default unless its plugin handles it. | 3.1.0 |
| `academica_color_schemes` | Colour schemes in Customize > Colors: slug => `label`, `header`, `footer`, `accent`, `text`. Check WCAG AA contrast. | 3.0.0 |
| `academica_footer_copyright` | The copyright line HTML, after the tags are replaced. | 3.0.0 |
| `academica_the_footer_text` | The theme credit HTML in the footer bar. | 2.1.0 |
| `academica_breadcrumbs` | The breadcrumb items, each `label` and `url`. | 2.1.0 |
| `academica_custom_header_args` | `add_theme_support( 'custom-header' )` arguments. | 2.1.0 |

Example, a sticky header variant and a top bar:

```php
add_filter( 'academica_header_variants', function ( $variants ) {
	$variants[] = 'sticky';
	return $variants;
} );

add_action( 'academica_before_header', function () {
	echo '<aside class="my-top-bar" aria-label="' . esc_attr__( 'Contact', 'my-plugin' ) . '">…</aside>';
} );
```

## Changelog ##

### 3.1.1 ###
* New: a hook on the Quick Start tab for plugins (see Hooks in README.md)
* Improved: Recommended Plugins lists Academica Companion in place of Inspiro Starter Sites

### 3.1.0 ###
* New: a sneak peek of the new Academica PRO on the theme dashboard, with a waiting list form
* New: action hooks and filters for plugins (see Hooks in README.md)
* New: in the Customizer preview, each widget area has a button with its name that opens that area's widgets
* Improved: Import Demo offers Academica Companion once it can import demos
* Improved: the welcome notice offers to install the free Academica Companion plugin
* Improved: the theme dashboard has the new Academica logo and icons, and one welcome box with a demo preview
* Improved: one top-level heading on the front page, and a name for each search form
* Improved: the starter content puts "Contact us" in footer column 3, so the opening hours no longer show twice
* Fixed: the Post Excerpt block no longer adds "Continue reading" to manual excerpts
* Fixed: choosing a colour scheme in the Customizer also changes the footer when a footer colour was saved before, and clicking the chosen scheme again puts all of its colours back

### 3.0.2 ###
* New: accessibility.txt with the theme's accessibility statement, testing method and where to get help (required for accessibility-ready themes)
* Fixed: a dropdown menu opened by hovering can now be closed with the Escape key
* Improved: the .screen-reader-text class uses WordPress's current recommended CSS

### 3.0.1 ###
* Fixed: WordPress.org theme check
* Removed: the Social Links and Footer Quick Links menu locations added during 3.0 development (use the footer widget columns and the Social Icons block)

### 3.0.0 ###
* New: Accessible design inspired by the GOV.UK Design System: clear focus outlines, larger buttons, form fields and tap targets
* New: theme.json with colour palette, fluid font sizes and spacing presets
* New: Bundled Inter and Atkinson Hyperlegible Next fonts (no outside font requests)
* New: Wide and full-width block alignment
* New: Custom logo with SVG support and a logo width slider
* New: Blog styles: Modern (default for new sites), Classic and Compact list
* New: Modern single posts with a large featured image and optional sidebars
* New: Numbered pagination
* New: Four footer widget columns, with default widgets on new sites
* New: Post Layout setting in the block editor sidebar
* New: Customize > Header option to show or hide the search form
* New: One-click site setup on the theme dashboard (Quick Start) with the free Academica Companion plugin
* Improved: Theme dashboard, Import Demo and notices follow your admin colour scheme
* Improved: The review notice appears on the Dashboard only, after two weeks
* Improved: Comments, breadcrumbs, search results, archive headings, 404 page and post navigation
* Improved: Footer credit and copyright text
* Improved: The footer stays at the bottom of short pages
* Improved: Fixes from the accessibility-ready review
* Fixed: Empty searches can no longer be submitted
* Fixed: Editor styles now match the front end

### 2.1.4 ###
* Minor fix

### 2.1.3 ###
* Minor fixes

### 2.1.2 ###
* Minor fix

### 2.1.1 ###
* Removed "accessibility-ready" tag

### 2.1.0 ###
* Added: Typography section in Customizer with modern font stacks (10 scientific options)
* Added: Body Text Color option in Customizer (Colors section) for main content color control
* Added: Accent Color option in Customizer (Colors section) for easy brand customization
* Added: Blog Options in Customizer to choose between excerpts or full content on archives (default: excerpts)
* Performance: Replaced Google Fonts with system font stack for faster loading
* Added: Complete Gutenberg/Block Editor support with custom color palette
* Fixed: Site title H1 structure for better SEO (now uses div instead of h1)
* Added: Skip links for keyboard navigation to main content
* Enhanced: Focus indicators for all interactive elements (links, buttons, form fields)
* Enhanced: Proper heading structure - H1 for site title on homepage only, post/page titles use H1 on individual pages
* Enhanced: Semantic HTML5 elements - main, aside, footer, nav with proper roles
* Enhanced: Screen reader support with improved screen-reader-text implementation
* Enhanced: Search form accessibility with role="search" and proper ARIA labels
* Enhanced: ARIA landmarks and labels for better navigation
* Enhanced: Keyboard navigation for dropdown menus
* Fixed: Mobile menu toggle accessibility with discernible name and ARIA states
* Enhanced: Widget structure using semantic section elements
* Enhanced: Footer navigation with proper ARIA labeling
* Improved: JavaScript for better keyboard and screen reader support
* Removed: Deprecated wp_title() function - now uses modern add_theme_support( 'title-tag' )

### 2.0.8 ###
* Minor fixes for PHP 8.0+

### 2.0.7 ###
* Minor fixes

= 2.0.6 (November 26, 2020)
* Adding "display=swap" parameter to Google Fonts

= 2.0.5 (May 3, 2019)
* Fixed a problem with the footer links

### 2.0.4 (June 3, 2018) ###
* Minor fixes to comments form

### 2.0.3 (April 11, 2017) ###
* Updated TGM library to latest version - 2.6.1

### 2.0.2 (February 10, 2017) ###
* Fixed columns order on mobile devices (sidebars appear after main column with content)
* Multiple fixes in the header
* Multiple bug fixed

### 2.0.1 (May 8, 2016) ###
* Added TGM Plugin Activator in order to installed recommended plugins used by the theme easier
* Minor bug fixes

### 2.0 (March 26, 2015) ###
* Theme re-design and major updates, including many modifications.
* All files were modified

### 1.2.2-wpcom (October 1, 2012) ###
* Converted for use on WordPress.com

### 1.2.2 (December 13, 2011) ###
* An update for WP 3.3
* Files edited: header.php, style.css

### 1.2 (August 6, 2011) ###
* An important security fix: /scripts/timthumb.php has been updated to 2.0

### 1.1 (July 20, 2011) ###
* theme moved to new back-end interface of WPZOOM
* overall theme improvements, all files have been modified

### 1.0 (August 18, 2010) ###
* initial release
