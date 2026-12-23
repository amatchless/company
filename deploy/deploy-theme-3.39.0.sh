#!/bin/bash
# Deploy Amatchless theme 3.39.0: The Golden Months card in Selected Work (home page and /work/).
# The card has no case study yet, so it opens /marketplace-listings/. The Golden Months also joins the client list
# (home ticker, blog "Trusted by" line, careers, ad landing pages, llms.txt "Also working with").
# Run from the repo root, after the PR is merged into main.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-92bzzt
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /work/ /about/ /services/ /marketplace-listings/ /blog/ /careers/ /contact/"

# 0. Get main, and stop unless the 3.39.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.39.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "'the-golden-months'" wp-content/themes/amatchless/template-parts/section-work.php || { echo "main has no Golden Months work card, stopping."; exit 1; }
echo "== main is $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css) (expect 3.39.0 or later)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.38.0)"
echo "== Files that differ between live and main (expect style.css, functions.php, template-parts/section-work.php):"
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

# 5. Verify, which also warms the cache
for p in $PAGES; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p")"
done
echo "work cards on / (expect 6): $(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP" | grep -c 'class="work reveal"')"
echo "work cards on /work/ (expect 6): $(curl -s -A "$UA" "https://amatchless.com/work/?amx=$STAMP" | grep -c 'class="work reveal"')"
echo "Golden Months card links to /marketplace-listings/ (expect 1): $(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP" | grep -c 'aria-label="The Golden Months: see what we do')"
echo
echo "Then open https://amatchless.com/#work and https://amatchless.com/work/ on desktop and phone."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
