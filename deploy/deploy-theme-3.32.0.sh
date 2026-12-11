#!/bin/bash
# Deploy Amatchless theme 3.32.0: the header's Services dropdown.
# The eight service pages move off the top-level nav into one "Services" item: a two-column panel on desktop
# (hover, click or keyboard) and a tap-to-expand group in the mobile menu, with "All services overview" linking /services/.
# Also: /llms.txt gets a "Service pages" section listing all eight service pages.
# No new pages, so WordPress creates nothing. Run from the repo root.
#
# Deploys from main only, after the PR is merged, so nothing else merged since the last deploy is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-1ko2yn
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.32.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.32.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "amatchless_nav_services" wp-content/themes/amatchless/functions.php || { echo "main has no Services dropdown, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV"
echo "== Files that differ between live and main (expect header.php, functions.php, style.css, site.css, site.js, inc/llms.php):"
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

# 5. Verify
for p in / /services/ /business-discovery-strategy/ /business-consultancy/ /custom-software-web/ /ai-automation/ /google-meta-ads/ /seo-aeo-geo/ /social-media-management/ /influencer-marketing/ /contact/ /about/ /work/ /blog/ /careers/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
HOME_HTML=$(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP")
echo "theme CSS version (expect ver=3.32.0): $(echo "$HOME_HTML" | grep -o 'site.css?ver=[0-9.]*' | head -1)"
echo "Services button (expect 1): $(echo "$HOME_HTML" | grep -o 'id="navDdBtn"' | wc -l)"
echo "dropdown service links (expect 8): $(echo "$HOME_HTML" | grep -o 'class="nav-dd-link"' | wc -l)"
echo "mobile Services group (expect 1): $(echo "$HOME_HTML" | grep -o 'id="mmServices"' | wc -l)"
echo "llms.txt service pages heading (expect 1): $(curl -s -A "$UA" "https://amatchless.com/llms.txt?amx=$STAMP" | grep -c '^## Service pages')"
echo
echo "Then open https://amatchless.com/ on desktop (hover Services, Tab/Enter/Escape) and on a phone (menu > Services)."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
