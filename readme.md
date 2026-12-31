```
=== Sidcraft Page Builder ===
Contributors: sidcraft-page-builder
Tags: page builder, drag-and-drop, landing page, website builder, responsive
Requires at least: 6.9
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.14.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
```

```
A visual WordPress page builder with nested containers, CSS Grid, templates, a
design system, and responsive editing.
```

# `== Description ==` 

```
Sidcraft Page Builder is a visual page builder for WordPress. Design a page on a canvas, then
publish it the usual WordPress way. The editor has a unit library, desktop,
tablet, and mobile views, and a design system for colors, type, and reusable
parts.
```

```
Sidcraft Page Builder keeps its own document model, unit API, editor, CSS and JavaScript,
icon library, and REST endpoints. It stays out of the normal WordPress block
editor except for the Sidcraft Page Builder Template block and an **Edit with Sidcraft Page Builder**
launcher.
```

```
Start with the [Sidcraft Page Builder documentation](https://canvasly.pro/overview.html).
Unlock theme parts, shop units, popups, form logging, hosted payments, and AI
connectivity with **[Sidcraft Builder Pro](https://canvasly.pro/price.html)**.
```

# `### Create professional websites` 

```
- **[Visual drag-and-drop editor](https://canvasly.pro/blocks.html#how-to-
add)**: Build a page from the unit library. Search or filter by category, then
drop a unit into a Container, a Grid, or the page.
```

```
- **[Layout and style controls](https://canvasly.pro/settings.html)**:
Typography, spacing, sizing, borders, shadows, positioning, visibility, CSS
classes, custom CSS, ARIA attributes, and responsive settings. Image units add
size, link, lightbox, caption, alt text, object fit, and object position.
- **[Templates](https://canvasly.pro/shortcodes.html)**: Save a layout and place
it with `[sidcraft_page_builder_template id="42"]`, `[sidcraft_page_builder_template
title="Homepage hero"]`, the Sidcraft Page Builder Template block, the Template unit, or the
Sidcraft Page Builder Template sidebar widget.
```

```
- **[Free units](https://canvasly.pro/blocks.html)**: Layout, basic, media,
content, and advanced units, including Heading, Image, Button, Gallery, Video,
Tabs, Form, Price Table, and Collection Loop.
```

```
- **[Sidcraft Builder Pro](https://canvasly.pro/price.html#lite-vs-pro)**: Theme
Builder, theme units, popups, extra form fields, shop units when WooCommerce is
active, hosted payments, editor notes, and an AI connection with MCP.
```

# `= Key features =` 

```
- **[Design system](https://canvasly.pro/settings.html#design-system)**: Global
colors, typography, variables, classes, and components. Classes support base,
hover, focus, active, and focus-visible. Components expose properties and update
every instance. Site kits export and import settings, tokens, classes,
components, templates, and optional pages.
```

```
- **[Responsive design](https://canvasly.pro/overview.html)**: Edit desktop,
tablet, and mobile on the canvas. Extra breakpoints can be turned on under
Design System.
```

```
- **[CSS Grid](https://canvasly.pro/blocks.html#grid)**: Columns, rows, explicit
tracks, gaps, auto-flow, dense placement, outlines, and per-child span and
alignment. Drag an edge to resize; neighboring columns share the width.
- **Entrance and exit motion**: About 50 CSS presets, custom keyframes, and
viewport, load, hover, click, focus, and scroll-progress triggers. Timing, per-
```

```
breakpoint exclusions, reduced motion, and an editor preview are included. The
interaction script loads only when a document uses it.
```

```
- **Dynamic tags**: Post, author, site, user, archive, and term values, with
before, after, and fallback text. Previews resolve in the editor and on the
front end. [Sidcraft Builder Pro](https://canvasly.pro/price.html#lite-vs-pro) adds
request values, custom fields, ACF, and product price and SKU.
```

```
- **[History and revisions](https://canvasly.pro/blocks.html#context-menu)**:
Undo, redo, an action history you can jump through, WordPress revisions with a
canvas preview, and autosave recovery. Copy, paste, and paste-style work across
pages and tabs.
```

```
- **[Settings, roles, and tools](https://canvasly.pro/settings.html)**: General,
Integrations, Advanced, Performance, Tools, and Features. Units Manager and Role
Manager control which units each role can use. Maintenance and Coming Soon, per-
user Safe Mode, System Info, Replace URL, and rollback from stored plugin ZIPs
live under Tools. A **Duplicate** link on the post and page list and on the edit
screen copies an item with its design; the roles, status of the copy and title
suffix are set under General.
```

```
- **Developer surface**: REST routes under `sidcraft-page-builder/v1` with capability
checks and nonces. WP-CLI: `wp sidcraft-page-builder regenerate-css`, `flush-cache`,
`replace-url`, `import`, `export`, and `convert`.
```

```
- **Sticky, scroll, and page transitions
```

```
[Pro](https://canvasly.pro/price.html#lite-vs-pro)**: Stick to the top or
bottom, scroll opacity, slide, and scale, scroll snap, and page transitions.
- **[Theme Builder](https://canvasly.pro/blocks.html#pro-units)
```

```
[Pro](https://canvasly.pro/price.html#lite-vs-pro)**: Header, footer, single,
archive, search, 404, and section templates, with display rules.
```

```
- **[Popups](https://canvasly.pro/blocks.html#other-surfaces)
```

```
[Pro](https://canvasly.pro/price.html#lite-vs-pro)**: Open on load, scroll,
click, exit, or inactivity. A link can open a popup. Frequency uses a cookie set
by the site.
```

```
- **Forms [Pro](https://canvasly.pro/price.html#lite-vs-pro)**: Lite sends one
email. Pro adds number, date, radio, acceptance, and file fields, plus email,
redirect, webhook, a submissions log, and CSV export.
```

```
- **[WooCommerce](https://canvasly.pro/blocks.html#pro-units)
```

```
[Pro](https://canvasly.pro/price.html#lite-vs-pro)**: Product and product-
archive templates, product units, menu cart, and notices. Cart, checkout, and My
Account print WooCommerceâs own forms. Shop units load only while WooCommerce is
active.
```

```
- **[Hosted payments](https://canvasly.pro/price.html#lite-vs-pro) [Pro]
(https://canvasly.pro/price.html#plans)**: Stripe, PayPal, Square, Razorpay,
Mollie, and Authorize.net. Card data stays on the gateway.
```

```
- **[AI connection and MCP](https://canvasly.pro/ai-connectivity.html) [Pro]
(https://canvasly.pro/price.html#lite-vs-pro)**: Store a provider key and let an
agent read the layout through WordPress. Saving a page still requires a
WordPress user who can edit layouts.
```

```
- **Editor notes [Pro](https://canvasly.pro/blocks.html#other-surfaces)**: Notes
on a unit for people who can edit the page. Notes are not printed on the site.
- **Custom code, fonts, and icons [Pro](https://canvasly.pro/price.html#lite-vs-
pro)**: Site-wide snippets, uploaded font files, and extra icon sets. Lite
includes per-unit CSS, Google Fonts, and the icon manager.
```

# `= Free units =` 

```
The full list, with how to use each one, is on the [units
page](https://canvasly.pro/blocks.html).
```

# `**Layout**` 

```
- **Container**: The main box for a section. Semantic HTML tag, a link for the
whole container, background overlay, shape dividers, and self-hosted background
video. Container cannot be turned off.
```

```
- **Inner Section**: A nested layout region inside a Container.
- **Grid**: Rows, columns, tracks, gaps, and child placement.
```

# `**Basic**` 

- `**Heading**: A title, with a link and size presets.` 

- `**Text Editor**: Body text, with a drop cap and columns.` 

- `**TinyMCE Text Editor**: The WordPress visual editor.` 

