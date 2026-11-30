#!/usr/bin/env bash
# publish-to-github.sh
# Scaffold script to extract the latest export archive and push the contents of `dist/` to a GitHub repository/branch.
# WARNING: This script will perform git operations and may overwrite history on the specified branch.
# Use with care and provide proper credentials (SSH key or configured git credentials).

set -euo pipefail
ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT_DIR"

ARCHIVE=${1:-}
REPO_URL=${2:-}
BRANCH=${3:-gh-pages}
TMP_DIR="$(mktemp -d)"

if [[ -z "$ARCHIVE" ]]; then
  # pick latest archive
  ARCHIVE_FILE=$(ls -1t export-netlify-* 2>/dev/null | head -n1 || true)
  if [[ -z "$ARCHIVE_FILE" ]]; then
    echo "No export archive found in project root. Run tools/export-static.php first or provide an archive path."
    exit 1
  fi
  ARCHIVE="$ARCHIVE_FILE"
fi

if [[ -z "$REPO_URL" ]]; then
  echo "Usage: $0 [archive-path] <repo-url> [branch]"
  echo "Example: $0 export-netlify-2025...tar.gz git@github.com:username/repo.git gh-pages"
  exit 1
fi

echo "Using archive: $ARCHIVE"
echo "Repo: $REPO_URL"
echo "Branch: $BRANCH"

echo "Extracting archive to temporary folder: $TMP_DIR"
case "$ARCHIVE" in
  *.zip)
    unzip -q "$ARCHIVE" -d "$TMP_DIR"
    ;;
  *.tar.gz|*.tgz)
    tar -xzf "$ARCHIVE" -C "$TMP_DIR"
    ;;
  *)
    echo "Unsupported archive format. Provide .zip or .tar.gz"
    exit 1
    ;;
esac

# If the archive contains a top-level 'dist/' folder, use it; otherwise use root
if [[ -d "$TMP_DIR/dist" ]]; then
  PUBLISH_DIR="$TMP_DIR/dist"
else
  PUBLISH_DIR="$TMP_DIR"
fi

# Clone target repo into temp dir
CLONE_DIR="$(mktemp -d)"

echo "Cloning repository into $CLONE_DIR"
if ! git clone --depth 1 --branch "$BRANCH" "$REPO_URL" "$CLONE_DIR" 2>/dev/null; then
  echo "Branch $BRANCH may not exist; creating a new orphan branch"
  git clone --no-checkout "$REPO_URL" "$CLONE_DIR"
  cd "$CLONE_DIR"
  git checkout --orphan "$BRANCH"
  git rm -rf . || true
else
  cd "$CLONE_DIR"
fi

# Copy files into clone dir
rsync -a --delete "$PUBLISH_DIR/" "$CLONE_DIR/"

# Commit and push
git add .
if git diff --staged --quiet; then
  echo "No changes to publish. Exiting."
  exit 0
fi

git commit -m "chore: publish static export $(date -u +%Y-%m-%dT%H:%M:%SZ)"

echo "Pushing to $BRANCH"
git push origin "$BRANCH"

echo "Publish complete."

echo "Cleaning up"
rm -rf "$TMP_DIR"
rm -rf "$CLONE_DIR"
