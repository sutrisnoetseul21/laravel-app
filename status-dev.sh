#!/bin/bash

# ==============================================
# Status Script untuk Laravel Development
# Bimbel Excellent - Laravel App
# ==============================================

echo "📊 Bimbel Excellent Development Environment Status"
echo "=================================================="
echo ""

# Warna untuk output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fungsi untuk cek status service
check_service() {
    SERVICE_NAME=$1
    PID_FILE=".$SERVICE_NAME.pid"
    
    if [ -f "$PID_FILE" ]; then
        PID=$(cat "$PID_FILE")
        if kill -0 $PID 2>/dev/null; then
            echo -e "${GREEN}✅ ${SERVICE_NAME}${NC}"
            echo "   PID: $PID"
            echo "   Status: Running"
        else
            echo -e "${RED}❌ ${SERVICE_NAME}${NC}"
            echo "   Status: Not running (stale PID file)"
        fi
    else
        echo -e "${YELLOW}⚪ ${SERVICE_NAME}${NC}"
        echo "   Status: Not started"
    fi
    echo ""
}

# Cek semua services
check_service "laravel-serve"
check_service "npm-dev"
check_service "queue-worker"

echo "=================================================="
echo ""

# Cek port yang digunakan
echo "📡 Port Status:"
PORT_8000=$(lsof -i :8000 2>/dev/null | grep LISTEN)
PORT_5173=$(lsof -i :5173 2>/dev/null | grep LISTEN)

if [ ! -z "$PORT_8000" ]; then
    echo -e "${GREEN}✅ Port 8000 (Laravel): In use${NC}"
else
    echo -e "${RED}❌ Port 8000 (Laravel): Free${NC}"
fi

if [ ! -z "$PORT_5173" ]; then
    echo -e "${GREEN}✅ Port 5173 (Vite): In use${NC}"
else
    echo -e "${RED}❌ Port 5173 (Vite): Free${NC}"
fi

echo ""
echo "=================================================="
echo "💡 Commands:"
echo "   Start:  ./start-dev.sh"
echo "   Stop:   ./stop-dev.sh"
echo "   Status: ./status-dev.sh"
echo "=================================================="
