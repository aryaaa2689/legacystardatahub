<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseller Stats - Admin Control Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-0 left-0 w-[800px] h-[800px] bg-gradient-to-tr from-indigo-400/20 to-purple-500/20 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-gradient-to-br from-rose-500 to-orange-500 rounded-full flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h1 class="font-black text-xl text-[#13111C] tracking-tight">Admin<span class="text-slate-400 font-medium">Center</span></h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-block text-sm font-bold text-slate-500 hover:text-[#13111C] transition">Dashboard</a>
                <a href="{{ route('admin.users') }}" class="hidden sm:inline-block text-sm font-bold text-slate-500 hover:text-[#13111C] transition border-l border-slate-200 pl-4">User Management</a>
                <form method="POST" action="{{ route('logout') }}" class="inline pl-0 sm:pl-4 sm:border-l border-slate-200">
                    @csrf
                    <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-5 py-2.5 rounded-full transition-all font-bold text-sm border border-rose-100 shadow-sm">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="flex-1 pt-32 pb-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
                <div>
                    <div class="flex items-center mb-3">
                        <span class="bg-indigo-100 text-indigo-700 text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-sm">
                            Partner Analytics
                        </span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-[#13111C] tracking-tight mb-2">
                        Reseller <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Ecosystem</span>
                    </h2>
                    <p class="text-slate-500 font-medium text-lg max-w-xl">Track your white-label partners' sales volume and overall platform performance.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center text-sm font-extrabold text-[#13111C] bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 px-6 py-3.5 rounded-xl transition-all shadow-sm group transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2 text-slate-400 group-hover:text-[#13111C] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Dashboard
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 p-8 flex items-center overflow-hidden relative group">
                    <div class="absolute -right-12 -top-12 w-32 h-32 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                    <div class="p-4 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-2xl mr-6 relative z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Active Resellers</p>
                        <p class="text-4xl font-black text-[#13111C] tracking-tight">{{ $resellers->count() }}</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 p-8 flex items-center overflow-hidden relative group">
                    <div class="absolute -right-12 -top-12 w-32 h-32 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
                    <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl mr-6 relative z-10">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Total Reseller Volume</p>
                        <p class="text-4xl font-black text-[#13111C] tracking-tight"><span class="text-slate-400 font-bold text-2xl mr-1">₵</span>{{ number_format($resellers->sum('total_sales_volume'), 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden relative">
                <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#13111C] tracking-tight">Partner Registry</h3>
                        <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Detailed Breakdown</p>
                    </div>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead class="text-[10px] text-slate-400 uppercase bg-white border-b border-slate-100 font-extrabold tracking-widest">
                            <tr>
                                <th scope="col" class="px-8 py-5">Partner Details</th>
                                <th scope="col" class="px-8 py-5">Storefront Name</th>
                                <th scope="col" class="px-8 py-5 text-right">Successful TXNs</th>
                                <th scope="col" class="px-8 py-5 text-right">Total Volume</th>
                                <th scope="col" class="px-8 py-5 pr-10 text-right">Current Wallet</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($resellers as $reseller)
                                <tr class="hover:bg-slate-50/80 transition duration-150 group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black text-sm mr-4 shadow-sm shrink-0">
                                                {{ substr($reseller->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-[#13111C] text-base">{{ $reseller->name }}</p>
                                                <p class="text-[11px] text-slate-500 font-bold tracking-wider">{{ $reseller->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-8 py-6">
                                        @if($reseller->storefront)
                                            <p class="font-black text-[#13111C]">{{ $reseller->storefront->store_name }}</p>
                                            <a href="{{ url('/store/' . $reseller->storefront->slug) }}" target="_blank" class="text-[10px] uppercase tracking-widest text-indigo-600 hover:text-indigo-800 font-extrabold flex items-center mt-1">
                                                Visit Store <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                        @else
                                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest bg-slate-100 px-3 py-1.5 rounded-md">No Store</span>
                                        @endif
                                    </td>

                                    <td class="px-8 py-6 text-right">
                                        <span class="text-xl font-black text-[#13111C]">{{ number_format($reseller->total_transactions) }}</span>
                                    </td>

                                    <td class="px-8 py-6 text-right">
                                        <div class="flex items-baseline justify-end">
                                            <span class="text-slate-400 font-bold mr-1 text-sm">₵</span>
                                            <span class="text-xl font-black text-[#13111C] tracking-tight">{{ number_format($reseller->total_sales_volume, 2) }}</span>
                                        </div>
                                    </td>

                                    <td class="px-8 py-6 pr-10 text-right">
                                        <div class="flex items-baseline justify-end">
                                            <span class="text-emerald-400 font-bold mr-1 text-sm">₵</span>
                                            <span class="text-xl font-black text-emerald-600 tracking-tight">{{ number_format($reseller->wallet->balance ?? 0, 2) }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100">
                                                <svg class="h-8 w-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </div>
                                            <p class="text-[#13111C] font-extrabold text-lg">No active resellers yet.</p>
                                            <p class="text-sm text-slate-500 font-medium mt-1">Approve storefront requests from the dashboard to create resellers.</p>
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