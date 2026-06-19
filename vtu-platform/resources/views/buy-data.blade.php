<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Mobile Data - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glow-effect { box-shadow: 0 0 40px -10px rgba(245, 158, 11, 0.2); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] bg-amber-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none z-0"></div>

    <div class="fixed w-full top-4 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-xl">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <a href="{{ route('dashboard') }}" class="font-extrabold text-xl text-white tracking-wide hover:text-amber-400 transition">Legacy Star</a>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-4 text-sm font-bold">
                <a href="{{ route('dashboard') }}" class="text-slate-300 hover:text-white transition px-2">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-slate-800 hover:bg-rose-600 text-white border border-slate-700 hover:border-rose-500 px-5 py-2.5 rounded-xl transition-all shadow-md transform hover:-translate-y-0.5">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="relative flex-1 pt-32 pb-20 flex flex-col items-center justify-center z-10">
        <div class="w-full max-w-xl mx-auto px-4 sm:px-6">
            
            <div class="text-center mb-10 relative z-10">
                <div class="inline-flex items-center py-1.5 px-4 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-bold uppercase tracking-widest mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-2 animate-pulse"></span> Internal Top-up
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-3">
                    Buy Mobile Data
                </h1>
                <p class="text-slate-400 font-medium text-lg">Select a package and top up instantly from your wallet.</p>
            </div>

            @if (session('error'))
                <div class="mb-8 bg-rose-500/10 border border-rose-500/20 text-rose-400 px-6 py-4 rounded-xl shadow-sm flex items-center animate-bounce">
                    <svg class="w-6 h-6 mr-3 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold">Error!</span> {{ session('error') }}</div>
                </div>
            @endif

            <div class="glass-card glow-effect rounded-[2rem] shadow-2xl p-8 md:p-10 relative overflow-hidden z-10">
                
                <div class="absolute -top-20 -right-20 w-48 h-48 bg-amber-500/10 rounded-full blur-[60px] pointer-events-none"></div>
                
                <div class="flex justify-between items-center bg-slate-800/50 p-5 rounded-2xl mb-8 shadow-inner relative z-10 border border-slate-700/50">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-emerald-500/10 border border-emerald-500/20 rounded-xl flex items-center justify-center text-emerald-400 mr-4">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <span class="text-slate-400 font-bold text-xs uppercase tracking-wider">Wallet Balance</span>
                    </div>
                    <h3 class="text-2xl font-black text-white tracking-tight">
                        <span class="text-amber-500 mr-1 text-xl">₵</span>{{ number_format(optional(auth()->user()->wallet)->balance ?? 0, 2) }}
                    </h3>
                </div>

                <form method="POST" action="{{ route('buy-data.process') }}" class="space-y-6 relative z-10">
                    @csrf
                    
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Select Data Package</label>
                        <div class="relative">
                            <select name="plan_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 font-bold text-white appearance-none outline-none cursor-pointer">
                                <option value="" disabled selected class="text-slate-500">-- Choose a package --</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" class="text-white font-medium py-2 bg-slate-900">
                                        {{ $plan->name }} (GHS {{ number_format($plan->display_price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-slate-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Recipient Phone Number</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <input type="tel" name="phone" required placeholder="054 XXX XXXX" maxlength="10" class="w-full pl-12 rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 pr-5 font-mono text-lg tracking-wider text-white placeholder-slate-600 outline-none shadow-inner">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 mt-2 rounded-xl font-extrabold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(245,158,11,0.2)] flex justify-center items-center group">
                        Pay & Deliver Data 
                        <svg class="w-5 h-5 ml-2 text-slate-800 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>
            </div>
            
            <div class="mt-8 text-center relative z-10">
                <p class="text-[11px] font-bold text-slate-500 flex items-center justify-center uppercase tracking-widest">
                    <svg class="w-4 h-4 text-emerald-500 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Secured by 256-bit encryption
                </p>
            </div>

        </div>
    </main>
</body>
</html>