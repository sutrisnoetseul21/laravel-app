#!/bin/bash

# ==============================================
# Stop Script untuk Laravel Development
# Bimbel Excellent - Laravel App
# ==============================================

echo "🛑 Stopping Bimbel Excellent Development Environment..."
echo ""

# Warna untuk output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fungsi untuk stop service
stop_service() {
    SERVICE_NAME=$1
    PID_FILE=".$SERVICE_NAME.pid"
    
    if [ -f "$PID_FILE" ]; then
        PID=$(cat "$PID_FILE")
        if kill -0 $PID 2>/dev/null; then
            echo -e "${YELLOW}⏹️  Stopping ${SERVICE_NAME} (PID: $PID)...${NC}"
            kill $PID
            rm "$PID_FILE"
            echo -e "${GREEN}✅ ${SERVICE_NAME} stopped${NC}"
        else
            echo -e "${RED}⚠️  ${SERVICE_NAME} (PID: $PID) not running${NC}"
            rm "$PID_FILE"
        fi
    else
        echo -e "${YELLOW}ℹ️  ${SERVICE_NAME} not found (not running)${NC}"
    fi
}

# Stop semua services
stop_service "laravel-serve"
stop_service "npm-dev"
stop_service "queue-worker"

echo ""
echo -e "${GREEN}✅ All services stopped!${NC}"
echo ""

# Cek apakah masih ada proses yang berjalan
RUNNING_PHP=$(pgrep -f "php artisan serve" | wc -l)
RUNNING_NPM=$(pgrep -f "npm run dev" | wc -l)
RUNNING_QUEUE=$(pgrep -f "php artisan queue:work" | wc -l)

if [ $RUNNING_PHP -gt 0 ] || [ $RUNNING_NPM -gt 0 ] || [ $RUNNING_QUEUE -gt 0 ]; then
    echo -e "${YELLOW}⚠️  Warning: Some processes may still be running${NC}"
    echo "You can manually kill them with:"
    echo "   pkill -f 'php artisan serve'"
    echo "   pkill -f 'npm run dev'"
    echo "   pkill -f 'php artisan queue:work'"
    echo ""
fi
