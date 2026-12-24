#!/bin/bash
# Deploy Amatchless theme 4.0.0: the client's new design (black and white, Geist font, 3D objects) on every page
# of the main site: home, services and the 9 service pages, work and the 6 case studies, about, contact, careers,
# blog, blog posts, Privacy Policy, Terms and 404. The ad landing pages (/lp/...) and /thank-you/ keep the 3.x look.
# Behind the scenes nothing changes: same URLs, titles, schema, lead form (wp-admin → Leads + email), GTM/GA4,
# cookie banner, Calendly popup, redirects and llms.txt. No database changes.
# Run from the repo root, after the PR is merged into main.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-bzasgb
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"
PAGES="/ /services/ /business-discovery-strategy/ /business-consultancy/ /custom-software-web/ /ai-automation/ /seo-aeo-geo/ /google-meta-ads/ /social-media-management/ /influencer-marketing/ /marketplace-listings/ /work/ /work/isola/ /work/haliburton-forest/ /work/baileys-blossoms/ /work/moment/ /work/aleuco/ /work/the-golden-months/ /about/ /contact/ /careers/ /blog/ /first-profitable-ad/ /privacy-policy/ /terms/ /lp/seo-check/ /thank-you/ /llms.txt"

# 0. Get main, and stop unless the 4.0.0 PR is merged into it
git fetch origin main "$BRANCH"
git merge-base --is-ancestor "origin/$BRANCH" origin/main || { echo "The 4.0.0 PR is not merged into main yet, stopping."; exit 1; }
git checkout main && git pull --ff-only
test -f wp-content/themes/amatchless/assets/js/3d.js || { echo "main has no 4.0.0 design files, stopping."; exit 1; }
echo "== main is $(grep -o 'Version: [0-9.]*' wp-content/themes/amatchless/style.css) (expect 4.0.0 or later)"

# 1. Safety check: what is live, and which files this deploy changes
LIVEV=$(ssh -n "$SRV" "grep -o 'Version: [0-9.]*' ~/$LIVE/style.css")
echo "== Live theme: $LIVEV (expect 3.40.0)"
echo "== Files that differ between live and main (expect most templates, assets/css, assets/js, assets/images, assets/fonts/geist-*, assets/icons, og-image.jpg, inc/careers.php, inc/prose.php; old section templates deleted):"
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
curl -s -A "$UA" -o /dev/null "https://amatchless.com/?amx=$STAMP"
for p in $PAGES; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p")"
done
HOME_HTML=$(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP")
echo "home title: $(echo "$HOME_HTML" | grep -o '<title>[^<]*' | head -1)"
echo "new CSS and 3D on the home page (expect 2): $(echo "$HOME_HTML" | grep -c -e 'assets/css/site.css?ver=4.0.0' -e 'assets/js/3d.js?ver=4.0.0')"
echo "GTM on the home page (expect 1+): $(echo "$HOME_HTML" | grep -c 'GTM-N5F7RG6V')"
echo "JobPosting schema on /careers/ (expect 1): $(curl -s -A "$UA" "https://amatchless.com/careers/?amx=$STAMP" | grep -c 'JobPosting')"
echo "FAQPage schema on /seo-aeo-geo/ (expect 1): $(curl -s -A "$UA" "https://amatchless.com/seo-aeo-geo/?amx=$STAMP" | grep -c 'FAQPage')"
echo "ad landing page still on the 3.x look (expect 1): $(curl -s -A "$UA" "https://amatchless.com/lp/seo-check/?amx=$STAMP" | grep -c 'assets/css/legacy.css')"
echo
echo "Then on desktop and phone: open the home page and a service page, open the menu, send one test message"
echo "from /contact/ (check wp-admin → Leads and the inbox), and open a blog post."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
