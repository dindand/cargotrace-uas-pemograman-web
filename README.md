# CargoTrace — Global Shipment Intelligence

Aplikasi web pemantauan ekspor-impor real-time lintas jalur laut (Ocean), udara (Air), dan darat (Land) berbasis **Laravel 13**, **MySQL**, dan **Leaflet.js**.

## Fitur Utama
- **Global Fleet Visibility Radar:** Peta interaktif dengan 4 mode (Peta Bersih, Standar OSM, Satelit, Mode Gelap) serta pembedaan bentuk & warna ikon untuk Kapal Laut, Pesawat, dan Truk Darat.
- **Role-Based Access Control (3 Role):**
  - **Admin:** Akses penuh (kelola shipment, user & role, carrier & lokasi, audit logs).
  - **Staff:** Pemantauan operasional pengiriman, risiko rantai pasok, dan simulator.
  - **Customer:** Pemantauan pengiriman miliknya sendiri.
- **World Ports Explorer:** 43 pelabuhan utama dunia dengan kode UN/LOCODE dan koordinat asli.
- **Integrasi API Real-Time:** Cuaca (Open-Meteo), kurs USD/IDR (ExchangeRate-API), berita logistik (Google News RSS + Sentiment), dan Tanya Asisten AI.

## Live Demo
- **Railway:** https://cargotrace-uas-pemograman-web-production.up.railway.app/login
