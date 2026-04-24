<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Restoran Presma</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Tailwind CDN for development without Vite as fallback -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F4F7FE; /* Premium light clean background */
        }
        
        /* Interactive Button Effect */
        .btn-interact {
            transition: transform 0.15s ease-in-out;
        }
        .btn-interact:active {
            transform: scale(0.95);
        }

        /* 100% Pure CSS Premium Loader (Works everywhere) */
        .global-loader-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 999999;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
            opacity: 1; visibility: visible;
        }
        .global-loader-overlay.hidden-loader {
            opacity: 0; visibility: hidden;
        }
        .premium-spinner {
            width: 60px; height: 60px; position: relative;
            animation: spinner-spin 2s linear infinite;
        }
        .premium-spinner circle {
            fill: transparent; stroke: #4F46E5; stroke-width: 4; stroke-linecap: round;
            stroke-dasharray: 150; stroke-dashoffset: 150;
            animation: spinner-dash 1.5s ease-in-out infinite;
        }
        @keyframes spinner-spin { 100% { transform: rotate(360deg); } }
        @keyframes spinner-dash {
            0% { stroke-dashoffset: 150; }
            50% { stroke-dashoffset: 40; transform: rotate(135deg); }
            100% { stroke-dashoffset: 150; transform: rotate(450deg); }
        }
        .top-progress-bar {
            position: fixed; top: 0; left: 0; height: 3px;
            background: linear-gradient(90deg, #4F46E5, #EC4899, #10B981);
            z-index: 9999999; width: 0%; opacity: 0;
            transition: width 0.3s ease, opacity 0.3s ease;
            box-shadow: 0 0 10px rgba(79,70,229,0.5);
        }
        .loader-text {
            margin-top: 24px; font-size: 12px; font-weight: 700;
            color: #4F46E5; letter-spacing: 4px; text-transform: uppercase;
            animation: pulse-text 1.5s infinite;
        }
        @keyframes pulse-text { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
    </style>
</head>
<body class="antialiased text-gray-800 relative">

    <div class="top-progress-bar" id="top-progress"></div>
    <div class="global-loader-overlay" id="page-loader">
        <svg class="premium-spinner" viewBox="0 0 50 50">
            <circle cx="25" cy="25" r="20"></circle>
        </svg>
        <div class="loader-text">Memuat Sistem</div>
    </div>

    <div class="flex min-h-screen">
    
    <!-- Sidebar - Premium dark mode -->
    <aside class="w-[280px] bg-slate-900 min-h-screen flex flex-col text-gray-300" style="background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);">
        <!-- Logo / User Info -->
        <div class="px-8 pt-10 pb-6 border-b border-white/10 mb-4">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg" style="box-shadow: 0 0 15px rgba(79,70,229,0.5); background: linear-gradient(135deg, #6366f1, #9333ea);">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                    </svg>
                </div>
                <h1 class="text-white text-xl font-bold tracking-tight">Restoran Presma</h1>
            </div>

            <div class="flex items-center bg-white/5 rounded-xl p-3 border border-white/5">
                <div class="w-9 h-9 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm mr-3">
                    {{ strtoupper(substr(Auth::user()->name ?? 'G', 0, 2)) }}
                </div>
                <div>
                    <p class="text-[13px] font-semibold text-white">{{ Auth::user()->name ?? 'Guest' }}</p>
                    <p class="text-[11px] text-indigo-300 font-medium tracking-wide">{{ Auth::user()->username ?? 'guest' }} ({{ ucfirst(Auth::user()->role ?? 'Kasir') }})</p>
                </div>
            </div>
            
            <!-- Shift Selector Button -->
            <button onclick="openGlobalShiftModal()" class="mt-3 w-full flex items-center justify-between px-3 py-2 rounded-lg bg-indigo-600/20 border border-indigo-500/30 text-indigo-300 hover:bg-indigo-600/40 hover:text-white transition-colors group">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="text-xs font-semibold">Shift: <span id="globalShiftDisplay" class="text-white">Pagi</span></span>
                </div>
                <svg class="w-4 h-4 opacity-50 group-hover:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg>
            </button>
        </div>

        <!-- Navigation -->
        <!-- Navigation -->
        <nav class="flex-1 px-4 space-y-2 overflow-y-auto mt-2">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="btn-interact {{ request()->routeIs('dashboard') ? 'flex items-center space-x-3 text-white px-4 py-3 rounded-xl transition-all font-medium text-sm shadow-[0_4px_12px_rgba(79,70,229,0.4)] bg-gradient-to-r from-[#4F46E5] to-[#7C3AED] border border-[#4F46E5]/50' : 'flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl transition-all font-medium text-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>Dashboard</span>
            </a>
            
            <!-- Stok Produk -->
            @if(Auth::user() && Auth::user()->role === 'admin')
            <a href="{{ route('stok.index') }}" class="btn-interact {{ request()->routeIs('stok.*') ? 'flex items-center space-x-3 text-white px-4 py-3 rounded-xl transition-all font-medium text-sm shadow-[0_4px_12px_rgba(79,70,229,0.4)] bg-gradient-to-r from-[#4F46E5] to-[#7C3AED] border border-[#4F46E5]/50' : 'flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl transition-all font-medium text-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                <span>Stok Produk</span>
            </a>
            @endif

            <!-- Kasir -->
            <a href="{{ route('kasir.index') }}" class="btn-interact {{ request()->routeIs('kasir.*') ? 'flex items-center space-x-3 text-white px-4 py-3 rounded-xl transition-all font-medium text-sm shadow-[0_4px_12px_rgba(79,70,229,0.4)] bg-gradient-to-r from-[#4F46E5] to-[#7C3AED] border border-[#4F46E5]/50' : 'flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl transition-all font-medium text-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                </svg>
                <span>Kasir (POS)</span>
            </a>

            <!-- Detail Penjualan -->
            <a href="{{ route('penjualan') }}" class="btn-interact {{ request()->routeIs('penjualan') ? 'flex items-center space-x-3 text-white px-4 py-3 rounded-xl transition-all font-medium text-sm shadow-[0_4px_12px_rgba(79,70,229,0.4)] bg-gradient-to-r from-[#4F46E5] to-[#7C3AED] border border-[#4F46E5]/50' : 'flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl transition-all font-medium text-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                </svg>
                <span>Detail Penjualan</span>
            </a>

            <!-- Data Petugas -->
            @if(Auth::user() && Auth::user()->role === 'admin')
            <a href="{{ route('petugas') }}" class="btn-interact {{ request()->routeIs('petugas') ? 'flex items-center space-x-3 text-white px-4 py-3 rounded-xl transition-all font-medium text-sm shadow-[0_4px_12px_rgba(79,70,229,0.4)] bg-gradient-to-r from-[#4F46E5] to-[#7C3AED] border border-[#4F46E5]/50' : 'flex items-center space-x-3 text-gray-400 hover:text-white hover:bg-white/5 px-4 py-3 rounded-xl transition-all font-medium text-sm' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                </svg>
                <span>Data Petugas</span>
            </a>
            @endif
        </nav>

        <!-- Logout -->
        <div class="px-6 py-6 border-t border-gray-800/60 mt-auto">
            <a href="{{ url('/logout') }}" class="btn-interact flex items-center space-x-3 text-gray-500 hover:text-red-400 transition-colors font-medium text-sm w-full text-left">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto w-[calc(100%-280px)] text-gray-900">
        <div class="w-full max-w-[1200px] mx-auto">
            @yield('content')
        </div>
    </main>

    @stack('scripts')

    <!-- Loading Screen Script -->
    <script>
        let progressInterval;
        function startLoader() {
            const bar = document.getElementById('top-progress');
            if (bar) {
                bar.style.opacity = '1'; bar.style.width = '0%';
                let p = 0; clearInterval(progressInterval);
                progressInterval = setInterval(() => { p += Math.random() * 10; if (p > 90) p = 90; bar.style.width = p + '%'; }, 200);
            }
            const overlay = document.getElementById('page-loader');
            if (overlay) overlay.classList.remove('hidden-loader');
        }

        function stopLoader() {
            const bar = document.getElementById('top-progress');
            if (bar) {
                clearInterval(progressInterval); bar.style.width = '100%';
                setTimeout(() => { bar.style.opacity = '0'; setTimeout(() => { bar.style.width = '0%'; }, 300); }, 300);
            }
            const overlay = document.getElementById('page-loader');
            if (overlay) overlay.classList.add('hidden-loader');
        }

        window.addEventListener('load', stopLoader);
        window.addEventListener('pageshow', function(e) { if (e.persisted) stopLoader(); });

        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.href && !link.target && !link.href.includes('#') && link.hostname === window.location.hostname) {
                if (!link.hasAttribute('download')) startLoader();
            }
        });

        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form && form.method && form.method.toUpperCase() !== 'GET') {
                if (!form.checkValidity || form.checkValidity()) startLoader();
            }
        });

        // Global Audio Beep Logic
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        function playBeep(type = 'success') {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);
            
            if (type === 'success') {
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(800, audioCtx.currentTime); // 800Hz
                oscillator.frequency.exponentialRampToValueAtTime(1200, audioCtx.currentTime + 0.1);
                gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.1);
                oscillator.start(audioCtx.currentTime);
                oscillator.stop(audioCtx.currentTime + 0.1);
            } else if (type === 'error') {
                oscillator.type = 'sawtooth';
                oscillator.frequency.setValueAtTime(300, audioCtx.currentTime);
                oscillator.frequency.exponentialRampToValueAtTime(100, audioCtx.currentTime + 0.2);
                gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.2);
                oscillator.start(audioCtx.currentTime);
                oscillator.stop(audioCtx.currentTime + 0.2);
            } else if (type === 'click') {
                oscillator.type = 'sine';
                oscillator.frequency.setValueAtTime(600, audioCtx.currentTime);
                gainNode.gain.setValueAtTime(0.05, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.05);
                oscillator.start(audioCtx.currentTime);
                oscillator.stop(audioCtx.currentTime + 0.05);
            }
        }

        // Global SweetAlert Toast Setup
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Detect Laravel Session Flash for SweetAlert
        @if(session('success'))
            Toast.fire({ icon: 'success', title: '{{ session('success') }}' });
        @endif
        @if(session('error'))
            Toast.fire({ icon: 'error', title: '{{ session('error') }}' });
        @endif
    </script>

    <!-- GLOBAL SHIFT MODAL -->
    <div id="globalShiftModal" class="fixed inset-0 z-[999] flex items-center justify-center hidden">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" onclick="closeGlobalShiftModal()"></div>
        
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 relative z-10 transform scale-95 opacity-0 transition-all duration-200" id="globalShiftPanel">
            <div class="p-6 text-center">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pilih Shift Kerja</h3>
                <p class="text-sm text-gray-500 mb-6">Pilih shift Anda saat ini agar semua transaksi terekam pada sesi yang tepat.</p>
                
                <div class="space-y-3">
                    <button onclick="saveGlobalShift('Pagi')" class="w-full py-3 px-4 border-2 border-amber-100 bg-amber-50 text-amber-700 font-bold rounded-xl hover:bg-amber-100 transition-colors flex justify-between items-center group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>
                            Shift Pagi (06:00 - 14:00)
                        </div>
                    </button>
                    
                    <button onclick="saveGlobalShift('Siang')" class="w-full py-3 px-4 border-2 border-blue-100 bg-blue-50 text-blue-700 font-bold rounded-xl hover:bg-blue-100 transition-colors flex justify-between items-center group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" /></svg>
                            Shift Siang (14:00 - 22:00)
                        </div>
                    </button>
                    
                    <button onclick="saveGlobalShift('Malam')" class="w-full py-3 px-4 border-2 border-indigo-100 bg-indigo-50 text-indigo-700 font-bold rounded-xl hover:bg-indigo-100 transition-colors flex justify-between items-center group">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                            Shift Malam (22:00 - 06:00)
                        </div>
                    </button>
                </div>
            </div>
            <div class="p-4 border-t border-gray-100 bg-gray-50 rounded-b-2xl">
                <button onclick="closeGlobalShiftModal()" class="w-full py-2.5 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openGlobalShiftModal() {
            if (typeof playBeep === 'function') playBeep('click');
            const modal = document.getElementById('globalShiftModal');
            const panel = document.getElementById('globalShiftPanel');
            modal.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('scale-95', 'opacity-0');
                panel.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeGlobalShiftModal() {
            const modal = document.getElementById('globalShiftModal');
            const panel = document.getElementById('globalShiftPanel');
            panel.classList.remove('scale-100', 'opacity-100');
            panel.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }

        function saveGlobalShift(shiftName) {
            localStorage.setItem('kasir_shift', shiftName);
            const display = document.getElementById('globalShiftDisplay');
            if(display) display.innerText = shiftName;
            
            if (typeof playBeep === 'function') playBeep('success');
            if (typeof Toast !== 'undefined') {
                Toast.fire({ icon: 'success', title: 'Shift aktif diubah ke ' + shiftName });
            }
            closeGlobalShiftModal();
        }

        document.addEventListener('DOMContentLoaded', () => {
            const currentShift = localStorage.getItem('kasir_shift') || 'Pagi';
            const display = document.getElementById('globalShiftDisplay');
            if(display) display.innerText = currentShift;
        });
    </script>
    
    @stack('scripts')
</body>
</html>
