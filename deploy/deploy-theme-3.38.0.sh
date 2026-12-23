#!/bin/bash
# Deploy Amatchless theme 3.38.0: The Golden Months video testimonial (Namita Sharma, founder) in the testimonials section.
# Adds assets/video/golden-months-namita.mp4 (6.6 MB, 720x1280, faststart) + poster, a photo avatar, and the video card
# on every page with the testimonials section (home, /about/, /work/, service pages; first on /social-media-management/
# and /marketplace-listings/). Run from the repo root, after the PR is merged into main.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-yxq6vt
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /about/ /work/ /services/ /marketplace-listings/ /social-media-management/ /business-consultancy/ /ai-automation/ /google-meta-ads/ /seo-aeo-geo/ /custom-software-web/ /influencer-marketing/ /business-discovery-strategy/ /contact/ /blog/ /careers/"

# 0. Get main, and stop unless the 3.38.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.38.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
[ -f wp-content/themes/amatchless/assets/video/golden-months-namita.mp4 ] || { echo "main has no Golden Months video, stopping."; exit 1; }
echo "== main is $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css) (expect 3.38.0 or later)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.37.0)"
echo "== Files that differ between live and main (expect style.css, functions.php, assets/css/site.css, assets/js/site.js, inc/testimonials.php, template-parts/section-testimonials.php, page-marketplace-listings.php, page-social-media-management.php, assets/img/clients/the-golden-months.jpg, assets/video/*):"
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
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p")  video cards: $(curl -s -A "$UA" "https://amatchless.com$p?amx=$STAMP" | grep -c 'golden-months-namita.mp4')"
done
V="https://amatchless.com/wp-content/themes/amatchless/assets/video/golden-months-namita.mp4"
echo "video: $(curl -s -A "$UA" -o /dev/null -w '%{http_code} %{content_type} %{size_download} bytes' "$V")"
echo "range request (expect 206): $(curl -s -A "$UA" -o /dev/null -r 0-1023 -w '%{http_code}' "$V")"
echo "poster: $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com/wp-content/themes/amatchless/assets/video/golden-months-namita.jpg")"
echo
echo "Then open https://amatchless.com/ on desktop and phone and play the video in the testimonials section."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
