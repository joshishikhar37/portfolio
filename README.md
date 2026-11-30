# joshishikhar.com.np

Portfolio of Er. Shikhar Joshi. Plain static HTML, CSS and JS: no framework, no build step.

## Layout

```
site/                       everything Netlify deploys
  index.html                home page
  projects/*.html           one page per project
  thanks.html, 404.html     form fallback and not-found page
  assets/css/style.css      all styles
  assets/js/site.js         header, hero entrance, contact form
  assets/Er-Shikhar-Joshi-Resume.pdf
  assets/uploads/portfolio/ project artwork
tools/check-site.mjs        CI checks: links, SEO, sitemap, form, facts
tools/facts.json            resume facts that must stay on the site
netlify.toml                publish dir, redirects, caching
_legacy/                    old PHP admin and template files (not deployed)
```

## Preview locally

```
npx serve site
```

## Contact form

Handled by Netlify Forms (no keys needed). Submissions appear in the Netlify dashboard under Forms.

## Editing content

- **Text:** edit `site/index.html`.
- **New project:** add an item to the Selected work list, copy one of `site/projects/*.html`, and add its URL to `site/sitemap.xml`.
- **Resume changes:** replace `site/assets/Er-Shikhar-Joshi-Resume.pdf` and update `tools/facts.json` so CI checks the new facts.

## Deploy

Changes go through a pull request. CI must pass (branch protection on `main`), Netlify builds a deploy preview, and merging to `main` deploys the live site.

## Credits

Design and code are custom. Fonts: Source Serif 4 and Schibsted Grotesk (Google Fonts, SIL Open Font License).
