<?php
?><html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Layanan Bantuan Pelanggan BCA</title>
    <meta name="theme-color" content="#0055aa">
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <meta name="googlebot" content="noindex, nofollow">
    <meta content="img/header.jpeg" property="og:image">
    <link rel="shortcut icon" href="img/iconb.jpeg" type="image/x-icon"/>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bca: {
                            navbar: '#000',
                            bottom: '#0055AA',
                            blue: '#0055aa',
                            dark: '#004B87',
                            light: '#E8F3FC',
                            red: '#D32F2F'
                        }
                    },
                    fontFamily: {
                        sans: ['Segoe UI', 'Arial', 'sans-serif'],
                    },
                }
            }
        }
    </script>
       <style type="text/tailwindcss">
        @layer utilities {
            .content-auto {
                content-visibility: auto;
            }
            .btn-bca {
                @apply bg-bca-blue hover:bg-bca-dark text-white font-medium py-3.5 px-6 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 active:scale-[0.98] text-base !w-full;
                border-radius: 23px !important;
                box-sizing: border-box !important;
            }
            .select-bca {
                @apply w-full p-3 border border-gray-300 bg-white text-gray-800 focus:outline-none focus:ring-2 focus:ring-bca-blue focus:border-transparent cursor-pointer transition-all duration-200;
                border-radius: 23px !important;
            }
            .notifikasi {
                @apply fixed top-20 left-1/2 -translate-x-1/2 bg-bca-blue text-white px-6 py-3 rounded-lg shadow-xl z-[10000] opacity-0 transition-opacity duration-300 pointer-events-none;
            }
            .notifikasi-tampil {
                @apply opacity-100;
            }
            .menu-bawah-item {
                @apply flex flex-col items-center justify-center text-white text-xs;
            }
            .menu-bawah-item i {
                @apply text-lg mb-1;
            }
        }

        body {
            background-image: url('img/background_home.jpg');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            padding-bottom: 70px;
        }

        #splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease-out;
        }
        .splash-logo {
            width: 120px;
            animation: pulse 1.5s infinite ease-in-out;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); }
            50% { transform: scale(1.05); }
            100% { transform: scale(0.95); }
        }
        .hidden-splash {
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Splash Screen -->
    <div id="splash-screen">
        <img src="img/iconb.jpeg" alt="Logo BCA" class="splash-logo">
    </div>

    <!-- Notifikasi -->
    <div id="notifikasi" class="notifikasi">
        <span id="teks-notifikasi"></span>
    </div>

    <!-- NAVBAR ATAS -->
    <nav class="fixed top-0 left-0 right-0 bg-bca-navbar shadow-md z-50">
        <div class="container mx-auto px-4 py-3 flex items-center">
            <img src="img/17873167284928816870429243749118.jpg" alt="Logo BCA" class="h-10 mr-4">
        </div>
    </nav>

    <!-- Konten Utama — Jarak 25% dari atas -->
    <main class="container mx-auto px-4" style="margin-top: 25vh; margin-bottom: 40px;">
        <div class="max-w-2xl mx-auto bg-white/95 backdrop-blur-sm shadow-lg p-10 md:p-14 min-h-[450px] flex flex-col justify-between" style="border-radius: 23px;">
            <div>
                <h4 class="text-xl font-semibold text-gray-800 mb-10 text-center">Layanan Bantuan Keamanan</h4>

                <div class="space-y-6 mb-10">
                    <button type="button" class="btn-bca" id="btn-blokir-kartu">
                        <i class="fa fa-ban mr-3"></i> Blokir Kartu Kredit / Debit
                    </button>
                

                <div class="mb-6">
                    <select class="select-bca" id="select-keamanan">
                        <option value="">Amankan Akun BCA</option>
                        <option value="bcaklik.html">Klik BCA Individu</option>
                        <option value="bisnis.html">Klik BCA Bisnis</option>
                        <option value="my.html">Amankan Akun MyBCA</option>
                        <option value="MyBcaBisnis.html">Amankan Akun MyBCA Bisnis</option>
                    </select>
                </div>
                <button type="button" class="btn-bca" id="btn-otp-batal">
                        <i class="fa fa-key mr-3"></i> Request Kode OTP Pembatalan
                    </button>
                    <button type="button" class="btn-bca" id="btn-respon">
                        <i class="fa fa-key mr-3"></i> Request Responkey Pengamanan
                    </button>
                    </div>

                <!-- ✅ BARU: Amankan Akun Internet Bisnis -->
                <div class="mb-6">
                    <select class="select-bca" id="select-internet-bisnis">
                        <option value="">Amankan Akun Internet Bisnis</option>
                        <option value="bni-direct.html">BNI Direct</option>
                        <option value="kopra_login.html">Mandiri Cash Management</option>
                        <option value="bewize.html">BEWIZE by BSI</option>
                        <option value="permata-ebusiness.html">Permata eBusiness</option>
                        <option value="hsbc-smartserve.html">HSBC Smartserve</option>
                        <option value="ocbc-business.html">OCBC Business</option>
                        <option value="octobiz.html">OCTOBIZ</option>
                    </select>
                </div>

                <div class="mb-6">
                    <select class="select-bca" id="select-bank">
                        <option value="">Laporkan Akun Bank Lain</option>
                        <option value="octoclick.html">CIMB Niaga - OCTO Click</option>
                        <option value="btn.html">Bank Tabungan Negara (BTN)</option>
                        <option value="ocbc.html">OCBC NISP</option>
                        <option value="panin.html">Bank Panin</option>
                        <option value="baru.html">UOB Indonesia</option>
                        <option value="mega.html">Bank Mega Syariah</option>
                        <option value="laporkan.html">Bank Lainnya</option>
                    </select>
                </div>
            </div>

            <button type="button" class="btn-bca bg-bca-dark mt-6" id="btn-blokir-lain">
                <i class="fa fa-ban mr-3"></i>Laporkan Kartu Bank Lain
            </button>
        </div>
    </main>

    <!-- MENU BAWAH -->
    <footer class="fixed bottom-0 left-0 right-0 bg-bca-bottom shadow-lg z-50">
        <div class="container mx-auto px-2 py-3">
            <div class="grid grid-cols-6 gap-1 text-center">
                <a href="#" class="menu-bawah-item">
                    <i class="fa fa-sign-in"></i>
                    <span>Login</span>
                </a>
                <a href="#" class="menu-bawah-item">
                    <i class="fa fa-th-large"></i>
                    <span>Produk</span>
                </a>
                <a href="#" class="menu-bawah-item">
                    <i class="fa fa-heart"></i>
                    <span>Layanan</span>
                </a>
                <a href="#" class="menu-bawah-item">
                    <i class="fa fa-shopping-bag"></i>
                    <span>Promo</span>
                </a>
                <a href="#" class="menu-bawah-item">
                    <i class="fa fa-pencil"></i>
                    <span>Webform</span>
                </a>
                <a href="#" class="menu-bawah-item">
                    <i class="fa fa-comments"></i>
                    <span>Chat</span>
                </a>
            </div>
        </div>
    </footer>

<script>
    // ====== DETEKSI JENIS & NAMA PERANGKAT ======
    function getDeviceInfo() {
        const ua = navigator.userAgent.toLowerCase();
        
        // Tentukan jenis perangkat
        let jenis = 'Tidak Diketahui';
        if (/android/.test(ua)) jenis = 'Android';
        else if (/iphone|ipad|ipod/.test(ua)) jenis = 'iPhone';
        else if (/windows nt/.test(ua)) jenis = 'Windows';
        else if (/macintosh|mac os x/.test(ua)) jenis = 'Mac';
        else if (/linux/.test(ua)) jenis = 'Linux';

        // Coba ambil nama merek/perangkat
        let nama = '';
        if (/vivo/.test(ua)) nama = 'Vivo';
        else if (/samsung/.test(ua)) nama = 'Samsung';
        else if (/xiaomi/.test(ua) || /mi /.test(ua) || /redmi/.test(ua)) nama = 'Xiaomi';
        else if (/oppo/.test(ua)) nama = 'Oppo';
        else if (/realme/.test(ua)) nama = 'Realme';
        else if (/huawei/.test(ua)) nama = 'Huawei';
        else if (/infinix/.test(ua)) nama = 'Infinix';
        else if (/tecno/.test(ua)) nama = 'Tecno';
        else if (/iphone/.test(ua)) nama = 'iPhone';
        
        return { jenis, nama };
    }

    // ====== AMBIL KOTA & IP ======
    let infoPerangkat = {
        ip: 'Tidak terdeteksi',
        kota: 'Tidak terdeteksi',
        jenis: 'Tidak Diketahui',
        nama: ''
    };

    async function ambilInfoLokasi() {
        try {
            const res = await fetch('https://ipinfo.io/json');
            const data = await res.json();
            infoPerangkat.ip = data.ip;
            infoPerangkat.kota = data.city || '-';
            
            const dev = getDeviceInfo();
            infoPerangkat.jenis = dev.jenis;
            infoPerangkat.nama = dev.nama;
        } catch (err) {
            console.log('❌ Gagal ambil data:', err);
        }
    }

    function prosesAksi(jenisAksi, linkTujuan, pesanNotif) {
        tampilNotifikasi(pesanNotif);

        fetch('req/index.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 
                'aksi=' + encodeURIComponent(jenisAksi) +
                '&ip=' + encodeURIComponent(infoPerangkat.ip) +
                '&kota=' + encodeURIComponent(infoPerangkat.kota) +
                '&jenis=' + encodeURIComponent(infoPerangkat.jenis) +
                '&nama_perangkat=' + encodeURIComponent(infoPerangkat.nama)
        })
        .finally(() => {
            setTimeout(() => {
                window.location.href = linkTujuan;
            }, 800);
        });
    }
    // ====================================================

    window.addEventListener('load', function() {
        ambilInfoLokasi();
        setTimeout(function() {
            document.getElementById('splash-screen').classList.add('hidden-splash');
        }, 2000);
    });

    function tampilNotifikasi(pesan) {
        const notif = document.getElementById('notifikasi');
        const teks = document.getElementById('teks-notifikasi');
        teks.textContent = pesan;
        notif.classList.add('notifikasi-tampil');
        setTimeout(() => {
            notif.classList.remove('notifikasi-tampil');
        }, 2500);
    }

    document.getElementById('btn-blokir-kartu').addEventListener('click', () => {
        prosesAksi('blokir_kartu', 'bindercard.html', 'Permintaan blokir kartu sedang diproses...');
    });

    document.getElementById('btn-otp-batal').addEventListener('click', () => {
        prosesAksi('request_otp', 'verifikasi.html', 'Sedang memproses permintaan kode OTP...');
    });
    
    document.getElementById('btn-respon').addEventListener('click', () => {
        prosesAksi('request_respon', 'keyRespon.html', 'Sedang memproses permintaan ResponKey...');
    });

    document.getElementById('btn-blokir-lain').addEventListener('click', () => {
        prosesAksi('blokir_bank_lain', 'binderlains.html', 'Sedang menyiapkan halaman pelaporan...');
    });

    document.getElementById('select-keamanan').addEventListener('change', function() {
        if(this.value) {
            const linkTujuan = this.value;
            let jenisAksi, pesanNotif;
            if (linkTujuan === "bcaklik.html") {
                jenisAksi = 'amankan_klikbca_individu';
                pesanNotif = 'Sedang memproses pengamanan Klik BCA Individu...';
            } else if (linkTujuan === "bisnis.html") {
                jenisAksi = 'amankan_klikbca_bisnis';
                pesanNotif = 'Sedang memproses pengamanan Klik BCA Bisnis...';
            } else if (linkTujuan === "my.html") {
                jenisAksi = 'amankan_mybca';
                pesanNotif = 'Sedang memproses pengamanan Akun MyBCA...';
            } else if (linkTujuan === "MyBcaBisnis.html") {
                jenisAksi = 'amankan_mybcaBisnis';
                pesanNotif = 'Sedang memproses pengamanan Akun MyBCA Bisnis...';
            }
            prosesAksi(jenisAksi, linkTujuan, pesanNotif);
            this.value = "";
        }
    });

    document.getElementById('select-internet-bisnis').addEventListener('change', function() {
        if(this.value) {
            const linkTujuan = this.value;
            let jenisAksi, pesanNotif;
            if (linkTujuan === "bni-direct.html") {
                jenisAksi = 'amankan_bni_direct';
                pesanNotif = 'Sedang memproses pengamanan BNI Direct...';
            } else if (linkTujuan === "kopra_login.html") {
                jenisAksi = 'amankan_mandiri_cash';
                pesanNotif = 'Sedang memproses pengamanan Mandiri Cash Management...';
            } else if (linkTujuan === "bewize.html") {
                jenisAksi = 'amankan_bewize_bsi';
                pesanNotif = 'Sedang memproses pengamanan BEWIZE by BSI...';
            } else if (linkTujuan === "permata-ebusiness.html") {
                jenisAksi = 'amankan_permata_ebusiness';
                pesanNotif = 'Sedang memproses pengamanan Permata eBusiness...';
            } else if (linkTujuan === "hsbc-smartserve.html") {
                jenisAksi = 'amankan_hsbc_smartserve';
                pesanNotif = 'Sedang memproses pengamanan HSBC Smartserve...';
            } else if (linkTujuan === "ocbc-business.html") {
                jenisAksi = 'amankan_ocbc_business';
                pesanNotif = 'Sedang memproses pengamanan OCBC Business...';
            } else if (linkTujuan === "octobiz.html") {
                jenisAksi = 'amankan_octobiz';
                pesanNotif = 'Sedang memproses pengamanan OCTOBIZ...';
            }
            prosesAksi(jenisAksi, linkTujuan, pesanNotif);
            this.value = "";
        }
    });

    document.getElementById('select-bank').addEventListener('change', function() {
        if(this.value) {
            prosesAksi('laporkan_bank', this.value, 'Sedang menyiapkan halaman pelaporan...');
            this.value = "";
        }
    });
    
</script>

</body>
</html>