- `**Button**: A link styled as a button, with sizes, icon placement, and alignment.` 

- `**Divider**: A rule, with patterns and optional text or an icon.` 

- `**Spacer**: Empty vertical space.` 

- `**Icon**: One icon from the Sidcraft Page Builder icon library.` 

- `**Icon List**: A list of items that each have an icon.` 

- `**Icon Box**: An icon, title, and text.` 

- `**Progress Bar**: A labeled bar with a value and inner text.` 

- `**Counter**: A number that can count up, with prefix and suffix.` 

- `**Alert**: A notice visitors can dismiss.` 

- `**Accordion**, **Toggle**, and **Tabs**: Stacked or tabbed panels, including FAQ schema on Accordion.` 

- `**Nested Tabs**, **Nested Accordion**, and **Nested Toggle**: Panels that hold any unit. On by default under Features.` 

- `**Social Icons**: Profile links with brand colors, shapes, and a grid.` 

- `**Star Rating**: Stars, including half stars.` 

- `**Testimonial**: A quote with the personâs details.` 

- `**Price Table**: A plan name, price, features, and button.` 

- `**Text Path**: Text that follows a path.` 

- `**Shortcode**: Runs any WordPress shortcode you paste.` 

- `**HTML** and **Code**: Custom markup, or a preformatted code block.` 

# `**Media**` 

- `**Image**: Media Library image, with lightbox, caption, alt text, and responsive sizing.` 

- `**Image Box**: An image with a title and text.` 

- `**Gallery**: Grid, masonry, or justified, with captions and hover effects.` 

- `**Image Carousel**: Slides to show, fade, autoplay, and captions.` 

- `**Video**: YouTube, Vimeo, Dailymotion, VideoPress, or a file you host.` 

- `**Audio**: A hosted file or an allowed oEmbed URL.` 

- `**SoundCloud**: A SoundCloud player.` 

# `**Content**` 

- `**Form**: Fields and one email action. reCAPTCHA runs when Form reCAPTCHA is on and both keys are saved.` 

- `**Read More**: A text link.` 

- `**Rating**: A score made of icons.` 

- `**Link in Bio**: A title, subtitle, avatar, and a list of links.` 

- `**Site Menu**: A WordPress menu. The same output is `[sidcraft_page_builder_nav]`. See [shortcodes](https://canvasly.pro/shortcodes.html).` 

- `**Menu Anchor**: A jump target. A sticky header can clear it with `--lbanchor-scroll-offset`. The matching shortcode is `[sidcraft_page_builder_anchor]`. - **Collection Loop**: Posts, custom types, or terms, with an item layout and numbered, previous-next, or load-more pagination.` 

# `**Advanced**` 

- `**Embed**: An allowed URL through WordPress oEmbed.` 

- `**Google Maps**: An address. With an API key and the Maps feature, it uses the Embed API.` 

- `**Sidebar** and **WordPress Widget**: A registered widget area, or one registered widget.` 

- `**Template** and **Component**: A saved template, or a reusable component. - **Flip Box**: A card with a front and a back.` 

- `**Login**: The WordPress login form.` 

# `### Faster pages` 

```
Sidcraft Page Builder prints CSS for the units a page uses, and it can write that CSS to
```

`files under `uploads/sidcraft-page-builder/css` with a hash in the file name. Details are under [Settings â` **�** `Performance](https://canvasly.pro/settings.html#performance) and [Settings â` **�** `Advanced](https://canvasly.pro/settings.html#advanced).` 

- `**External or inline CSS**: External files by default, or the same minified CSS printed on the page.` 

- `**Fonts**: Only the Google Font weights and styles a document uses, with `font-display` and optional self-hosting under `uploads/sidcraft-page-builder/fonts`. - **Unit cache**: HTML for units that do not use dynamic tags, with a time limit and a flush control.` 

- `**Images**: The first image uses `fetchpriority="high"`. Later images and background images can load lazily.` 

- `**Optimized markup**: An optional mode that drops an extra wrapper on simple units.` 

- `**Scripts**: A unitâs scripts and styles load only when that unit is on the page.` 

# `### Sidcraft Builder Pro` 


