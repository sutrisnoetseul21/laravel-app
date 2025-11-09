#!/bin/bash

# ==========================================
# QUICK SETUP SCRIPT - Bimbel Excellent
# ==========================================

echo "🚀 Bimbel Excellent - Docker Quick Setup"
echo "=========================================="
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Step 1: Check Docker
echo -e "${YELLOW}[1/8]${NC} Checking Docker installation..."
if ! command -v docker &> /dev/null; then
    echo -e "${RED}❌ Docker is not installed!${NC}"
    exit 1
fi
if ! command -v docker-compose &> /dev/null; then
    echo -e "${RED}❌ Docker Compose is not installed!${NC}"
    exit 1
fi
echo -e "${GREEN}✅ Docker installed${NC}"

# Step 2: Check network
echo -e "${YELLOW}[2/8]${NC} Checking nginx-proxy network..."
if ! docker network ls | grep -q "nginx-proxy"; then
    echo -e "${YELLOW}⚠️  Network nginx-proxy not found. Creating...${NC}"
    docker network create nginx-proxy
    echo -e "${GREEN}✅ Network created${NC}"
else
    echo -e "${GREEN}✅ Network exists${NC}"
fi

# Step 3: Create .env if not exists
echo -e "${YELLOW}[3/8]${NC} Checking .env file..."
if [ ! -f .env ]; then
    echo -e "${YELLOW}⚠️  .env not found. Creating from .env.example...${NC}"
    cp .env.example .env
    echo -e "${GREEN}✅ .env created${NC}"
    echo ""
    echo -e "${RED}⚠️  IMPORTANT: Edit .env file before continuing!${NC}"
    echo "   - Set APP_URL to your domain"
    echo "   - Set DB_PASSWORD to secure password"
    echo "   - Set SESSION_SECURE_COOKIE=true if using HTTPS"
    echo ""
    read -p "Press Enter after editing .env file..."
else
    echo -e "${GREEN}✅ .env exists${NC}"
fi

# Step 4: Make entrypoint executable
echo -e "${YELLOW}[4/8]${NC} Setting permissions..."
chmod +x docker/entrypoint.sh
echo -e "${GREEN}✅ Permissions set${NC}"

# Step 5: Stop existing containers (if any)
echo -e "${YELLOW}[5/8]${NC} Stopping existing containers..."
docker-compose down 2>/dev/null
echo -e "${GREEN}✅ Containers stopped${NC}"

# Step 6: Build and start
echo -e "${YELLOW}[6/8]${NC} Building and starting containers..."
echo "This may take 5-10 minutes on first run..."
if docker-compose up -d --build; then
    echo -e "${GREEN}✅ Containers started${NC}"
else
    echo -e "${RED}❌ Failed to start containers${NC}"
    exit 1
fi

# Step 7: Generate APP_KEY
echo -e "${YELLOW}[7/8]${NC} Generating application key..."
sleep 5  # Wait for container to be ready
docker-compose exec -T app php artisan key:generate --force
echo -e "${GREEN}✅ Key generated${NC}"

# Step 8: Check status
echo -e "${YELLOW}[8/8]${NC} Checking container status..."
echo ""
docker-compose ps
echo ""

# Final instructions
echo "=========================================="
echo -e "${GREEN}✅ Deployment Complete!${NC}"
echo "=========================================="
echo ""
echo "📋 Next Steps:"
echo "1. Setup Nginx Proxy Manager:"
echo "   - Domain: yourdomain.com"
echo "   - Forward to: bimbel-excellent-app:80"
echo "   - Enable SSL Certificate"
echo ""
echo "2. Test your application:"
echo "   - http://localhost (from server)"
echo "   - https://yourdomain.com (from browser)"
echo ""
echo "📊 Useful Commands:"
echo "   docker-compose logs -f              # View logs"
echo "   docker-compose restart              # Restart all"
echo "   docker-compose exec app sh          # Enter container"
echo "   docker-compose exec app php artisan # Run artisan commands"
echo ""
echo "📖 Full documentation: DOCKER_DEPLOYMENT_GUIDE.md"
echo ""
