#!/bin/bash
# Deploy Amatchless theme 3.36.0: page titles and meta descriptions retargeted to the Dec 2026 keyword research.
#  - inc/seo.php: new titles/descriptions for home, /services/, the service pages, /work/ and /careers/ (Yoast picks them up via its filters)
#  - Hero support lines: home ("digital marketing agency in India"), /google-meta-ads/ ("performance marketing agency"),
#    /business-consultancy/ ("business consultants")
# Includes 3.35.0 (PR #33) if that is not live yet. Clears the page cache and warms it. Run from the repo root.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-a6gqml
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /services/ /business-discovery-strategy/ /business-consultancy/ /custom-software-web/ /ai-automation/ /google-meta-ads/ /seo-aeo-geo/ /social-media-management/ /influencer-marketing/ /work/ /about/ /contact/ /blog/ /careers/"

# 0. Get main, and stop unless the 3.36.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.36.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
MAINV=$(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)
echo "== main is $MAINV (expect 3.36.0 or later)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.34.0 or 3.35.0)"
echo "== Files that differ between live and main (expect functions.php, style.css, inc/seo.php, front-page.php, page-google-meta-ads.php, page-business-consultancy.php, plus 3.35.0 files if not live):"
rsync -rcn --delete --exclude='.git' --exclude='._*' --exclude='.DS_Store' -i wp-content/themes/amatchless/ "$SRV:$LIVE/" | grep -v '^\.d' || true
read -p "Continue with backup and deploy? (y/N) " ok; [ "$ok" = y ] || exit 1

# 2. Backup on the server
STAMP=$(date +%Y%m%d-%H%M%S)
ssh -n "$SRV" "mkdir -p ~/theme-backups && cp -a ~/$LIVE ~/theme-backups/amatchless-$STAMP"
echo "Backup: ~/theme-backups/amatchless-$STAMP"

# 3. Deploy
rsync -rlptvz --delete --exclude='.git' --exclude='._*' --exclude='.DS_Store' wp-content/themes/amatchless/ "$SRV:$LIVE/"

# 4. Clear the page cache
ssh -n "$SRV" "cd ~/public_html && (wp cache flush || true) && rm -rf wp-content/cache/supercache/*"

# 5. Warm the cache and show each live title
for p in $PAGES; do
  html=$(curl -s -A "$UA" "https://amatchless.com$p")
  echo "$p  $(printf '%s' "$html" | grep -o '<title>[^<]*' | head -1 | sed 's/<title>//')"
done
echo
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
