<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
        /* Remove default input focus rings inside the combined wallet form */
        .wallet-form select:focus, .wallet-form input:focus { outline: none; box-shadow: none; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-gradient-to-bl from-indigo-400/20 to-purple-500/20 rounded-full blur-[120px] z-0 pointer-events-none"></div>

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
                            Access & Balances
                        </span>
                    </div>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-[#13111C] tracking-tight mb-2">
                        User <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Management</span>
                    </h2>
                    <p class="text-slate-500 font-medium text-lg max-w-xl">Control accounts, upgrade roles, and instantly adjust wallet balances.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center text-sm font-extrabold text-[#13111C] bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 px-6 py-3.5 rounded-xl transition-all shadow-sm group transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2 text-slate-400 group-hover:text-[#13111C] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center backdrop-blur-sm max-w-2xl">
                    <svg class="w-6 h-6 mr-3 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold text-emerald-800">Success!</span> {{ session('success') }}</div>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-xl border border-slate-100 overflow-hidden relative">
                
                <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-extrabold text-[#13111C] tracking-tight">Active Accounts</h3>
                        <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-widest mt-1">Directory & Ledger Access</p>
                    </div>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead class="text-[10px] text-slate-400 uppercase bg-white border-b border-slate-100 font-extrabold tracking-widest">
                            <tr>
                                <th scope="col" class="px-8 py-5">User Details</th>
                                <th scope="col" class="px-8 py-5">Role Management</th>
                                <th scope="col" class="px-8 py-5">Wallet Balance</th>
                                <th scope="col" class="px-8 py-5">Financial Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($users as $user)
                                <tr class="hover:bg-slate-50/80 transition duration-150 group">
                                    
                                    <td class="px-8 py-5">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-black text-sm mr-4 shadow-sm shrink-0">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-[#13111C] text-base">{{ $user->name }}</p>
                                                <p class="text-[11px] text-slate-500 font-bold tracking-wider">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="px-8 py-5">
                                        <form method="POST" action="{{ route('admin.users.role', $user->id) }}" class="flex items-center space-x-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="text-xs font-extrabold text-[#13111C] bg-white border border-slate-200 rounded-xl py-2 pl-3 pr-8 shadow-sm cursor-pointer focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
                                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                                <option value="agent" {{ $user->role === 'agent' ? 'selected' : '' }}>Agent</option>
                                                <option value="reseller" {{ $user->role === 'reseller' ? 'selected' : '' }}>Reseller</option>
                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                            <button type="submit" class="bg-slate-100 text-slate-500 hover:bg-[#13111C] hover:text-white px-3 py-2 rounded-xl text-[10px] font-extrabold tracking-widest uppercase transition-all shadow-sm opacity-0 group-hover:opacity-100 focus:opacity-100">
                                                Save
                                            </button>
                                        </form>
                                    </td>

                                    <td class="px-8 py-5">
                                        <div class="flex items-baseline">
                                            <span class="text-slate-400 font-bold mr-1 text-sm">₵</span>
                                            <span class="text-xl font-black text-[#13111C] tracking-tight">{{ number_format($user->wallet->balance ?? 0, 2) }}</span>
                                        </div>
                                    </td>
                                    
                                    <td class="px-8 py-5">
                                        <form method="POST" action="{{ route('admin.users.wallet', $user->id) }}" class="wallet-form flex items-center bg-slate-50 p-1.5 rounded-2xl border border-slate-200 w-max shadow-inner" onsubmit="return confirm('Confirm wallet adjustment for {{ $user->name }}?');">
                                            @csrf
                                            <select name="action" class="text-[11px] font-extrabold text-[#13111C] bg-transparent border-none cursor-pointer px-2 text-center appearance-none uppercase tracking-widest">
                                                <option value="credit">Credit (+)</option>
                                                <option value="debit">Debit (-)</option>
                                            </select>
                                            
                                            <div class="w-px h-5 bg-slate-200 mx-1"></div>
                                            
                                            <input type="number" name="amount" step="any" min="0.1" placeholder="Amount" required class="w-20 text-xs font-black text-[#13111C] bg-transparent border-none placeholder-slate-400 px-2">
                                            
                                            <div class="w-px h-5 bg-slate-200 mx-1"></div>
                                            
                                            <input type="text" name="description" placeholder="Reason..." required class="w-28 text-xs font-semibold text-slate-600 bg-transparent border-none placeholder-slate-400 px-2">
                                            
                                            <button type="submit" class="bg-[#13111C] text-white px-4 py-2 rounded-xl text-[10px] font-extrabold tracking-widest uppercase hover:bg-indigo-600 transition-all shadow-md ml-1">
                                                Apply
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="p-6 border-t border-slate-100 bg-slate-50/50 rounded-b-[2.5rem]">
                    {{ $users->links() }}
                </div>
            </div>

        </div>
    </main>
</body>
</html>