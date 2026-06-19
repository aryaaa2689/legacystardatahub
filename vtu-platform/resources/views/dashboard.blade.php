<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glass-dark { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.8); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 1); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col overflow-x-hidden">

    <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-amber-600/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-0 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="fixed w-full top-4 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-xl">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <span class="font-extrabold text-xl text-white tracking-wide hidden sm:block">Legacy Star</span>
            </div>
            <div class="flex items-center space-x-4 md:space-x-6 text-sm font-bold">
                <span class="hidden md:inline-block text-slate-400 font-medium">Hello, <span class="text-white font-bold">{{ Auth::user()->name }}</span></span>
                
                <a href="{{ route('reseller-hub') }}" class="text-amber-500 hover:text-amber-400 transition flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span class="hidden sm:inline">Reseller Hub</span>
                </a>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-white transition border-l border-slate-700 pl-4 sm:pl-6 hidden sm:inline-block">Admin</a>
                @endif
                
                <form method="POST" action="{{ route('logout') }}" class="inline pl-2 border-l border-slate-700 sm:pl-4">
                    @csrf
                    <button type="submit" class="bg-slate-800 text-white px-5 py-2.5 rounded-xl hover:bg-rose-600 transition-all shadow-md transform hover:-translate-y-0.5 border border-slate-700 hover:border-rose-500">Logout</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="relative pt-32 pb-20 flex-grow z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-2">
                    Welcome back, <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">{{ explode(' ', Auth::user()->name)[0] }}</span>
                </h1>
                <p class="text-slate-400 font-medium text-lg">Manage your data top-ups, track referrals, and view your ledger.</p>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl shadow-sm flex items-center max-w-2xl">
                    <svg class="w-6 h-6 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold">Success!</span> {{ session('success') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-8 bg-rose-500/10 border border-rose-500/20 text-rose-400 px-6 py-4 rounded-xl shadow-sm flex items-center max-w-2xl">
                    <svg class="w-6 h-6 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold">Error!</span> {{ session('error') }}</div>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
                
                <div class="xl:col-span-5 flex flex-col gap-8">
                    
                    <div class="bg-gradient-to-br from-[#1E293B] to-[#0F172A] rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.4)] border border-slate-700/50 p-8 relative overflow-hidden group">
                        <div class="absolute -top-20 -right-20 w-48 h-48 bg-amber-500/10 rounded-full blur-[50px] pointer-events-none group-hover:bg-amber-500/20 transition-all duration-500"></div>
                        
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-6">
                                <div class="inline-flex items-center py-1.5 px-3 rounded-md bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-black uppercase tracking-widest">
                                    Available Balance
                                </div>
                                <div class="w-10 h-10 bg-slate-800 border border-slate-700 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                </div>
                            </div>

                            <h3 class="text-4xl sm:text-5xl font-black text-white tracking-tight mb-8">
                                <span class="text-amber-500 text-3xl sm:text-4xl mr-1">₵</span>{{ number_format(Auth::user()->wallet->balance ?? 0, 2) }}
                            </h3>
                            
                            <form method="POST" action="{{ route('pay') }}">
                                @csrf
                                <div class="flex items-center space-x-3 bg-slate-900/80 p-2 rounded-xl border border-slate-700 shadow-inner">
                                    <input type="number" name="amount" placeholder="Amount (GHS)" required min="1" class="w-full bg-transparent border-none text-white placeholder-slate-500 focus:ring-0 px-4 font-bold outline-none">
                                    <button type="submit" class="shrink-0 bg-amber-500 hover:bg-amber-400 text-slate-900 font-extrabold py-3 px-6 rounded-lg transition shadow-[0_0_15px_rgba(245,158,11,0.3)] text-sm flex items-center">
                                        Fund <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="glass-card rounded-[2rem] p-8"
                         x-data="{ 
                            selectedNetwork: '', 
                            plans: {{ Js::from($dataPlans) }},
                            filteredPlans: [],
                            filterPlans() {
                                this.filteredPlans = this.plans.filter(plan => plan.network_id == this.selectedNetwork);
                            }
                         }">
                        
                        <h3 class="text-2xl font-extrabold text-white mb-6 tracking-tight">Quick Top-up</h3>
                        
                        <form method="POST" action="{{ route('checkout.process') }}" class="space-y-6">
                            @csrf
                            
                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Select Network</label>
                                <div class="grid grid-cols-3 gap-3">
                                    @foreach($networks as $network)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="network" value="{{ $network->id }}" x-model="selectedNetwork" @change="filterPlans()" class="peer sr-only" required>
                                            <div class="text-center px-2 py-3.5 rounded-xl border border-slate-700 bg-slate-800/50 font-extrabold text-slate-400 hover:bg-slate-700/50 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 peer-checked:text-amber-400 transition-all">
                                                {{ $network->name }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div x-show="selectedNetwork !== ''" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Choose Package</label>
                                <div class="relative">
                                    <select name="plan_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-4 font-bold text-white appearance-none outline-none cursor-pointer">
                                        <option value="" disabled selected class="text-slate-500">Select a data plan...</option>
                                        <template x-for="plan in filteredPlans" :key="plan.id">
                                            <option :value="plan.api_plan_id" x-text="plan.name + ' - GHS ' + Number(plan.sell_price).toFixed(2)" class="bg-slate-900 text-white"></option>
                                        </template>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Recipient Phone</label>
                                <input type="tel" name="phone" placeholder="054 XXX XXXX" required maxlength="10" class="w-full rounded-xl border border-slate-700 bg-slate-800/80 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-4 font-mono text-lg tracking-wider text-white placeholder-slate-500 outline-none">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-3">Payment Source</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="wallet" checked class="peer sr-only" required>
                                        <div class="p-4 rounded-xl border border-slate-700 bg-slate-800/50 text-sm font-extrabold text-slate-400 hover:bg-slate-700/50 peer-checked:border-amber-500 peer-checked:bg-amber-500/10 peer-checked:text-amber-400 transition-all flex flex-col items-center justify-center gap-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                            Wallet
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_method" value="direct" class="peer sr-only" required>
                                        <div class="p-4 rounded-xl border border-slate-700 bg-slate-800/50 text-sm font-extrabold text-slate-400 hover:bg-slate-700/50 peer-checked:border-blue-500 peer-checked:bg-blue-500/10 peer-checked:text-blue-400 transition-all flex flex-col items-center justify-center gap-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                            Direct (MoMo)
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-4 mt-2 rounded-xl font-extrabold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(245,158,11,0.2)] flex justify-center items-center">
                                Buy Data <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    </div>

                    <div class="glass-card rounded-[2rem] overflow-hidden relative group"
                         x-data="{ 
                            copyText: '{{ url('/register?ref=' . Auth::user()->referral_code) }}',
                            copied: false,
                            copyToClipboard() {
                                navigator.clipboard.writeText(this.copyText);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2000);
                            }
                         }">
                        
                        <div class="absolute right-0 bottom-0 opacity-10 text-amber-500 transform translate-x-1/4 translate-y-1/4 pointer-events-none">
                            <svg width="200" height="200" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>
                        </div>

                        <div class="p-8 border-b border-slate-700/50 bg-slate-800/30">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-2xl font-extrabold text-white tracking-tight">Invite & Earn</h3>
                                <div class="w-10 h-10 bg-amber-500/10 border border-amber-500/20 text-amber-400 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            </div>
                            <p class="text-sm text-slate-400 font-medium leading-relaxed">Earn a lifetime 3% commission directly to your wallet every time your friends purchase data.</p>
                        </div>

                        <div class="grid grid-cols-2 divide-x divide-slate-700/50 border-b border-slate-700/50 bg-slate-900/20">
                            <div class="p-6">
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Total Referrals</p>
                                <p class="text-3xl font-black text-white">{{ number_format($referralCount ?? 0) }}</p>
                            </div>
                            <div class="p-6">
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Total Earned</p>
                                <p class="text-3xl font-black text-emerald-400">₵{{ number_format($referralEarnings ?? 0, 2) }}</p>
                            </div>
                        </div>

                        <div class="p-6 bg-slate-800/30">
                            <div class="flex items-center p-1.5 bg-slate-900 border border-slate-700 rounded-xl shadow-inner">
                                <input type="text" readonly :value="copyText" class="w-full bg-transparent text-slate-400 text-xs font-mono px-3 focus:outline-none truncate">
                                <button @click="copyToClipboard()" class="shrink-0 bg-slate-800 border border-slate-700 hover:bg-slate-700 text-white font-bold py-2.5 px-5 rounded-lg transition flex items-center justify-center w-28">
                                    <span x-text="copied ? 'Copied!' : 'Copy Link'" :class="copied ? 'text-emerald-400' : ''"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="xl:col-span-7">
                    <div class="glass-card rounded-[2.5rem] overflow-hidden h-full flex flex-col max-h-[1000px]">
                        
                        <div class="p-8 border-b border-slate-700/50 flex justify-between items-center bg-slate-800/30 shrink-0">
                            <div>
                                <h3 class="text-2xl font-extrabold text-white tracking-tight">Ledger</h3>
                                <p class="text-sm text-slate-400 font-medium mt-1">Your recent deposits and purchases</p>
                            </div>
                            <div class="w-10 h-10 bg-slate-800 border border-slate-700 text-slate-400 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-y-auto custom-scrollbar bg-slate-900/20">
                            @if($recentTransactions->isEmpty())
                                <div class="h-full flex flex-col items-center justify-center p-12 text-center min-h-[400px]">
                                    <div class="w-20 h-20 bg-slate-800/50 rounded-full flex items-center justify-center mb-6 border border-slate-700/50">
                                        <svg class="h-8 w-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <p class="text-white font-extrabold text-lg">No history yet</p>
                                    <p class="text-sm text-slate-400 font-medium mt-2 max-w-sm mx-auto">Fund your wallet or make your first data purchase to see your transactions.</p>
                                </div>
                            @else
                                <ul class="divide-y divide-slate-700/50">
                                    @foreach($recentTransactions as $txn)
                                        <li class="p-6 hover:bg-slate-800/40 transition duration-200 ease-in-out group">
                                            <div class="flex items-center justify-between">
                                                
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 mr-5">
                                                        @if($txn->type === 'deposit')
                                                            <div class="h-12 w-12 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400 group-hover:scale-110 transition-transform">
                                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                                            </div>
                                                        @elseif($txn->type === 'referral_bonus')
                                                            <div class="h-12 w-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 group-hover:scale-110 transition-transform">
                                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            </div>
                                                        @else
                                                            <div class="h-12 w-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 group-hover:scale-110 transition-transform">
                                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    
                                                    <div>
                                                        <p class="text-base font-extrabold text-white">{{ $txn->description ?? ucfirst(str_replace('_', ' ', $txn->type)) }}</p>
                                                        <div class="flex items-center mt-1.5 space-x-2">
                                                            <span class="text-[10px] text-slate-400 font-mono bg-slate-900 border border-slate-700 px-2 py-0.5 rounded-md uppercase tracking-wider font-bold">{{ $txn->reference }}</span>
                                                            <span class="text-[11px] text-slate-500 font-medium">{{ $txn->created_at->format('M d • g:i A') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="text-right flex flex-col items-end">
                                                    <p class="text-lg font-black tracking-tight {{ in_array($txn->type, ['deposit', 'referral_bonus']) ? 'text-emerald-400' : 'text-white' }}">
                                                        {{ in_array($txn->type, ['deposit', 'referral_bonus']) ? '+' : '-' }} ₵{{ number_format($txn->amount, 2) }}
                                                    </p>
                                                    <div class="mt-2">
                                                        @if($txn->status === 'successful')
                                                            <span class="text-emerald-400 font-black bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-lg text-[10px] tracking-widest uppercase">SUCCESS</span>
                                                        @elseif($txn->status === 'pending' || $txn->status === 'processing')
                                                            <span class="text-amber-400 font-black bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-lg text-[10px] tracking-widest uppercase">PENDING</span>
                                                        @else
                                                            <span class="text-rose-400 font-black bg-rose-500/10 border border-rose-500/20 px-3 py-1 rounded-lg text-[10px] tracking-widest uppercase">FAILED</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>