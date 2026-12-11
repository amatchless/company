#!/bin/bash
# Deploy Amatchless theme 3.26.0: new /social-media-management/ service page.
# The theme creates the Social Media Management page on the first page load after deploy (the pages marker is now a hash of the page slugs).
# Adds "Social" to the header (ten links now; menu button below 1180px), "Social Media Management" to the mobile menu and footer, a link from the
# Content, Social & Branding card on /services/, a "Social media management" option on the enquiry form (preselected
# on the new page, with audit wording), its own SEO title/description, and Service + FAQPage schema.
# Builds on main as of 3.27.0 (0d6e83c, with 3.25.0); the script derives the expected live commit from main. Run from the repo root.
set -euo pipefail
SRV=hbiwnax0azbu@118.139.163.39
LIVE=public_html/wp-content/themes/amatchless
BRANCH=claude/project-thread-d33bpw
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126 Safari/537.36"

# 0. Get the 3.26.0 code (main once the PR is merged, otherwise the PR branch) and work out what live should be
git fetch origin main "$BRANCH"
if git merge-base --is-ancestor "origin/$BRANCH" origin/main; then
  git checkout main && git pull --ff-only
  # live = main just before this PR was merged (first parent of the oldest merge that brought the branch in)
  MERGE=$(git rev-list --merges --ancestry-path --reverse "origin/$BRANCH..origin/main" | head -1)
  PREV=$(git rev-parse "$MERGE^1")
else
  git merge-base --is-ancestor origin/main "origin/$BRANCH" || { echo "main has changes the PR branch lacks (3.25.0?). Merge main into the branch first, stopping."; exit 1; }
  git checkout -B "$BRANCH" "origin/$BRANCH"
  PREV=$(git rev-parse origin/main)
fi
grep -q "Version: 3.26.0" wp-content/themes/amatchless/style.css || { echo "Not on 3.26.0, stopping."; exit 1; }
PREVVER=$(git show "$PREV:wp-content/themes/amatchless/style.css" | grep -o 'Version: [0-9.]*')
echo "Expecting live to be $PREVVER (commit ${PREV:0:7})"

# 1. Safety check: the live theme should match $PREV
rm -rf /tmp/amx-prev && mkdir -p /tmp/amx-prev && git archive "$PREV" wp-content/themes/amatchless | tar -x -C /tmp/amx-prev
echo "== Live files that differ from GitHub $PREVVER (should be empty apart from ._ junk):"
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
for p in / /services/ /social-media-management/ /business-consultancy/ /contact/ /about/ /work/ /blog/ /ai-automation/ /careers/ /llms.txt; do
  echo "$p $(curl -s -A "$UA" -o /dev/null -w '%{http_code}' "https://amatchless.com$p?amx=$STAMP")"
done
SM=$(curl -s -A "$UA" "https://amatchless.com/social-media-management/?amx=$STAMP")
echo "title: $(echo "$SM" | grep -o '<title>[^<]*' | head -1)"
echo "FAQPage schema (expect 1): $(echo "$SM" | grep -o '"@type":"FAQPage"' | wc -l)"
echo "Service schema (expect 1+): $(echo "$SM" | grep -o '"name":"Social Media Management"' | wc -l)"
echo "form preselected (expect 1): $(echo "$SM" | grep -o "selected='selected'>Social media management" | wc -l)"
echo "header link on / (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/?amx=$STAMP" | grep -o '/social-media-management/' | wc -l)"
echo "link on /services/ (expect 1+): $(curl -s -A "$UA" "https://amatchless.com/services/?amx=$STAMP" | grep -o '/social-media-management/' | wc -l)"
echo
echo "Then open https://amatchless.com/social-media-management/ on desktop and phone, send a test audit request, and run it through Google's Rich Results Test."
echo "To roll back: ssh $SRV \"rsync -a --delete ~/theme-backups/amatchless-$STAMP/ ~/$LIVE/ && rm -rf ~/public_html/wp-content/cache/supercache/*\""
