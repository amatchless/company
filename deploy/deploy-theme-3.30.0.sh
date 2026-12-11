#!/bin/bash
# Deploy Amatchless theme 3.30.0: the new /custom-software-web/ service page.
# The page is created in WordPress on the first page load after deploy (the section-pages marker is a hash of the page
# slugs, so the new slug triggers it). Goes live: the template, SEO title/description, Service + FAQPage schema, the
# footer link, the "Explore custom software & web" link on the Services page and the form preset. The header is not
# changed: a nav restructure follows once all the service pages are merged. Run from the repo root.
#
# Other service pages are being built in parallel and touch the same files, so this deploys from main only, after the
# PR is merged: main then holds every page merged so far, and nothing live is dropped.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-2hv1rk
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get main, and stop unless the 3.30.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.30.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "amatchless_web_faqs" wp-content/themes/amatchless/functions.php || { echo "main has no Custom Software & Web page, stopping."; exit 1; }
MAINV=$(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)
echo "main is theme $MAINV"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (3.28.0, 3.29.0 or 3.31.0 expected: other service pages ship in parallel)"
case "$LIVEV" in
  "Version: 3.28.0"|"Version: 3.29.0"|"Version: 3.31.0") ;;
  *) read -p "Live is $LIVEV, not 3.28.0, 3.29.0 or 3.31.0. Continue anyway? (y/N) " v; [ "$v" = y ] || exit 1 ;;
esac
echo "== Files that differ between live and main (expect the 3.30.0 files, plus any merged page not yet deployed):"
rsync -rcn --delete --exclude='.git' --exclude='._*' --exclude='.DS_Store' -i wp-content/themes/amatchless/ "$SRV:$LIVE/" | grep -v '^\.d' || true
read -p "Continue with backup and deploy? (y/N) " ok; [ "$ok" = y ] || exit 1

# 2. Backup on the server
STAMP=$(date +%Y%m%d-%H%M%S)
ssh -n "$SRV" "mkdir -p ~/theme-backups && cp -a ~/$LIVE ~/theme-backups/amatchless-$STAMP"
echo "Backup: ~/theme-backups/amatchless-$STAMP"

# 3. Deploy
rsync -rlptvz --delete --exclude='.git' --exclude='._*' --exclude='.DS_Store' wp-content/themes/amatchless/ "$SRV:$LIVE/"

# 4. Clear the page cache, then load the site once so WordPress creates the new page
ssh -n "$SRV" "cd ~/public_html && (wp cache flush || true) && rm -rf wp-content/cache/supercache/*"
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
sleep 2
ssh -n "$SRV" "cd ~/public_html && rm -rf wp-content/cache/supercache/*"

# 5. Verify
for p in / /services/ /custom-software-web/ /ai-automation/ /contact/ /work/ /blog/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
CW=$(curl -s -A "$UA" "https://amatchless.com/custom-software-web/?amx=$STAMP")
echo "title: $(echo "$CW" | grep -o '<title>[^<]*' | head -1)"
echo "H1: $(echo "$CW" | grep -o 'Websites and web apps that' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$CW" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "Service schema (expect 1): $(echo "$CW" | grep -o '"name":"Custom Software & Web Development"' | wc -l)"
echo "form preselected (expect 1): $(echo "$CW" | grep -o "selected='selected'>Custom software &amp; web" | wc -l)"
echo "audit CTAs (expect 4+): $(echo "$CW" | grep -o 'free web audit' | wc -l)"
echo "/services/ links to the page (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP" | grep -o 'Explore custom software &amp; web' | wc -l)"
echo "llms.txt lists it (expect 1): $(curl -s -A "$UA" "https://amatchless.com/llms.txt?amx=$STAMP" | grep -c 'custom-software-web')"
echo
echo "Then open https://amatchless.com/custom-software-web/ on desktop and phone, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
