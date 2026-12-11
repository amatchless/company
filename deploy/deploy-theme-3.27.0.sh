#!/bin/bash
# Deploy Amatchless theme 3.27.0: new /google-meta-ads/ service page (Google Ads & Meta Ads).
# The theme creates the Google & Meta Ads page on the first page load after deploy (pages option bumped to 6).
# Adds "Ads" to the header, "Google & Meta Ads" to the mobile menu and footer, a link from the Digital Marketing & Ads card
# on /services/, renames the enquiry form option "Digital marketing & ads" to "Ads management (Google & Meta)" (preselected on
# the new page), its own SEO title/description, and Service + FAQPage schema. Builds on 3.25.0 (SEO page). Run from the repo root.
# If another service page (3.26.0) is deployed first, update PREV to the commit that is live before running.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-mgzztr
PREV=6947295
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get the 3.27.0 code (main once the PR is merged, otherwise the PR branch)
git fetch origin main "$BRANCH"
if git merge-base --is-ancestor "origin/$BRANCH" origin/main; then git checkout main && git pull --ff-only; else git checkout -B "$BRANCH" "origin/$BRANCH"; fi
grep -q "Version: 3.27.0" wp-content/themes/amatchless/style.css || { echo "Not on 3.27.0, stopping."; exit 1; }

# 1. Safety check: the live theme should be 3.25.0 (commit $PREV)
rm -rf /tmp/amx-prev && mkdir -p /tmp/amx-prev && git archive "$PREV" wp-content/themes/amatchless | tar -x -C /tmp/amx-prev
echo "== Live files that differ from GitHub 3.25.0 (should be empty apart from ._ junk):"
rsync -rcn --delete --exclude='._*' --exclude='.DS_Store' -i "$SRV:$LIVE/" /tmp/amx-prev/wp-content/themes/amatchless/ | grep -v '^\.d' || true
echo "== Files this deploy changes:"
git diff --stat "$PREV" HEAD -- wp-content/themes/amatchless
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
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"   # first load creates the page
for p in / /services/ /business-consultancy/ /seo-aeo-geo/ /google-meta-ads/ /contact/ /about/ /work/ /blog/ /ai-automation/ /careers/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
ADS=$(curl -s -A "$UA" "https://amatchless.com/google-meta-ads/?amx=$STAMP")
echo "title: $(echo "$ADS" | grep -o '<title>[^<]*' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$ADS" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "form preselected (expect 1): $(echo "$ADS" | grep -o "selected='selected'>Ads management (Google &amp; Meta)" | wc -l)"
echo "header link on / (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP" | grep -o '/google-meta-ads/' | wc -l)"
echo
echo "Then open https://amatchless.com/google-meta-ads/ on desktop and phone, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
