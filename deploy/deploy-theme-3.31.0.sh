#!/bin/bash
# Deploy Amatchless theme 3.31.0: the new /influencer-marketing/ service page.
# WordPress creates the page on first load (it is in amatchless_section_pages()). Also goes live: SEO title/description,
# Service + FAQPage schema, the footer link and the "Explore influencer marketing" link on the /services/ card.
# The header is left alone on purpose: a nav restructure follows once all the new service pages are merged.
# Run from the repo root.
#
# Other service pages are being built in parallel and touch the same files, so this deploys from main only, after
# the PR is merged: main then holds every page merged so far, and nothing live is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-75h747
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.31.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.31.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "amatchless_influencer_faqs" wp-content/themes/amatchless/functions.php || { echo "main has no influencer marketing page, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV"
echo "== Files that differ between live and main (the influencer page files, plus anything else merged since the last deploy):"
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

# 5. Verify (the first request lets WordPress create the new page)
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
for p in / /services/ /influencer-marketing/ /social-media-management/ /contact/ /about/ /work/ /blog/ /careers/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
IM=$(curl -s -A "$UA" "https://amatchless.com/influencer-marketing/?amx=$STAMP")
echo "title: $(echo "$IM" | grep -o '<title>[^<]*' | head -1)"
echo "H1: $(echo "$IM" | grep -o 'Influencer marketing that sells' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$IM" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "Service schema (expect 1): $(echo "$IM" | grep -o '"name":"Influencer Marketing"' | wc -l)"
echo "form preselected (expect 1): $(echo "$IM" | grep -o "selected='selected'>Influencer marketing" | wc -l)"
echo "strategy call CTAs (expect 4+): $(echo "$IM" | grep -o 'Get a free influencer strategy call' | wc -l)"
echo "/services/ links to the page (expect 1): $(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP" | grep -o 'Explore influencer marketing' | wc -l)"
echo
echo "Then open https://amatchless.com/influencer-marketing/ on desktop and phone, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
