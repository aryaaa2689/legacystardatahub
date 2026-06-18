<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] bg-gradient-to-tr from-indigo-300/30 to-purple-400/30 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-9 h-9 bg-[#13111C] rounded-full flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-extrabold text-lg text-[#13111C] tracking-tight">PrimePeak</span>
            </a>
            <a href="{{ route('login') }}" class="text-sm font-extrabold text-slate-500 hover:text-[#13111C] transition-all flex items-center bg-white border border-slate-200 hover:border-slate-300 hover:shadow-sm px-5 py-2.5 rounded-full">
                Sign In Instead
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </nav>
    </div>

    <main class="flex-1 flex items-center justify-center pt-32 pb-12 relative z-10 px-4 sm:px-6">
        <div class="w-full max-w-md">
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center py-1.5 px-4 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest mb-4 shadow-sm">
                    🚀 Join the Network
                </div>
                <h2 class="text-4xl font-extrabold text-[#13111C] tracking-tight mb-2">Create Account</h2>
                <p class="text-slate-500 font-medium text-lg">Access wholesale data rates instantly.</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 p-8 md:p-10 relative overflow-hidden">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-[40px] pointer-events-none"></div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5 relative z-10">
                    @csrf

                    <div>
                        <label for="name" class="block text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe" 
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 text-[#13111C] font-bold placeholder-slate-400 outline-none">
                        @error('name') <span class="text-rose-500 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 text-[#13111C] font-bold placeholder-slate-400 outline-none">
                        @error('email') <span class="text-rose-500 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 text-[#13111C] font-bold placeholder-slate-400 outline-none font-mono tracking-widest">
                        @error('password') <span class="text-rose-500 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 text-[#13111C] font-bold placeholder-slate-400 outline-none font-mono tracking-widest">
                        @error('password_confirmation') <span class="text-rose-500 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-2">
                        <label for="referred_by_code" class="block text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-2 flex items-center justify-between">
                            <span>Referral Code</span>
                            <span class="text-slate-300 font-bold">Optional</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input id="referred_by_code" type="text" name="referred_by_code" value="{{ request()->query('ref') }}" readonly 
                                   placeholder="No referral code"
                                   class="w-full pl-11 rounded-2xl border border-indigo-100 bg-indigo-50/50 text-indigo-700 font-bold font-mono text-sm focus:ring-0 focus:border-indigo-100 py-4 px-5 shadow-inner cursor-not-allowed outline-none">
                        </div>
                        <p class="text-xs text-slate-400 font-semibold mt-2 leading-relaxed">If you clicked an invite link, your partner's code is securely locked here.</p>
                    </div>

                    <div class="pt-4 mt-6 border-t border-slate-100">
                        <button type="submit" class="w-full py-4 rounded-2xl font-extrabold text-white bg-[#13111C] hover:bg-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all transform hover:-translate-y-1 shadow-[0_8px_30px_rgb(0,0,0,0.12)] flex justify-center items-center group">
                            Create Account
                            <svg class="w-5 h-5 ml-2 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>
            </div>
            
            <p class="text-center text-xs text-slate-400 font-bold mt-8 px-6 leading-loose">
                By registering, you agree to our <br class="sm:hidden">
                <a href="#" class="text-[#13111C] hover:text-indigo-600 transition-colors underline decoration-slate-300 underline-offset-4">Terms of Service</a> and 
                <a href="#" class="text-[#13111C] hover:text-indigo-600 transition-colors underline decoration-slate-300 underline-offset-4">Privacy Policy</a>.
            </p>
        </div>
    </main>

</body>
</html>