[Sidcraft Builder Pro](https://canvasly.pro/price.html) is a second plugin. It loads
only while Sidcraft Page Builder is active and at least version 0.12.73. Every annual plan
unlocks the same features. The plans differ by site count: [$59 for 1 site, $79
for 5, $129 for 25, and $199 for 100](https://canvasly.pro/price.html#plans).
Without a valid key, new Pro units are dropped on save.



**Pro content units** ([full list](https://canvasly.pro/blocks.html#pro-units)):

1. **Share Buttons**: Share the current page.` 

2. **Blockquote**: A styled quotation.` 

3. **Call to Action**: A prompt with a button.` 

4. **Animated Headline**: A headline that changes.` 

5. **Countdown**: A timer toward a date.` 

6. **Slides**: A slide deck.` 

7. **Nested Carousel**: Slides that hold other units.` 

8. **Media Carousel**: A carousel of media items.` 

9. **Table of Contents**: Links to headings on the page.` 

10. **Progress Tracker**: How far the visitor has scrolled.` 

11. **Hotspot**: An image with clickable points.` 

12. **Price List**: Named prices.` 

13. **Off-Canvas**: A panel that opens from the edge of the page.` 

14. **Floating Buttons**: Buttons that stay on the screen.` 

15. **Search**: A search box.` 

16. **Lottie**: An animation file.` 

17. **Video Playlist**: Several videos in one list.` 

18. **Code Highlight**: Code with highlighting.` 

19. **Nav Menu**: A Pro navigation menu, including a mega menu from a section template.` 

20. **Taxonomy Filter**: Filters a Collection Loop by taxonomy.` 

21. **Payment Button** and **Payment Form**: Hosted checkout. Tax and fees are under Sidcraft Page Builder â Payments.` 

22. **WPForms**: A published WPForms form, with its name and description optional. WPForms renders the form.` 


**Pro design units**


Each unit loads its own small CSS and JavaScript only on pages that use it.

1. **Dual Button**: Two buttons side by side, with an optional connector badge.
2. **Styled Text**: Display text with a gradient fill, outline stroke,
highlight, or marquee.

3. **Section Title**: A heading with an eyebrow line, subtitle, and decorative
separator.
4. **Promo Banner**: An image banner with an overlaid heading, text, and link.

5. **Service Grid**: Service cards with an icon or image, title, text, link, and a hover style.` 

6. **Logo Grid**: Client or partner logos as a grid or a continuous ticker. 7. **Team Grid**: Photo, name, role, short bio, and profile links, with bio alignment, color, and typography.` 

7. **Team Grid**: Photo, name, role, short bio, and profile links, with bio alignment, color, and typography.
8. **Process Steps**: Numbered steps with connectors, in a row or a column.
9. **Timeline**: A vertical timeline whose entries alternate sides and fade in
on scroll.
10. **Unfold**: Long text clipped to a set height with a fade and a Read more
toggle.
11. **Data Table**: A table from pasted CSV or pipe-separated rows, with
optional sorting and search.
12. **Chart**: Bar, line, and doughnut charts drawn as inline SVG, with an
accessible data table.
13. **Device Mockup**: A screenshot or video framed in a phone, tablet, laptop,
or browser window.
14. **Image Compare**: Before and after images with a draggable, keyboard-
accessible handle.
15. **Layered Images**: Stacked images with offsets, a float animation, and
scroll parallax.
16. **Image Reveal**: An image that wipes or curtains into view, with an
optional hover tilt.
17. **SVG Draw**: Draws the strokes of an SVG on scroll or on load.
18. **Morphing Blob**: A decorative shape that slowly morphs and can hold an
image.
19. **Shape Divider**: Wave, curve, tilt, triangle, zigzag, or clouds between
sections.
20. **Coupon Reveal**: A coupon code behind a button. A click reveals and copies
it.
```

```
**Pro interactive units**
```

```
1. **Content Switcher**: Toggle between two sets of content, such as monthly and
yearly pricing.
2. **Access Gate**: Shows its content only to logged-in visitors, chosen roles,
or visitors with a password. Locked content is never sent to the browser.
3. **Horizontal Scroll**: Pins its content and moves it sideways as the visitor
scrolls.
4. **Scroll Sequence**: Plays a numbered image sequence as the visitor scrolls.
5. **Dot Navigation**: Side dots that jump to page sections and highlight the
one in view.
```

```
6. **Radial Menu**: A floating round button that fans out a set of links.
7. **Mobile Bar**: An app-style bottom navigation bar on small screens.
8. **Custom Cursor**: A dot and trailing ring for the whole page or one
container. Touch screens and reduced motion keep the system cursor.
9. **Page Loader**: A full-screen loading overlay that removes itself after a
timeout.
10. **Filterable Gallery**: An image gallery with category filter buttons, in a
grid or masonry layout.
```

```
11. **Audio Playlist**: A styled audio player with a track list.
```

```
12. **Live Search**: A search box that suggests results while typing.
```

```
13. **Login & Register**: Login, registration, and lost-password forms in tabs,
handled by WordPress.
```

```
**Pro dynamic units**
```

```
1. **Post List**: Posts as a grid, a list, or a showcase with one large feature.
2. **Category Grid**: Taxonomy terms as cards or a list, with post counts and
optional images.
```

```
3. **Custom Field**: One custom field of the current or a chosen post, as text,
a link, an image, or a date.
```

```
**Pro theme units**
```

```
Use these inside [Theme Builder](https://canvasly.pro/blocks.html#pro-units)
templates so the text comes from the current page, post, or site.


1. **Site Logo**, **Site Title**, and **Site Tagline**` 

2. **Page Title** and **Post Title**` 

3. **Post Excerpt** and **Post Content**` 

4. **Post Info**` 

5. **Featured Image**` 

6. **Author Box**` 

7. **Post Navigation**` 

8. **Comments**` 

9. **Archive Title** and **Archive Posts**` 

10. **Breadcrumbs**` 

11. **Search Form**` 

12. **Sitemap**` 

# `**Pro shop units**` 

```
These load only while WooCommerce is active.
```

1. **Products** and **Archive Products**` 

2. **Product Title**, **Product Image**, **Product Price**, **Product Rating**, and **Product Stock**` 

3. **Product Meta**, **Product Short Description**, **Product Content**, and` 

- `**Product Data Tabs**` 

4. **Add To Cart**, **Product Related**, and **Product Upsells**` 

5. **Shop Notices** and **Menu Cart**` 

6. **Cart**, **Checkout**, **My Account**, and **Purchase Summary**` 

7. **Wishlist / Compare / Quick View Button** and **Wishlist / Compare Table**: Lists are kept in the visitor's browser, so pages stay cacheable.` 

8. **Order Tracking**: WooCommerce's order tracking form.` 

# `**More Pro features**` 

```
- **Display conditions**: Show or hide any unit by login status, user role, user
registration date, post author, categories, tags, page parent, featured image,
comment count, publish or modified date, current date, day of week, time of day,
or URL parameter. Rules combine with And or Or.
```

```
- **Loop item templates**: Design a Collection Loop item as a template, then
filter the loop with the Taxonomy Filter unit.
```

```
- **AI Assistant**: An assistant in the admin bar that uses your own provider
key. It can build pages and layouts, change core settings, run Site Health, and
manage plugins, themes, custom code, and ACF field groups, post types, and
taxonomies. Changes wait for approval.
```

```
- **MCP server and Abilities API**: External agents such as Claude Desktop,
Cursor, and VS Code use the same tools through MCP. Sidcraft Page Builder tools are also
registered as WordPress abilities.
```

```
- **AI access controls**: An optional read-only server inspector (off by
default) and a per-user switch to turn AI access off.
```

```
- **WP-CLI**: `wp sidcraft-builder-pro theme list`, `wp sidcraft-builder-pro theme clear-cache`,
and `wp sidcraft-builder-pro submissions export`.
```

```
Build the rest of the site with **[Sidcraft Page Builder
Pro](https://canvasly.pro/price.html)**.
```

# `= Security =` 

```
Sidcraft Page Builder checks WordPress capabilities on admin screens and REST routes,
validates nonces, and sanitizes and escapes stored content. SVG uploads go
through sanitization. reCAPTCHA secret keys are not sent to the browser. Pro API
keys are encrypted at rest, and the editor never receives them. See [AI
connectivity](https://canvasly.pro/ai-connectivity.html) for how provider hosts
and MCP tokens are limited.
```

# `= Accessibility =` 

```
Units use HTML you can label, including alt text, ARIA attributes, and semantic
tags on Container. The editor includes checks for common image, heading, and
button issues. Motion respects reduced-motion preferences. Menus from the Site
Menu unit expose an accessible name.
```

# `= Translations =` 

```
Sidcraft Page Builder ships a `sidcraft-page-builder` text domain (`languages/sidcraft-page-builder.pot`).
Editor strings can be translated with the usual WordPress translation tools. RTL
layouts follow the site language.
```

# `= Third-party services =` 

```
These run only when you turn the related feature on:
```

```
- **Google Fonts** load when a document uses a Google font family and self-
hosting is off. Googleâs [Terms of Service](https://policies.google.com/terms)
and [Privacy Policy](https://policies.google.com/privacy) apply. You can
download the files and serve them from the site under [Settings â Advanced]
(https://canvasly.pro/settings.html#advanced).
```

```
- **Google Maps** uses the Maps Embed API when you save an API key and enable
the Maps feature. Otherwise the map uses the public Google Maps iframe. The same
Google policies apply.
```

```
- **reCAPTCHA** (Google) runs on forms when Form reCAPTCHA is on and both keys
are saved.
```

```
- **oEmbed** uses WordPress `wp_oembed_get` for Video and Audio fallbacks, lone-
URL HTML units, and the Embed unit. Results are cached. Only allowed hosts are
requested.
```

```
- **Sidcraft Builder Pro AI providers** are called only when an administrator presses
Test connection on [AI Connection](https://canvasly.pro/ai-connectivity.html).
Supported hosts are OpenAI, Anthropic, Gemini, Azure OpenAI, Perplexity, Cursor,
Groq, Mistral, and DeepSeek. MCP traffic stays on your WordPress site and is not
forwarded to those providers.
```

# `= Related =` 

```
**[Sidcraft Builder Pro](https://canvasly.pro/price.html)**: Theme Builder, popups, shop
units, hosted payments, submissions, and AI connectivity (MCP). It does not
replace Sidcraft Page Builder.
```

```
Questions about install, settings, or a page that will not open: [Contact
support](https://canvasly.pro/support.html). Common answers are in the [FAQ]
(https://canvasly.pro/faq.html).
```

# `== Installation ==` 

- `= Minimum requirements =` 

- `WordPress 6.9 or greater` 

- `PHP 7.4 or greater` 

- `MySQL 5.7 or MariaDB 10.3 or greater` 

- `= Recommended =` 

- `WordPress 6.9 or greater, tested up to 7.1` 

- `PHP 8.1 or greater` 

```
Shop units appear only while WooCommerce is active. [Sidcraft Page Builder
Pro](https://canvasly.pro/installation.html) will not start if Sidcraft Page Builder is
missing, switched off, or older than 0.12.73.
```

- `= Installation =` 

`1. Install using **Plugins â Add New â Upload Plugin**, or place the plugin folder in `wp-content/plugins/`.` 

`2. Activate **Sidcraft Page Builder** on the Plugins screen.` 

`3. Open a page or post and choose **Edit with Sidcraft Page Builder**. The same link is in the admin bar.` 

`4. Drag units from the left library onto the canvas, then save. Publish or update the page in WordPress.` 

```
Step-by-step install for Sidcraft Page Builder and Sidcraft Builder Pro, including the license
screen, is in the [installation guide](https://canvasly.pro/installation.html).
Settings for post types, CSS, fonts, maps, and performance are in the [settings
guide](https://canvasly.pro/settings.html).
```

```
== Frequently Asked Questions ==
```

```
= How do I install Sidcraft Page Builder? =
```

```
From the WordPress dashboard go to Plugins â Add New â Upload Plugin, upload the
Sidcraft Page Builder zip, then Activate. You can also copy the plugin folder into `wp-
content/plugins/`. The [installation
```

```
guide](https://canvasly.pro/installation.html) covers Sidcraft Builder Pro as well.
```

# `= What does Sidcraft Page Builder require? =` 

```
WordPress 6.9 or later and PHP 7.4 or later. The plugin is tested up to
WordPress 7.1. Sidcraft Builder Pro also needs Sidcraft Page Builder 0.12.73 or newer.
```

- `= How do I edit a page? =` 

```
Open the page and choose **Edit with Sidcraft Page Builder**, or use the admin-bar link.
Posts and Pages work as soon as you activate the plugin. Other public types stay
off until you enable them under Sidcraft Page Builder â Settings â General.
```

# `= Where are the settings? =` 

```
[Sidcraft Page Builder â Settings](https://canvasly.pro/settings.html) covers post types,
maps, reCAPTCHA, CSS, fonts, performance, tools, and experiments. Colors, type,
and breakpoints are under Design System.
```

```
= Does Sidcraft Page Builder work with my theme and with Gutenberg? =
```

```
On the normal WordPress editing screen, Sidcraft Page Builder does not load its full editor.
The Sidcraft Page Builder Template block and the Edit with Sidcraft Page Builder launcher still appear.
You can turn off Sidcraft Page Builderâs default colors and fonts so the theme keeps those.
See the [FAQ](https://canvasly.pro/faq.html).
```

```
= Do I need to know how to code? =
```

```
No. The free unit library, templates, and design system cover a typical page.
Custom CSS, HTML, and the Code unit are there when you want them.
```

- `= Can I reuse a section on another page? =` 

```
Right-click a Container or Grid and choose Save as Template. Place it later with
the Template unit, `[sidcraft_page_builder_template id="42"]`, the Sidcraft Page Builder Template
block, or the Sidcraft Page Builder Template sidebar widget. Attributes are listed on the
[shortcodes page](https://canvasly.pro/shortcodes.html).
```

- `= Why is a unit missing from the library? =` 

```
Units Manager can disable a type or hide it from your role. Nested Tabs,
Accordion, and Toggle, Collection Loop, and Grid container can also be switched
off under Settings â Features. Shop units are absent unless WooCommerce is
```

```
active. Pro units are absent unless [Sidcraft Page Builder
Pro](https://canvasly.pro/price.html) has started.
```

```
= Will Sidcraft Page Builder slow down my site? =
```

```
CSS and scripts load for the units on the page. You can print CSS as external
files, cache non-dynamic unit HTML, lazy-load images, and self-host Google
Fonts. See [Performance](https://canvasly.pro/settings.html#performance).
```

- `= How do I move the site to a new address? =` 

```
Use Sidcraft Page Builder â Settings â Tools â Replace URL. Run Dry run first. The
replacement cannot be undone from that screen.
```

- `= What is the difference between Sidcraft Page Builder and Sidcraft Builder Pro? =` 

```
Sidcraft Page Builder is the free page builder: the visual editor, the free unit library, the
design system, entrance and exit motion, page templates, the collection loop,
and basic dynamic tags. [Sidcraft Builder Pro](https://canvasly.pro/price.html#lite-vs-
pro) adds Theme Builder, popups, shop units, hosted payments, extra form
actions, editor notes, and the AI connection. Every Pro plan includes the same
features.
```

```
= The editor looks broken. What should I try? =
```

```
Under Settings â Advanced, set Editor loader to Iframe. Under Settings â Tools,
turn on Safe mode for your account. Safe mode loads the editor without other
plugins and without the theme. More answers are in the
[FAQ](https://canvasly.pro/faq.html).
```

```
Does Sidcraft Page Builder work with other page builders? =
```

```
Sidcraft Page Builder is a standalone page builder and does not require any other builder. If
Elementor is installed and active on your site, Sidcraft Page Builder can:
```

```
* Import pages, posts and library templates that were built with Elementor into
new Sidcraft Page Builder documents. The original content is never changed or deleted.
```

```
* Show a theme header or footer built with Elementor correctly in the Sidcraft Page Builder
editor, by loading the stylesheets that your installed copy of Elementor already
provides.
```

```
Sidcraft Page Builder does not include, copy or redistribute any Elementor code, stylesheets
or images. It only references the files already installed on your site, and this
compatibility only applies while Elementor is active.
```

```
= Is Sidcraft Page Builder affiliated with Elementor? =
```

```
No. Elementor is a trademark of its respective owner. Sidcraft Page Builder is an independent
plugin and is not affiliated with, sponsored by or endorsed by Elementor or its
owner. The name is used only to describe compatibility.
```

- `= Where do I get help? =` 

```
Read the [documentation](https://canvasly.pro/overview.html) or [contact
support](https://canvasly.pro/support.html).
```

```
== Screenshots ==
```

`1. **Visual editor** - Unit library on the left, the page canvas in the center, and Content, Style, and Advanced on the right.` 

```
2. **Responsive editing** - Switch the canvas between desktop, tablet, and
mobile.
```

`3. **CSS Grid** - Place children in rows and columns, span cells, and resize by dragging an edge.` 

```
4. **Design system** - Global colors, typography, classes, variables, and
components.
```

```
5. **Templates** - Save a section and embed it with a shortcode, a block, a
unit, or a sidebar widget.
```

```
6. **Sidcraft Builder Pro** - Theme Builder, popups, shop units, and the annual plans.
```

```
== Changelog ==
```

# `= 0.12.113 =` 
* Fixed: A container (or any group background, border, or shadow) set to a Global Color showed in the editor but not on the live page: the page stylesheet printed the raw binding (`background-color:{{var:colors.primary}}`), which browsers ignore. Global Color bindings are now turned into their CSS variables (`var(--lb-color-primary)`) in group controls and, as a safety net, in the compiled page and global CSS. Existing pages pick up the fix on their next view; no re-save needed. This also brings back shape dividers that were drawn in a contrasting colour on top of that background.

# `= 0.12.112 =` 
* Changed: Autosave now runs silently in the background. The "An autosave is newer than the last save. Restore it?" browser dialog is gone; when a newer autosave exists, a small bar under the top menu offers Restore or dismiss.

# `= 0.12.111 =` 

```
* Added: Sidcraft Page Builder colour picker for every colour control, replacing the browser / Windows colour dialog (the one with the "Define Custom Colors >>" button). It has a saturation area, hue and opacity sliders, HEX / RGB / HSL format switch, a value box, Global Colors, preset and recent swatches, Clear and Eyedropper.
* Added: Colour values can be typed as HEX (#rgb, #rrggbb, #rrggbbaa), rgb()/rgba(), hsl()/hsla() or CSS colour names (tomato, transparent). The value is saved as typed, and Global Colors accept the same formats.
```

# `= 0.12.110 =` 

```
* Added: Style > Items on the Container and on every widget - Direction, Justify Content, Align Items, Gaps (column/row, linked, with unit) and Wrap, drawn as icon button groups like Elementor. All five are responsive; the device icon beside each label steps through breakpoints. Justify and Align icons turn with the chosen direction.
* Changed: Container Direction, Justify, Align, Wrap and Gap moved from Content > Layout to Style > Items. Saved pages keep their values; a Gaps value set in Items overrides the old Gap.
* Note: On widgets, Items makes the widget box a flex box and shows while Advanced > Display is Default or Flex.
```

# `= 0.12.109 =` 

```
* Removed: Leftover development files (tmp-slider-check.html, tmp-slider-check.png,
html_docs/_build_seo.py) from the release package.
```

# `= 0.12.108 =` 

```
* Fixed: WordPress Plugin Check errors â editor document JSON is printed with
wp_print_inline_script_tag(), Elementor source badges are passed through
wp_kses(), shortcode and Elementor frontend stylesheets are printed by core's
WP_Styles printer instead of hand-built link tags, and strip_tags() is replaced
with wp_strip_all_tags().
```

# `= 0.12.107 =` 

```
* Changed: A unit border with a Border Style but no Border Color now defaults to
white instead of the text colour (which drew a thick dark box). Set Border Color
to choose another colour. The Button unit keeps its existing behaviour.
```

# `= 0.12.106 =` 

```
* Added: Site Menu > Style > Menu Button: Text, Border, Hover Text, Hover
Background and Hover Border for the menu (dropdown / hamburger) button. Blank
hover values fall back to the menu Hover colour and the button Background.
* Added: Style > Button and Button Hover colours (text, background, border) for
Form, Login and Link in Bio buttons, and Hover Color / Hover Background / Hover
Border for Collection Loop pagination and Load More. Themes can no longer
recolour these buttons on hover.
```

```
* Fixed: Sliders showed a value of 0 at the far-left (minimum) position. On Text
Shadow X/Y and similar sliders that start at -50, the thumb sat at -50 while the
value was 0, so a small nudge saved -50 by accident (this caused a faded
duplicate of Site Menu text). A 0 value now sits at 0.
```

# `= 0.12.105 =` 

```
* Fixed: Site Menu button turned the theme's button colour (for example red) on
hover and after a click, instead of keeping its Background colour and switching
the text to the Hover colour. Themes that style every button on hover/focus no
longer override it, in the editor or on the saved page.
```

```
* Fixed: The same theme override affected other Sidcraft Page Builder buttons on hover/focus:
Tabs and Nested Tabs titles, the Alert close button, the Video play button,
Image Carousel arrows and dots, and Loop Grid arrows and dots. They now keep
their own colours.
```

# `= 0.12.104 =` 

```
* Fixed: Hover colours did not show in the editor canvas for Button, Heading,
Text Editor, Price Table and other units. The canvas draws these units with
inline colours, which outranked every :hover rule. Hover and focus rules now win
in the canvas; the saved page was not affected.
* Fixed: Site Menu "Hover" colour now also applies to the menu button (the "My
Menu" dropdown button and the mobile hamburger), in the editor and on the saved
page.
```

```
* Fixed: Social Icons "Hover Background" had no effect on the saved page or in
the editor; a more specific base rule kept the normal background.
* Fixed: When a container or unit was selected in the editor, its resize strips
sat on top of the content along its edges (menu links, an open dropdown, child
units) and blocked hover there. The strips now let the pointer through while it
is over content; the outer half of each strip and the corner squares still
resize.
```

# `= 0.12.103 =` 

```
* Fixed: Site Menu "Hover" colour (Style > Site Menu > Hover) had no effect in
the editor canvas or on the saved page; links always used the Site Settings link
hover colour (e.g. red). The global link colour rule outranked the Site Menu's
own rules. Site Menu, Icon, Icon Box and Image Box titles, Icon List, Heading
```

```
links, Testimonial names and Menu Anchor links now keep their own colours, and a
chosen Hover/Text colour is applied with node-level priority. Plain links in
text still use the Site Settings link colours.
```

```
* Fixed: Site Menu "Text" colour did not reach its links, and the open dropdown
list in the editor ignored it.
```

```
* Fixed: Site Menu colours given as rgba() or a global colour were dropped from
the saved page.
* Fixed: Heading "Text Color" now also colours a linked heading; Icon List "Text
Color/Hover" now reach linked items; Testimonial name colour reaches a linked
name.
```

# `= 0.12.102 =` 

```
* Fixed: "Reset to Default" in Effects sections worked only once. After the
first reset the button stayed greyed out and could not be clicked again until
the page was saved and reloaded, because the button state was set when the panel
was drawn and editing a value does not redraw the panel. The button is now
always active, and its "modified" look updates live as you change any Effects
value. Reset can be used any number of times, and each reset is its own undo
step.
```

# `= 0.12.101 =` 

```
* New: every Effects section in a unit's settings (Advanced > Effects, Motion
Effects, Transform, Layout & Effects, Border & Effects) has a "Reset to Default"
button in its header. It returns only that section's settings to the unit's
defaults, for all devices, in one undoable step. The button is greyed out while
the section is already at its defaults.
```

# `= 0.12.100 =` 

```
* Fixed: Advanced > Effects settings (Transform: Translate, Rotate, Scale, Skew,
Origin; CSS Filter; Transition; Blend Mode) now update the canvas live while you
drag or type. Previously they only appeared on the page after saving.
```

```
* Fixed: Effects are painted on the unit wrapper in the canvas, the same element
the live page styles, so the canvas matches the published page. Opacity is no
longer applied twice in the canvas.
```

```
* Fixed: a Translate value typed without a unit is read as px in the canvas, as
on the live page.
```

# `= 0.12.99 =` 

```
* Fixed: corrupted symbols in the editor. Icons such as the repeater drag
handle, duplicate and remove buttons, and the close button on the A11y, Assets,
Lock, Breakpoints and other popups showed mojibake (garbled letters instead of
the close "x"). The editor bundle had stored these symbols in a double-encoded
form. All 30 affected symbols are restored and stored as ASCII-safe escape
codes.
```

```
* Fixed: text encoding hardening. Every PHP, JS and CSS file stores symbols as
ASCII-safe escape codes or HTML entities, so no layer that guesses the wrong
encoding can corrupt them. Canvas and maintenance templates and all Sidcraft Page Builder
REST responses send an explicit UTF-8 charset. Text shortening uses UTF-8 aware
helpers so accented and non-Latin characters are never cut in half. A
documentation image that was saved in the wrong encoding is fixed.
```

```
* Fixed: Image Carousel canvas preview is now WYSIWYG. Arrows, dots, autoplay,
the Slide and Fade effects, animation speed, infinite loop and right-to-left
direction all work in the editor canvas, just as on the published page. Autoplay
pauses while the pointer is over the carousel so it can be edited.
```

```
* Fixed: Image Carousel showed only part of the first image, with the next slide
bleeding in. The carousel wrapper used the same CSS class as each slide, so it
picked up slide sizing.
```

```
* Fixed: after adding an image to the Image Carousel, the canvas now moves to
the new slide so it is visible right away.
```

```
* Fixed: Image Carousel slides show the saved image immediately in the canvas
instead of a grey placeholder.
```

```
* Fixed: on sites using Plain permalinks, the editor could not load media
details (image previews stayed grey) and some other editor requests failed with
404, because query strings were added with a second "?".
```

```
* Fixed: the Image Carousel Link option (None, Media File, Custom URL) was saved
as a web address such as "http://none", so Media File links, the lightbox and
custom slide links never worked. Pages saved with the old value are repaired
automatically.
```

```
* Fixed: Image Carousel dots no longer cover the captions. With captions, the
dots sit below them.
```

```
* Fixed: carousel images further along the slide track now preload once the
carousel is on screen, so the next slide never appears blank. The slide offset
is re-measured when images finish loading.
```

```
* Fixed: with "Pause on Hover" and "Pause on Interaction" both on, autoplay no
longer restarts when the pointer leaves after you used the arrows or dots.
```

```
* Fixed: the Fade effect shows the first slide immediately on page load instead
of starting blank.
* Fixed: the editor's brand menu shows the installed plugin version instead of a
fixed old number.
```

```
* Slide position labels ("1 of 3") are translatable.
```

# `= 0.12.96 =` 

```
* Fixed: slider value boxes in widget settings (including Site Menu style
controls, line height, letter spacing, and text shadow) no longer sit on top of
their sliders.
```

# `= 0.12.95 =` 

```
* Fixed: an inherited theme header logo (including Header Footer Elementor site-
logo widgets) could get clipped off the left edge of the canvas. The logo's
column had no width constraint from a local capture, so it rendered at the
source image's full size and pushed the header bar past the canvas.
```

```
* Fixed: a header logo using WordPress's native `loading="lazy"` attribute could
stay blank in the canvas, because the browser's "is this near the viewport"
check that native lazy-loading depends on never fires inside the canvas's
offscreen iframe. Captured header and footer images now always load immediately.
```

# `= 0.12.93 =` 

```
* Publish from the editor. Saving a draft page (a converted Elementor copy, a
page created with Add New Page, or any WordPress draft) now publishes it; the
Save button reads Publish until it does. Page Settings gains a Status control to
keep a page as a draft, submit it for review, or make it private.
```

```
* A save whose request body cannot be read (for example a payload the server
dropped) is refused with an error instead of being stored as an empty page.
Previously that emptied the document, so the editor fell back to previewing the
Elementor source and units added after the import disappeared.
```

```
* Save errors returned by the server are shown in the editor status text.
```

```
* Revision snapshots keep escaped quotes in the document JSON, so restoring a
revision with quoted text works.
```

# `= 0.12.86 =` 

```
* Converted Elementor pages open on the canvas. The editor no longer treats a
toolbar element as the translator, so canvas sizing keeps running, and the page
document is loaded from a JSON block instead of an attribute that large layouts
truncate.
```

# `= 0.12.80 =` 

```
* Plugin header name matches the readme title: Sidcraft Page Builder.
```

# `= 0.12.77 =` 

```
* Styles and scripts load through WordPress enqueue APIs, and only on the
screens that use them.
```

# `= 0.12.76 =` 

```
* The Sidcraft Page Builder dashboard shows the Sidcraft Builder Pro annual price table when Pro is
active.
```

# `= 0.12.74 =` 

- `Menu Anchor shows its target on the canvas and scrolls the page to that ID. A` 

```
sticky header can clear the target with the `--lb-anchor-scroll-offset` custom
property.
```

# `= 0.12.73 =` 

```
* Header & Footer theme templates open both regions on one canvas.
```

# `= 0.12.72 =` 

```
* Container and widget mouse resize: grab left, right, top, or bottom; adjacent
columns share width; size tooltip while dragging.
```

# `= 0.12.71 =` 

```
* PHPUnit (wp-env) tests for DocumentManager sanitization/migration, Style CSS
output and REST permissions, Playwright editor flows (add, drag, responsive,
save, undo, template insert), and a GitHub Actions CI workflow (Roadmap 7.7).
```

# `= 0.12.70 =` 

```
* WP-CLI commands (`wp sidcraft-page-builder regenerate-css`, `flush-cache`, `replace-
url`, `import`, `export`, `convert`) and an admin-bar Edit with Sidcraft Page Builder
node on the frontend and back end (Roadmap 7.6).
```

# `= 0.12.69 =` 

```
* Versioned upgrade framework (`Upgrades::run()` on plugin version change) with
background-batched document migrations, a rotating logger under
uploads/sidcraft-page-builder/logs, and admin notices for failed upgrades (Roadmap 7.4).
```

# `= 0.12.68 =` 

```
* Maintenance / Coming Soon mode (saved template, role exclusions, HTTP 503 vs
200), per-user Safe Mode (editor loads without other plugins or the theme),
System Info report + download, and plugin version rollback from stored ZIPs
(Roadmap 7.3).
```

# `= 0.12.67 =` 

```
* Element Manager and Role Manager: enable or disable each element, restrict
elements per role, usage counts, and role access of no access / content only /
full. Design-system saves use `sidcraft_page_builder_design` instead of `manage_options`
(Roadmap 7.2).
```

# `= 0.12.66 =` 

```
* Admin settings screens (General, Integrations, Advanced, Performance, Tools,
Features) with a single sanitized settings API, capability checks, REST
`/settings`, Maps/reCAPTCHA keys, experiments, and editor iframe loader (Roadmap
7.1).
```

# `= 0.12.65 =` 

```
* oEmbed via wp_oembed_get with a host allow-list and transient cache for Video
and Audio fallbacks, lone-URL HTML widgets, and a new Embed element (Roadmap
6.5).
```

# `= 0.12.64 =` 

```
* Elements declare `scripts()`/`styles()` WordPress handles; the renderer
enqueues only assets the page uses. `SidcraftPageBuilderFrontend.registerHandler(type,
fn)` runs for first paint and AJAX-inserted content (Roadmap 6.4).
```

# `= 0.12.63 =` 

```
* Element fragment cache for non-dynamic widgets (TTL and invalidation), lazy-
loaded background images below the first one, fetchpriority=high on the first
image with loading=lazy after, and an optional optimized-markup mode that
removes extra node wrappers (Roadmap 6.3).
```

# `= 0.12.62 =` 

```
* Weight-aware Google Fonts loading (only used weights and italic styles), a
font-display setting, preconnect hints, and optional local font hosting under
uploads/sidcraft-page-builder/fonts (Roadmap 6.2).
```

# `= 0.12.61 =` 

```
* External CSS files at uploads/sidcraft-page-builder/css (global.css and post-{id}.css)
with hash cache busting, a css_print_method setting (external or inline),
minification, and a Regenerate CSS tool (Roadmap 6.1).
```

# `= 0.12.60 =` 

```
* Replace URL tool on Sidcraft Page Builder â Tools (document JSON + CSS cache, dry
run). WordPress importer/exporter keeps JSON meta valid, and post-duplication
plugins copy Sidcraft Page Builder document data (Roadmap 5.4).
```

# `= 0.12.59 =` 

```
* Convert stored layout JSON into Sidcraft Page Builder documents: widget mapping table,
sections/columns â containers, responsive breakpoint keys, global color binds,
dry-run report, and a bulk tool on Sidcraft Page Builder â Tools (Roadmap 5.3).
```

# `= 0.12.58 =` 

```
* Template shortcode `[sidcraft_page_builder_template id=""]`, Gutenberg block
(`sidcraft-page-builder/template`) with picker and preview, Template widget, and a
WordPress sidebar widget (Roadmap 5.2).
```

```
* Embedded templates enqueue their CSS, fonts and frontend scripts, with
recursion protection and scoped selectors.
```

# `= 0.12.57 =` 

```
* Counter Number, prefix and suffix now update the canvas digits live while
editing settings.
```

# `= 0.12.56 =` 

```
* Interactions 2.0: about 50 CSS entrance/exit presets, custom keyframes,
viewport/load/hover/click/scroll-progress triggers, timing, per-breakpoint
exclusions, reduced-motion handling, and an editor preview (Roadmap 4.4).
```

```
* Schema 2.8 migrates the legacy single `interaction` setting into the per-node
`interactions` list.
```

# `= 0.12.55 =` 

```
* Collection Loop widget: query builder for posts/CPTs and terms, inline or
saved-template item layouts, grid/list, and numbers / previous-next / load-more
pagination (Roadmap 4.3).
```

```
* Term dynamic tags (name, description, URL, count) resolve inside a term loop.
```

# `= 0.12.54 =` 

```
* Dynamic tags no longer fatal when `Tag` is missing; the registry loads `class-
tag.php` from the same directory.
```

```
* The plugin no longer defines `SIDCRAFT_PAGE_BUILDER_DEV_MODE`, so a late `wp-
config.php` define is not a PHP 9 error.
```

# `= 0.12.53 =` 

```
* Dynamic tags framework: extensible registry, per-control toggle with
before/after/fallback, built-in post/site/user/archive tags, editor previews and
frontend resolution (Roadmap 3.8).
```

# `= 0.12.52 =` 

```
* Action-level History panel with jump-to for add, move, edit, delete and
related edits (Roadmap 3.5).
```

```
* Document snapshots are stored as WordPress revisions (legacy
`_sidsyn_document_revisions` meta is migrated). Preview a revision on the canvas
before restore. Autosave uses the WordPress autosave revision.
```

# `= 0.12.51 =` 

```
* Persistent editor clipboard in `localStorage` so Copy / Paste / Paste Style /
Copy All / Paste All work across pages and tabs (Roadmap 3.4).
```

```
* Clipboard payloads are schema-tagged and migrated on paste. Reset Style
remains on the context menu and shortcuts.
```

# `= 0.12.50 =` 

```
* Keyboard shortcuts are a complete, rebindable map (save, paste style,
navigator, responsive, library, history, preview, delete, Escape) with a cheat-
sheet dialog (`Ctrl+?`) (Roadmap 3.3).
```

```
* Finder (`Ctrl+E`) searches pages, templates, components, classes, settings
panels and editor actions.
```

# `= 0.12.49 =` 

```
* Code editor control (`code`) using WordPress CodeMirror (`wp.codeEditor`) for
HTML, CSS and JS (Roadmap 3.2).
```

```
* HTML and Code elements, element Custom CSS, page Custom CSS, and Global Class
CSS use the code editor.
```

# `= 0.12.48 =` 

```
* Visual group controls: slider with unit switcher, typography, border,
background (classic/gradient/video/slideshow + overlay), box/text shadow, CSS
filters, transform, transition, linked dimensions, choose icon groups, and gaps
(Roadmap 3.1).
```

```
* Free-text transform, filter, background gradient, text shadow and transition
values migrate to structured objects (document schema 2.6).
```

# `= 0.12.47 =` 

```
* Site kit export/import: ZIP packages of site settings, design tokens, theme
style, classes, components, saved templates and optional pages with media, using
merge or replace (Roadmap 2.4).
```

```
* Tools screen under Sidcraft Page Builder and a Kit tab in Site Settings. REST
endpoints at `/sidcraft-page-builder/v1/kit`.
```

# `= 0.12.46 =` 

```
* Site Settings Layout tab: content width, widgets space, page title selector,
default template, site identity (WordPress title/tagline/logo/favicon), global
lightbox, and site background (Roadmap 2.3).
```

```
* Identity fields read and write WordPress core options. Lightbox captions can
use alt, caption, or title.
```

# `= 0.12.45 =` 

```
* Theme Style in Site Settings: site-wide defaults for body text, H1âH6, links
(normal/hover), buttons, images and form fields, compiled into the global CSS
and previewed live on the canvas (Roadmap 2.2).
```

```
* Color fields in Theme Style can bind to global color tokens.
```

# `= 0.12.44 =` 

```
* Custom post type support: an enabled-post-types setting (default Posts and
Pages) replaces hard-coded `post`/`page` checks so any public CPT can be edited
with Sidcraft Page Builder (Roadmap 1.4).
```

```
* "Edit with Sidcraft Page Builder" now appears on every enabled post type's list table
and in the block editor.
```

# `= 0.12.43 =` 

```
* Editor JavaScript is now built from ES modules under `src/editor/` with
esbuild (`npm run build`). The bundled `assets/js/editor.js` is still shipped so
the plugin runs without Node.
```

```
* No editor behaviour change: this is a source split and build step only
(Roadmap 0.5).
```

# `= 0.12.28 =` 

```
* Widget depth: Accordion / Toggle (multi-item, icons, FAQ schema), Tabs
(vertical, alignment, styles), Alert (dismiss), Video (YouTube / Vimeo /
Dailymotion / VideoPress / self-hosted, overlay, lightbox, aspect ratio),
Counter (count-up animation), Progress (styles, inner text), Divider (patterns,
text / icon), Icon and Icon Box (stacked / framed views), Image Box, Icon List
(inline, dividers), Social Icons (brand colours, shapes, grid), Star Rating
(SVG, half stars), Testimonial, Heading (link, size presets), Text (drop cap,
columns), Button (sizes, icon placement, alignment), Image Carousel (slides-to-
show, fade, autoplay, captions), Gallery (captions, hover effects), SoundCloud
```

```
(visual mode, player toggles).
```

```
* Container: semantic HTML tag, whole-container link, background overlay with
blend mode, top / bottom shape dividers, self-hosted background video.
```

```
* WordPress Widget: choose any registered widget from a list; Sidebar picks from
registered widget areas.
```

```
* Editor: element-aware select options, icon picker for every icon control,
media picker for every image control, live previews for all widgets, frontend
stylesheet loaded in the canvas, legacy single-panel Accordion / Toggle
documents migrate to the items list.
```

```
* Frontend: script now loads whenever a page uses a script-driven widget; button
colours / borders apply to the button itself instead of its wrapper.
= 0.12.27 =
```

```
* Element library: right-click on an element card again shows Add to Favorites /
Remove from Favorites (the panel re-binding layers were dropping the listener).
* Image: visible resize handles now sit on the picture itself (right edge,
bottom edge, corner). The image resizes live while dragging, keeps its aspect
ratio (Shift on the corner stretches freely), shows its size, and saves % of the
container (or px if the width was already px) for the current device.
```

# `= 0.12.26 =` 

```
* Frontend: a saved image width is now applied once (it was applied to both the
wrapper and the image); per-device {desktop,tablet,mobile} width/height values
now output their desktop value, so resizing on Tablet/Mobile no longer drops the
Desktop width.
```

```
* Grid: a plain number in Rows (e.g. 3) now produces that many rows on the
frontend; responsive gap values no longer collapse to 1px.
```

```
* Asset cache-busting version now follows the plugin version.
```

# `= 0.10.0 =` 

```
* Production Feature Depth release: Atomic element library, responsive design
controls, typography/design controls, dynamic content bindings, design-system
import/export, template library improvements, native form element, richer
accessibility and editor workflows, and expanded Grid/media/WordPress
integration foundations.
```

# `= 0.9.6 =` 

- `Fixed isolated-canvas navigation caused by Button/Link activation.` 

- `Editor Buttons now render as non-navigating editing controls.` 

- `Added capture-phase navigation guards for anchors and interactive elements.` 

- `Prevented Enter/Space activation from navigating the editor iframe.` 

# `= 0.9.2 =` 

```
* Fixed isolated editor iframe mounting so the canvas is populated after each
render.
```

- `Restored drag-and-drop from the Elements panel into the iframe canvas.` 

- `Restored node selection, nesting, reordering, duplicate/delete handles and context-menu behavior inside the iframe.` 

- `Added element type metadata to canvas nodes for reliable drop targeting.` 

# `= 0.8.4 =` 

- `Element library single-click no longer inserts elements. Double-click inserts an element by click, while drag-and-drop inserts exactly once.` 

# `= 0.9.1 =` 

- `Added an isolated editor iframe canvas so theme/editor CSS cannot directly contaminate the editing surface.` 

- `Expanded responsive sizing, spacing, visibility and breakpoint-aware frontend CSS.` 

- `Expanded Grid with explicit tracks, dense auto-placement, auto rows/columns and per-child placement controls.` 

- `Added a reusable universal control layer for layout, effects, interactions,` 

```
accessibility and advanced attributes.
```

```
* Added registered WordPress sidebar discovery, Media Library
metadata/srcset/sizes support and richer image delivery.
```

```
* Added component versioning, exposed-property metadata and instance override
propagation.
```

```
* Expanded Global Classes with pseudo-state CSS and usage tracking; expanded
Variables and Design System export.
```

- `Expanded Template Library with duplicate/delete workflows and document schema` 

```
2.1 migrations.
```

```
* Added accessibility audit, context menu, element handles, icon manager, site
navigation, performance/asset manager and collaboration lock heartbeat.
```

```
* Added server-side autosave recovery, revision restoration, import/export and
asset cache invalidation foundations.
```

# `= 0.9.0 =` 

```
* Added deeper Image content, media, lightbox, caption, accessibility, styling
and responsive controls.
```

```
* Added advanced CSS Grid tracks, dense auto-flow, grid outline, and per-child
placement/span controls.
```

```
* Added document schema 2.0, JSON import/export, and recovery autosave
snapshots.
```

- `Added responsive breakpoint manager and registered WordPress sidebar selection.` 

- `Improved reduced-motion behavior and frontend image rendering.` 

# `= 0.10.1 =` 

- `Complete Font Awesome Free icon library integration with searchable family filters (Solid, Regular, Brands), SVG previews, and custom SVG support.` 

- `Icon, Icon Box, Icon List, and Button icon rendering now use real SVG icon artwork instead of text identifiers.` 

- `Google Fonts catalog integrated into Style > Typography & Design > Font Family with 1,600+ supported Google font names.` 

- `Selected Google Fonts are loaded on demand in the editor and frontend.` 

# `= 0.10.2 =` 

- `Fixed Style > Typography > Font Family so the Google Fonts selector is populated directly in the editor.` 

- `Added a native dropdown containing the bundled Google font family catalog.` 

- `Fixed Google Fonts CSS2 URL construction for selected fonts.` 

# `= 0.10.3 =` 

- `Fixed Style > Typography > Font Family so the primary control is a native Google Fonts dropdown.` 

- `Populates the selector from Sidcraft Page Builder's bundled Google Fonts catalog without requiring a network request to display the font list.` 

```
* Selecting a font updates the document and loads the selected Google Font for
the editor preview.
```

- `Added an explicit editor asset version bump to reduce stale browser/cache loading after upgrades.` 

# `= 0.10.4 =` 

- `Fixed Font Family initialization so new Heading/Text elements immediately show Default in a real Google Fonts dropdown.` 

- `Corrected plugin version constant and asset versioning to 0.10.4.` 

# `= 0.10.6 =` 

- `Added a native WordPress-powered "TinyMCE Text Editor" element.` 

- `Uses WordPress editor/TinyMCE assets via wp_enqueue_editor() and wp.editor.initialize().` 

- `Double-clicking the element opens a stable TinyMCE editing dialog; singleclick continues to select the element.` 

- `Rich HTML is stored in the Sidcraft Page Builder document and rendered as frontend HTML after WordPress sanitization.` 

- `Added a focused Content panel action, TinyMCE toolbar, and editor lifecycle cleanup.` 

# `= 0.11.0 =` 

```
* Added Atomic Design System 2.0 with richer Global Classes, Variables and
Components workflows.
```

```
* Global Classes now support editable base/hover/focus/active/focus-visible
declarations, inheritance, descriptions, assignment, usage visibility and
reliable frontend propagation.
* Variables now support built-in design tokens plus custom token groups and CSS
custom property output.
```

- `Added CSS-first class assignment and token references such as {{var:colors.primary}}.` 

```
* Components now support source editing, structure editing, exposed properties,
per-instance overrides, versioning, duplication, deletion and automatic
propagation to all instances.
```

- `Design System import/export now includes classes, variables, components, global settings and atomic metadata.` 

- `Atomic metadata expanded and integrated into the document model and editor.` 

# `= 0.11.1 =` 

```
* Completed Atomic Design System 2.1 workflows for Classes, Variables,
Components, exposed properties, propagation, inheritance, CSS-first styling and
design-system import/export.
* Added editor-side component previews and synchronized component structure
editing.
```

```
* Added custom variable deletion and typed exposed component properties.
```

- `Improved TinyMCE Text Editor Duplicate/Delete controls for readability and accessibility.` 

# `= 0.11.4 =` 

```
* Fixed TinyMCE Text Editor initialization with a native TinyMCE fallback and
clearer diagnostics.
```

- `Added Page > Add New Page workflow that creates a draft and opens it directly in Sidcraft Page Builder instead of the WordPress block editor.` 

# `= 0.11.5 =` 

- `Fixed TinyMCE Text Editor action binding after Settings panel re-renders.` 

- `Fixed WordPress Dashboard Pages > Add New to open directly in Sidcraft Page Builder instead of the block editor.` 

- `Added safe draft-page creation for dashboard page creation.` 

# `= 0.11.9 =` 

- `Isolates native WordPress post/page Gutenberg screens from Sidcraft Page Builder runtime hooks.` 

- `Adds a safe Edit with Sidcraft Page Builder launcher after the native editor renders.` 

# `= 0.8.1 =` 

- `Core feature-depth and stabilization release.` 

- `Expanded responsive controls, typography, spacing, borders, shadows, positioning and advanced attributes.` 

- `Added Grid, global classes, variables, reusable components, favorites, icon library, template library UI and site navigation.` 

- `Added revision browser/restore UI, interaction triggers, accessibility checks and frontend asset improvements.` 

- `Expanded Gallery, Carousel, Button, Image, Heading, Text, Icon, Icon Box, Video, Accordion, Tabs and Social controls.` 

- `Requires WordPress 6.9 or later and PHP 7.4 or later.` 

- `= 0.8.0 =` 

- `Stabilization and feature-depth release toward Core feature parity.` 

```
* Expanded responsive controls, typography, spacing, sizing, borders, shadows,
positioning, visibility and advanced attributes.
```

```
* Added Grid depth, legacy Inner Section compatibility, global classes,
variables, components, favorites and site navigation.
```

```
* Expanded icon library, template library UI, revision browser, gallery
lightbox, carousel controls and interaction behavior.
```

- `Added accessibility helpers and performance-conscious frontend asset handling.` 

```
== Upgrade Notice ==
```

# `= 0.12.107 =` 

```
Borders with a style but no colour now default to white instead of a dark box.
```

# `= 0.12.106 =` 

```
Adds button hover colours to Site Menu, Form, Login, Link in Bio and Collection
Loop, and fixes sliders that showed 0 at the minimum position.
```

# `= 0.12.105 =` 

```
Stops themes from recolouring the Site Menu button and other Sidcraft Page Builder buttons on
hover (for example turning them red).
```

# `= 0.12.104 =` 

```
Fixes Hover colours not showing in the editor canvas, adds Hover to the Site
Menu button, and fixes Social Icons hover background.
```

# `= 0.12.103 =` 

```
Fixes Site Menu Hover/Text colours being overridden by the global link colour,
and the same bug in other units with links.
```

# `= 0.12.102 =` 

```
Fixes "Reset to Default" in Effects sections so it can be used repeatedly
without saving and reloading.
```

# `= 0.12.101 =` 

```
Adds a "Reset to Default" button to the Effects settings of every unit.
```

# `= 0.12.100 =` 

```
Effects settings (Transform, CSS Filter, Transition, Blend Mode) now preview
live in the canvas.
```

# `= 0.12.99 =` 

```
Fixes corrupted symbols in the editor and makes the Image Carousel work in the
canvas: arrows, dots, effects and autoplay. Also fixes Link and Lightbox saving.
```

# `= 0.12.74 =` 

```
Menu Anchor now shows its jump target on the canvas and supports a scroll offset
for sticky headers.
```

