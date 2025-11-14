// resources/js/admin.js

// Import Alpine.js
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// === FUNGSI UTAMA ===

// Toggle submenu
window.toggleSubmenu = function(menuId) {
    const submenu = document.getElementById(menuId + '-submenu');
    const icon = document.getElementById(menuId + '-icon');
    
    if (submenu.classList.contains('open')) {
        submenu.classList.remove('open');
        icon.style.transform = 'rotate(0deg)';
    } else {
        // Close all other submenus
        document.querySelectorAll('.submenu').forEach(menu => {
            menu.classList.remove('open');
        });
        document.querySelectorAll('.submenu').forEach((menu, index) => {
            const iconId = menu.id.replace('-submenu', '-icon');
            const iconElement = document.getElementById(iconId);
            if (iconElement) {
                iconElement.style.transform = 'rotate(0deg)';
            }
        });
        
        submenu.classList.add('open');
        icon.style.transform = 'rotate(180deg)';
    }
}

// Show dashboard
window.showDashboard = function() {
    // Update active sidebar item
    document.querySelectorAll('.sidebar-item').forEach(item => {
        item.classList.remove('active');
    });
    document.querySelector('.sidebar-item[onclick="showDashboard()"]').classList.add('active');
    
    // Show dashboard content
    document.getElementById('dashboard-content').classList.remove('hidden');
    document.getElementById('other-content').classList.add('hidden');
    
    // Initialize chart if not already done
    if (!window.chartInitialized) {
        window.chartInitialized = true;
    }
}

// Show other pages (placeholder)
window.showPage = function(pageId) {
    // Update active sidebar item
    document.querySelectorAll('.sidebar-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Hide dashboard, show other content
    document.getElementById('dashboard-content').classList.add('hidden');
    document.getElementById('other-content').classList.remove('hidden');
}

// Initialize sales chart (Canvas API) with custom data
window.initSalesChart = function(labels = null, chartData = null) {
    const canvas = document.getElementById('salesChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const width = canvas.width = canvas.offsetWidth;
    const height = canvas.height = canvas.offsetHeight;
    
    // Use provided data or fallback to sample data
    const data = chartData || [0, 0, 0, 0, 0, 0, 0];
    const labelArray = labels || ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    
    // Clear canvas
    ctx.clearRect(0, 0, width, height);
    
    // Chart settings
    const padding = 40;
    const chartWidth = width - padding * 2;
    const chartHeight = height - padding * 2;
    const maxValue = Math.max(...data, 1); // At least 1 to avoid division by zero
    const barWidth = chartWidth / data.length * 0.6;
    const barSpacing = chartWidth / data.length * 0.4;
    
    // Draw bars
    data.forEach((value, index) => {
        const barHeight = maxValue > 0 ? (value / maxValue) * chartHeight : 0;
        const x = padding + index * (barWidth + barSpacing) + barSpacing / 2;
        const y = height - padding - barHeight;
        
        // Create gradient
        const gradient = ctx.createLinearGradient(0, y, 0, y + barHeight);
        gradient.addColorStop(0, '#3b82f6');
        gradient.addColorStop(1, '#1d4ed8');
        
        // Draw bar
        ctx.fillStyle = gradient;
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Draw value on top
        ctx.fillStyle = '#374151';
        ctx.font = 'bold 12px Inter';
        ctx.textAlign = 'center';
        ctx.fillText(value, x + barWidth / 2, y - 5);
        
        // Draw label at bottom
        ctx.font = '12px Inter';
        ctx.fillText(labelArray[index], x + barWidth / 2, height - padding + 20);
    });
    
    // Draw title if all values are zero
    if (Math.max(...data) === 0) {
        ctx.fillStyle = '#9ca3af';
        ctx.font = '14px Inter';
        ctx.textAlign = 'center';
        ctx.fillText('Belum ada data penjualan', width / 2, height / 2);
    }
}

// === FUNGSI LOGOUT ===

// === FUNGSI LOGOUT (VERSI REFACTORING) ===

// Logout function (Refactored to use addEventListener)
window.logout = function() {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    modal.id = 'logout-confirmation-modal'; // Beri ID agar mudah dihapus

    const modalContent = document.createElement('div');
    modalContent.className = 'bg-white rounded-xl p-6 max-w-md mx-4';

    modalContent.innerHTML = `
        <div class="text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-3xl">🚪</span>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Logout</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin keluar dari admin panel?</p>
            <div class="flex space-x-3">
                {{-- Tombol Batal (akan ditambahkan event listener) --}}
                <button id="cancel-logout-btn" class="flex-1 bg-gray-200 text-gray-800 py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">
                    Batal
                </button>
                {{-- Tombol Logout (akan ditambahkan event listener) --}}
                <button id="confirm-logout-btn" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-lg hover:bg-red-700 transition-colors">
                    Ya, Logout
                </button>
            </div>
        </div>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    // Tambahkan event listener SETELAH elemen ada di DOM
    const cancelButton = document.getElementById('cancel-logout-btn');
    const confirmButton = document.getElementById('confirm-logout-btn');

    if (cancelButton) {
        cancelButton.addEventListener('click', () => {
            const modalToRemove = document.getElementById('logout-confirmation-modal');
            if (modalToRemove) {
                modalToRemove.remove();
            }
        });
    }

    if (confirmButton) {
        confirmButton.addEventListener('click', confirmLogout); // Panggil fungsi confirmLogout
    }
}

// Confirm logout (Fungsi ini tidak berubah)
window.confirmLogout = function() {
    const modalToRemove = document.getElementById('logout-confirmation-modal');
    if (modalToRemove) {
        modalToRemove.remove();
    }
    showNotification('Berhasil logout. Terima kasih!', 'success');
    setTimeout(() => {
        window.location.reload();
    }, 2000);
}

// ... (sisa fungsi showNotification dan DOMContentLoaded Anda) ...
// Show notification
window.showNotification = function(message, type = 'info') {
    const notification = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';
    
    notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Initialize admin panel when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Hanya panggil showDashboard jika kita berada di halaman yang tepat
    // (Asumsi: halaman admin utama selalu memuat konten dashboard)
    if(document.getElementById('dashboard-content')) {
        showDashboard();
    }
    
    // Initialize chart with data from backend if available
    const salesChartCanvas = document.getElementById('salesChart');
    if (salesChartCanvas && window.chartLabels && window.chartData) {
        initSalesChart(window.chartLabels, window.chartData);
    }
});