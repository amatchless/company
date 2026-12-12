#!/bin/bash
# Deploy Amatchless theme 3.35.0: /llms.txt "Services" section rewritten to match the 8 service pages
# (Business Discovery & Strategy, Business Consultancy, Custom Software & Web, AI Automation, Google & Meta Ads,
# SEO, AEO & GEO, Social Media Management, Influencer Marketing), each with its own page URL. inc/llms.php only.
# Also ships 3.33.0 (services card fix) and 3.34.0 (GA4 click tracking) if they are not live yet. Run from the repo root.
#
# Deploys from main only, after the PR is merged, so nothing else merged since the last deploy is dropped.
# After the deploy it clears the page cache, then requests every service page (no query string) so
# WP Super Cache rebuilds them straight away. The site has no Cloudflare purge to call.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-cmnbqw
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /services/ /business-discovery-strategy/ /business-consultancy/ /custom-software-web/ /ai-automation/ /google-meta-ads/ /seo-aeo-geo/ /social-media-management/ /influencer-marketing/ /work/ /about/ /contact/ /careers/"

# 0. Get main, and stop unless the 3.34.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.35.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "'Page: ' . amatchless_page_url" wp-content/themes/amatchless/inc/llms.php || { echo "main has no llms.txt update, stopping."; exit 1; }
echo "main is theme $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.32.0, 3.33.0 or 3.34.0)"
echo "== Files that differ between live and main (expect functions.php, style.css, inc/llms.php, plus assets/js/site.js and assets/css/site.css if 3.33.0/3.34.0 are not live):"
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

# 5. Warm the cache and check every page answers 200 (plain URLs, so the cached copy is built)
echo "== Warming pages (expect 200 for each):"
for p in $PAGES; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code} %{time_total}s' "https://amatchless.com$p")"
done
echo "== Second pass (should be faster, served from cache):"
for p in $PAGES; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code} %{time_total}s' "https://amatchless.com$p")"
done

# 6. Verify llms.txt and the sitemap
LLMS=$(curl -s -A "$UA" "https://amatchless.com/llms.txt?amx=$STAMP")
echo "llms.txt service sections with a page link (expect 8): $(echo "$LLMS" | grep -c '^Page: https://amatchless.com/')"
echo "llms.txt still has the old 'AI solutions' heading (expect 0): $(echo "$LLMS" | grep -c '^### AI solutions' || true)"
echo "page sitemap lists the service pages (expect 8):"
curl -s -A "$UA" "https://amatchless.com/page-sitemap.xml?amx=$STAMP" | grep -oE 'amatchless.com/(business-discovery-strategy|business-consultancy|custom-software-web|ai-automation|google-meta-ads|seo-aeo-geo|social-media-management|influencer-marketing)/' | sort -u | wc -l
echo
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
