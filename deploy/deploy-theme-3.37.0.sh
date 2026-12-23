#!/bin/bash
# Deploy Amatchless theme 3.37.0: the new /marketplace-listings/ service page (Amazon, Flipkart, Meesho; The Golden Months).
# WordPress creates the page on first load (it is in amatchless_section_pages(); the marker is a hash of the slugs).
# Also goes live: the Services dropdown entry, footer link, the ninth card on /services/, the "Marketplace listings" form
# option, SEO title/description, Service + FAQPage schema, the /llms.txt entry and short-URL redirects (/marketplace/,
# /amazon-listing/ ...). Run from the repo root, after the PR is merged into main.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-slyh8n
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /services/ /marketplace-listings/ /business-discovery-strategy/ /business-consultancy/ /custom-software-web/ /ai-automation/ /google-meta-ads/ /seo-aeo-geo/ /social-media-management/ /influencer-marketing/ /work/ /about/ /contact/ /blog/ /careers/ /llms.txt"

# 0. Get main, and stop unless the 3.37.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 3.37.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
grep -q "amatchless_marketplace_faqs" wp-content/themes/amatchless/functions.php || { echo "main has no marketplace listings page, stopping."; exit 1; }
echo "== main is $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css) (expect 3.37.0 or later)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.36.0)"
echo "== Files that differ between live and main (expect page-marketplace-listings.php, functions.php, style.css, footer.php, assets/css/site.css, inc/seo.php, inc/llms.php, inc/redirects.php, template-parts/lead-form.php, template-parts/section-services-list.php):"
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

# 5. Verify (the first request lets WordPress create the new page), which also warms the cache
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
for p in $PAGES; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p")"
done
MP=$(curl -s -A "$UA" "https://amatchless.com/marketplace-listings/?amx=$STAMP")
echo "title: $(echo "$MP" | grep -o '<title>[^<]*' | head -1)"
echo "H1: $(echo "$MP" | grep -o 'Marketplace listings that get found' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$MP" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "Service schema (expect 1): $(echo "$MP" | grep -o '"name":"Marketplace Listings"' | wc -l)"
echo "form preselected (expect 1): $(echo "$MP" | grep -o "selected='selected'>Marketplace listings" | wc -l)"
echo "audit CTAs (expect 3+): $(echo "$MP" | grep -o 'Get a free marketplace audit' | wc -l)"
echo "/services/ card link (expect 1): $(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP" | grep -o 'Explore marketplace listings' | wc -l)"
echo "llms.txt entry (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/llms.txt?amx=$STAMP" | grep -c 'marketplace-listings')"
echo "/amazon-listing/ redirect: $(curl -s -A "$UA" -o /dev/null -w '%{http_code} %{redirect_url}' "https://amatchless.com/amazon-listing/")"
echo
echo "Then open https://amatchless.com/marketplace-listings/ on desktop and phone, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
