<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MediCare Hospital Management System')</title>
    
    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS CDN for instant rendering -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        hospital: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
        }
        .glass-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glass-sidebar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(16px);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>
    @yield('styles')
</head>
<body class="min-h-screen flex bg-slate-950 text-slate-100 antialiased selection:bg-teal-500 selection:text-white">

    <!-- Sidebar Navigation -->
    <aside class="w-64 glass-sidebar fixed inset-y-0 left-0 z-30 flex flex-col transition-all duration-300">
        <!-- Logo -->
        <div class="h-20 flex items-center px-6 border-b border-slate-800/60 justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-500 to-emerald-400 flex items-center justify-center text-slate-950 font-black text-xl shadow-lg shadow-teal-500/20">
                    <i class="fa-solid fa-hospital"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-none tracking-tight text-white">MediCare</h1>
                    <span class="text-xs font-medium text-teal-400">Health ERP</span>
                </div>
            </a>
        </div>

        <!-- Role Badge -->
        <div class="px-6 py-4 border-b border-slate-800/40">
            <div class="px-3 py-2 rounded-lg bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2.5 overflow-hidden">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-300 truncate">
                        {{ auth()->user()->role ?? 'Guest' }}
                    </span>
                </div>
                <span class="text-[10px] px-2 py-0.5 rounded bg-teal-500/20 text-teal-300 border border-teal-500/30">Active</span>
            </div>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-chart-line w-5 text-center"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('appointments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('appointments.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                <span>Appointments</span>
            </a>

            <a href="{{ route('prescriptions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('prescriptions.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-file-prescription w-5 text-center"></i>
                <span>Prescriptions</span>
            </a>

            <a href="{{ route('patients.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('patients.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-user-injured w-5 text-center"></i>
                <span>Patients & EHR</span>
            </a>

            <a href="{{ route('doctors.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('doctors.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-user-md w-5 text-center"></i>
                <span>Doctors Roster</span>
            </a>

            <a href="{{ route('medical-records.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('medical-records.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-folder-open w-5 text-center"></i>
                <span>Medical Records</span>
            </a>

            <a href="{{ route('pharmacy.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('pharmacy.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-pills w-5 text-center"></i>
                <span>Pharmacy Stock</span>
            </a>

            <a href="{{ route('billing.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('billing.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-center"></i>
                <span>Billing & Invoices</span>
            </a>

            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium text-sm transition-all {{ request()->routeIs('reports.*') ? 'bg-teal-500 text-slate-950 font-semibold shadow-lg shadow-teal-500/20' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                <span>Reports & Analytics</span>
            </a>
        </nav>

        <!-- User Footer & Logout -->
        <div class="p-4 border-t border-slate-800/60">
            <div class="flex items-center justify-between mb-3 px-2">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-teal-400 text-sm">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-sm font-medium text-slate-200 truncate">{{ auth()->user()->name ?? 'User' }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? '' }}</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold bg-slate-900 hover:bg-red-500/20 text-slate-400 hover:text-red-400 border border-slate-800 hover:border-red-500/30 transition-all">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 pl-64 flex flex-col min-h-screen">
        <!-- Top Header Navigation -->
        <header class="h-20 px-8 border-b border-slate-800/60 bg-slate-950/80 backdrop-blur-md sticky top-0 z-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <h2 class="text-xl font-bold text-white tracking-tight">@yield('header_title', 'Hospital Overview')</h2>
            </div>

            <div class="flex items-center gap-4">
                <!-- Role Switcher Shortcuts -->
                <div class="hidden md:flex items-center bg-slate-900 p-1 rounded-xl border border-slate-800 text-xs">
                    <span class="px-2 text-slate-400 font-medium">Quick Switch:</span>
                    <a href="{{ route('login.quick', 'admin') }}" class="px-2.5 py-1 rounded-lg {{ auth()->user()->role === 'admin' ? 'bg-teal-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white' }}">Admin</a>
                    <a href="{{ route('login.quick', 'doctor') }}" class="px-2.5 py-1 rounded-lg {{ auth()->user()->role === 'doctor' ? 'bg-teal-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white' }}">Doctor</a>
                    <a href="{{ route('login.quick', 'patient') }}" class="px-2.5 py-1 rounded-lg {{ auth()->user()->role === 'patient' ? 'bg-teal-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white' }}">Patient</a>
                    <a href="{{ route('login.quick', 'pharmacist') }}" class="px-2.5 py-1 rounded-lg {{ auth()->user()->role === 'pharmacist' ? 'bg-teal-500 text-slate-950 font-bold' : 'text-slate-400 hover:text-white' }}">Pharmacy</a>
                </div>

                <a href="{{ route('appointments.create') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-semibold text-xs flex items-center gap-2 shadow-lg shadow-teal-500/20 transition-all">
                    <i class="fa-solid fa-plus"></i>
                    <span>Book Appointment</span>
                </a>
            </div>
        </header>

        <!-- Main Body Area -->
        <main class="flex-1 p-8 space-y-6">
            <!-- Flash Notification Alert -->
            @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-between text-sm shadow-lg">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-400/60 hover:text-emerald-400"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-between text-sm shadow-lg">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-400/60 hover:text-rose-400"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="px-8 py-4 border-t border-slate-800/60 text-xs text-slate-500 flex items-center justify-between">
            <p>&copy; {{ date('Y') }} MediCare Health Management System. All rights reserved.</p>
            <p>Built with Laravel 13 & Tailwind CSS</p>
        </footer>
    </div>

    @yield('scripts')
</body>
</html>
