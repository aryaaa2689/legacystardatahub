<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glow-effect { box-shadow: 0 0 40px -10px rgba(245, 158, 11, 0.2); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] bg-amber-600/10 rounded-full blur-[120px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[400px] bg-blue-600/10 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-lg">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30 group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <span class="font-extrabold text-xl text-white tracking-wide">Legacy Star</span>
            </a>
            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-300 hover:text-white transition-all flex items-center bg-slate-800/80 border border-slate-700 hover:border-amber-500 hover:shadow-[0_0_15px_rgba(245,158,11,0.2)] px-5 py-2.5 rounded-xl">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                Back to Login
            </a>
        </nav>
    </div>

    <main class="flex-1 flex items-center justify-center pt-32 pb-12 relative z-10 px-4 sm:px-6">
        <div class="w-full max-w-md">
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center py-1.5 px-4 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-widest mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-2 animate-pulse"></span> Secure Update
                </div>
                <h2 class="text-4xl font-extrabold text-white tracking-tight mb-2">Create New Password</h2>
                <p class="text-slate-400 font-medium text-base px-2">Set a strong password to secure your Legacy Star account.</p>
            </div>

            <div class="glass-card glow-effect rounded-3xl p-8 md:p-10 relative overflow-hidden border border-slate-700/50">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/10 rounded-full blur-[40px] pointer-events-none"></div>

                <form method="POST" action="{{ route('password.store') }}" class="space-y-6 relative z-10">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium outline-none placeholder-slate-500">
                        @error('email') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">New Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium placeholder-slate-600 outline-none tracking-widest font-mono">
                        @error('password') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Confirm New Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium placeholder-slate-600 outline-none tracking-widest font-mono">
                        @error('password_confirmation') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 mt-6 border-t border-slate-700/50">
                        <button type="submit" class="w-full py-4 rounded-xl font-bold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-colors transform hover:-translate-y-1 shadow-[0_0_20px_rgba(245,158,11,0.2)] flex justify-center items-center group">
                            Reset Password
                            <svg class="w-5 h-5 ml-2 text-slate-800 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
            
        </div>
    </main>

</body>
</html>