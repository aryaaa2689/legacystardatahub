<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Peak Data - Instant Top-up</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white flex flex-col min-h-screen">

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-[#13111C] rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-extrabold text-lg text-[#13111C] tracking-tight">PrimePeak</span>
            </div>
            <div class="space-x-2 sm:space-x-4 text-sm font-bold flex items-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-slate-500 hover:text-[#13111C] transition px-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-block text-slate-500 hover:text-[#13111C] transition px-2">Log in</a>
                    <a href="{{ route('register') }}" class="bg-[#13111C] text-white px-5 py-2.5 rounded-full hover:bg-indigo-600 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Launch App</a>
                @endauth
            </div>
        </nav>
    </div>

    <main class="flex-grow pt-32 pb-20">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="bg-gradient-to-br from-[#1A1829] via-[#13111C] to-[#0A090F] rounded-[2.5rem] lg:rounded-[3rem] p-8 lg:p-16 relative overflow-hidden shadow-2xl">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-600/30 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-[100px] pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 items-center relative z-10">
                    
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center py-1.5 px-4 rounded-full bg-white/10 border border-white/10 text-indigo-200 text-xs font-bold mb-8 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-indigo-400 mr-2 animate-pulse"></span>
                            Instant Automated Delivery
                        </div>
                        <h1 class="text-5xl lg:text-7xl font-extrabold text-white leading-[1.1] mb-6 tracking-tight">
                            The smartest way to buy <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Data.</span>
                        </h1>
                        <p class="text-lg text-slate-400 mb-10 leading-relaxed max-w-xl font-medium">
                            Buy MTN, Telecel, and AT data bundles instantly. No registration required. Pay securely and get connected in seconds.
                        </p>
                        <div class="flex flex-wrap items-center gap-4 text-sm font-bold text-slate-300">
                            <div class="flex items-center glass-panel px-4 py-2 rounded-full"><svg class="w-4 h-4 text-indigo-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 24/7 Uptime</div>
                            <div class="flex items-center glass-panel px-4 py-2 rounded-full"><svg class="w-4 h-4 text-purple-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg> Paystack Secured</div>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="glass-panel rounded-[2rem] p-8 shadow-2xl"
                             x-data="{ 
                                selectedNetwork: '', 
                                plans: {{ Js::from($dataPlans) }},
                                filteredPlans: [],
                                filterPlans() {
                                    this.filteredPlans = this.plans.filter(plan => plan.network_id == this.selectedNetwork);
                                }
                             }">
                            
                            <h3 class="text-xl font-bold text-white mb-6">Quick Top-up</h3>

                            @if (session('error'))
                                <div class="mb-6 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-2xl text-sm font-bold flex items-center backdrop-blur-sm">
                                    <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ session('error') }}
                                </div>
                            @endif
                            
                            <form method="POST" action="{{ route('guest.checkout') }}" class="space-y-5">
                                @csrf
                                
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Select Network</label>
                                    <div class="grid grid-cols-3 gap-3">
                                        @foreach($networks as $network)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="network" value="{{ $network->id }}" x-model="selectedNetwork" @change="filterPlans()" class="peer sr-only" required>
                                                <div class="text-center px-2 py-3.5 rounded-2xl border border-white/10 font-bold text-slate-400 hover:bg-white/5 peer-checked:border-indigo-500 peer-checked:bg-indigo-500 peer-checked:text-white transition-all duration-200">
                                                    {{ $network->name }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div x-show="selectedNetwork !== ''" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Choose Package</label>
                                    <select name="plan_id" required class="w-full rounded-2xl border border-white/10 bg-white/5 text-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-4 font-semibold appearance-none outline-none">
                                        <option value="" disabled selected class="text-slate-900">Select a data plan...</option>
                                        <template x-for="plan in filteredPlans" :key="plan.id">
                                            <option :value="plan.api_plan_id" x-text="plan.name + ' - GHS ' + Number(plan.sell_price).toFixed(2)" class="text-slate-900"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="grid grid-cols-1 gap-5">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Recipient Details</label>
                                        <input type="tel" name="phone" placeholder="Phone Number (e.g. 054...)" required maxlength="10" class="w-full rounded-2xl border border-white/10 bg-white/5 text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-4 font-mono mb-3 outline-none">
                                        <input type="email" name="email" placeholder="Email for receipt" required class="w-full rounded-2xl border border-white/10 bg-white/5 text-white placeholder-slate-500 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-4 font-medium outline-none">
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-4 mt-2 rounded-2xl font-bold text-[#13111C] bg-white hover:bg-indigo-50 focus:ring-4 focus:ring-white/20 transition-all transform hover:-translate-y-1 flex justify-center items-center shadow-[0_0_20px_rgba(255,255,255,0.3)]">
                                    Continue to Payment <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-16 lg:mt-24">
            <div class="mb-12">
                <h2 class="text-3xl lg:text-4xl font-extrabold text-[#13111C] tracking-tight mb-4">What is Prime Peak?</h2>
                <p class="text-slate-500 text-lg font-medium max-w-2xl">A programmable, utility-driven VTU platform designed for native value accrual and seamless connectivity.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="lg:col-span-2 bg-[#E6E8FB] rounded-[2rem] p-8 lg:p-10 relative overflow-hidden group hover:scale-[1.01] transition-transform duration-300">
                    <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-1/4 translate-y-1/4 group-hover:scale-110 transition-transform duration-500">
                        <svg width="200" height="200" viewBox="0 0 24 24" fill="currentColor" class="text-indigo-600"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.64-2.25 1.64-1.74 0-2.1-.96-2.15-1.92H8.03c.05 1.68 1.16 2.86 2.86 3.24V19h2.34v-1.7c1.55-.31 2.88-1.28 2.88-2.92 0-2.06-1.72-2.75-3.8-3.24z"/></svg>
                    </div>
                    <div class="relative z-10 h-full flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl lg:text-3xl font-extrabold text-[#13111C] mb-4">Capital that grows</h3>
                            <p class="text-[#433D60] font-medium leading-relaxed max-w-sm mb-8">Earn passive income instantly. Invite your friends and earn a lifetime 3% commission directly to your wallet every single time they top up.</p>
                        </div>
                        <a href="{{ route('register') }}" class="inline-flex items-center text-indigo-700 font-bold hover:text-indigo-900 w-max">
                            Get Referral Link <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-1 bg-[#1A1829] rounded-[2rem] p-8 lg:p-10 flex flex-col justify-between group hover:scale-[1.02] transition-transform duration-300">
                    <div>
                        <h3 class="text-2xl font-extrabold text-white mb-4">Always liquid, fully branded.</h3>
                        <p class="text-slate-400 font-medium leading-relaxed text-sm">Upgrade to a Reseller. Launch your own branded VTU website, set custom pricing, and keep 100% of your profits.</p>
                    </div>
                    <a href="{{ route('register') }}" class="inline-flex items-center text-indigo-400 font-bold hover:text-indigo-300 mt-8">
                        Launch Store <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

                <div class="lg:col-span-1 bg-[#1A1829] rounded-[2rem] p-8 lg:p-10 flex flex-col justify-between group hover:scale-[1.02] transition-transform duration-300">
                    <div>
                        <h3 class="text-2xl font-extrabold text-white mb-4">100% hands-free</h3>
                        <p class="text-slate-400 font-medium leading-relaxed text-sm">Fund your wallet once. Enjoy seamless 1-click checkouts securely in the background without re-entering payment details.</p>
                    </div>
                    <a href="{{ route('register') }}" class="inline-flex items-center text-purple-400 font-bold hover:text-purple-300 mt-8">
                        Setup Wallet <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>

            </div>
        </div>

    </main>

    <footer class="border-t border-slate-200 bg-[#F6F6F9] py-10 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 bg-[#13111C] rounded flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="font-extrabold text-lg text-[#13111C] tracking-tight">PrimePeak</span>
                </div>
                
                <div class="flex flex-wrap justify-center gap-6 text-sm font-bold text-slate-500">
                    <a href="{{ route('login') }}" class="hover:text-[#13111C] transition">Developers</a>
                    <a href="{{ route('register') }}" class="hover:text-[#13111C] transition">Treasury</a>
                    <a href="#" class="hover:text-[#13111C] transition">Terms</a>
                    <a href="#" class="hover:text-[#13111C] transition">Privacy</a>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center text-sm text-slate-400 font-medium">
                <p>&copy; {{ date('Y') }} Prime Peak Data. Designed for seamless connectivity.</p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <span class="flex items-center"><span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span> System Operational</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>