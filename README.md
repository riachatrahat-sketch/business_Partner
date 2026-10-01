# Business Partner Live – WordPress Theme

Custom WordPress theme for [businesspartner.live](https://businesspartner.live): hire managed employees (video editors, appointment setters, closers and more) and grow your business.
Green + White brand, light and dark mode, smooth animations, and Elementor support.

**Version:** 2.5.0 · **Requires:** WordPress 6.0+, PHP 7.4+

## Install on WordPress

1. Download this repository as a ZIP (or zip the folder yourself). The folder inside the zip must be named `businesspartner-live`.
2. WordPress dashboard → **Appearance → Themes → Add New → Upload Theme** → choose the zip → **Install** (or **Replace active with uploaded**).
3. On first activation the theme creates all pages, the header and footer menus, and sets the Home page.

## What is inside

| Path | What it does |
| --- | --- |
| `style.css` | Theme header, design tokens (light + dark), base styles, header, footer, buttons, animations |
| `assets/css/pages.css` | Styles for each page and section |
| `assets/js/main.js` | Menu, light/dark toggle, scroll reveal, page transition, mouse and cursor effects, FAQ, pricing tabs |
| `assets/js/home.js` | Home hero mouse parallax |
| `assets/js/live-search.js` | Search on Careers, Clients and Projects |
| `front-page.php` | Home page |
| `page-templates/` | About, Services, Pricing (Hire Us), Hire Team, Start a Project, Contact, Careers, Clients, Projects and the 8 industry pages |
| `template-parts/` | Reusable sections (pricing, process, FAQ, CTA, industry page, …) |
| `inc/content.php` | Team roles, plans, process steps, FAQ, niches |
| `inc/industries.php` | Text for the 8 industry pages (Coaches, Healthcare, Education, Home Services, Agencies, Gyms, Real Estate, E-commerce) |
| `inc/customizer.php` | Settings in **Appearance → Customize → Business Partner Settings** |
| `inc/setup-content.php` | Creates pages and menus on activation; removes Blog from menus |
| `inc/elementor.php` | Elementor compatibility |
| `inc/post-types.php`, `inc/demo-data.php` | Projects, Clients and Jobs with sample data |

## Editing

- **Prices, plans, contact info, booking link, social links:** Appearance → Customize → Business Partner Settings
- **Logo:** Appearance → Customize → Site Identity
- **Menus:** Appearance → Menus
- **Colors:** the `:root` (light) and `:root[data-theme="dark"]` blocks at the top of `style.css`

See `readme.txt` for the full changelog.

## License

GPLv2 or later.
