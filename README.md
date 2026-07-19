# Noralk Companies — Corporate Website

Premium, multi-page corporate website for **Noralk Companies**, parent brand of
**Noralk Global Services Limited** and **Noralk Engineering Services Limited**.

## Project structure

```
noralk-website/
├── index.html          # Home — hero, stats, about teaser, companies, why choose,
│                       #   industries, testimonials, partners, CTA
├── about.html          # About — mission, vision, values, timeline, certifications
├── companies.html      # The two companies (with #global-services / #engineering-services anchors)
├── services.html       # All services + Well Engineering accordion + FAQ
├── projects.html       # Project portfolio (CMS-ready placeholders) + industries served
├── hse.html            # Health, Safety & Environment + certifications
├── contact.html        # Contact form, map placeholder, office info
├── css/
│   └── main.css        # Full design system (colors, type, components, responsive)
├── js/
│   └── main.js         # Nav, scroll reveal, counters, accordions, slider, back-to-top
└── assets/
    └── img/
        ├── logo-color.png   # Full-color logo (light backgrounds)
        ├── logo-white.png   # White logo (dark backgrounds — hero nav, footer)
        └── favicon.svg
```

## Design tokens (css/main.css `:root`)

| Token | Value | Use |
|---|---|---|
| `--navy` | `#0B1F3A` | Primary brand color |
| `--royal` | `#1D5FD1` | Royal-blue accents |
| `--orange` | `#FF8C00` | CTAs and highlights |
| `--mist` | `#F5F7FA` | Light-gray section backgrounds |
| Fonts | Manrope (headings), Inter (body) | Loaded from Google Fonts |

## Running it

It's a static site — open `index.html` in a browser, or serve locally:

```
python3 -m http.server 8000    # then visit http://localhost:8000
```

Deploy by uploading the folder to any static host (Netlify, Vercel, GitHub Pages,
cPanel `public_html`, etc.). No build step required.

## Before launch — checklist

- [ ] Replace placeholder phone numbers, street address, and WhatsApp number
      (`wa.me/...` link in every page's floating button) in `contact.html` and the footer.
- [ ] Wire the contact form to a backend or form service (Formspree, Basin, your own
      API). The submit handler is `submitForm()` in `js/main.js` — currently a demo.
- [ ] Replace the Google Map placeholder in `contact.html` with a real embed iframe.
- [ ] Swap stock photography for company photography. Current images are freely
      licensed via Wikimedia Commons (hotlinked through
      `commons.wikimedia.org/wiki/Special:FilePath/...`). If you keep any, retain the
      attribution note in the footer; for production, download the images into
      `assets/img/` and self-host them.
- [ ] Replace sample partner names, testimonials, and project cards with real content.
- [ ] Update `og:url` / canonical URLs once the domain is live, and add a
      `sitemap.xml` + `robots.txt`.

## Extending toward a CMS

Pages share identical header/footer markup and one stylesheet, so the site ports
cleanly into any templating system (Astro, Eleventy, Next.js, WordPress theme):
each `<section>` is self-contained, styled by reusable component classes
(`.service-card`, `.company-card`, `.proj-card`, `.acc-item`, etc.), and the
project cards on `projects.html` are structured exactly like typical CMS entries
(name, client, location, services, status).
