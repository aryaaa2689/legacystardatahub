<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Legacy Star Data</title>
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
        /* Remove default input focus rings inside the combined wallet form */
        .wallet-form select:focus, .wallet-form input:focus { outline: none; box-shadow: none; }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-amber-600/10 rounded-full blur-[140px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-blue-600/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>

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
                            Access & Balances
                        </span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-2">
                        User <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Management</span>
                    </h2>
                    <p class="text-slate-400 font-medium text-lg max-w-xl">Control accounts, upgrade roles, and instantly adjust wallet balances.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center text-sm font-bold text-white bg-slate-800 border border-slate-700 hover:border-slate-600 hover:bg-slate-700 px-6 py-3.5 rounded-xl transition-all shadow-sm group transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2 text-amber-500 group-hover:text-amber-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl shadow-sm flex items-center max-w-2xl">
                    <svg class="w-6 h-6 mr-3 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold text-white">Success!</span> {{ session('success') }}</div>
                </div>
            @endif

            <div class="glass-card rounded-[2.5rem] shadow-xl border border-slate-700/50 overflow-hidden relative">
                
                <div class="p-6 md:px-8 md:py-6 border-b border-slate-800 bg-slate-900/40 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-wide">Active Accounts</h3>
                        <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Directory & Ledger Access</p>
                    </div>
                </div>

                <div class="overflow-x-auto custom-scrollbar bg-slate-900/20">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead class="text-[10px] text-slate-500 uppercase bg-slate-900/80 border-b border-slate-800 font-bold tracking-widest">
                            <tr>
                                <th scope="col" class="px-8 py-5">User Details</th>
                                <th scope="col" class="px-8 py-5">Role Management</th>
                                <th scope="col" class="px-8 py-5">Wallet Balance</th>
                                <th scope="col" class="px-8 py-5">Financial Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            @foreach($users as $user)
                                <tr class="hover:bg-slate-800/40 transition duration-150 group">
                                    
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 font-bold text-sm mr-4 shadow-sm shrink-0 uppercase">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-white text-base">{{ $user->name }}</p>
                                                <p class="text-[11px] text-slate-500 font-semibold tracking-wider">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-8 py-5">
                                        <form method="POST" action="{{ route('admin.users.role', $user->id) }}" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="text-xs font-bold text-white bg-slate-800 border border-slate-700 rounded-xl py-2 pl-3 pr-8 shadow-sm cursor-pointer focus:border-amber-500 focus:ring-1 focus:ring-amber-500 outline-none transition-all appearance-none">
                                                <option value="user" class="bg-slate-900" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                                <option value="agent" class="bg-slate-900" {{ $user->role === 'agent' ? 'selected' : '' }}>Agent</option>
                                                <option value="reseller" class="bg-slate-900" {{ $user->role === 'reseller' ? 'selected' : '' }}>Reseller</option>
                                                <option value="admin" class="bg-slate-900" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                            <button type="submit" class="bg-slate-800 border border-slate-700 text-slate-400 hover:bg-amber-500 hover:text-slate-900 px-3 py-2 rounded-xl text-[10px] font-bold tracking-widest uppercase transition-all shadow-sm opacity-0 group-hover:opacity-100 focus:opacity-100">
                                                Save
                                            </button>
                                        </form>
                                    </td>

                                    <td class="px-8 py-5">
                                        <div class="flex items-baseline">
                                            <span class="text-slate-500 font-bold mr-1 text-sm">₵</span>
                                            <span class="text-xl font-black text-white tracking-tight">{{ number_format($user->wallet->balance ?? 0, 2) }}</span>
                                        </div>
                                    </td>
                                    
                                    <td class="px-8 py-5">
                                        <form method="POST" action="{{ route('admin.users.wallet', $user->id) }}" class="wallet-form flex items-center bg-slate-800/50 p-1.5 rounded-xl border border-slate-700 w-max shadow-inner" onsubmit="return confirm('Confirm wallet adjustment for {{ $user->name }}?');">
                                            @csrf
                                            <select name="action" class="text-[11px] font-bold text-white bg-transparent border-none cursor-pointer px-2 text-center appearance-none uppercase tracking-widest focus:ring-0">
                                                <option value="credit" class="bg-slate-900 text-emerald-400">Credit (+)</option>
                                                <option value="debit" class="bg-slate-900 text-rose-400">Debit (-)</option>
                                            </select>
                                            
                                            <div class="w-px h-5 bg-slate-700 mx-1"></div>
                                            
                                            <input type="number" name="amount" step="any" min="0.1" placeholder="Amount" required class="w-20 text-xs font-bold text-white bg-transparent border-none placeholder-slate-500 px-2 focus:ring-0">
                                            
                                            <div class="w-px h-5 bg-slate-700 mx-1"></div>
                                            
                                            <input type="text" name="description" placeholder="Reason..." required class="w-28 text-xs font-medium text-white bg-transparent border-none placeholder-slate-500 px-2 focus:ring-0">
                                            
                                            <button type="submit" class="bg-amber-500 text-slate-900 px-4 py-2 rounded-lg text-[10px] font-bold tracking-widest uppercase hover:bg-amber-400 transition-all shadow-md ml-1">
                                                Apply
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="p-6 border-t border-slate-800/50 bg-slate-900/20 rounded-b-[2.5rem]">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </main>
</body>
</html>