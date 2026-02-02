#!/bin/bash

##########################################################################
# WordPress Site Provisioning Script
# Automates creation of new client WordPress sites with Juris base theme
#
# Usage: ./provision-site.sh "Site Name" "domain.com"
##########################################################################

set -e  # Exit on error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Arguments
SITE_NAME="$1"
DOMAIN="$2"

# Configuration (adjust these paths for your environment)
WP_PATH="/var/www/${SITE_NAME}"
DB_NAME="${SITE_NAME//-/_}_db"  # Replace hyphens with underscores for DB name
DB_USER="wordpress"
DB_PASS="your_secure_password"  # Change this!
THEME_PATH="$(dirname "$0")/../wordpress-theme"
ACF_BLOCKS_PATH="$(dirname "$0")/../acf-blocks"

# Validate arguments
if [ -z "$SITE_NAME" ] || [ -z "$DOMAIN" ]; then
    echo -e "${RED}Error: Missing required arguments${NC}"
    echo "Usage: $0 \"Site Name\" \"domain.com\""
    exit 1
fi

echo -e "${GREEN}====================================${NC}"
echo -e "${GREEN}WordPress Site Provisioning${NC}"
echo -e "${GREEN}====================================${NC}"
echo "Site Name: $SITE_NAME"
echo "Domain: $DOMAIN"
echo "Path: $WP_PATH"
echo -e "${GREEN}====================================${NC}"
echo ""

# Check if WP-CLI is installed
if ! command -v wp &> /dev/null; then
    echo -e "${RED}Error: WP-CLI is not installed${NC}"
    echo "Install from: https://wp-cli.org/"
    exit 1
fi

# Step 1: Download WordPress
echo -e "${YELLOW}[1/8] Downloading WordPress...${NC}"
wp core download --path="$WP_PATH" --quiet

# Step 2: Create database
echo -e "${YELLOW}[2/8] Creating database...${NC}"
mysql -u root -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -e "GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';"

# Step 3: Configure WordPress
echo -e "${YELLOW}[3/8] Configuring WordPress...${NC}"
wp config create \
  --path="$WP_PATH" \
  --dbname="$DB_NAME" \
  --dbuser="$DB_USER" \
  --dbpass="$DB_PASS" \
  --dbhost="localhost" \
  --dbprefix="wp_" \
  --extra-php <<'PHP'
define('WP_DEBUG', false);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', false);
define('DISALLOW_FILE_EDIT', true);
PHP

# Step 4: Install WordPress
echo -e "${YELLOW}[4/8] Installing WordPress...${NC}"
wp core install \
  --path="$WP_PATH" \
  --url="$DOMAIN" \
  --title="$SITE_NAME" \
  --admin_user="admin" \
  --admin_password="$(openssl rand -base64 12)" \
  --admin_email="admin@$DOMAIN" \
  --skip-email

# Step 5: Install base theme
echo -e "${YELLOW}[5/8] Installing Juris base theme...${NC}"
THEME_DEST="$WP_PATH/wp-content/themes/juris-base-theme"
mkdir -p "$THEME_DEST"
cp -r "$THEME_PATH"/* "$THEME_DEST/"

# Copy ACF blocks to theme
mkdir -p "$THEME_DEST/acf-blocks"
cp -r "$ACF_BLOCKS_PATH"/* "$THEME_DEST/acf-blocks/"

# Activate theme
wp theme activate juris-base-theme --path="$WP_PATH"

# Step 6: Install required plugins
echo -e "${YELLOW}[6/8] Installing plugins...${NC}"
wp plugin install wordpress-seo --activate --path="$WP_PATH"

# Note: ACF Pro requires manual installation or Composer with license key
echo -e "${YELLOW}Note: Install ACF Pro manually or via Composer${NC}"

# Step 7: Configure WordPress settings
echo -e "${YELLOW}[7/8] Configuring settings...${NC}"
wp option update permalink_structure "/%postname%/" --path="$WP_PATH"
wp option update timezone_string "America/Denver" --path="$WP_PATH"

# Remove default posts and pages
wp post delete 1 --force --path="$WP_PATH"  # Hello World post
wp post delete 2 --force --path="$WP_PATH"  # Sample page

# Step 8: Create home page
echo -e "${YELLOW}[8/8] Creating homepage...${NC}"
wp post create \
  --path="$WP_PATH" \
  --post_type=page \
  --post_title="Home" \
  --post_status=publish \
  --post_author=1

# Set homepage
HOME_PAGE_ID=$(wp post list --path="$WP_PATH" --post_type=page --name=home --field=ID)
wp option update page_on_front "$HOME_PAGE_ID" --path="$WP_PATH"
wp option update show_on_front "page" --path="$WP_PATH"

# Get admin credentials
ADMIN_PASS=$(wp config get --path="$WP_PATH" --constant=DB_PASSWORD)

echo ""
echo -e "${GREEN}====================================${NC}"
echo -e "${GREEN}Site provisioned successfully!${NC}"
echo -e "${GREEN}====================================${NC}"
echo ""
echo "URL: http://$DOMAIN"
echo "Admin: http://$DOMAIN/wp-admin"
echo "Username: admin"
echo "Password: (check wp-config.php or reset)"
echo ""
echo -e "${YELLOW}Next Steps:${NC}"
echo "1. Install ACF Pro manually"
echo "2. Configure web server (Apache/Nginx)"
echo "3. Set up SSL certificate"
echo "4. Create initial content"
echo ""
