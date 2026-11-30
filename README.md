# joshishikhar.com.np

Personal portfolio of Shikhar Joshi. Plain static HTML/CSS/JS, no build step.

## Layout

```
site/                     ← everything that gets deployed
  index.html              ← home page (all sections)
  projects/*.html         ← one case-study page per portfolio project
  assets/css/
    theme-config.css      ← colour, type and spacing tokens
    main.css              ← EasyFolio template styles (avoid editing)
    enhancements.css      ← motion, typography, button/card polish
    site.css              ← section layouts, dark mode, case-study pages
  assets/js/
    main.js               ← template behaviour (nav, scrollspy, filters)
    enhancements.js       ← hero entrance + contact form (Web3Forms)
  assets/uploads/         ← your project and profile images
  robots.txt, sitemap.xml
_legacy/                  ← old PHP admin panel, template pages and docs (kept for reference, not deployed)
```

## Preview locally

Open `site/index.html` in a browser, or serve the folder:

```
npx serve site
```

## Contact form

The form posts to [Web3Forms](https://web3forms.com), which works on static hosting.

1. Create a free access key at web3forms.com using `joshishikhar05@gmail.com`.
2. In `site/index.html`, replace `YOUR_WEB3FORMS_ACCESS_KEY` with that key.

Until then the form shows a message asking visitors to email directly.

## Editing content

- **Text:** edit `site/index.html` directly.
- **New project:** add a card in the Portfolio section of `index.html`, copy one of `site/projects/*.html`, and add the URL to `site/sitemap.xml`.
- **Case studies:** each project page has a comment marking where to add *The problem*, *What I did* and *Outcome*.

## Deploy

Pushing changes under `site/` to `main` runs `.github/workflows/publish-dist.yml`, which publishes `site/` to the `gh-pages` branch.

## Credits

Based on the EasyFolio template by BootstrapMade (footer credit required by its free licence). Third-party licences are in `site/assets/vendor/licenses/` and `THIRD_PARTY.md`.
