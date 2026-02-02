#!/bin/bash

##########################################################################
# WordPress Deployment Script
# Deploys site from staging to production with database migration
#
# Usage: ./deploy.sh production-domain.com
##########################################################################

set -e  # Exit on error

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

PRODUCTION_URL="$1"
STAGING_PATH="/var/www/staging"
PRODUCTION_PATH="/var/www/production"
BACKUP_DIR="/var/backups/wordpress"

if [ -z "$PRODUCTION_URL" ]; then
    echo -e "${RED}Error: Missing production URL${NC}"
    echo "Usage: $0 production-domain.com"
    exit 1
fi

echo -e "${GREEN}====================================${NC}"
echo -e "${GREEN}WordPress Deployment${NC}"
echo -e "${GREEN}====================================${NC}"
echo "Production URL: $PRODUCTION_URL"
echo -e "${GREEN}====================================${NC}"
echo ""

# Confirm deployment
read -p "Deploy to production? (yes/no): " CONFIRM
if [ "$CONFIRM" != "yes" ]; then
    echo "Deployment cancelled"
    exit 0
fi

# Create backup directory
mkdir -p "$BACKUP_DIR"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# Step 1: Backup production database
echo -e "${YELLOW}[1/7] Backing up production database...${NC}"
wp db export "$BACKUP_DIR/production_backup_${TIMESTAMP}.sql" --path="$PRODUCTION_PATH"

# Step 2: Backup production files
echo -e "${YELLOW}[2/7] Backing up production files...${NC}"
tar -czf "$BACKUP_DIR/production_files_${TIMESTAMP}.tar.gz" -C "$PRODUCTION_PATH" wp-content/uploads

# Step 3: Export staging database
echo -e "${YELLOW}[3/7] Exporting staging database...${NC}"
wp db export /tmp/staging_export_${TIMESTAMP}.sql --path="$STAGING_PATH"

# Step 4: Import to production
echo -e "${YELLOW}[4/7] Importing to production database...${NC}"
wp db import /tmp/staging_export_${TIMESTAMP}.sql --path="$PRODUCTION_PATH"

# Step 5: Search-replace URLs
echo -e "${YELLOW}[5/7] Updating URLs...${NC}"
STAGING_URL=$(wp option get siteurl --path="$STAGING_PATH")
wp search-replace "$STAGING_URL" "https://$PRODUCTION_URL" --path="$PRODUCTION_PATH" --all-tables

# Step 6: Sync files
echo -e "${YELLOW}[6/7] Syncing theme and plugin files...${NC}"
rsync -av --delete "$STAGING_PATH/wp-content/themes/" "$PRODUCTION_PATH/wp-content/themes/"
rsync -av --delete "$STAGING_PATH/wp-content/plugins/" "$PRODUCTION_PATH/wp-content/plugins/"

# Step 7: Clear caches
echo -e "${YELLOW}[7/7] Clearing caches...${NC}"
wp cache flush --path="$PRODUCTION_PATH"
wp rewrite flush --path="$PRODUCTION_PATH"

# Regenerate thumbnails
wp media regenerate --yes --path="$PRODUCTION_PATH" &> /dev/null &

# Cleanup
rm /tmp/staging_export_${TIMESTAMP}.sql

echo ""
echo -e "${GREEN}====================================${NC}"
echo -e "${GREEN}Deployment Complete!${NC}"
echo -e "${GREEN}====================================${NC}"
echo ""
echo "Production URL: https://$PRODUCTION_URL"
echo "Backup location: $BACKUP_DIR"
echo ""
echo -e "${YELLOW}Post-Deployment Checklist:${NC}"
echo "[ ] Test homepage and key pages"
echo "[ ] Verify forms are working"
echo "[ ] Check mobile responsiveness"
echo "[ ] Test site speed"
echo "[ ] Verify analytics tracking"
echo ""
