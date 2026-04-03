# WordPress Developer Assessment — Full Brief

## Project Context

This is a job assessment for a **WordPress Developer position**. The goal is to convert a Figma design into a fully functional custom WordPress theme.

- **Figma Template:** https://www.figma.com/community/file/1314076616839640516
- **Theme folder:** `reaganmahinay/`
- **Environment:** WPLocal on Windows 11
- **Deadline:** 3 days from start (assessment received ~2026-04-03)

---

## Assessment Evaluation Criteria (priority order)

1. **Design Fidelity** — Match the Figma layout, typography, colors, spacing as closely as possible
2. **Functionality** — Responsive layout, working navigation, forms, hover effects, interactive elements
3. **Code Quality** — Clean, readable, well-commented PHP/CSS/JS; WordPress best practices
4. **Performance & SEO** — Minified assets, optimized images, lazy loading, meta tags, alt attributes
5. **UX** — Intuitive navigation, accessibility (WCAG), mobile-first approach
6. **Creativity** — Small enhancements beyond the Figma spec are welcome

---

## Technical Requirements

### Theme Structure (must-haves)
- `style.css` — Theme header
- `index.php` — Main template
- `functions.php` — Enqueue scripts/styles, register menus, CPTs, widget areas
- `header.php` — Reusable header partial
- `footer.php` — Reusable footer partial
- `page.php` — Default page template
- `single.php` — Single post template (if blog exists)
- `archive.php` — Archive template (if blog exists)
- `404.php` — Error page
- `sidebar.php` — Sidebar partial (if applicable)
- `template-parts/` — Reusable component partials

### WordPress Best Practices
- Use `get_template_part()` for reusable components
- Enqueue all CSS/JS through `wp_enqueue_scripts` hook in `functions.php`
- Use `wp_nav_menus` for navigation
- Use the WordPress Loop for blog posts
- Use `wp_head()` and `wp_footer()` in header/footer
- Support Custom Post Types (CPT) and ACF where content needs flexibility
- Use `esc_html()`, `esc_url()`, `esc_attr()` for output escaping (security)

### Responsiveness
- Mobile-first CSS approach
- Breakpoints: mobile (<768px), tablet (768px–1024px), desktop (>1024px)
- Use CSS media queries; avoid JS for layout

### SEO
- `<title>` via `wp_title()` or `wp_head()` with Yoast/RankMath (or manual)
- Meta description via `wp_head()` hook
- Semantic HTML5 elements (`<header>`, `<main>`, `<nav>`, `<footer>`, `<article>`, `<section>`)
- All images must have descriptive `alt` attributes

### Performance
- Minify/combine CSS and JS where possible
- Use `loading="lazy"` on images
- Avoid render-blocking scripts (use `defer` or `async`)
- Use optimized image formats (WebP preferred)

### Accessibility
- Sufficient color contrast
- Keyboard navigable
- ARIA labels on interactive elements
- Skip-to-content link

---

## Pages to Replicate (from Figma)

Replicate ALL pages in the Figma template. Common pages typically include:
- Home
- About
- Services / Portfolio
- Blog / News (if present)
- Contact
- Any inner/detail pages

---

## Deliverables Checklist

- [ ] Functional WP site running locally (WPLocal)
- [ ] All Figma pages replicated
- [ ] Fully responsive (mobile/tablet/desktop)
- [ ] Source code pushed to GitHub repository
- [ ] 1–2 page documentation (development process, tools, plugins used)
- [ ] Live demo URL or local setup instructions

---

## Development Notes

- This is a **stress test** — quality and progress matter more than 100% completion
- Prioritize: Home page fidelity → Navigation → Responsiveness → Inner pages
- ACF plugin should be installed in WPLocal for flexible field management
- Keep commits clean with meaningful messages
- Comment non-obvious code blocks
