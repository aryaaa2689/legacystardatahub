<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $store->store_name }} - Instant Data Top-up</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[500px] bg-gradient-to-b from-indigo-300/20 to-transparent rounded-full blur-[100px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center shadow-lg shadow-indigo-500/30">
                    <span class="text-white font-black text-lg">{{ substr($store->store_name, 0, 1) }}</span>
                </div>
                <h1 class="font-extrabold text-lg text-[#13111C] tracking-tight">{{ $store->store_name }}</h1>
            </div>
            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-500 hover:text-[#13111C] transition flex items-center bg-white border border-slate-200 hover:border-slate-300 hover:shadow-sm px-4 py-2 rounded-full">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                Portal
            </a>
        </nav>
    </div>

    <main class="flex-1 pt-32 pb-20 relative z-10 flex flex-col items-center justify-center">
        <div class="w-full max-w-xl mx-auto px-4 sm:px-6">
            
            <div class="bg-gradient-to-br from-[#1A1829] via-[#13111C] to-[#0A090F] rounded-[2.5rem] shadow-2xl p-8 md:p-12 relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-500/20 rounded-full blur-[80px] pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-purple-500/20 rounded-full blur-[80px] pointer-events-none"></div>

                <div class="relative z-10 text-center mb-10">
                    <div class="inline-flex items-center py-1.5 px-4 rounded-full bg-white/10 border border-white/10 text-indigo-300 text-[10px] font-black uppercase tracking-widest mb-6 backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 mr-2 animate-pulse"></span> Lightning Fast
                    </div>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight leading-tight mb-3">
                        Top up in <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">seconds.</span>
                    </h2>
                    <p class="text-slate-400 font-medium text-sm">Secure data packages powered by {{ $store->store_name }}.</p>
                </div>

                @if (session('success'))
                    <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-5 py-4 rounded-2xl text-sm font-bold flex items-center backdrop-blur-sm">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-8 bg-rose-500/10 border border-rose-500/20 text-rose-400 px-5 py-4 rounded-2xl text-sm font-bold flex items-center backdrop-blur-sm">
                        <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('store.checkout', $store->slug) ?? '#' }}" class="space-y-5 relative z-10">
                    @csrf
                    
                    @php
                        // Group the active plans by Network name
                        $groupedPlans = $plans->groupBy(function($plan) {
                            return $plan->network->name ?? 'Other Networks';
                        });
                    @endphp

                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Select Package</label>
                        <div class="relative">
                            <select name="plan_id" required class="w-full rounded-2xl border border-white/10 bg-white/5 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 font-bold text-white appearance-none outline-none cursor-pointer">
                                <option value="" disabled selected class="text-slate-900">Select a data plan...</option>
                                @foreach($groupedPlans as $networkName => $networkPlans)
                                    <optgroup label="{{ $networkName }} Packages" class="text-slate-500 font-bold bg-white">
                                        @foreach($networkPlans as $plan)
                                            <option value="{{ $plan->id }}" class="text-slate-900 font-semibold py-2">
                                                {{ $plan->name }} - GHS {{ number_format($plan->display_price, 2) }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Recipient Phone</label>
                            <input type="tel" name="phone" required placeholder="054 XXX XXXX" maxlength="10" class="w-full rounded-2xl border border-white/10 bg-white/5 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 font-mono text-lg tracking-wider text-white placeholder-slate-500 outline-none">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Email (For Receipt)</label>
                            <input type="email" name="email" required placeholder="you@email.com" class="w-full rounded-2xl border border-white/10 bg-white/5 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 text-white placeholder-slate-500 outline-none font-medium">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 mt-4 rounded-2xl font-extrabold text-[#13111C] bg-white hover:bg-indigo-50 focus:ring-4 focus:ring-white/20 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(255,255,255,0.2)] flex justify-center items-center group">
                        Pay securely 
                        <svg class="w-5 h-5 ml-2 text-indigo-500 group-hover:text-indigo-700 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>
                
                <div class="mt-8 text-center relative z-10 border-t border-white/10 pt-6">
                    <p class="text-xs font-bold text-slate-500 flex items-center justify-center uppercase tracking-wider">
                        <svg class="w-4 h-4 text-emerald-500 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Secured by Paystack 256-bit
                    </p>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-transparent relative z-10 mt-auto pb-6">
        <div class="max-w-xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-2">
            <p class="text-slate-400 text-xs font-bold text-center md:text-left">
                &copy; {{ date('Y') }} {{ $store->store_name }}.
            </p>
            <div class="flex items-center">
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest mr-2">Powered by</span>
                <span class="text-xs font-black text-[#13111C]">PrimePeak</span>
            </div>
        </div>
    </footer>

    @if(!empty($store->whatsapp_number))
        <a href="https://wa.me/{{ $store->whatsapp_number }}" target="_blank" class="fixed bottom-6 right-6 z-50 flex items-center group">
            <div class="absolute right-full mr-4 bg-[#13111C] text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 pointer-events-none whitespace-nowrap translate-x-4 group-hover:translate-x-0">
                Need Help? Chat with us!
            </div>
            <div class="w-14 h-14 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-[0_8px_30px_rgba(37,211,102,0.4)] hover:shadow-[0_8px_40px_rgba(37,211,102,0.6)] hover:scale-110 transition-all duration-300">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                </svg>
            </div>
        </a>
    @endif

</body>
</html>