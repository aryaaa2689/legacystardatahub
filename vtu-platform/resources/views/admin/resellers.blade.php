<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseller Stats - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.8); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 1); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-0 left-0 w-[800px] h-[800px] bg-amber-600/10 rounded-full blur-[140px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-blue-600/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-xl">
            <div class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-5 h-5 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h1 class="font-black text-xl text-white tracking-wide">Admin<span class="text-slate-400 font-medium">Center</span></h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block text-sm font-bold text-slate-400 hover:text-white transition">Dashboard</a>
                <a href="{{ route('admin.users') }}" class="hidden sm:inline-block text-sm font-bold text-slate-400 hover:text-white transition border-l border-slate-700 pl-4">User Management</a>
                <form method="POST" action="{{ route('logout') }}" class="inline pl-0 sm:pl-4 sm:border-l border-slate-700">
                    @csrf
                    <button type="submit" class="bg-slate-800 text-white hover:bg-rose-600 px-5 py-2.5 rounded-xl transition-all font-bold text-sm border border-slate-700 hover:border-rose-500 shadow-md transform hover:-translate-y-0.5">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="flex-1 pt-32 pb-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
                <div>
                    <div class="flex items-center mb-3">
                        <span class="bg-amber-500/10 border border-amber-500/20 text-amber-400 text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-widest shadow-sm">
                            Partner Analytics
                        </span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-2">
                        Reseller <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Ecosystem</span>
                    </h2>
                    <p class="text-slate-400 font-medium text-lg max-w-xl">Track your white-label partners' sales volume and overall platform performance.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center text-sm font-bold text-white bg-slate-800 border border-slate-700 hover:border-slate-600 hover:bg-slate-700 px-6 py-3.5 rounded-xl transition-all shadow-sm group transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2 text-amber-500 group-hover:text-amber-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Dashboard
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                <div class="glass-card rounded-[2rem] shadow-lg border border-slate-700/50 p-8 flex items-center overflow-hidden relative group">
                    <div class="absolute -right-12 -top-12 w-32 h-32 bg-blue-500/10 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                    <div class="p-4 bg-blue-500/10 border border-blue-500/20 text-blue-400 rounded-2xl mr-6 relative z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Active Resellers</p>
                        <p class="text-4xl font-black text-white tracking-tight">{{ $resellers->count() }}</p>
                    </div>
                </div>
                
                <div class="glass-card rounded-[2rem] shadow-lg border border-slate-700/50 p-8 flex items-center overflow-hidden relative group">
                    <div class="absolute -right-12 -top-12 w-32 h-32 bg-emerald-500/10 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                    <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl mr-6 relative z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Total Reseller Volume</p>
                        <p class="text-4xl font-black text-white tracking-tight"><span class="text-emerald-500 font-bold text-2xl mr-1">₵</span>{{ number_format($resellers->sum('total_sales_volume'), 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-[2.5rem] shadow-xl border border-slate-700/50 overflow-hidden relative">
                <div class="p-6 md:px-8 md:py-6 border-b border-slate-800 bg-slate-900/40 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-wide">Partner Registry</h3>
                        <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Detailed Breakdown</p>
                    </div>
                </div>

                <div class="overflow-x-auto custom-scrollbar bg-slate-900/20">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead class="text-[10px] text-slate-500 uppercase bg-slate-900/80 border-b border-slate-800 font-bold tracking-widest">
                            <tr>
                                <th scope="col" class="px-8 py-5">Partner Details</th>
                                <th scope="col" class="px-8 py-5">Storefront Name</th>
                                <th scope="col" class="px-8 py-5 text-right">Successful TXNs</th>
                                <th scope="col" class="px-8 py-5 text-right">Total Volume</th>
                                <th scope="col" class="px-8 py-5 pr-10 text-right">Current Wallet</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            @forelse($resellers as $reseller)
                                <tr class="hover:bg-slate-800/40 transition duration-150 group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 font-bold text-sm mr-4 shadow-sm shrink-0 uppercase">
                                                {{ substr($reseller->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-white text-base">{{ $reseller->name }}</p>
                                                <p class="text-[11px] text-slate-500 font-semibold tracking-wider">{{ $reseller->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-8 py-6">
                                        @if($reseller->storefront)
                                            <p class="font-bold text-white">{{ $reseller->storefront->store_name }}</p>
                                            <a href="{{ url('/store/' . $reseller->storefront->slug) }}" target="_blank" class="text-[10px] uppercase tracking-widest text-amber-500 hover:text-amber-400 font-bold flex items-center mt-1">
                                                Visit Store <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                        @else
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-slate-800 px-3 py-1.5 rounded-lg border border-slate-700">No Store</span>
                                        @endif
                                    </td>

                                    <td class="px-8 py-6 text-right">
                                        <span class="text-xl font-black text-white">{{ number_format($reseller->total_transactions) }}</span>
                                    </td>

                                    <td class="px-8 py-6 text-right">
                                        <div class="flex items-baseline justify-end">
                                            <span class="text-slate-500 font-bold mr-1 text-sm">₵</span>
                                            <span class="text-xl font-black text-white tracking-tight">{{ number_format($reseller->total_sales_volume, 2) }}</span>
                                        </div>
                                    </td>

                                    <td class="px-8 py-6 pr-10 text-right">
                                        <div class="flex items-baseline justify-end">
                                            <span class="text-emerald-500 font-bold mr-1 text-sm">₵</span>
                                            <span class="text-xl font-black text-emerald-400 tracking-tight">{{ number_format($reseller->wallet->balance ?? 0, 2) }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-16 h-16 bg-slate-800/50 rounded-full flex items-center justify-center mb-4 border border-slate-700/50">
                                                <svg class="h-8 w-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </div>
                                            <p class="text-white font-bold text-lg">No active resellers yet.</p>
                                            <p class="text-sm text-slate-400 font-medium mt-1">Approve storefront requests from the dashboard to create resellers.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>
</html>