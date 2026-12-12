#!/bin/bash
# Deploy Amatchless theme 3.34.0: GA4 click tracking for every link and button. Clicks that no other event covers
# now send link_click or button_click, and Services dropdown clicks send nav_click with nav_location=services_dropdown.
# JS only (site.js) plus the version bump; no new pages. Run from the repo root.
# Includes 3.33.0 (services card fix) if that is not live yet.
#
# Deploys from main only, after the PR is merged, so nothing else merged since the last deploy is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-m9d7l3
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.34.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.34.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "link_click" wp-content/themes/amatchless/assets/js/site.js || { echo "main has no link_click tracking, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.32.0 or 3.33.0)"
echo "== Files that differ between live and main (expect functions.php, style.css, assets/js/site.js, plus assets/css/site.css if 3.33.0 is not live):"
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
for p in / /services/ /contact/; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
SVC_HTML=$(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP")
echo "theme JS version (expect ver=3.34.0): $(echo "$SVC_HTML" | grep -o 'site.js?ver=[0-9.]*' | head -1)"
echo "live JS has link_click (expect 1 or more): $(curl -s -A "$UA" "https://amatchless.com/wp-content/themes/amatchless/assets/js/site.js?ver=3.34.0" | grep -c 'link_click')"
echo
echo "Then open https://amatchless.com/ with GTM Preview (or GA4 DebugView) and click the Services menu, a service in the dropdown and a text link."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
