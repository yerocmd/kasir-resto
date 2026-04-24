<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Restoran Presma</title>
    <!-- Tambahkan CDN Tailwind agar styling berjalan walau tanpa npm run dev -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #0F172A; /* Dark premium background */
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(79, 70, 229, 0.15), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(16, 185, 129, 0.15), transparent 25%);
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .input-field {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f8fafc;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #6366F1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            background: rgba(15, 23, 42, 0.8);
        }

        .submit-btn {
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .submit-btn:hover {
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.5);
            transform: translateY(-2px);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        /* 100% Pure CSS Premium Loader */
        .global-loader-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: 999999;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
            opacity: 1; visibility: visible;
        }
        .global-loader-overlay.hidden-loader { opacity: 0; visibility: hidden; }
        .premium-spinner { width: 60px; height: 60px; position: relative; animation: spinner-spin 2s linear infinite; }
        .premium-spinner circle {
            fill: transparent; stroke: #6366F1; stroke-width: 4; stroke-linecap: round;
            stroke-dasharray: 150; stroke-dashoffset: 150; animation: spinner-dash 1.5s ease-in-out infinite;
        }
        @keyframes spinner-spin { 100% { transform: rotate(360deg); } }
        @keyframes spinner-dash {
            0% { stroke-dashoffset: 150; }
            50% { stroke-dashoffset: 40; transform: rotate(135deg); }
            100% { stroke-dashoffset: 150; transform: rotate(450deg); }
        }
    </style>
</head>
<body class="antialiased p-6 relative">

    <div class="global-loader-overlay" id="page-loader">
        <svg class="premium-spinner" viewBox="0 0 50 50">
            <circle cx="25" cy="25" r="20"></circle>
        </svg>
        <div class="mt-6 text-xs font-bold text-indigo-400 tracking-[4px] uppercase animate-pulse">Memuat Sistem</div>
    </div>

    <div class="login-card relative z-10">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg shadow-indigo-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4" />
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight mb-2">Selamat Datang</h1>
            <p class="text-slate-400 text-sm">Masuk untuk mengakses sistem kasir dan manajemen.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/20 text-red-400 text-sm p-4 rounded-xl mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="mb-5">
                <label for="username" class="block text-sm font-medium text-slate-300 mb-2">Username</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                        class="input-field w-full pl-11 pr-4 py-3 rounded-xl text-sm" placeholder="Masukkan username">
                </div>
            </div>

            <div class="mb-8">
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input type="password" name="password" id="password" required
                        class="input-field w-full pl-11 pr-4 py-3 rounded-xl text-sm" placeholder="Masukkan password">
                </div>
            </div>

            <button type="submit" class="submit-btn w-full text-white font-bold py-3.5 rounded-xl text-sm tracking-wide">
                MASUK KE SISTEM
            </button>
        </form>
        
        <div class="mt-8 text-center text-xs text-slate-500 border-t border-white/5 pt-6">
            <p>Admin: <span class="text-indigo-400 font-semibold">admin</span> / <span class="text-indigo-400 font-semibold">admin</span></p>
            <p class="mt-1">Kasir: <span class="text-emerald-400 font-semibold">kasir</span> / <span class="text-emerald-400 font-semibold">kasir</span></p>
        </div>
    </div>

    <!-- Loading Screen Script -->
    <script>
        window.addEventListener('load', () => {
            setTimeout(() => {
                const overlay = document.getElementById('page-loader');
                if (overlay) overlay.classList.add('hidden-loader');
            }, 300);
        });

        document.querySelector('form').addEventListener('submit', function() {
            const overlay = document.getElementById('page-loader');
            if (overlay) overlay.classList.remove('hidden-loader');
        });
    </script>
</body>
</html>
