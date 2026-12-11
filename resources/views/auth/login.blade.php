<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediCare Hospital Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #090d16; }
        .glass { background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-950 via-slate-900 to-teal-950 text-slate-100">

    <div class="w-full max-w-md">
        <!-- Logo Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-teal-500 to-emerald-400 text-slate-950 text-3xl font-black shadow-xl shadow-teal-500/20 mb-4">
                <i class="fa-solid fa-hospital"></i>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">MediCare ERP Portal</h1>
            <p class="text-xs text-slate-400 mt-1">Hospital & Clinical Healthcare Management</p>
        </div>

        <!-- Login Form Card -->
        <div class="glass p-8 rounded-3xl shadow-2xl space-y-6">
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" name="email" value="admin@hospital.com" required class="w-full pl-10 pr-4 py-3 bg-slate-900/90 border border-slate-700/80 rounded-xl text-slate-100 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 placeholder-slate-500 transition-all">
                    </div>
                    @error('email')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" value="password" required class="w-full pl-10 pr-4 py-3 bg-slate-900/90 border border-slate-700/80 rounded-xl text-slate-100 text-sm focus:outline-none focus:border-teal-500 focus:ring-1 focus:ring-teal-500 placeholder-slate-500 transition-all">
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-teal-500 to-emerald-500 hover:from-teal-400 hover:to-emerald-400 text-slate-950 font-bold text-sm shadow-lg shadow-teal-500/25 transition-all">
                    Sign In to Portal
                </button>
            </form>

            <div class="relative flex py-2 items-center">
                <div class="flex-grow border-t border-slate-800"></div>
                <span class="flex-shrink mx-4 text-slate-500 text-xs font-medium uppercase">Or Quick Demo Login</span>
                <div class="flex-grow border-t border-slate-800"></div>
            </div>

            <!-- Role Selector Buttons -->
            <div class="grid grid-cols-2 gap-2.5">
                <a href="{{ route('login.quick', 'admin') }}" class="p-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-teal-500/50 hover:bg-slate-800/80 transition-all text-left">
                    <div class="text-teal-400 font-semibold text-xs flex items-center justify-between">
                        <span>Admin</span>
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-0.5 truncate">admin@hospital.com</p>
                </a>

                <a href="{{ route('login.quick', 'doctor') }}" class="p-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-teal-500/50 hover:bg-slate-800/80 transition-all text-left">
                    <div class="text-emerald-400 font-semibold text-xs flex items-center justify-between">
                        <span>Doctor</span>
                        <i class="fa-solid fa-user-md"></i>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-0.5 truncate">dr.sharma@hospital.com</p>
                </a>

                <a href="{{ route('login.quick', 'patient') }}" class="p-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-teal-500/50 hover:bg-slate-800/80 transition-all text-left">
                    <div class="text-cyan-400 font-semibold text-xs flex items-center justify-between">
                        <span>Patient</span>
                        <i class="fa-solid fa-user-injured"></i>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-0.5 truncate">rahul@example.com</p>
                </a>

                <a href="{{ route('login.quick', 'pharmacist') }}" class="p-3 rounded-xl bg-slate-900 border border-slate-800 hover:border-teal-500/50 hover:bg-slate-800/80 transition-all text-left">
                    <div class="text-amber-400 font-semibold text-xs flex items-center justify-between">
                        <span>Pharmacy</span>
                        <i class="fa-solid fa-pills"></i>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-0.5 truncate">pharmacy@hospital.com</p>
                </a>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">Default demo password for all accounts: <code class="text-teal-400 font-bold bg-slate-900 px-2 py-0.5 rounded">password</code></p>
    </div>

</body>
</html>
