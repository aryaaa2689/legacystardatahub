<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glow-effect { box-shadow: 0 0 40px -10px rgba(245, 158, 11, 0.2); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] bg-gradient-to-tr from-amber-600/10 to-orange-500/10 rounded-full blur-[120px] z-0 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[100px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-4 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto glass-card shadow-xl rounded-2xl py-3 px-6 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30 group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <span class="font-extrabold text-xl text-white tracking-wide">Legacy Star</span>
            </a>
            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-300 hover:text-white transition-all flex items-center bg-slate-800/80 border border-slate-700 hover:border-amber-500 hover:shadow-[0_0_15px_rgba(245,158,11,0.2)] px-5 py-2.5 rounded-xl">
                Sign In Instead
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </nav>
    </div>

    <main class="flex-1 flex items-center justify-center pt-32 pb-12 relative z-10 px-4 sm:px-6">
        <div class="w-full max-w-md">
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center py-1.5 px-4 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-widest mb-4 shadow-sm">
                    🚀 Join the Network
                </div>
                <h2 class="text-4xl font-extrabold text-white tracking-tight mb-2">Create Account</h2>
                <p class="text-slate-400 font-medium text-lg">Access wholesale data rates instantly.</p>
            </div>

            <div class="glass-card glow-effect rounded-[2.5rem] shadow-2xl p-8 md:p-10 relative overflow-hidden">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/10 rounded-full blur-[50px] pointer-events-none"></div>

                <form method="POST" action="{{ route('register') }}" class="space-y-6 relative z-10">
                    @csrf

                    <div>
                        <label for="name" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" 
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium placeholder-slate-500 outline-none">
                        @error('name') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium placeholder-slate-500 outline-none">
                        @error('email') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium placeholder-slate-500 outline-none font-mono tracking-widest">
                        @error('password') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 text-white font-medium placeholder-slate-500 outline-none font-mono tracking-widest">
                        @error('password_confirmation') <span class="text-rose-400 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-2">
                        <label for="referred_by_code" class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-2 flex items-center justify-between">
                            <span>Referral Code</span>
                            <span class="text-slate-500 font-semibold">Optional</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-amber-500/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input id="referred_by_code" type="text" name="referred_by_code" value="{{ request()->query('ref') }}" readonly 
                                   placeholder="No referral code"
                                   class="w-full pl-11 rounded-xl border border-slate-700/50 bg-slate-900/50 text-amber-400 font-bold font-mono text-sm focus:ring-0 py-4 px-5 shadow-inner cursor-not-allowed outline-none">
                        </div>
                        <p class="text-xs text-slate-500 font-medium mt-2 leading-relaxed">If you clicked an invite link, your partner's code is securely locked here.</p>
                    </div>

                    <div class="pt-4 mt-6 border-t border-slate-700/50">
                        <button type="submit" class="w-full py-4 rounded-xl font-extrabold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(245,158,11,0.2)] flex justify-center items-center group">
                            Create Account
                            <svg class="w-5 h-5 ml-2 text-slate-800 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
            
            <p class="text-center text-xs text-slate-500 font-medium mt-8 px-6 leading-loose">
                By registering, you agree to our <br class="sm:hidden">
                <a href="#" class="text-slate-300 hover:text-amber-400 transition-colors underline decoration-slate-600 underline-offset-4">Terms of Service</a> and 
                <a href="#" class="text-slate-300 hover:text-amber-400 transition-colors underline decoration-slate-600 underline-offset-4">Privacy Policy</a>.
            </p>
        </div>
    </main>

</body>
</html>