Publish to GitHub (scaffold)
=================================

This folder contains `publish-to-github.sh`, a helper script that:

- Extracts an export archive (`.zip` or `.tar.gz`) created by `tools/export-static.php`.
- Copies the exported `dist/` content into a temporary clone of the target GitHub repository.
- Commits and pushes the changes to the specified branch (default `gh-pages`).

Usage
-----

Make the script executable:

```bash
chmod +x tools/publish-to-github.sh
```

Then run it with:

```bash
tools/publish-to-github.sh <archive-path> <repo-url> [branch]
```

Example:

```bash
tools/publish-to-github.sh export-netlify-2025...tar.gz git@github.com:username/repo.git gh-pages
```

Notes & Security
----------------
- This script performs `git` operations and will overwrite the branch contents. Use with care.
- Provide secure credentials (SSH key or PAT) to allow `git push`.
- This is a scaffold; test it on a throwaway repo/branch before using it on production.

If you want, I can adapt this script to create a GitHub Actions workflow that automatically publishes `dist/` when an export is created.

GitHub Actions option
---------------------

A workflow has been added at `.github/workflows/publish-dist.yml` that can publish `dist/` (or an exported archive committed alongside the repo) to the `gh-pages` branch.

How it works:
- It can be triggered manually (workflow_dispatch) or on push when files matching `dist/**` or `export-netlify-*` are added.
- If an `export-netlify-*.zip` or `export-netlify-*.tar.gz` is committed, the workflow will extract it and publish the extracted contents (or the `dist/` subfolder inside the archive).
- Otherwise it publishes the repo's `dist/` folder.

Notes:
- The workflow uses the built-in `GITHUB_TOKEN` to push to `gh-pages`. No extra secrets are required for a typical setup, but you can replace it with a Personal Access Token if you need elevated permissions.
- Test the workflow on a throwaway repo/branch first before using it on production.
