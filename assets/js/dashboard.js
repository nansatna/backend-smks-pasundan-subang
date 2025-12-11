 // 1. Mobile Menu Logic
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('mobileOverlay');
const btnToggle = document.getElementById('sidebarToggle');

function toggleSidebar() {
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
}

btnToggle.addEventListener('click', toggleSidebar);
overlay.addEventListener('click', toggleSidebar);

// ==========================================
// 2. LOGIKA PRELOADER (LOADING SCREEN)
// ==========================================

const preloader = document.getElementById('preloader');

// A. Hilangkan loader saat halaman selesai dimuat
window.addEventListener('load', () => {
    preloader.classList.add('loader-hidden');
    
    // Hapus elemen dari DOM setelah animasi selesai (opsional, agar ringan)
    preloader.addEventListener('transitionend', () => {
        // preloader.remove(); // Aktifkan jika ingin menghapus elemen sepenuhnya
    });
});

// B. Munculkan loader lagi saat klik link menu (Efek transisi page)
// Kita hanya mentrigger loader jika link tersebut adalah link pindah halaman,
// bukan link toggle (seperti collapse/dropdown) atau link kosong (#).

document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function(e) {
        const target = this.getAttribute('href');
        
        // Cek apakah link valid untuk diloading
        if (
            target && 
            target !== '#' && 
            !target.startsWith('#') && 
            !this.hasAttribute('data-bs-toggle') &&
            this.getAttribute('target') !== '_blank'
        ) {
            // Munculkan loader
            preloader.classList.remove('loader-hidden');
        }
    });
});