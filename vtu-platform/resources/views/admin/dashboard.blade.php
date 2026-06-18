<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    @php
        $dataPlans = \App\Models\DataPlan::orderBy('network_id')->get();
        $pendingStorefronts = \App\Models\Storefront::with('user')->where('status', 'pending')->get();
        $allNetworks = \App\Models\Network::all();
    @endphp

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-to-bl from-indigo-400/20 to-purple-500/20 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-gradient-to-br from-rose-500 to-orange-500 rounded-full flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h1 class="font-black text-xl text-[#13111C] tracking-tight">Admin<span class="text-slate-400 font-medium">Center</span></h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.resellers') ?? '#' }}" class="hidden md:inline-block text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">Reseller Stats</a>
                <a href="{{ route('admin.users') }}" class="hidden md:inline-block text-sm font-bold text-slate-500 hover:text-[#13111C] transition border-l border-slate-200 pl-4">User Management</a>
                <a href="{{ url('/') }}" class="hidden sm:inline-block text-sm font-bold text-slate-500 hover:text-[#13111C] transition border-l border-slate-200 pl-4">Main App</a>
                <form method="POST" action="{{ route('logout') }}" class="inline pl-0 sm:pl-4 sm:border-l border-slate-200">
                    @csrf
                    <button type="submit" class="bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white px-5 py-2.5 rounded-full transition-all font-bold text-sm border border-rose-100 shadow-sm">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="flex-1 pt-32 pb-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-10">
                <div class="flex items-center mb-3">
                    <span class="bg-rose-100 text-rose-700 text-[10px] font-black px-3 py-1.5 rounded-full uppercase tracking-widest shadow-sm flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5 animate-pulse"></span> Super Admin
                    </span>
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold text-[#13111C] tracking-tight mb-2">
                    System <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Overview</span>
                </h2>
                <p class="text-slate-500 font-medium text-lg">Master control panel, routing engine, and package management.</p>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center backdrop-blur-sm max-w-2xl">
                    <svg class="w-6 h-6 mr-3 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold text-emerald-800">Success!</span> {{ session('success') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-8 bg-rose-500/10 border border-rose-500/20 text-rose-700 px-6 py-4 rounded-2xl shadow-sm flex items-center backdrop-blur-sm max-w-2xl">
                    <svg class="w-6 h-6 mr-3 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold text-rose-800">Error!</span> {{ session('error') }}</div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-[#1A1829] via-[#13111C] to-[#0A090F] rounded-[2rem] shadow-2xl p-8 relative overflow-hidden group">
                    <div class="absolute -top-16 -right-16 w-40 h-40 bg-indigo-500/20 rounded-full blur-[40px] pointer-events-none group-hover:bg-indigo-500/30 transition-all duration-500"></div>
                    <div class="flex items-center justify-between mb-6 relative z-10">
                        <div class="p-3 rounded-xl glass-panel text-indigo-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-indigo-200 text-[10px] font-black uppercase tracking-widest bg-white/5 px-3 py-1 rounded-full border border-white/10">Total Volume</span>
                    </div>
                    <div class="relative z-10">
                        <p class="text-4xl font-black text-white tracking-tight mb-1"><span class="text-indigo-400 mr-1">₵</span>{{ number_format($totalVolume ?? 0, 2) }}</p>
                        <p class="text-sm font-medium text-slate-400">Lifetime transaction value</p>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 p-8 flex flex-col justify-center relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="p-3 rounded-xl bg-purple-50 border border-purple-100 text-purple-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <span class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest">Transactions</span>
                    </div>
                    <div>
                        <p class="text-4xl font-black text-[#13111C] tracking-tight">{{ number_format($totalTransactions ?? 0) }}</p>
                        <p class="text-sm font-medium text-slate-500 mt-1">Processed top-ups</p>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 p-8 flex flex-col justify-center relative overflow-hidden">
                    <div class="flex items-center justify-between mb-6">
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        </div>
                        <span class="text-slate-400 text-[10px] font-extrabold uppercase tracking-widest">Active Plans</span>
                    </div>
                    <div>
                        <p class="text-4xl font-black text-[#13111C] tracking-tight">{{ number_format($totalPackages ?? 0) }}</p>
                        <p class="text-sm font-medium text-slate-500 mt-1">Available data products</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 mb-8">
                
                <div class="xl:col-span-4 flex flex-col gap-8">
                    
                    <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 overflow-hidden">
                        <div class="p-6 md:px-8 md:pt-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                            <div>
                                <h3 class="text-lg font-extrabold text-[#13111C] tracking-tight">Routing Engine</h3>
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Live Traffic Control</p>
                            </div>
                            <span class="relative flex h-3.5 w-3.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                            </span>
                        </div>
                        <div class="p-6 md:p-8">
                            <p class="text-sm text-slate-500 font-medium mb-6">Hot-swap your backend VTU provider to reroute all live API traffic instantly without downtime.</p>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                
                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="bossu">
                                    <button type="submit" class="w-full flex flex-col items-center justify-center p-5 rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'bossu' ? 'border-[#13111C] bg-[#13111C] text-white shadow-xl transform scale-105' : 'border-slate-200 hover:border-slate-300 bg-white text-slate-500 hover:bg-slate-50' }}">
                                        @if(($activeProvider ?? 'bossu') === 'bossu')
                                            <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center mb-2 shadow-inner">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 mb-2 rounded-full border border-slate-300 bg-slate-50 flex items-center justify-center">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-black text-xs text-center">Bossu Data</span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="masta">
                                    <button type="submit" class="w-full flex flex-col items-center justify-center p-5 rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'masta' ? 'border-[#13111C] bg-[#13111C] text-white shadow-xl transform scale-105' : 'border-slate-200 hover:border-slate-300 bg-white text-slate-500 hover:bg-slate-50' }}">
                                        @if(($activeProvider ?? 'bossu') === 'masta')
                                            <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center mb-2 shadow-inner">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 mb-2 rounded-full border border-slate-300 bg-slate-50 flex items-center justify-center">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-black text-xs text-center">Masta</span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="masternet">
                                    <button type="submit" class="w-full flex flex-col items-center justify-center p-5 rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'masternet' ? 'border-[#13111C] bg-[#13111C] text-white shadow-xl transform scale-105' : 'border-slate-200 hover:border-slate-300 bg-white text-slate-500 hover:bg-slate-50' }}">
                                        @if(($activeProvider ?? 'bossu') === 'masternet')
                                            <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center mb-2 shadow-inner">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-8 h-8 mb-2 rounded-full border border-slate-300 bg-slate-50 flex items-center justify-center">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-black text-xs text-center">MasterNet</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-[#13111C] to-[#1A1829] rounded-[2rem] shadow-xl border border-white/5 overflow-hidden relative group">
                        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-indigo-500/20 rounded-full blur-[40px] pointer-events-none"></div>
                        <div class="p-6 md:p-8 relative z-10">
                            <h3 class="text-lg font-extrabold text-white mb-2">Provider Sync</h3>
                            <p class="text-sm text-slate-400 font-medium mb-6 leading-relaxed">Fetch the latest payload from the active provider. Automatically imports plans and calculates markup margins.</p>
                            <form method="POST" action="{{ route('admin.import-packages') }}">
                                @csrf
                                <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl shadow-lg text-sm font-extrabold text-[#13111C] bg-white hover:bg-indigo-50 focus:outline-none transition-all transform hover:-translate-y-0.5">
                                    <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    Execute Sync
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 overflow-hidden h-full flex flex-col max-h-[600px]">
                        <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 shrink-0">
                            <div>
                                <h3 class="text-xl font-extrabold text-[#13111C] tracking-tight">Master Ledger</h3>
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">System-wide Transactions</p>
                            </div>
                            <a href="{{ route('admin.ledger') }}" class="text-xs font-extrabold text-[#13111C] hover:text-white transition bg-white hover:bg-[#13111C] border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm">View All</a>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-x-auto overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left whitespace-nowrap">
                                <thead class="text-[10px] text-slate-400 uppercase bg-white border-b border-slate-100 font-extrabold tracking-widest sticky top-0 z-10 backdrop-blur-md">
                                    <tr>
                                        <th scope="col" class="px-6 py-4 pl-8">Ref / User</th>
                                        <th scope="col" class="px-6 py-4">Type</th>
                                        <th scope="col" class="px-6 py-4 text-right">Amount</th>
                                        <th scope="col" class="px-6 py-4 pr-8 text-right">Status / Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($recentTransactions ?? [] as $txn)
                                        <tr class="hover:bg-slate-50/80 transition duration-150 group">
                                            <td class="px-6 py-4 pl-8">
                                                <p class="font-mono text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">{{ $txn->reference }}</p>
                                                <p class="font-black text-sm text-[#13111C]">{{ $txn->user->name ?? 'System/Guest' }}</p>
                                            </td>
                                            <td class="px-6 py-4">
                                                <span class="bg-slate-100 border border-slate-200 text-slate-600 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest shadow-sm">{{ str_replace('_', ' ', $txn->type) }}</span>
                                            </td>
                                            <td class="px-6 py-4 font-black text-[#13111C] text-right text-base">
                                                ₵{{ number_format($txn->amount, 2) }}
                                            </td>
                                            <td class="px-6 py-4 pr-8 text-right">
                                                @if($txn->status === 'successful')
                                                    <span class="text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest shadow-sm uppercase">SUCCESS</span>
                                                @elseif($txn->status === 'processing' || $txn->status === 'pending')
                                                    <div class="flex items-center justify-end space-x-3">
                                                        <span class="text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest shadow-sm uppercase">PROCESSING</span>
                                                        @if($txn->status === 'processing')
                                                            <form method="POST" action="{{ route('admin.transactions.retry', $txn->id) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" onclick="return confirm('Attempt to resend this order to the VTU API?')" class="bg-[#13111C] hover:bg-indigo-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-black tracking-widest shadow-md transition transform hover:-translate-y-0.5">
                                                                    Retry API
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1 rounded-lg text-[10px] font-black tracking-widest shadow-sm uppercase">FAILED</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-16 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-100 mb-3">
                                                        <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    </div>
                                                    <p class="text-sm font-bold text-slate-500">No recent transactions found.</p>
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

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
                
                <div class="xl:col-span-4 space-y-8">
                    <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 overflow-hidden flex flex-col max-h-[600px]">
                        <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 shrink-0">
                            <div>
                                <h3 class="text-lg font-extrabold text-[#13111C] tracking-tight">Storefront Approvals</h3>
                            </div>
                            <span class="bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-full shadow-sm">{{ $pendingStorefronts->count() }} Pending</span>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-y-auto custom-scrollbar">
                            @forelse($pendingStorefronts as $store)
                                <div class="p-6 border-b border-slate-50 hover:bg-slate-50 transition group">
                                    <div class="flex items-center mb-3">
                                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mr-3 font-black text-xs uppercase shadow-sm">
                                            {{ substr($store->store_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-[#13111C] leading-tight">{{ $store->store_name }}</p>
                                            <p class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">{{ $store->user->name }}</p>
                                        </div>
                                    </div>
                                    
                                    <form method="POST" action="{{ route('admin.storefronts.approve', $store->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full bg-white border border-slate-200 text-[#13111C] text-xs font-extrabold py-2.5 rounded-xl hover:bg-[#13111C] hover:text-white hover:border-[#13111C] transition-all shadow-sm transform group-hover:-translate-y-0.5">
                                            Approve & Initialize
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="p-12 text-center flex flex-col items-center">
                                    <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-100 mb-3">
                                        <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <p class="text-sm font-bold text-slate-500">Queue is empty.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 overflow-hidden h-full flex flex-col max-h-[600px]">
                        
                        <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center shrink-0">
                            <div>
                                <h3 class="text-xl font-extrabold text-[#13111C] tracking-tight">Package Database</h3>
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Pricing & Margins</p>
                            </div>
                        </div>

                        <div class="p-6 border-b border-slate-100 bg-white shrink-0">
                            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-3">Add Manual Package</p>
                            <form method="POST" action="{{ route('admin.packages.store') }}" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                                @csrf
                                <select name="network_id" required class="col-span-2 md:col-span-1 text-xs font-bold border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-slate-700">
                                    <option value="" disabled selected>Network</option>
                                    @foreach($allNetworks as $net)
                                        <option value="{{ $net->id }}">{{ $net->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="name" placeholder="Package Name" required class="col-span-2 md:col-span-1 text-xs font-bold border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 outline-none placeholder-slate-400">
                                <input type="text" name="api_plan_id" placeholder="API ID" required class="col-span-2 md:col-span-1 text-xs font-bold border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 outline-none placeholder-slate-400">
                                <input type="number" step="any" name="base_price" placeholder="Base Cost" required class="col-span-1 text-xs font-bold border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 outline-none placeholder-slate-400">
                                <input type="number" step="any" name="sell_price" placeholder="Retail" required class="col-span-1 text-xs font-bold border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 outline-none placeholder-slate-400">
                                <input type="number" step="any" name="agent_price" placeholder="Agent" required class="col-span-1 text-xs font-bold border border-slate-200 bg-slate-50 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-indigo-500 outline-none placeholder-slate-400">
                                <button type="submit" class="col-span-2 sm:col-span-3 md:col-span-6 bg-[#13111C] hover:bg-indigo-600 text-white font-extrabold py-2.5 rounded-xl transition-all shadow-md text-xs mt-1 transform hover:-translate-y-0.5">Add to Database</button>
                            </form>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-x-auto overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left whitespace-nowrap">
                                <thead class="text-[10px] text-slate-400 uppercase bg-slate-50/80 border-b border-slate-100 font-extrabold tracking-widest sticky top-0 backdrop-blur-md z-10">
                                    <tr>
                                        <th class="px-6 py-4">Package Name</th>
                                        <th class="px-6 py-4">Base Cost</th>
                                        <th class="px-6 py-4">Retail Price</th>
                                        <th class="px-6 py-4">Agent Price</th>
                                        <th class="px-6 py-4 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @foreach($dataPlans as $plan)
                                        <tr class="hover:bg-slate-50/50 transition group">
                                            <form method="POST" action="{{ route('admin.packages.update', $plan->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <td class="px-6 py-3">
                                                    <input type="text" name="name" value="{{ $plan->name }}" class="w-32 text-xs font-extrabold text-[#13111C] bg-transparent border border-transparent group-hover:border-slate-200 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-indigo-500 focus:bg-white outline-none transition-all">
                                                </td>
                                                <td class="px-6 py-3 text-xs font-bold text-slate-400">
                                                    ₵{{ number_format($plan->base_price, 2) }}
                                                </td>
                                                <td class="px-6 py-3">
                                                    <input type="number" step="any" name="sell_price" value="{{ $plan->sell_price }}" class="w-24 text-xs font-black text-[#13111C] bg-transparent border border-transparent group-hover:border-slate-200 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-indigo-500 focus:bg-white outline-none transition-all">
                                                </td>
                                                <td class="px-6 py-3">
                                                    <input type="number" step="any" name="agent_price" value="{{ $plan->agent_price }}" class="w-24 text-xs font-black text-indigo-600 bg-transparent border border-transparent group-hover:border-slate-200 rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-indigo-500 focus:bg-white outline-none transition-all">
                                                </td>
                                                <td class="px-6 py-3 text-right">
                                                    <button type="submit" class="bg-white border border-slate-200 text-[#13111C] hover:bg-[#13111C] hover:text-white px-4 py-1.5 rounded-lg text-[10px] font-extrabold tracking-widest uppercase transition-all shadow-sm opacity-0 group-hover:opacity-100 focus:opacity-100">Save</button>
                                                </td>
                                            </form>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>