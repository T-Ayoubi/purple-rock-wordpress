# Purple Rock homepage: design spec and content structure

Source: Figma frame "PR - Homepage", 1920 x 11008, read from the Figma inspector.
The file has one desktop frame in English. Tablet, mobile, Arabic and the language switcher are not designed.

## Tokens

| Token | Value |
|---|---|
| Purple (main) | `#613D97` |
| Purple (light, buttons and accents) | `#8C63E4` |
| Purple (deep, gradients) | `#542E8C` |
| Ink | `#171717` / `#000000` |
| Lavender (intro band) | `#613D97` at 10% |
| Lavender (active arrow button) | `#EFECF5` |
| Muted label | `#000000` at 55% |
| Footer links | `#000000` at 60% |
| Page margin | 30px |
| Column starts at 1920 | 30, 503, 976, 1448 |
| Header | 86px high, white at 40%, background blur 35, fixed on scroll |

## Type

| Use | Design | Size / line height / tracking |
|---|---|---|
| Hero | Sofia Pro Semi Bold, uppercase | 160 / 141 / -3% |
| Section heading | Sofia Pro Semi Bold | 64 / 72 / -2% |
| Stat number | Sofia Pro Regular | 128 / 122 / -1% |
| Team name | Sofia Pro Semi Bold | 44 / 100% / -2% |
| Card heading | Sofia Pro Semi Bold | 36 / 100% |
| News heading | Sofia Pro Bold | 36 / 38 |
| Testimonial | Sofia Pro Regular | 36 / 48 / -2% |
| Link row | Sofia Pro Semi Bold | 20 / 28 / -2% |
| Lead text | Sofia Pro Regular | 20 / 26 |
| Nav, footer links | Sofia Pro Regular | 18 / 26 |
| Body | Sofia Pro Regular | 16 / 22 |
| Button | Sofia Pro Medium | 16 / 100% |
| Small label, counter | IBM Plex Mono Regular, uppercase | 14 |

### Font decision

- Sofia Pro is a paid font. Replacement: **Outfit** (free), self-hosted.
  - "Dedicated security experts" at 64px and -2% tracking: about 753px in the design (measured from a screenshot), 740px in Outfit 600.
  - Start headings near weight 560 and tracking -1.2%, then tune against the design.
- Labels: **IBM Plex Mono** (free), same as the design.
- Arabic: **IBM Plex Sans Arabic** (free) for headings, body and labels. Plex Mono has no Arabic. No negative tracking on Arabic text, and looser line height.
- Record the substitution in the README.

## Sections

Y is the approximate start in the 1920 frame.

| # | Section | Y | Main content | Interaction |
|---|---|---|---|---|
| 0 | Header | 0 | Logo, 4 links, "Let's Talk" button, language switcher (added) | Sticky with blur, mobile menu |
| 1 | Hero | 86 | 4-line headline, 2 gradient pills standing in for the "U" in SECURITY and the "O" in SOLUTIONS, 8 icon badges, network background | Pills grow in, badges float |
| 1b | Hero bar | 1019 | Discover Our Work, Scroll, Our Certifications | Smooth scroll |
| 2 | Intro band | 1087 | Label, heading with purple words, text, round "Learn More" button | Reveal |
| 3 | Services slider | 1573 | Number, title, image, text; first card is wide (915px), others 442px | Slider, "01 / 07" |
| 4 | Who we are | 2285 | Image, heading, button, rich text with links, 2 link rows | Reveal, arrow hover |
| 5 | Team slider | 3253 | Greyscale photos; active one in colour on a purple gradient with name and role | Centred slider |
| 6 | Case studies | 4162 | Heading, text, button, 2 small images and 1 large | Slider, "01 / 05" |
| 7 | Testimonials | 5065 | Quote, logo, company, person, image | Slider with 2 arrows |
| 8 | Clients | 5641 | Heading, 4 gradient bars with faces, text, button, 6 logos | Bars grow in, logo row moves on small screens |
| 9 | Stats (dark) | 6432 | 100+ Clients, 20+ Business Partners, 35+ Team Members, 10+ Years | Count up, columns drop in |
| 10 | Our story (dark) | 7734 | Heading, text, 2 link rows, Dubai image | Reveal |
| 11 | Certification | 8742 | Heading, SIRA and MCC logos | Reveal |
| 12 | Latest news | 9185 | Purple title card, 3 cards with title, excerpt, tag | Slider, "01 / 05" |
| 13 | Get in touch | 9792 | Heading, button, email, phone, social links | Hover |
| 14 | Footer | 10450 | Logo, 2 addresses, 5 columns, copyright, legal links, back to top | Back to top |

## Content structure (ACF Free and Polylang Free)

| Content | Stored as |
|---|---|
| Headings, text, buttons, images for each section | ACF fields on the Home page, one tab per section, one Home page per language |
| Services (7) | Post type `pr_service` |
| Team | Post type `pr_team` |
| Case studies (5) | Post type `pr_case_study` |
| Testimonials | Post type `pr_testimonial` |
| Client logos | Post type `pr_client` |
| News (5) | Normal posts and categories |
| Stats (4), certifications (2), client faces (4), link rows | Fixed ACF groups, because the design has a set number |
| Header and footer menus | WordPress menus, one set per language |
| Footer addresses, contact details, social links | ACF fields on the Home page, in a "Footer and contact" tab |

- Post types and image sizes live in a small plugin, so content survives a theme change.
- ACF field groups are saved as JSON in the theme.
- Purple words in headings: the editor wraps them in a simple marker, and the theme outputs a safe `<span>`.

## Points to note in the README

- Spelling slips in the design: "Lean More", "Customer Experinece", "Instgram". Corrected on the site.
- The design shows 3 of 7 services. The footer lists exactly 7 service names, so those are used. Missing images and text are placeholders.
- The design shows 3 of 5 news cards. Case studies show 3 images under a "01 / 05" counter, with no titles. The rest are placeholders.
- The "Customer Experience" card carries text about Wi-Fi problems. Kept as designed.
- The page shows two email addresses: `info@purplerock.com` and `hello@purplerockdubai.com`. Kept as designed.
- The copyright line says 2025. Kept editable.
- The language switcher is not in the design. It goes in the header beside "Let's Talk".
- Arabic hero: the two pills replace Latin letters, which cannot work in Arabic. They will sit between words instead.
