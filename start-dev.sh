#!/bin/bash

# ==============================================
# Auto Start Script untuk Laravel Development
# Bimbel Excellent - Laravel App
# ==============================================

echo "🚀 Starting Bimbel Excellent Development Environment..."
echo ""

# Warna untuk output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fungsi untuk menjalankan command di background
run_service() {
    SERVICE_NAME=$1
    COMMAND=$2
    LOG_FILE=$3
    
    echo -e "${BLUE}📦 Starting ${SERVICE_NAME}...${NC}"
    nohup $COMMAND > "$LOG_FILE" 2>&1 &
    PID=$!
    echo $PID > ".$SERVICE_NAME.pid"
    echo -e "${GREEN}✅ ${SERVICE_NAME} started (PID: $PID)${NC}"
    echo "   Log: $LOG_FILE"
    echo ""
}

# Cek apakah ada service yang sudah jalan
if [ -f .laravel-serve.pid ] || [ -f .npm-dev.pid ] || [ -f .queue-worker.pid ]; then
    echo -e "${YELLOW}⚠️  Warning: Some services may already be running${NC}"
    echo "Run './stop-dev.sh' first to stop all services"
    echo ""
    read -p "Continue anyway? (y/n) " -n 1 -r
    echo ""
    if [[ ! $REPLY =~ ^[Yy]$ ]]; then
        exit 1
    fi
fi

# 1. Start Laravel Development Server
run_service "laravel-serve" "php artisan serve" "logs/laravel-serve.log"

# Tunggu sebentar agar Laravel server siap
sleep 2

# 2. Start NPM Dev (Vite)
run_service "npm-dev" "npm run dev" "logs/npm-dev.log"

# Tunggu sebentar agar Vite siap
sleep 2

# 3. Start Queue Worker
run_service "queue-worker" "php artisan queue:work --tries=3" "logs/queue-worker.log"

echo ""
echo -e "${GREEN}🎉 All services started successfully!${NC}"
echo ""
echo "=========================================="
echo "📌 Service URLs:"
echo "   - Laravel App: http://127.0.0.1:8000"
echo "   - Vite Dev:    http://localhost:5173"
echo "=========================================="
echo ""
echo "📝 Logs Location:"
echo "   - Laravel:     logs/laravel-serve.log"
echo "   - NPM/Vite:    logs/npm-dev.log"
echo "   - Queue:       logs/queue-worker.log"
echo ""
echo "🛑 To stop all services, run:"
echo "   ./stop-dev.sh"
echo ""
echo "📊 To monitor logs in real-time:"
echo "   tail -f logs/laravel-serve.log"
echo "   tail -f logs/npm-dev.log"
echo "   tail -f logs/queue-worker.log"
echo ""
echo -e "${YELLOW}💡 Tip: Keep this terminal open or press Ctrl+C to stop monitoring${NC}"
