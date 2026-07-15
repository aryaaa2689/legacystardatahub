<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Legacy Star Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #1B222F; border-radius: 10px; }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: #2A3441; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#0A0D14] text-slate-300 antialiased selection:bg-orange-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    @php
        $dataPlans = \App\Models\DataPlan::orderBy('network_id')->get();
        $pendingStorefronts = \App\Models\Storefront::with('user')->where('status', 'pending')->get();
        $allNetworks = \App\Models\Network::all();
    @endphp

    <!-- Subtle Background Glow -->
    <div class="absolute top-0 right-0 w-[300px] sm:w-[600px] h-[300px] sm:h-[600px] bg-orange-500/5 rounded-full blur-[80px] sm:blur-[120px] z-0 pointer-events-none"></div>

    <div x-data="{ mobileMenuOpen: false }" class="fixed w-full top-4 sm:top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto bg-[#131823]/95 backdrop-blur-xl border border-white/5 shadow-lg rounded-full py-2.5 px-4 sm:py-3 sm:px-6 flex justify-between items-center relative z-50">
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="w-7 h-7 sm:w-9 sm:h-9 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center shadow-lg shadow-orange-500/20 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h1 class="font-black text-base sm:text-xl text-white tracking-tight">Admin<span class="text-slate-500 font-medium">Center</span></h1>
            </div>
            
            <div class="hidden md:flex items-center space-x-4">
                <a href="{{ route('admin.resellers') ?? '#' }}" class="text-sm font-bold text-orange-400 hover:text-orange-300 transition">Reseller Stats</a>
                <a href="{{ route('admin.users') }}" class="text-sm font-bold text-slate-400 hover:text-white transition border-l border-white/10 pl-4">User Management</a>
                <a href="{{ url('/') }}" class="text-sm font-bold text-slate-400 hover:text-white transition border-l border-white/10 pl-4">Main App</a>
                <form method="POST" action="{{ route('logout') }}" class="inline border-l border-white/10 pl-4">
                    @csrf
                    <button type="submit" class="bg-[#1B222F] text-slate-300 hover:bg-[#F59E0B] hover:text-[#0A0D14] px-5 py-2.5 rounded-full transition-all font-bold text-sm border border-white/5 shadow-sm">Log Out</button>
                </form>
            </div>

            <div class="flex md:hidden items-center space-x-2 sm:space-x-3">
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-[#1B222F] text-slate-300 hover:bg-[#F59E0B] hover:text-[#0A0D14] px-4 py-2 rounded-full transition-all font-bold text-xs border border-white/5 shadow-sm">Log Out</button>
                </form>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-400 hover:text-white focus:outline-none p-1.5 bg-[#1B222F] hover:bg-[#232B3A] rounded-full border border-white/5 transition">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileMenuOpen"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileMenuOpen" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </nav>

        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
             @click.away="mobileMenuOpen = false"
             x-cloak
             class="md:hidden absolute top-full left-4 right-4 mt-3 bg-[#131823]/95 backdrop-blur-xl border border-white/5 rounded-2xl shadow-xl overflow-hidden z-40">
            <div class="flex flex-col py-2">
                <a href="{{ route('admin.resellers') ?? '#' }}" class="px-5 py-3.5 text-sm font-extrabold text-orange-400 border-b border-white/5 hover:bg-white/5 flex items-center">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Reseller Stats
                </a>
                <a href="{{ route('admin.users') }}" class="px-5 py-3.5 text-sm font-extrabold text-slate-300 border-b border-white/5 hover:bg-white/5 flex items-center">
                    <svg class="w-4 h-4 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    User Management
                </a>
                <a href="{{ url('/') }}" class="px-5 py-3.5 text-sm font-extrabold text-slate-300 hover:bg-white/5 flex items-center">
                    <svg class="w-4 h-4 mr-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Main App
                </a>
            </div>
        </div>
    </div>

    <main class="flex-1 pt-24 sm:pt-32 pb-16 sm:pb-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8 sm:mb-10 text-center sm:text-left">
                <div class="flex items-center justify-center sm:justify-start mb-3">
                    <span class="bg-orange-500/10 text-orange-400 border border-orange-500/20 text-[9px] sm:text-[10px] font-black px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-full uppercase tracking-widest shadow-sm flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B] mr-1.5 animate-pulse"></span> Super Admin
                    </span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl font-black text-white tracking-tight mb-2">
                    System <span class="text-[#F59E0B]">Overview</span>
                </h2>
                <p class="text-slate-400 font-medium text-sm sm:text-lg">Master control panel, routing engine, and package management.</p>
            </div>

            @if (session('success'))
                <div class="mb-6 sm:mb-8 bg-green-500/10 border border-green-500/20 text-green-400 px-4 py-3 sm:px-6 sm:py-4 rounded-xl sm:rounded-2xl shadow-sm flex items-center max-w-2xl text-sm sm:text-base">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-3 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-bold text-green-300">Success!</span> {{ session('success') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 sm:mb-8 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 sm:px-6 sm:py-4 rounded-xl sm:rounded-2xl shadow-sm flex items-center max-w-2xl text-sm sm:text-base">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-3 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-bold text-red-300">Error!</span> {{ session('error') }}</div>
                </div>
            @endif
            
            @if ($errors->any())
                <div class="mb-6 sm:mb-8 bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 sm:px-6 sm:py-4 rounded-xl sm:rounded-2xl shadow-sm flex flex-col max-w-2xl">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 mr-2 sm:mr-3 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="font-bold text-red-300 text-sm sm:text-base">Wait, Laravel rejected the save!</span>
                    </div>
                    <ul class="list-disc pl-10 sm:pl-12 text-xs sm:text-sm font-bold text-red-400">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mb-8">
                <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-2xl p-6 sm:p-8 relative overflow-hidden group border border-white/5">
                    <div class="absolute -top-12 -right-12 sm:-top-16 sm:-right-16 w-24 h-24 sm:w-40 sm:h-40 bg-orange-500/10 rounded-full blur-[30px] sm:blur-[40px] pointer-events-none group-hover:bg-orange-500/20 transition-all duration-500"></div>
                    <div class="flex items-center justify-between mb-4 sm:mb-6 relative z-10">
                        <div class="p-2.5 sm:p-3 rounded-lg sm:rounded-xl bg-orange-500/10 border border-orange-500/20 text-[#F59E0B]">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-slate-400 text-[9px] sm:text-[10px] font-bold uppercase tracking-widest bg-white/5 px-2.5 py-1 sm:px-3 sm:py-1 rounded-full border border-white/10">Total Volume</span>
                    </div>
                    <div class="relative z-10">
                        <p class="text-3xl sm:text-4xl font-black text-white tracking-tight mb-0.5 sm:mb-1"><span class="text-slate-500 mr-1">₵</span>{{ number_format($totalVolume ?? 0, 2) }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-500">Lifetime transaction value</p>
                    </div>
                </div>

                <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-lg border border-white/5 p-6 sm:p-8 flex flex-col justify-center relative overflow-hidden">
                    <div class="flex items-center justify-between mb-4 sm:mb-6">
                        <div class="p-2.5 sm:p-3 rounded-lg sm:rounded-xl bg-blue-500/10 border border-blue-500/20 text-blue-500">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <span class="text-slate-500 text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">Transactions</span>
                    </div>
                    <div>
                        <p class="text-3xl sm:text-4xl font-black text-white tracking-tight">{{ number_format($totalTransactions ?? 0) }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-400 mt-0.5 sm:mt-1">Processed top-ups</p>
                    </div>
                </div>

                <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-lg border border-white/5 p-6 sm:p-8 flex flex-col justify-center relative overflow-hidden">
                    <div class="flex items-center justify-between mb-4 sm:mb-6">
                        <div class="p-2.5 sm:p-3 rounded-lg sm:rounded-xl bg-green-500/10 border border-green-500/20 text-green-500">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        </div>
                        <span class="text-slate-500 text-[9px] sm:text-[10px] font-bold uppercase tracking-widest">Active Plans</span>
                    </div>
                    <div>
                        <p class="text-3xl sm:text-4xl font-black text-white tracking-tight">{{ number_format($totalPackages ?? 0) }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-400 mt-0.5 sm:mt-1">Available data products</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 sm:gap-8 mb-6 sm:mb-8">
                
                <div class="xl:col-span-4 flex flex-col gap-6 sm:gap-8">
                    
                    <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-lg border border-white/5 overflow-hidden">
                        <div class="p-5 sm:p-6 md:px-8 md:pt-8 border-b border-white/5 flex justify-between items-center bg-[#151B27]">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">Routing Engine</h3>
                                <p class="text-[10px] sm:text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Live Traffic Control</p>
                            </div>
                            <span class="relative flex h-3 w-3 sm:h-3.5 sm:w-3.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 sm:h-3.5 sm:w-3.5 bg-green-500"></span>
                            </span>
                        </div>
                        <div class="p-5 sm:p-6 md:p-8">
                            <p class="text-xs sm:text-sm text-slate-400 font-medium mb-5 sm:mb-6">Hot-swap your backend VTU provider to reroute all live API traffic instantly without downtime.</p>
                            
                            <div class="grid grid-cols-2 lg:grid-cols-4 xl:grid-cols-2 2xl:grid-cols-4 gap-3 sm:gap-4">
                                
                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="bossu">
                                    <button type="submit" class="w-full h-full flex flex-col items-center justify-center p-3 rounded-xl sm:rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'bossu' ? 'border-[#F59E0B] bg-[#F59E0B] text-[#0A0D14] shadow-xl shadow-orange-500/20 transform scale-105' : 'border-white/5 bg-[#1B222F] text-slate-400 hover:bg-[#232B3A] hover:text-white' }}">
                                        @if(($activeProvider ?? 'bossu') === 'bossu')
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-white/20 text-[#0A0D14] flex items-center justify-center mb-1.5 sm:mb-2 shadow-inner">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 mb-1.5 sm:mb-2 rounded-full border border-white/10 bg-[#151B27] flex items-center justify-center">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-bold text-[9px] sm:text-[10px] text-center uppercase tracking-wider">Bossu</span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="masta">
                                    <button type="submit" class="w-full h-full flex flex-col items-center justify-center p-3 rounded-xl sm:rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'masta' ? 'border-[#F59E0B] bg-[#F59E0B] text-[#0A0D14] shadow-xl shadow-orange-500/20 transform scale-105' : 'border-white/5 bg-[#1B222F] text-slate-400 hover:bg-[#232B3A] hover:text-white' }}">
                                        @if(($activeProvider ?? 'bossu') === 'masta')
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-white/20 text-[#0A0D14] flex items-center justify-center mb-1.5 sm:mb-2 shadow-inner">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 mb-1.5 sm:mb-2 rounded-full border border-white/10 bg-[#151B27] flex items-center justify-center">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-bold text-[9px] sm:text-[10px] text-center uppercase tracking-wider">Masta</span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="masternet">
                                    <button type="submit" class="w-full h-full flex flex-col items-center justify-center p-3 rounded-xl sm:rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'masternet' ? 'border-[#F59E0B] bg-[#F59E0B] text-[#0A0D14] shadow-xl shadow-orange-500/20 transform scale-105' : 'border-white/5 bg-[#1B222F] text-slate-400 hover:bg-[#232B3A] hover:text-white' }}">
                                        @if(($activeProvider ?? 'bossu') === 'masternet')
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-white/20 text-[#0A0D14] flex items-center justify-center mb-1.5 sm:mb-2 shadow-inner">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 mb-1.5 sm:mb-2 rounded-full border border-white/10 bg-[#151B27] flex items-center justify-center">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-bold text-[9px] sm:text-[10px] text-center uppercase tracking-wider">MasterNet</span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.switch-provider') }}">
                                    @csrf
                                    <input type="hidden" name="provider" value="refer2bundle">
                                    <button type="submit" class="w-full h-full flex flex-col items-center justify-center p-3 rounded-xl sm:rounded-2xl border transition-all duration-200 {{ ($activeProvider ?? 'bossu') === 'refer2bundle' ? 'border-[#F59E0B] bg-[#F59E0B] text-[#0A0D14] shadow-xl shadow-orange-500/20 transform scale-105' : 'border-white/5 bg-[#1B222F] text-slate-400 hover:bg-[#232B3A] hover:text-white' }}">
                                        @if(($activeProvider ?? 'bossu') === 'refer2bundle')
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 rounded-full bg-white/20 text-[#0A0D14] flex items-center justify-center mb-1.5 sm:mb-2 shadow-inner">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                            </div>
                                        @else
                                            <div class="w-6 h-6 sm:w-8 sm:h-8 mb-1.5 sm:mb-2 rounded-full border border-white/10 bg-[#151B27] flex items-center justify-center">
                                                <svg class="w-3 h-3 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                        @endif
                                        <span class="font-bold text-[9px] sm:text-[10px] text-center uppercase tracking-wider">Ref2Bundle</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                    <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-xl border border-white/5 overflow-hidden relative group">
                        <div class="absolute -bottom-10 -right-10 w-24 h-24 sm:w-32 sm:h-32 bg-orange-500/10 rounded-full blur-[30px] sm:blur-[40px] pointer-events-none"></div>
                        <div class="p-5 sm:p-6 md:p-8 relative z-10">
                            <h3 class="text-base sm:text-lg font-bold text-white mb-1.5 sm:mb-2">Provider Sync</h3>
                            <p class="text-xs sm:text-sm text-slate-400 font-medium mb-5 sm:mb-6 leading-relaxed">Fetch the latest payload from the active provider. Automatically imports plans and calculates markup margins.</p>
                            
                            @if(($activeProvider ?? 'bossu') === 'refer2bundle')
                                <a href="{{ route('admin.import.refer2bundle') }}" class="w-full flex justify-center items-center py-3 sm:py-3.5 px-4 rounded-xl shadow-lg text-xs sm:text-sm font-bold text-[#0A0D14] bg-[#F59E0B] hover:bg-orange-400 focus:outline-none transition-all transform hover:-translate-y-0.5">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 text-[#0A0D14]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                    Execute Ref2Bundle Sync
                                </a>
                            @else
                                <form method="POST" action="{{ route('admin.import-packages') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex justify-center items-center py-3 sm:py-3.5 px-4 rounded-xl shadow-lg text-xs sm:text-sm font-bold text-[#0A0D14] bg-[#F59E0B] hover:bg-orange-400 focus:outline-none transition-all transform hover:-translate-y-0.5">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5 mr-2 text-[#0A0D14]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        Execute Sync
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-lg border border-white/5 overflow-hidden h-full flex flex-col max-h-[500px] sm:max-h-[600px]">
                        <div class="p-5 sm:p-6 md:px-8 md:py-6 border-b border-white/5 flex justify-between items-center bg-[#151B27] shrink-0">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">Master Ledger</h3>
                                <p class="text-[10px] sm:text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">System-wide Transactions</p>
                            </div>
                            <a href="{{ route('admin.ledger') }}" class="text-[10px] sm:text-xs font-bold text-slate-300 hover:text-[#0A0D14] transition bg-[#1B222F] hover:bg-[#F59E0B] border border-white/5 px-3 py-2 sm:px-4 sm:py-2.5 rounded-lg sm:rounded-xl shadow-sm">View All</a>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-x-auto overflow-y-auto custom-scrollbar">
                            <table class="w-full text-left whitespace-nowrap">
                                <thead class="text-[9px] sm:text-[10px] text-slate-500 uppercase bg-[#151B27]/90 border-b border-white/5 font-extrabold tracking-widest sticky top-0 z-10 backdrop-blur-md">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-4 pl-4 sm:pl-8">Ref / User</th>
                                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-4">Type</th>
                                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-4 text-right">Amount</th>
                                        <th scope="col" class="px-4 py-3 sm:px-6 sm:py-4 pr-4 sm:pr-8 text-right">Status / Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/5">
                                    @forelse($recentTransactions ?? [] as $txn)
                                        <tr class="hover:bg-[#1B222F] transition duration-150 group">
                                            <td class="px-4 py-3 sm:px-6 sm:py-4 pl-4 sm:pl-8">
                                                <p class="font-mono text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-0.5 sm:mb-1">{{ $txn->reference }}</p>
                                                <p class="font-bold text-xs sm:text-sm text-white">{{ $txn->user->name ?? 'System/Guest' }}</p>
                                            </td>
                                            <td class="px-4 py-3 sm:px-6 sm:py-4">
                                                <span class="bg-[#1B222F] border border-white/5 text-slate-400 px-2 py-1 sm:px-3 sm:py-1 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] font-bold uppercase tracking-widest shadow-sm">{{ str_replace('_', ' ', $txn->type) }}</span>
                                            </td>
                                            <td class="px-4 py-3 sm:px-6 sm:py-4 font-black text-white text-right text-sm sm:text-base">
                                                ₵{{ number_format($txn->amount, 2) }}
                                            </td>
                                            <td class="px-4 py-3 sm:px-6 sm:py-4 pr-4 sm:pr-8 text-right">
                                                @if($txn->status === 'successful')
                                                    <span class="text-green-400 bg-green-500/10 border border-green-500/20 px-2 py-1 sm:px-3 sm:py-1 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] font-bold tracking-widest shadow-sm uppercase">SUCCESS</span>
                                                @elseif($txn->status === 'processing' || $txn->status === 'pending')
                                                    <div class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2 sm:gap-3">
                                                        <span class="text-orange-400 bg-orange-500/10 border border-orange-500/20 px-2 py-1 sm:px-3 sm:py-1 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] font-bold tracking-widest shadow-sm uppercase">PROCESSING</span>
                                                        @if($txn->status === 'processing')
                                                            <form method="POST" action="{{ route('admin.transactions.retry', $txn->id) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" onclick="return confirm('Attempt to resend this order to the VTU API?')" class="bg-[#F59E0B] hover:bg-orange-400 text-[#0A0D14] px-2.5 py-1 sm:px-3 sm:py-1.5 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] font-bold tracking-widest shadow-md transition transform hover:-translate-y-0.5">
                                                                    Retry API
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-red-400 bg-red-500/10 border border-red-500/20 px-2 py-1 sm:px-3 sm:py-1 rounded-md sm:rounded-lg text-[9px] sm:text-[10px] font-bold tracking-widest shadow-sm uppercase">FAILED</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-12 sm:px-6 sm:py-16 text-center">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-[#1B222F] rounded-lg sm:rounded-xl flex items-center justify-center border border-white/5 mb-2 sm:mb-3">
                                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    </div>
                                                    <p class="text-xs sm:text-sm font-bold text-slate-400">No recent transactions found.</p>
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

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 sm:gap-8">
                
                <div class="xl:col-span-4 space-y-6 sm:space-y-8">
                    <div class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-lg border border-white/5 overflow-hidden flex flex-col max-h-[500px] sm:max-h-[600px]">
                        <div class="p-5 sm:p-6 md:px-8 md:py-6 border-b border-white/5 flex justify-between items-center bg-[#151B27] shrink-0">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">Storefront Approvals</h3>
                            </div>
                            <span class="bg-orange-500/10 text-orange-400 border border-orange-500/20 text-[9px] sm:text-[10px] font-black uppercase tracking-widest px-2 py-1 sm:px-2.5 sm:py-1 rounded-full shadow-sm">{{ $pendingStorefronts->count() }} Pending</span>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-y-auto custom-scrollbar">
                            @forelse($pendingStorefronts as $store)
                                <div class="p-5 sm:p-6 border-b border-white/5 hover:bg-[#1B222F] transition group">
                                    <div class="flex items-center mb-2 sm:mb-3">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-orange-500/10 text-orange-400 border border-orange-500/20 flex items-center justify-center mr-2.5 sm:mr-3 font-bold text-[10px] sm:text-xs uppercase shadow-sm shrink-0">
                                            {{ substr($store->store_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-sm sm:text-base text-white leading-tight">{{ $store->store_name }}</p>
                                            <p class="text-[10px] sm:text-[11px] text-slate-500 font-bold uppercase tracking-wider">{{ $store->user->name }}</p>
                                        </div>
                                    </div>
                                    
                                    <form method="POST" action="{{ route('admin.storefronts.approve', $store->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full bg-[#1B222F] border border-white/5 text-slate-300 text-[11px] sm:text-xs font-bold py-2 sm:py-2.5 rounded-lg sm:rounded-xl hover:bg-[#F59E0B] hover:text-[#0A0D14] hover:border-transparent transition-all shadow-sm transform group-hover:-translate-y-0.5">
                                            Approve & Initialize
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="p-8 sm:p-12 text-center flex flex-col items-center">
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-[#1B222F] rounded-lg sm:rounded-xl flex items-center justify-center border border-white/5 mb-2 sm:mb-3">
                                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <p class="text-xs sm:text-sm font-bold text-slate-400">Queue is empty.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <div x-data="{ selectedPlans: [], selectAll: false }" class="bg-[#121721] rounded-[1.5rem] sm:rounded-[2rem] shadow-lg border border-white/5 overflow-hidden h-full flex flex-col max-h-[600px] sm:max-h-[800px]">
                        
                        <div class="p-5 sm:p-6 md:px-8 md:py-6 border-b border-white/5 bg-[#151B27] flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shrink-0">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-white tracking-tight">Package Database</h3>
                                <p class="text-[10px] sm:text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Pricing & Margins</p>
                            </div>

                            <div class="flex items-center space-x-2 sm:space-x-3 w-full sm:w-auto">
                                <form method="POST" action="{{ route('admin.packages.bulk-delete') }}" x-show="selectedPlans.length > 0" x-cloak class="flex-1 sm:flex-none">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="plan_ids" x-bind:value="selectedPlans.join(',')">
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete these packages?')" class="w-full sm:w-auto justify-center bg-red-500/20 hover:bg-red-500 border border-red-500/20 text-red-400 hover:text-white text-[11px] sm:text-xs font-bold py-2 sm:py-2.5 px-3 sm:px-4 rounded-lg sm:rounded-xl transition-all shadow-sm flex items-center transform hover:-translate-y-0.5">
                                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 mr-1 sm:mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Delete <span class="hidden sm:inline">&nbsp;Selected</span> (<span x-text="selectedPlans.length"></span>)
                                    </button>
                                </form>

                                <button type="submit" form="bulkUpdateForm" class="flex-1 sm:flex-none justify-center bg-[#F59E0B] hover:bg-orange-400 text-[#0A0D14] text-[11px] sm:text-xs font-bold py-2 sm:py-2.5 px-3 sm:px-4 rounded-lg sm:rounded-xl transition-all shadow-sm flex items-center transform hover:-translate-y-0.5">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 mr-1 sm:mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Save <span class="hidden sm:inline">&nbsp;All</span>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 sm:p-6 border-b border-white/5 bg-[#151B27] shrink-0">
                            <p class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2 sm:mb-3">Add Manual Package</p>
                            <form method="POST" action="{{ route('admin.packages.store') }}" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-7 gap-2 sm:gap-3">
                                @csrf
                                <select name="network_id" required class="col-span-2 md:col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] focus:border-[#F59E0B] outline-none text-white [&>option]:text-slate-900">
                                    <option value="" disabled selected>Network</option>
                                    @foreach($allNetworks as $net)
                                        <option value="{{ $net->id }}">{{ $net->name }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="name" placeholder="Package Name" required class="col-span-2 md:col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] text-white rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] outline-none placeholder-slate-500">
                                <input type="text" name="api_plan_id" placeholder="API ID" required class="col-span-2 md:col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] text-white rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] outline-none placeholder-slate-500">
                                <input type="number" step="any" name="base_price" placeholder="Base Cost" required class="col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] text-white rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] outline-none placeholder-slate-500">
                                <input type="number" step="any" name="sell_price" placeholder="Retail" required class="col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] text-white rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] outline-none placeholder-slate-500">
                                <input type="number" step="any" name="agent_price" placeholder="Agent" required class="col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] text-white rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] outline-none placeholder-slate-500">
                                
                                <input type="number" step="any" name="reseller_price" placeholder="Reseller" required class="col-span-1 text-[10px] sm:text-xs font-bold border border-white/5 bg-[#1B222F] text-white rounded-lg sm:rounded-xl px-2.5 py-2 sm:px-3 sm:py-2.5 focus:ring-1 focus:ring-[#F59E0B] outline-none placeholder-slate-500">
                                
                                <button type="submit" class="col-span-2 sm:col-span-3 md:col-span-7 bg-[#F59E0B] hover:bg-orange-400 text-[#0A0D14] font-bold py-2 sm:py-2.5 rounded-lg sm:rounded-xl transition-all shadow-md text-[10px] sm:text-xs mt-1 transform hover:-translate-y-0.5">Add to Database</button>
                            </form>
                        </div>
                        
                        <div class="p-0 flex-1 overflow-x-auto overflow-y-auto custom-scrollbar">
                            <form id="bulkUpdateForm" method="POST" action="{{ route('admin.packages.bulk-update') }}">
                                @csrf
                                @method('PATCH')
                                <table class="w-full text-left whitespace-nowrap">
                                    <thead class="text-[9px] sm:text-[10px] text-slate-500 uppercase bg-[#151B27]/90 border-b border-white/5 font-extrabold tracking-widest sticky top-0 backdrop-blur-md z-10">
                                        <tr>
                                            <th class="px-4 py-3 sm:px-6 sm:py-4 w-8 sm:w-10 text-center">
                                                <input type="checkbox" x-model="selectAll" @change="selectedPlans = selectAll ? [{{ $dataPlans->pluck('id')->implode(',') }}] : []" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-orange-500 border-white/10 bg-[#1B222F] rounded focus:ring-[#F59E0B] focus:ring-offset-0">
                                            </th>
                                            <th class="px-2 py-3 sm:py-4">Package Name</th>
                                            <th class="px-4 py-3 sm:px-6 sm:py-4">Base Cost</th>
                                            <th class="px-4 py-3 sm:px-6 sm:py-4">Retail Price</th>
                                            <th class="px-4 py-3 sm:px-6 sm:py-4">Agent Price</th>
                                            <th class="px-4 py-3 sm:px-6 sm:py-4 pr-4 sm:pr-6">Reseller Price</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/5">
                                        @foreach($dataPlans as $plan)
                                            <tr class="hover:bg-[#1B222F] transition group">
                                                <td class="px-4 py-2 sm:px-6 sm:py-3 w-8 sm:w-10 text-center border-r border-white/5">
                                                    <input type="checkbox" value="{{ $plan->id }}" x-model="selectedPlans" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-orange-500 border-white/10 bg-[#1B222F] rounded focus:ring-[#F59E0B] focus:ring-offset-0">
                                                </td>
                                                <td class="px-2 py-2 sm:py-3">
                                                    <div class="flex items-center space-x-2">
                                                        <button type="button" onclick="document.getElementById('toggle_form_{{ $plan->id }}').submit()" title="{{ $plan->is_active ? 'Hide Package' : 'Show Package' }}" class="transition-all transform hover:scale-110 focus:outline-none shrink-0">
                                                            @if($plan->is_active)
                                                                <svg class="w-5 h-5 text-green-500 hover:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                                </svg>
                                                            @else
                                                                <svg class="w-5 h-5 text-red-500 hover:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                                                </svg>
                                                            @endif
                                                        </button>
                                                        <input type="text" name="plans[{{ $plan->id }}][name]" value="{{ $plan->name }}" class="w-32 sm:w-40 text-[10px] sm:text-xs font-bold text-white bg-transparent border border-transparent group-hover:border-white/10 rounded-md sm:rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-[#F59E0B] focus:bg-[#1B222F] outline-none transition-all">
                                                    </div>
                                                </td>
                                                <td class="px-4 py-2 sm:px-6 sm:py-3 text-[10px] sm:text-xs font-bold text-slate-500">
                                                    ₵{{ number_format($plan->base_price, 2) }}
                                                </td>
                                                <td class="px-4 py-2 sm:px-6 sm:py-3">
                                                    <input type="number" step="any" name="plans[{{ $plan->id }}][sell_price]" value="{{ $plan->sell_price }}" class="w-16 sm:w-24 text-[10px] sm:text-xs font-black text-white bg-transparent border border-transparent group-hover:border-white/10 rounded-md sm:rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-[#F59E0B] focus:bg-[#1B222F] outline-none transition-all">
                                                </td>
                                                <td class="px-4 py-2 sm:px-6 sm:py-3">
                                                    <input type="number" step="any" name="plans[{{ $plan->id }}][agent_price]" value="{{ $plan->agent_price }}" class="w-16 sm:w-24 text-[10px] sm:text-xs font-black text-blue-400 bg-transparent border border-transparent group-hover:border-white/10 rounded-md sm:rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-[#F59E0B] focus:bg-[#1B222F] outline-none transition-all">
                                                </td>
                                                <td class="px-4 py-2 sm:px-6 sm:py-3 pr-4 sm:pr-6">
                                                    <input type="number" step="any" name="plans[{{ $plan->id }}][reseller_price]" value="{{ $plan->reseller_price }}" class="w-16 sm:w-24 text-[10px] sm:text-xs font-black text-purple-400 bg-transparent border border-transparent group-hover:border-white/10 rounded-md sm:rounded-lg px-2 py-1.5 focus:ring-1 focus:ring-[#F59E0B] focus:bg-[#1B222F] outline-none transition-all">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    @foreach($dataPlans as $plan)
        <form id="toggle_form_{{ $plan->id }}" action="{{ route('admin.packages.toggle', $plan->id) }}" method="POST" class="hidden">
            @csrf
        </form>
    @endforeach

</body>
</html>