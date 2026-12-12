#!/bin/bash
# Deploy Amatchless theme 3.33.0: fix on /services/ where the big outline card number (02, 08) sat on top of the
# "Explore ... →" link on the two wide cards (Custom Software & Web, Content, Social & Branding).
# The link now sits under the card copy, like on every other card. CSS only (site.css); no new pages. Run from the repo root.
#
# Deploys from main only, after the PR is merged, so nothing else merged since the last deploy is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-oafkdg
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.33.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.33.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "sx-wide:has(.sx-more)" wp-content/themes/amatchless/assets/css/site.css || { echo "main has no services card fix, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.32.0)"
echo "== Files that differ between live and main (expect functions.php, style.css, assets/css/site.css):"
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
echo "theme CSS version (expect ver=3.33.0): $(echo "$SVC_HTML" | grep -o 'site.css?ver=[0-9.]*' | head -1)"
echo "live CSS has the fix (expect 1): $(curl -s -A "$UA" "https://amatchless.com/wp-content/themes/amatchless/assets/css/site.css?ver=3.33.0" | grep -c 'sx-wide:has(.sx-more){display:grid')"
echo
echo "Then open https://amatchless.com/services/ on desktop and check cards 02 and 08: the number top right, the Explore link under the text."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
