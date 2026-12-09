/**
 * CargoTrace Bilingual Engine (ID <-> EN)
 * - Auto-detects browser/system language on first visit
 * - Persists user choice in localStorage ('cargotrace_lang')
 * - Translates all UI labels across Login, Sidebar, Dashboard, Map, News, & Chatbot
 */
window.CargoTraceI18n = (function () {
    const STORAGE_KEY = 'cargotrace_lang';

    // Exact phrase dictionary: [Indonesian, English]
    const PAIRS = [
        // Login Page
        ['Monitor. Track. Deliver.', 'Monitor. Track. Deliver.'],
        ['Real-time global shipment visibility with advanced tracking and maritime intelligence.', 'Real-time global shipment visibility with advanced tracking and maritime intelligence.'],
        ['Pantau, lacak, dan kirim secara real-time dengan intelijen maritim global.', 'Real-time global shipment visibility with advanced tracking and maritime intelligence.'],
        ['Pilih Peran Anda', 'Select Your Role'],
        ['Klik role untuk isi otomatis • Double-klik untuk langsung masuk', 'Click role to auto-fill • Double-click for instant login'],
        ['Kelola pengguna, carrier, dan konfigurasi sistem.', 'Manage users, carriers, and system configuration.'],
        ['Buat dan perbarui pengiriman, kelola operasional.', 'Create and update shipments, manage operations.'],
        ['Lihat pengiriman Anda, lacak status dan ETA.', 'View your shipments, track status and ETA.'],
        ['Ingat saya', 'Remember me'],
        ['Lupa kata sandi?', 'Forgot password?'],
        ['Masuk', 'Sign In'],
        ['Masuk instan 1-klik:', '1-click instant login:'],
        ['Data Anda aman bersama CargoTrace', 'Your data is secure with CargoTrace'],
        ['Cakupan Global', 'Global Coverage'],
        ['Lacak pengiriman seluruh dunia', 'Track worldwide shipments'],
        ['Data Real-Time', 'Real-Time Data'],
        ['Pembaruan & analitik langsung', 'Live updates & analytics'],
        ['Terpercaya & Aman', 'Trusted & Secure'],
        ['Keamanan tingkat enterprise', 'Enterprise-grade security'],

        // Sidebar & Header
        ['Operasional Pengiriman', 'Platform Operations'],
        ['Portal Pelanggan', 'Customer Portal'],
        ['Radar & Peta Armada', 'Fleet Radar & Map'],
        ['Peta Kiriman Saya', 'My Shipment Map'],
        ['Siklus Pengiriman', 'Shipments Lifecycle'],
        ['Daftar Kiriman Saya', 'My Shipments'],
        ['Buat Shipment Baru', 'Create New Shipment'],
        ['Risiko Rantai Pasok', 'Supply Chain Risk'],
        ['Penjelajah Pelabuhan', 'World Ports Explorer'],
        ['Info Pelabuhan', 'Port Information'],
        ['Berita & Sentimen AI', 'News & Sentiment AI'],
        ['Berita Ekspor-Impor', 'Export-Import News'],
        ['Khusus Admin', 'Admin Only'],
        ['Kelola User & Role', 'User & Role Management'],
        ['Carrier & Lokasi', 'Carriers & Locations'],
        ['Log & Jejak Audit', 'Audit Logs & Trails'],
        ['Panduan & Alat Uji', 'Guide & Testing Tools'],
        ['Panduan 3 Role', '3-Role Guide'],
        ['Simulator Demo', 'Demo Simulator'],
        ['Coba Pindah Role Cepat', 'Quick Role Switcher'],
        ['Keluar', 'Logout'],
        ['Lihat sbg:', 'View as:'],

        // Dashboard & Map
        ['Portal Pelacakan Pengiriman Anda', 'Your Shipment Tracking Portal'],
        ['Pusat Kendali Armada & Ekspor-Impor', 'Global Fleet & Trade Command'],
        ['Buat Shipment', 'Create Shipment'],
        ['Kelola User', 'Manage Users'],
        ['Audit Log', 'Audit Log'],
        ['Radar Visibilitas Armada Global', 'Global Fleet Visibility Radar'],
        ['Semua Jalur', 'All Routes'],
        ['Kapal Laut', 'Ocean Freight'],
        ['Pesawat', 'Air Cargo'],
        ['Darat', 'Land Freight'],
        ['Semua Sumber', 'All Sources'],
        ['Asli Sistem', 'System Live'],
        ['Buatan / Dummy', 'Custom / Dummy'],
        ['Ekspor & Impor', 'Export & Import'],
        ['Ekspor', 'Export'],
        ['Impor', 'Import'],
        ['Peta Bersih', 'Clean Map'],
        ['Standar OSM', 'Standard OSM'],
        ['Satelit', 'Satellite'],
        ['Mode Gelap', 'Dark Mode'],
        ['Legenda Peta', 'Map Legend'],
        ['Pemantauan Asli Sistem', 'System Live Tracking'],
        ['Data Buatan / Dummy', 'Custom / Dummy Data'],
        ['Garis Solid', 'Solid Line'],
        ['Garis Titik', 'Dotted Line'],
        ['Garis Putus', 'Dashed Line'],
        ['Terlambat / Delay', 'Delayed / Exception'],
        ['Total Armada', 'Total Fleet'],
        ['Dalam Perjalanan', 'In Transit'],
        ['Terkirim', 'Delivered'],
        ['Terlambat', 'Delayed'],
        ['Ketepatan Waktu', 'On-Time Rate'],
        ['Daftar Manifes Pengiriman', 'Tracked Shipment Manifest'],

        // News & Chatbot
        ['Berita Perdagangan & Dampak Ekspor–Impor', 'Trade News & Export–Import Impact'],
        ['Refresh Berita', 'Refresh News'],
        ['Semua Topik', 'All Topics'],
        ['Kapal & Pelabuhan', 'Shipping & Ports'],
        ['Logistik & Kargo', 'Logistics & Cargo'],
        ['Ekonomi & Tarif', 'Economy & Tariffs'],
        ['Semua Dampak', 'All Impacts'],
        ['Penghambat / Risiko', 'Disruption / Risk'],
        ['Menguntungkan / Peluang', 'Beneficial / Opportunity'],
        ['Baca Penjelasan →', 'Read Analysis →'],
        ['Tutup Penjelasan', 'Close'],
        ['Tanya Asisten', 'Ask Assistant'],
        ['Tanya resi, keterlambatan, & rute', 'Ask tracking #, delays, & routes']
    ];

    function detectSystemLang() {
        const nav = (navigator.language || navigator.userLanguage || 'en').toLowerCase();
        return nav.startsWith('id') ? 'id' : 'en';
    }

    function getLang() {
        return localStorage.getItem(STORAGE_KEY) || detectSystemLang();
    }

    function setLang(lang) {
        localStorage.setItem(STORAGE_KEY, lang);
        applyLang(lang);
    }

    function applyLang(lang) {
        const toEn = lang === 'en';
        document.documentElement.lang = lang;

        // Build lookup map
        const map = new Map();
        PAIRS.forEach(([idText, enText]) => {
            if (idText !== enText) {
                if (toEn) map.set(idText, enText);
                else map.set(enText, idText);
            }
        });

        // Walk text nodes inside body (skip script/style/code)
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
        const nodes = [];
        let n;
        while ((n = walker.nextNode())) {
            const p = n.parentElement;
            if (!p || ['SCRIPT', 'STYLE', 'CODE', 'TEXTAREA'].includes(p.tagName)) continue;
            nodes.push(n);
        }

        nodes.forEach(node => {
            const raw = node.nodeValue;
            const trimmed = raw.trim();
            if (!trimmed) return;

            // Exact match
            if (map.has(trimmed)) {
                node.nodeValue = raw.replace(trimmed, map.get(trimmed));
                return;
            }

            // Prefix match for items with counts like "Kapal Laut (9)" or "Ocean Freight (9)"
            for (const [src, dst] of map.entries()) {
                if (trimmed.startsWith(src + ' (')) {
                    node.nodeValue = raw.replace(src, dst);
                    break;
                }
            }
        });

        // Update placeholders
        const chatInput = document.getElementById('chatbot-input');
        if (chatInput) {
            chatInput.placeholder = toEn
                ? 'Ask tracking #, delays, ships...'
                : 'Tanya status resi, telat, kapal...';
        }

        // Update toggle buttons UI
        document.querySelectorAll('.lang-btn-id').forEach(btn => {
            btn.className = !toEn
                ? 'lang-btn-id px-2 py-0.5 rounded-md bg-emerald-600 text-white font-bold'
                : 'lang-btn-id px-2 py-0.5 rounded-md text-slate-400 hover:text-emerald-700 font-semibold';
        });
        document.querySelectorAll('.lang-btn-en').forEach(btn => {
            btn.className = toEn
                ? 'lang-btn-en px-2 py-0.5 rounded-md bg-emerald-600 text-white font-bold'
                : 'lang-btn-en px-2 py-0.5 rounded-md text-slate-400 hover:text-emerald-700 font-semibold';
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        applyLang(getLang());
    });

    return { getLang, setLang, applyLang };
})();
