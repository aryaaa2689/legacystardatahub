<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Ledger - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-amber-600/10 rounded-full blur-[140px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-blue-600/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-xl">
            <div class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-5 h-5 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="font-black text-xl text-white tracking-wide">Master<span class="text-slate-400 font-medium">Ledger</span></h1>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.dashboard') }}" class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-2.5 rounded-xl transition-all font-bold text-sm border border-slate-700 shadow-sm flex items-center">
                    <svg class="w-4 h-4 mr-2 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Dashboard
                </a>
            </div>
        </nav>
    </div>

    <main class="flex-1 pt-32 pb-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <h2 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight mb-2">
                    System <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Transactions</span>
                </h2>
                <p class="text-slate-400 font-medium text-lg">A complete history of every top-up, deposit, and API request.</p>
            </div>

            <div class="glass-card rounded-[2rem] shadow-xl border border-slate-700/50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead class="text-[10px] text-slate-500 uppercase bg-slate-900/80 border-b border-slate-800 font-bold tracking-widest">
                            <tr>
                                <th scope="col" class="px-6 py-5 pl-8">Ref / User</th>
                                <th scope="col" class="px-6 py-5">Type / Description</th>
                                <th scope="col" class="px-6 py-5">Date</th>
                                <th scope="col" class="px-6 py-5 text-right">Amount</th>
                                <th scope="col" class="px-6 py-5 pr-8 text-right">Status / Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            @forelse($transactions as $txn)
                                <tr class="hover:bg-slate-800/40 transition duration-150 group">
                                    <td class="px-6 py-4 pl-8">
                                        <p class="font-mono text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">{{ $txn->reference }}</p>
                                        <p class="font-bold text-sm text-white">{{ $txn->user->name ?? 'System/Guest' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="bg-slate-800 border border-slate-700 text-slate-400 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-widest shadow-sm inline-block mb-1">{{ str_replace('_', ' ', $txn->type) }}</span>
                                        <p class="text-xs text-slate-500 font-medium truncate max-w-xs">{{ $txn->description }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-xs font-semibold text-slate-400">
                                        {{ $txn->created_at->format('M d, Y') }} <br>
                                        <span class="text-[10px] text-slate-500 font-medium">{{ $txn->created_at->format('h:i A') }}</span>
                                    </td>
                                    <td class="px-6 py-4 font-black text-white text-right text-base">
                                        ₵{{ number_format($txn->amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 pr-8 text-right">
                                        @if($txn->status === 'successful')
                                            <span class="text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-lg text-[10px] font-bold tracking-widest shadow-sm uppercase">SUCCESS</span>
                                        @elseif($txn->status === 'processing' || $txn->status === 'pending')
                                            <div class="flex items-center justify-end space-x-3">
                                                <span class="text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-lg text-[10px] font-bold tracking-widest shadow-sm uppercase">PROCESSING</span>
                                                @if($txn->status === 'processing')
                                                    <form method="POST" action="{{ route('admin.transactions.retry', $txn->id) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" onclick="return confirm('Attempt to resend this order to the VTU API?')" class="bg-slate-700 hover:bg-amber-500 hover:text-slate-900 text-slate-300 border border-slate-600 px-3 py-1.5 rounded-lg text-[10px] font-bold tracking-widest shadow-md transition transform hover:-translate-y-0.5">
                                                            Retry API
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-rose-400 bg-rose-500/10 border border-rose-500/20 px-3 py-1 rounded-lg text-[10px] font-bold tracking-widest shadow-sm uppercase">FAILED</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <p class="text-sm font-semibold text-slate-500">No transactions found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($transactions->hasPages())
                    <div class="p-6 border-t border-slate-800/50 bg-slate-900/20">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>

</body>
</html>