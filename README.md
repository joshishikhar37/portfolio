# joshishikhar.com.np

Personal portfolio of Shikhar Joshi. Plain static HTML/CSS/JS, no build step.

## Layout

\
## Preview locally

Open `site/index.html` in a browser, or serve the folder:

```
npx serve site
```

## Contact form

Handled by Netlify Forms (no keys needed). Submissions appear in the Netlify dashboard under Forms.

## Editing content

- **Text:** edit `site/index.html` directly.
- **New project:** add a card in the Portfolio section of `index.html`, copy one of `site/projects/*.html`, and add the URL to `site/sitemap.xml`.
- **Case studies:** each project page has a comment marking where to add *The problem*, *What I did* and *Outcome*.

## Deploy

Changes go through a pull request. CI must pass (branch protection), Netlify builds a deploy preview, and merging to main deploys the live site.

When the resume changes, update tools/facts.json and replace site/assets/Er-Shikhar-Joshi-Resume.pdf.

## Credits

Design and code are custom. Fonts: Source Serif 4 and Schibsted Grotesk (Google Fonts, OFL).
