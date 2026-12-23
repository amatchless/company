#!/bin/bash
# Deploy Amatchless theme 3.40.0: The Golden Months case study at /work/the-golden-months/ (four-chapter story,
# cartoon of Namita, her video testimonial on the page). The Selected Work card, the /work/ case list and her
# testimonial arrow now open it. WordPress creates the page on the first load after deploy (case-pages marker).
# Run from the repo root, after the PR is merged into main.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-92bzzt
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /work/ /work/isola/ /work/haliburton-forest/ /about/ /services/ /marketplace-listings/ /contact/"

# 0. Get main, and stop unless the 3.40.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.40.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "'the-golden-months' =>" wp-content/themes/amatchless/inc/cases.php || { echo "main has no Golden Months case study, stopping."; exit 1; }
echo "== main is $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css) (expect 3.40.0 or later)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.39.1)"
echo "== Files that differ between live and main (expect style.css, functions.php, assets/css/site.css, case-study.php, inc/cases.php, inc/testimonials.php, template-parts/section-cases.php, section-testimonials.php, section-work.php, assets/img/clients/the-golden-months.svg):"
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

# 5. Verify, which also warms the cache. The first request to any page creates /work/the-golden-months/.
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
CS="https://amatchless.com/work/the-golden-months/"
for p in $PAGES /work/the-golden-months/; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p")"
done
echo "case study title: $(curl -s -A "$UA" "$CS?amx=$STAMP" | grep -o '<title>[^<]*' | head -1)"
echo "video on the case study (expect 1+): $(curl -s -A "$UA" "$CS?amx=$STAMP" | grep -c 'golden-months-namita.mp4')"
echo "home card links to the case study (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP" | grep -c 'href="https://amatchless.com/work/the-golden-months/"')"
echo "/work/ links to the case study (expect 2+): $(curl -s -A "$UA" "https://amatchless.com/work/?amx=$STAMP" | grep -c 'href="https://amatchless.com/work/the-golden-months/"')"
echo
echo "Then open $CS on desktop and phone, and click The Golden Months card on https://amatchless.com/#work."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
