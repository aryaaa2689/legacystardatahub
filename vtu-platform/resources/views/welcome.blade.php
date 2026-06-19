<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legacy Star Data - Instant Connectivity</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glow-effect { box-shadow: 0 0 40px -10px rgba(245, 158, 11, 0.3); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white flex flex-col min-h-screen">

    <div class="fixed w-full top-4 z-50 px-4 sm:px-8">
        <nav class="max-w-6xl mx-auto glass-card rounded-2xl py-4 px-6 flex justify-between items-center shadow-lg">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <span class="font-extrabold text-xl text-white tracking-wide">Legacy Star</span>
            </div>
            <div class="space-x-4 text-sm font-medium flex items-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-slate-300 hover:text-amber-400 transition px-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-block text-slate-300 hover:text-white transition px-2">Log in</a>
                    <a href="{{ route('register') }}" class="bg-amber-500 text-slate-900 px-6 py-2.5 rounded-xl font-bold hover:bg-amber-400 transition-all shadow-[0_0_15px_rgba(245,158,11,0.4)]">Get Started</a>
                @endauth
            </div>
        </nav>
    </div>

    <main class="flex-grow pt-32 pb-20 relative overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-amber-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[20%] right-[-5%] w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mt-8">
                
                <div class="order-2 lg:order-1">
                    <div class="inline-flex items-center py-2 px-4 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold mb-6">
                        <span class="w-2 h-2 rounded-full bg-amber-400 mr-2 animate-pulse"></span>
                        Lightning Fast Top-ups
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-white leading-tight mb-6">
                        Power up your <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-300 to-orange-500">Digital Legacy.</span>
                    </h1>
                    <p class="text-lg text-slate-400 mb-10 leading-relaxed max-w-md font-light">
                        Seamlessly purchase MTN, Telecel, and AT data. Secure processing, instant delivery, zero friction.
                    </p>
                    
                    <div class="flex flex-wrap items-center gap-6 text-sm font-medium text-slate-300">
                        <div class="flex items-center"><svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 99.9% Uptime</div>
                        <div class="flex items-center"><svg class="w-5 h-5 text-blue-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg> Paystack Protected</div>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <div class="glass-card glow-effect rounded-3xl p-8 lg:p-10 relative"
                         x-data="{ 
                            selectedNetwork: '', 
                            plans: {{ Js::from($dataPlans) }},
                            filteredPlans: [],
                            filterPlans() {
                                this.filteredPlans = this.plans.filter(plan => plan.network_id == this.selectedNetwork);
                            }
                         }">
                        
                        <div class="flex justify-between items-center mb-8">
                            <h3 class="text-2xl font-bold text-white">Quick Top-up</h3>
                            <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>

                        @if (session('error'))
                            <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl text-sm font-medium flex items-center">
                                <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ session('error') }}
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('guest.checkout') }}" class="space-y-6">
                            @csrf
                            
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">1. Select Provider</label>
                                <div class="grid grid-cols-3 gap-4">
                                    @foreach($networks as $network)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="network" value="{{ $network->id }}" x-model="selectedNetwork" @change="filterPlans()" class="peer sr-only" required>
                                            <div class="text-center px-2 py-4 rounded-xl border border-slate-700 font-bold text-slate-400 bg-slate-800/50 hover:bg-slate-700/50 peer-checked:border-amber-500 peer-checked:bg-amber-500/20 peer-checked:text-amber-400 transition-all duration-300">
                                                {{ $network->name }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div x-show="selectedNetwork !== ''" style="display: none;">
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">2. Choose Bundle</label>
                                <div class="relative">
                                    <select name="plan_id" required class="w-full rounded-xl border border-slate-700 bg-slate-800/80 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 font-medium appearance-none outline-none">
                                        <option value="" disabled selected class="text-slate-500">Select a data plan...</option>
                                        <template x-for="plan in filteredPlans" :key="plan.id">
                                            <option :value="plan.api_plan_id" x-text="plan.name + ' - GHS ' + Number(plan.sell_price).toFixed(2)" class="bg-slate-900 text-white"></option>
                                        </template>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">3. Delivery Details</label>
                                <div class="space-y-4">
                                    <input type="tel" name="phone" placeholder="Phone Number (e.g. 054...)" required maxlength="10" class="w-full rounded-xl border border-slate-700 bg-slate-800/80 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 font-mono outline-none">
                                    
                                    <input type="email" name="email" placeholder="Email Address for Receipt" required class="w-full rounded-xl border border-slate-700 bg-slate-800/80 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 outline-none">
                                </div>
                            </div>

                            <button type="submit" class="w-full py-4 mt-4 rounded-xl font-bold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-colors flex justify-center items-center">
                                Proceed to Checkout <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 mt-32">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <div class="glass-card rounded-2xl p-8 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-12 h-12 bg-amber-500/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Earn Commissions</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Invite friends and secure a lifetime 3% commission deposited directly to your balance on every transaction they make.</p>
                    <a href="{{ route('register') }}" class="text-amber-500 text-sm font-bold hover:text-amber-400 flex items-center">Get Referral Link <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>
                </div>

                <div class="glass-card rounded-2xl p-8 hover:-translate-y-1 transition-transform duration-300 border-t-2 border-t-amber-500/50">
                    <div class="w-12 h-12 bg-amber-500/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Reseller API</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Upgrade your account to launch your own fully branded VTU portal. Control your pricing and keep your profits.</p>
                    <a href="{{ route('register') }}" class="text-amber-500 text-sm font-bold hover:text-amber-400 flex items-center">Developer Docs <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>
                </div>

                <div class="glass-card rounded-2xl p-8 hover:-translate-y-1 transition-transform duration-300">
                    <div class="w-12 h-12 bg-amber-500/10 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Automated Wallet</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Fund your wallet once and skip the payment gateway forever. Enjoy instant, 1-click checkouts every time you need data.</p>
                    <a href="{{ route('register') }}" class="text-amber-500 text-sm font-bold hover:text-amber-400 flex items-center">Fund Wallet <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></a>
                </div>

            </div>
        </div>
    </main>

    <footer class="border-t border-slate-800 bg-[#070A10] py-10 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                    <span class="font-bold text-lg text-white tracking-wide">Legacy Star</span>
                </div>
                
                <div class="flex flex-wrap justify-center gap-6 text-sm font-medium text-slate-400">
                    <a href="{{ route('login') }}" class="hover:text-amber-400 transition">API Access</a>
                    <a href="{{ route('register') }}" class="hover:text-amber-400 transition">Resellers</a>
                    <a href="#" class="hover:text-amber-400 transition">Terms</a>
                    <a href="#" class="hover:text-amber-400 transition">Privacy</a>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} Legacy Star Data. All rights reserved.</p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span> Systems Online</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>