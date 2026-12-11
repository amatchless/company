#!/bin/bash
# Deploy Amatchless theme 3.28.0: the rebuilt /ai-automation/ service page.
# The page already exists in WordPress, so nothing is created; the template, SEO title/description, Service + FAQPage
# schema, "Automation" header link, mobile menu/footer order, Services page links and the "AI automation" form
# option go live. Run from the repo root.
#
# Other service pages (3.25.0 to 3.27.0) are being built in parallel and touch the same files, so this deploys
# from main only, after the PR is merged: main then holds every page merged so far, and nothing live is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-nkpn0i
PREV=f86fb0f   # live before this deploy: theme 3.26.0 (main after PR #24; 3.25.0 and 3.27.0 included)
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.28.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.28.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "amatchless_automation_faqs" wp-content/themes/amatchless/functions.php || { echo "main has no AI automation page, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expected Version: 3.26.0, commit $PREV)"
if [ "$LIVEV" != "Version: 3.26.0" ]; then read -p "Live is not 3.26.0. Continue anyway? (y/N) " v; [ "$v" = y ] || exit 1; fi
echo "== Files this deploy changes (git, $PREV to main):"
git diff --stat "$PREV" HEAD -- wp-content/themes/amatchless
echo "== Files that differ between live and main (should match the list above, apart from ._ junk):"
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
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
for p in / /services/ /ai-automation/ /business-consultancy/ /contact/ /about/ /work/ /blog/ /careers/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
AA=$(curl -s -A "$UA" "https://amatchless.com/ai-automation/?amx=$STAMP")
echo "title: $(echo "$AA" | grep -o '<title>[^<]*' | head -1)"
echo "H1: $(echo "$AA" | grep -o 'AI automation that saves your team' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$AA" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "Service schema (expect 1): $(echo "$AA" | grep -o '"name":"AI Automation"' | wc -l)"
echo "form preselected (expect 1): $(echo "$AA" | grep -o "selected='selected'>AI automation" | wc -l)"
echo "audit CTAs (expect 4+): $(echo "$AA" | grep -o 'Book a free automation audit' | wc -l)"
echo "/services/ links to the page (expect 2): $(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP" | grep -o 'Explore AI automation' | wc -l)"
echo
echo "Then open https://amatchless.com/ai-automation/ on desktop and phone, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
