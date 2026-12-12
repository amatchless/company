#!/bin/bash
# Deploy Amatchless theme 3.35.0: SEO clean-up after the move from one /services/ page to eight service pages.
# Includes 3.34.0 (link_click / button_click tracking, PR #32) if that is not live yet.
#  - inc/redirects.php: 301s from old and short service URLs (/seo/, /ai-solutions/, /services/branding/...) to the service pages
#  - site.js: forwards old anchors (/services/#seo, /#ads) to the service pages; stops event parameters (value, currency,
#    cta_text...) leaking onto later events
#  - llms.txt: the Services section now matches the eight service pages and links to each
#  - Tag archives: noindex, follow and out of the sitemap
# After the files: bumps the modified date of /services/ and /ai-automation/ (rebuilt but still dated October in the sitemap),
# clears the page cache and warms it for the main pages. Run from the repo root.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=seo-service-pages-tracking
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /services/ /business-discovery-strategy/ /business-consultancy/ /custom-software-web/ /ai-automation/ /google-meta-ads/ /seo-aeo-geo/ /social-media-management/ /influencer-marketing/ /work/ /about/ /contact/ /blog/ /careers/"

# 0. Get main, and stop unless the 3.35.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.35.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "Version: 3.35.0" wp-content/themes/amatchless/style.css || { echo "main is not theme 3.35.0, stopping."; exit 1; }

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.33.0 or 3.34.0)"
echo "== Files that differ between live and main (expect functions.php, style.css, site.js, inc/llms.php, inc/seo.php, inc/redirects.php):"
rsync -rcn --delete --exclude='.git' --exclude='._*' --exclude='.DS_Store' -i wp-content/themes/amatchless/ "$SRV:$LIVE/" | grep -v '^\.d' || true
read -p "Continue with backup and deploy? (y/N) " ok; [ "$ok" = y ] || exit 1

# 2. Backup on the server
STAMP=$(date +%Y%m%d-%H%M%S)
ssh -n "$SRV" "mkdir -p ~/theme-backups && cp -a ~/$LIVE ~/theme-backups/amatchless-$STAMP"
echo "Backup: ~/theme-backups/amatchless-$STAMP"

# 3. Deploy
rsync -rlptvz --delete --exclude='.git' --exclude='._*' --exclude='.DS_Store' wp-content/themes/amatchless/ "$SRV:$LIVE/"

# 4. Fresh lastmod for the two rebuilt pages, then clear the page cache
ssh -n "$SRV" "cd ~/public_html && for id in \$(wp post list --post_type=page --name=services --field=ID) \$(wp post list --post_type=page --name=ai-automation --field=ID); do wp post update \$id --post_status=publish >/dev/null && echo bumped \$id; done; (wp cache flush || true) && rm -rf wp-content/cache/supercache/*"

# 5. Warm the cache and verify
for p in $PAGES; do echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p")"; done
for p in /seo/ /ai-solutions/ /services/branding/ /influencer/ /meta-ads/; do
  echo "$p -> $(curl -s -A "$UA" -o /dev/null -w '%{http_code} %{redirect_url}' "https://amatchless.com$p")"
done
echo "site.js version (expect ver=3.35.0): $(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP" | grep -o 'site.js?ver=[0-9.]*' | head -1)"
echo "llms.txt service links (expect 8): $(curl -s -A "$UA" https://amatchless.com/llms.txt | grep -c '^### \[')"
echo "tag sitemap gone (expect 404 or 0 urls): $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' https://amatchless.com/post_tag-sitemap.xml)"
echo
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
