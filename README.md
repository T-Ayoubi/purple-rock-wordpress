# Purple Rock: WordPress homepage (English and Arabic)

A custom WordPress theme built from the Figma homepage. No page builder. All homepage content is editable with Advanced Custom Fields, and every text has an Arabic translation with a right-to-left layout.

**Live site:** https://wealthy-mistyrose-grouse-38.hostingersite.com ([Arabic](https://wealthy-mistyrose-grouse-38.hostingersite.com/ar/))

The site runs on my own Hostinger server and uses a temporary Hostinger domain for this assessment.

## Required plugins

| Plugin | Purpose | Source |
| --- | --- | --- |
| Advanced Custom Fields (free) | Homepage and item fields | WordPress.org |
| Polylang (free) | Translations and language switcher | WordPress.org |
| Yoast SEO (free) | Titles, descriptions, share images, sitemap and structured data | WordPress.org |
| Wordfence Security (free) | Firewall, malware scan and login protection | WordPress.org |
| Purple Rock Core | Content types: services, team, case studies, testimonials, clients | `wp-content/plugins/purplerock-core` |
| Purple Rock Demo Content (optional) | Imports the design's content and images in both languages | `wp-content/plugins/purplerock-demo` |

Tested with WordPress 7.2 and PHP 8.3. Requires WordPress 6.5 and PHP 8.0 or newer.

## Installation

1. Copy `wp-content/themes/purplerock` and both folders in `wp-content/plugins` into a WordPress site. To get ZIP files for the upload screens instead, run `npm install` in the theme folder once, then `./build-zips.sh`.
2. Install and activate **Advanced Custom Fields**, **Polylang** and **Yoast SEO**. **Wordfence** is recommended on a live site and needs its own free license.
3. In **Languages**, add English (`en_US`, default) and Arabic (`ar`).
4. Activate **Purple Rock Core**, then the **Purple Rock** theme.
5. Activate **Purple Rock Demo Content** and run **Tools > Purple Rock demo**. It creates the pages, items, menus, images and homepage SEO texts in both languages, and sets the homepage. Running it again restores the original content and overwrites edits made to it. Deactivate it when you are done.

The ACF field groups load by themselves from `acf-json/` in the theme.

## Editing content

- **Homepage texts, images and links:** Pages > Home (English) or Pages > الرئيسية (Arabic). There is one tab for each section, plus the header and footer.
- **Services, team, case studies, testimonials, clients:** each has its own menu in the dashboard. The Order field sets the position.
- **News:** the latest standard posts.
- **Menus:** Appearance > Menus, one per language.
- **SEO:** the Yoast SEO box below the fields of each homepage holds its title, description and share image.

Two markers work inside headings: `*word*` colours a word purple. In the hero title, `{u}` puts a gradient pill over that letter and `{}` places a pill between words.

## Structure

```
wp-content/
├── plugins/
│   ├── purplerock-core/      Content types (kept outside the theme)
│   └── purplerock-demo/      Content importer, texts (JSON) and images
└── themes/purplerock/
    ├── acf-json/             Field groups
    ├── assets/               Compiled CSS and JS, fonts, icons
    ├── inc/                  PHP, one file per concern
    ├── languages/            Arabic interface strings
    ├── page-templates/       Homepage template
    ├── src/css, src/js       Sources, one file per section or feature
    └── template-parts/       Section and component markup
```

To change styles or scripts:

```bash
cd wp-content/themes/purplerock
npm install
npm run watch   # or: npm run build
```

Animations use GSAP (ScrollTrigger, SplitText). Sliders are small custom modules with swipe, keyboard and right-to-left support. Visitors who prefer reduced motion get a still page.

## SEO

- Each language has its own title, description and share image, set in Yoast SEO.
- `hreflang` tags link the two languages, and English is the default (`x-default`). Polylang adds them, and the theme adds the default.
- One `h1` for each page. Images with meaning have a text description in the page's language.
- Yoast SEO adds the structured data (organization, website, page) and the sitemap at `/sitemap_index.xml`. News posts use their excerpt as description. Author and date archives are turned off.
- **The demo site is hidden from search engines on purpose** (Settings > Reading). On the real domain, untick that option. Yoast SEO then adds the canonical address too.

## Assumptions and decisions

- **Font:** the design uses Sofia Pro, a paid font. Outfit is the closest free match. Arabic uses IBM Plex Sans Arabic. All fonts are served from the theme.
- **ACF Free has no repeater field.** Lists that can grow are content types, which also makes each item translatable on its own.
- **Responsive layouts:** only the desktop was designed, so tablet and mobile layouts are my interpretation. The layout scales down to 1024 px, then changes structure at 1023 px and 767 px.
- **Language switcher:** not in the design. It sits next to "Let's Talk".
- **Arabic hero:** Arabic letters are joined, so the pills sit between words and not over letters.
- **Placeholder content:** the design does not show every slide. These items are placeholders: the texts of services 3 to 7, three team members, two case studies, one testimonial and two news posts.
- **Links:** only the homepage was requested. Menu links go to its sections, and social and legal links are placeholders.
- **Copy:** small spelling and grammar mistakes in the design were corrected. The two different email domains and the 2025 copyright year were kept as designed.

## AI tools and workflow

I led this project and used AI tools to finish it faster. I made the main decisions, gave the direction and checked the result.

**My part**

- Studied the brief and chose the approach: a custom theme, Polylang for the two languages, and ACF Free with custom code where it has no matching field.
- Set up the hosting and the WordPress site, and chose the plugins, including Yoast SEO and Wordfence.
- Set the requirements for the build: project structure, clean and secure code, smooth animations, responsive layouts, and DeepL as the base for the Arabic.
- Checked the code structure after it was written.
- Reviewed the Arabic text and tested both languages on a phone and in Safari.

**Where AI saved time**

- **Claude Code (Anthropic):** writing the code from my direction, reading measurements from the Figma file, testing in the browser, the basic SEO setup and drafting this README.
- **DeepL:** the first Arabic translation. Claude helped edit it and drafted the Arabic SEO texts and image descriptions.
