#!/bin/bash
# Deploy Amatchless theme 3.29.0: the new /business-discovery-strategy/ service page.
# The page is created in WordPress on first load (amatchless_section_pages() hash marker). Goes live with it: the
# template, SEO title/description, Service + FAQPage schema, the footer link and the "Explore discovery & strategy"
# link on the Business Discovery card on /services/. The header is unchanged (the Services dropdown comes later).
# Run from the repo root.
#
# Other service pages are being built in parallel and touch the same files, so this deploys from main only, after
# the PR is merged: main then holds every page merged so far, and nothing live is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-4e80g0
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.29.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.29.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "amatchless_discovery_faqs" wp-content/themes/amatchless/functions.php || { echo "main has no discovery page, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (3.28.0 when this was written; a later page may have shipped since)"
echo "== Files that differ between live and main (check nothing unexpected is in the list, apart from ._ junk):"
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

# 5. Verify (the first request creates the page)
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
for p in / /services/ /business-discovery-strategy/ /business-consultancy/ /ai-automation/ /contact/ /about/ /work/ /blog/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
BD=$(curl -s -A "$UA" "https://amatchless.com/business-discovery-strategy/?amx=$STAMP")
echo "title: $(echo "$BD" | grep -o '<title>[^<]*' | head -1)"
echo "H1: $(echo "$BD" | grep -o 'Know exactly where to take your business' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$BD" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "Service schema (expect 1): $(echo "$BD" | grep -o '"name":"Business Discovery & Strategy"' | wc -l)"
echo "form preselected (expect 1): $(echo "$BD" | grep -o "selected='selected'>Business discovery &amp; strategy" | wc -l)"
echo "discovery call CTAs (expect 4+): $(echo "$BD" | grep -o 'Book a free discovery call' | wc -l)"
echo "/services/ links to the page (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP" | grep -o 'Explore discovery' | wc -l)"
echo
echo "Then open https://amatchless.com/business-discovery-strategy/ on desktop and phone, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
