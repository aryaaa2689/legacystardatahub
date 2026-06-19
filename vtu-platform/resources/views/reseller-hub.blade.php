<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseller Hub - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glass-dark { background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glow-effect { box-shadow: 0 0 40px -10px rgba(245, 158, 11, 0.2); }
        
        /* Dark mode custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(30, 41, 59, 0.5); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.8); border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 1); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col">

    <div class="fixed w-full top-4 z-50 px-4 sm:px-8">
        <nav class="max-w-7xl mx-auto glass-card rounded-2xl py-4 px-6 flex justify-between items-center shadow-lg">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <a href="{{ route('dashboard') }}" class="font-extrabold text-xl text-white tracking-wide hover:text-amber-400 transition">Legacy Star</a>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-4 text-sm font-bold">
                <a href="{{ route('dashboard') }}" class="text-slate-300 hover:text-white transition px-2">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-amber-500 text-slate-900 px-6 py-2.5 rounded-xl hover:bg-amber-400 transition-all shadow-[0_0_15px_rgba(245,158,11,0.4)] transform hover:-translate-y-0.5">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="relative flex-1 pt-32 pb-20 overflow-hidden">
        <div class="absolute top-[-10%] left-[20%] w-[600px] h-[600px] bg-amber-600/10 rounded-full blur-[150px] pointer-events-none"></div>
        <div class="absolute bottom-[10%] right-[10%] w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[150px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
            
            <div class="mb-10">
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-3">
                    Reseller <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Hub</span>
                </h1>
                <p class="text-slate-400 font-medium text-lg">Manage your white-label VTU storefront and scale your business.</p>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl shadow-sm flex items-center max-w-2xl">
                    <svg class="w-6 h-6 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-bold text-white">Success!</span> {{ session('success') }}</div>
                </div>
            @endif

            <div>
                {{-- STATE 1: NO STOREFRONT --}}
                @if(!$storefront)
                    <div class="glass-card glow-effect rounded-3xl p-8 md:p-12 relative overflow-hidden max-w-3xl">
                        
                        <div class="mb-10 relative z-10">
                            <div class="inline-flex items-center py-2 px-4 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold mb-6">
                                <span class="w-2 h-2 rounded-full bg-amber-400 mr-2 animate-pulse"></span> Become a Partner
                            </div>
                            <h3 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">Launch your VTU Business</h3>
                            <p class="text-slate-400 font-medium mt-3 text-lg max-w-xl">Apply for a reseller account to get your own custom storefront, set your own profit margins, and keep 100% of the markup.</p>
                        </div>

                        <form method="POST" action="{{ route('storefront.apply') }}" class="space-y-6 relative z-10">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Store Name</label>
                                    <input type="text" name="store_name" required placeholder="e.g. Legacy Connect" class="w-full rounded-xl border border-slate-700 bg-slate-800/80 text-white focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition py-4 px-5 font-bold outline-none placeholder-slate-600">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Desired Store URL (Slug)</label>
                                    <div class="flex rounded-xl overflow-hidden focus-within:ring-1 focus-within:ring-amber-500 focus-within:border-amber-500 transition border border-slate-700 bg-slate-800/80">
                                        <span class="inline-flex items-center px-4 bg-slate-900/50 text-slate-500 font-mono text-sm border-r border-slate-700">
                                            {{ request()->getSchemeAndHttpHost() }}/store/
                                        </span>
                                        <input type="text" name="slug" required placeholder="yourbrand" class="flex-1 block w-full border-none bg-transparent focus:ring-0 py-4 px-4 font-mono text-amber-400 font-bold placeholder-slate-600 outline-none">
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="w-full md:w-auto px-8 py-4 mt-4 rounded-xl font-bold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-colors transform hover:-translate-y-1">
                                Submit Application
                            </button>
                        </form>
                    </div>

                {{-- STATE 2: PENDING APPROVAL --}}
                @elseif($storefront->status === 'pending')
                    <div class="glass-card rounded-3xl p-12 text-center max-w-2xl mx-auto mt-10 border-amber-500/20">
                        <div class="w-20 h-20 bg-amber-500/20 text-amber-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-extrabold text-white mb-3 tracking-tight">Application Under Review</h3>
                        <p class="text-slate-400 font-medium text-lg">Your application for <span class="text-amber-400 font-bold">"{{ $storefront->store_name }}"</span> is currently pending admin approval. We will notify you shortly.</p>
                    </div>

                {{-- STATE 3: ACTIVE STOREFRONT --}}
                @elseif(in_array($storefront->status, ['active', 'approved']))
                    
                    @php
                        // FILTER LOGIC
                        $filter = request('filter', 'all');
                        $startDate = request('start_date');
                        $endDate = request('end_date');

                        $earningsQuery = Auth::user()->transactions()->where('type', 'reseller_profit')->where('status', 'successful');
                        $ordersQuery = Auth::user()->transactions()->where('type', 'reseller_profit');

                        if ($filter === 'today') {
                            $earningsQuery->whereDate('created_at', \Carbon\Carbon::today());
                            $ordersQuery->whereDate('created_at', \Carbon\Carbon::today());
                        } elseif ($filter === 'yesterday') {
                            $earningsQuery->whereDate('created_at', \Carbon\Carbon::yesterday());
                            $ordersQuery->whereDate('created_at', \Carbon\Carbon::yesterday());
                        } elseif ($filter === '7days') {
                            $earningsQuery->where('created_at', '>=', \Carbon\Carbon::now()->subDays(7));
                            $ordersQuery->where('created_at', '>=', \Carbon\Carbon::now()->subDays(7));
                        } elseif ($filter === 'month') {
                            $earningsQuery->whereMonth('created_at', \Carbon\Carbon::now()->month);
                            $ordersQuery->whereMonth('created_at', \Carbon\Carbon::now()->month);
                        } elseif ($filter === 'custom' && $startDate && $endDate) {
                            $earningsQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                            $ordersQuery->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                        }

                        $storeEarnings = $earningsQuery->sum('amount') ?? 0;
                        $storeOrders = $ordersQuery->latest()->take(10)->get();
                        $totalStoreOrdersCount = $ordersQuery->count() ?? 0;
                    @endphp

                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
                        
                        <div class="xl:col-span-4 flex flex-col gap-8">
                            
                            <div class="bg-gradient-to-br from-[#1E293B] to-[#0F172A] rounded-3xl border border-slate-700/50 p-8 text-white relative overflow-hidden group shadow-[0_8px_30px_rgb(0,0,0,0.4)]">
                                <div class="absolute top-0 right-0 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl pointer-events-none group-hover:bg-amber-500/20 transition-all duration-500"></div>
                                <div class="relative z-10">
                                    <div class="flex items-center justify-between mb-8">
                                        <div class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center border border-slate-700">
                                            <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                        </div>
                                        <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 px-3 py-1 rounded-md text-[10px] font-black uppercase tracking-widest flex items-center">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5 animate-pulse"></span> Live
                                        </span>
                                    </div>
                                    <h3 class="text-3xl font-black tracking-tight mb-2 text-white">{{ $storefront->store_name }}</h3>
                                    <p class="text-slate-400 text-sm font-medium mb-6">Drive traffic to your custom storefront link below.</p>
                                    
                                    <div x-data="{ copied: false, link: '{{ url('/store/' . $storefront->slug) }}' }" class="bg-slate-900/80 border border-slate-700 p-1.5 rounded-xl flex items-center">
                                        <code class="px-3 py-2 text-xs font-mono text-amber-200/80 truncate flex-1">{{ url('/store/' . $storefront->slug) }}</code>
                                        <button @click="navigator.clipboard.writeText(link); copied = true; setTimeout(() => copied = false, 2000)" 
                                                class="shrink-0 ml-2 px-4 py-2.5 rounded-lg text-xs font-bold transition-all"
                                                :class="copied ? 'bg-emerald-500 text-white' : 'bg-slate-700 text-white hover:bg-slate-600'">
                                            <span x-show="!copied">Copy Link</span>
                                            <span x-show="copied" x-cloak>Copied!</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="glass-card rounded-3xl overflow-hidden" x-data="{ filterType: '{{ $filter }}' }">
                                <div class="p-6 border-b border-slate-700/50 bg-slate-800/30">
                                    <h3 class="text-xl font-bold text-white mb-4 tracking-tight">Performance</h3>
                                    <form method="GET" class="flex flex-col gap-3">
                                        <select name="filter" x-model="filterType" @change="if(filterType !== 'custom') $el.form.submit()" class="w-full text-sm font-medium rounded-xl border border-slate-700 bg-slate-800/80 text-white focus:ring-1 focus:ring-amber-500 focus:border-amber-500 py-3 px-4 outline-none appearance-none">
                                            <option value="all">All Time</option>
                                            <option value="today">Today</option>
                                            <option value="yesterday">Yesterday</option>
                                            <option value="7days">Last 7 Days</option>
                                            <option value="month">This Month</option>
                                            <option value="custom">Custom Date Range</option>
                                        </select>
                                        
                                        <div x-show="filterType === 'custom'" x-cloak class="flex items-center space-x-2 bg-slate-800/50 p-2 rounded-xl border border-slate-700">
                                            <input type="date" name="start_date" value="{{ $startDate }}" class="w-1/2 text-xs font-medium rounded-lg border-none bg-slate-900 text-white focus:ring-1 focus:ring-amber-500 py-2.5 px-3 outline-none color-scheme-dark">
                                            <span class="text-slate-500 font-bold text-xs">to</span>
                                            <input type="date" name="end_date" value="{{ $endDate }}" class="w-1/2 text-xs font-medium rounded-lg border-none bg-slate-900 text-white focus:ring-1 focus:ring-amber-500 py-2.5 px-3 outline-none color-scheme-dark">
                                            <button type="submit" class="bg-amber-500 text-slate-900 p-2.5 rounded-lg hover:bg-amber-400 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="grid grid-cols-2 divide-x divide-slate-700/50 p-6 bg-slate-900/20">
                                    <div class="pr-4">
                                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Store Earnings</p>
                                        <p class="text-2xl font-black text-amber-400">₵{{ number_format($storeEarnings, 2) }}</p>
                                    </div>
                                    <div class="pl-4">
                                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1">Orders</p>
                                        <p class="text-2xl font-black text-white">{{ number_format($totalStoreOrdersCount) }}</p>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="xl:col-span-8 flex flex-col gap-8">
                            
                            <form method="POST" action="{{ route('storefront.save-prices') }}" class="glass-card rounded-3xl overflow-hidden flex flex-col">
                                @csrf
                                
                                <div class="p-6 md:p-8 border-b border-slate-700/50 flex flex-col sm:flex-row items-start sm:items-center gap-6 bg-slate-800/30">
                                    <div class="w-12 h-12 bg-amber-500/20 text-amber-400 rounded-xl flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                                    </div>
                                    <div class="flex-1">
                                        <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Support WhatsApp Number</label>
                                        <div class="flex items-center">
                                            <input type="text" name="whatsapp_number" value="{{ $storefront->whatsapp_number ?? '' }}" placeholder="233541234567" class="w-full sm:max-w-xs rounded-xl border border-slate-700 bg-slate-800/80 text-sm font-medium text-white focus:ring-1 focus:ring-amber-500 focus:border-amber-500 py-3 px-4 outline-none">
                                        </div>
                                        <p class="text-[11px] font-medium text-slate-500 mt-2">Connects your customers directly to you. Include country code (e.g. 233).</p>
                                    </div>
                                </div>

                                <div class="p-6 md:px-8 md:py-6 border-b border-slate-700/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                    <div>
                                        <h4 class="text-xl font-bold text-white tracking-tight">Markup & Margins</h4>
                                        <p class="text-slate-400 font-medium mt-1 text-sm">Toggle active packages and set your public selling price.</p>
                                    </div>
                                    <button type="button" onclick="window.location.reload()" class="bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-300 px-4 py-2.5 rounded-xl text-xs font-bold transition flex items-center whitespace-nowrap">
                                        <svg class="w-4 h-4 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        Sync Master Feed
                                    </button>
                                </div>
                                
                                <div class="overflow-x-auto max-h-[400px] overflow-y-auto custom-scrollbar bg-slate-900/30">
                                    <table class="w-full text-sm text-left">
                                        <thead class="text-[10px] text-slate-400 uppercase bg-slate-800/90 font-extrabold tracking-widest sticky top-0 z-10 backdrop-blur-md">
                                            <tr>
                                                <th scope="col" class="px-6 py-4 border-b border-slate-700/50">Data Package</th>
                                                <th scope="col" class="px-6 py-4 border-b border-slate-700/50 text-center">Active Status</th>
                                                <th scope="col" class="px-6 py-4 border-b border-slate-700/50 text-center">Base Cost</th>
                                                <th scope="col" class="px-6 py-4 border-b border-slate-700/50 text-right">Your Price</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-700/50">
                                            @foreach($plans as $plan)
                                                <tr class="hover:bg-slate-800/50 transition group">
                                                    <td class="px-6 py-4 font-bold text-white">{{ $plan->name }}</td>
                                                    <td class="px-6 py-4 text-center">
                                                        <label class="relative inline-flex items-center cursor-pointer">
                                                            <input type="checkbox" name="active_plans[{{ $plan->id }}]" value="1" class="sr-only peer" {{ $plan->is_store_active ? 'checked' : '' }}>
                                                            <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-500"></div>
                                                        </label>
                                                    </td>
                                                    <td class="px-6 py-4 text-center">
                                                        <span class="inline-block bg-slate-800 text-slate-400 font-bold px-3 py-1 rounded-lg text-xs border border-slate-700">
                                                            ₵{{ number_format($plan->reseller_price ?? $plan->base_price, 2) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 text-right">
                                                        <div class="flex justify-end items-center">
                                                            <span class="text-slate-500 font-bold mr-2 text-xs">₵</span>
                                                            <input type="number" step="0.01" min="{{ $plan->reseller_price ?? $plan->base_price }}" name="prices[{{ $plan->id }}]" value="{{ $plan->custom_price ?? '' }}" placeholder="{{ number_format(($plan->reseller_price ?? $plan->base_price) + 2, 2) }}" class="w-24 bg-slate-900 border border-slate-700 rounded-xl focus:border-amber-500 focus:ring-1 focus:ring-amber-500 text-right font-black text-white py-2 px-3 transition outline-none group-hover:border-slate-600 placeholder-slate-600">
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="p-6 border-t border-slate-700/50 bg-slate-800/30 flex justify-end">
                                    <button type="submit" class="px-8 py-3.5 bg-amber-500 text-slate-900 font-bold rounded-xl shadow-lg shadow-amber-500/20 hover:bg-amber-400 transition-all flex items-center transform hover:-translate-y-0.5">
                                        Save Configuration
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                    </button>
                                </div>
                            </form>

                            <div class="glass-card rounded-3xl overflow-hidden flex flex-col">
                                <div class="p-6 md:p-8 border-b border-slate-700/50 flex justify-between items-center bg-slate-800/30">
                                    <h3 class="text-xl font-bold text-white tracking-tight">Recent Conversions</h3>
                                </div>
                                <div class="p-0 overflow-x-auto bg-slate-900/30">
                                    <table class="w-full text-left whitespace-nowrap">
                                        <thead class="text-[10px] text-slate-400 uppercase bg-slate-800/50 border-b border-slate-700/50 font-extrabold tracking-widest">
                                            <tr>
                                                <th scope="col" class="px-6 py-5 pl-8">Transaction</th>
                                                <th scope="col" class="px-6 py-5">Yield</th>
                                                <th scope="col" class="px-6 py-5 text-right pr-8">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-700/50">
                                            @forelse($storeOrders as $order)
                                                <tr class="hover:bg-slate-800/40 transition duration-150">
                                                    <td class="px-6 py-4 pl-8">
                                                        <p class="font-mono text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">{{ $order->reference }}</p>
                                                        <p class="font-bold text-sm text-white">{{ $order->description }}</p>
                                                        <p class="text-[11px] font-medium text-slate-400 mt-1">{{ $order->created_at->format('M d, Y • h:i A') }}</p>
                                                    </td>
                                                    <td class="px-6 py-4 font-black text-amber-400 text-sm">
                                                        + ₵{{ number_format($order->amount, 2) }}
                                                    </td>
                                                    <td class="px-6 py-4 pr-8 text-right">
                                                        @if($order->status === 'successful')
                                                            <span class="text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest uppercase">Settled</span>
                                                        @elseif($order->status === 'pending')
                                                            <span class="text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest uppercase">Pending</span>
                                                        @else
                                                            <span class="text-rose-400 bg-rose-500/10 border border-rose-500/20 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest uppercase">Failed</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="px-6 py-12 text-center">
                                                        <div class="flex flex-col items-center justify-center">
                                                            <div class="w-16 h-16 bg-slate-800 rounded-2xl flex items-center justify-center mb-4 border border-slate-700">
                                                                <svg class="h-6 w-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                            </div>
                                                            <p class="text-white font-bold text-base mb-1">No conversions yet.</p>
                                                            <p class="text-slate-400 font-medium text-sm">Share your store link to start generating volume.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>

                {{-- STATE 4: REJECTED --}}
                @elseif($storefront->status === 'rejected')
                    <div class="glass-card rounded-3xl border border-rose-500/30 p-12 text-center max-w-2xl mx-auto mt-10">
                        <div class="w-20 h-20 bg-rose-500/20 text-rose-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <h3 class="text-3xl font-extrabold text-white mb-3 tracking-tight">Application Declined</h3>
                        <p class="text-slate-400 font-medium text-lg">Unfortunately, your application for a storefront was not approved at this time. Please contact support for more details.</p>
                    </div>
                @endif

            </div>
        </div>
    </main>
</body>
</html>