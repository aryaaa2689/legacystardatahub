<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer API Hub - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #060913; color: #E2E8F0; }
        code, pre { font-family: 'JetBrains Mono', monospace; }
        .glass-card { background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glass-dark { background: rgba(5, 8, 16, 0.6); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.03); }
        .glow-indigo { box-shadow: 0 0 50px -12px rgba(99, 102, 241, 0.15); }
        /* Custom Scrollbar for Code Blocks */
        .code-scroll::-webkit-scrollbar { height: 6px; }
        .code-scroll::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.3); border-radius: 4px; }
        .code-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 4px; }
        .code-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col overflow-x-hidden">

    <div class="absolute top-0 right-1/4 w-[900px] h-[600px] bg-indigo-600/10 rounded-full blur-[140px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-10 left-10 w-[600px] h-[500px] bg-purple-600/5 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-4 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-xl">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <a href="{{ route('dashboard') }}" class="font-extrabold text-xl text-white tracking-wide hover:text-indigo-400 transition">PrimePeak</a>
            </div>
            <div class="flex items-center space-x-4 text-sm font-bold">
                <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-white transition px-2">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-slate-800 hover:bg-indigo-600 text-white border border-slate-700 hover:border-indigo-500 px-5 py-2.5 rounded-xl transition-all shadow-md transform hover:-translate-y-0.5">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="relative flex-1 pt-32 pb-20 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            
            <div class="mb-10">
                <div class="inline-flex items-center py-1 px-3 rounded-md bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-semibold tracking-wide mb-3">
                    Engine Infrastructure
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-3">
                    Developer <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">API Hub</span>
                </h1>
                <p class="text-slate-400 font-medium text-base max-w-2xl">Generate access credentials and seamlessly patch enterprise bandwidth into your automated software architecture.</p>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl shadow-sm flex items-center max-w-2xl animate-fade-in">
                    <svg class="w-5 h-5 mr-3 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-bold text-white">Success:</span> {{ session('success') }}</div>
                </div>
            @endif

            @if (session('api_key'))
                <div class="mb-12 relative group" x-data="{ copied: false, key: '{{ session('api_key') }}' }">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-500 to-rose-500 rounded-2xl blur opacity-30 group-hover:opacity-40 transition duration-500"></div>
                    <div class="bg-slate-900 border border-amber-500/30 rounded-2xl p-6 md:p-8 shadow-2xl relative flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-6">
                        <div class="bg-amber-500/10 p-4 rounded-xl text-amber-400 shrink-0 border border-amber-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div class="flex-1 w-full text-center md:text-left">
                            <h3 class="text-xl font-bold text-amber-400 mb-1 tracking-tight">Safeguard Your API Key</h3>
                            <p class="text-slate-400 text-sm mb-5">For your data protection, this authentication secret will <strong class="text-white font-semibold">never be visible again</strong>. Backup your key instantly within production environments.</p>
                            
                            <div class="glass-dark p-2 rounded-xl flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 shadow-inner">
                                <code class="text-base text-emerald-400 select-all break-all px-4 py-3 flex-1 font-mono tracking-wide bg-black/20 rounded-lg">{{ session('api_key') }}</code>
                                <button @click="navigator.clipboard.writeText(key); copied = true; setTimeout(() => copied = false, 2000)" 
                                        class="shrink-0 bg-white hover:bg-slate-200 text-slate-950 px-6 py-3 rounded-lg text-sm font-bold transition-all shadow-md flex items-center justify-center">
                                    <span x-show="!copied">Copy Secret Key</span>
                                    <span x-show="copied" x-cloak class="text-emerald-700 font-bold">Copied!</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">
                
                <div class="xl:col-span-4 flex flex-col gap-6">
                    
                    <div class="glass-card glow-indigo rounded-2xl p-6 md:p-8 relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-28 h-28 bg-indigo-500/10 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="relative z-10">
                            <div class="flex items-center mb-5">
                                <div class="w-10 h-10 bg-indigo-500/10 border border-indigo-500/20 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                </div>
                                <h3 class="text-lg font-bold tracking-wide text-white">Authentication</h3>
                            </div>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6">Authorize secure processes using standard HTTP headers. <span class="text-rose-400 font-medium">Caution:</span> Regenerating operational parameters breaks any running interface instantly.</p>
                            
                            <form method="POST" action="{{ route('developer.generate-key') }}" onsubmit="return confirm('Are you sure? Generating a new key will instantly break any applications currently using your old key.');">
                                @csrf
                                <button type="submit" class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl font-bold text-slate-900 bg-white hover:bg-slate-200 focus:ring-4 focus:ring-indigo-500/20 transition-all transform hover:-translate-y-0.5 shadow-lg">
                                    Roll API Key
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="glass-card rounded-2xl p-6">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Connection Status</h3>
                        
                        @if($tokens->count() > 0)
                            <div class="bg-emerald-500/5 border border-emerald-500/10 rounded-xl p-4 flex items-start space-x-4">
                                <span class="relative flex h-3 w-3 mt-1 shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                                </span>
                                <div>
                                    <p class="text-emerald-400 font-bold text-sm">Active Channel Stream</p>
                                    <p class="text-[11px] text-slate-400 font-mono mt-1 uppercase tracking-wider">Ping: {{ $tokens->first()->last_used_at ? $tokens->first()->last_used_at->diffForHumans() : 'Never' }}</p>
                                </div>
                            </div>
                        @else
                            <div class="bg-slate-800/40 border border-slate-700/50 rounded-xl p-4 flex items-start space-x-4">
                                <div class="w-3 h-3 rounded-full bg-slate-600 mt-1 shrink-0"></div>
                                <div>
                                    <p class="text-slate-300 font-semibold text-sm">No Active Tokens</p>
                                    <p class="text-xs text-slate-500 mt-1">Initialize workspace configuration by rolling a secret key above.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <div class="glass-card rounded-2xl overflow-hidden shadow-2xl flex flex-col">
                        <div class="p-6 md:p-8 border-b border-slate-800 flex items-center">
                            <div class="w-9 h-9 bg-purple-500/10 border border-purple-500/20 rounded-xl flex items-center justify-center mr-4">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-white tracking-wide">API Engine Reference</h3>
                        </div>
                        
                        <div class="p-6 md:p-8 space-y-8">
                            <p class="text-slate-400 text-sm leading-relaxed">Execute secure calls strictly over HTTPS. All transactions require validating ownership payload headers along with the requests.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-slate-900/60 p-5 rounded-xl border border-slate-800">
                                    <h4 class="font-semibold text-slate-500 mb-2.5 text-[10px] uppercase tracking-widest">Base Endpoint</h4>
                                    <div class="bg-black/30 border border-slate-800 px-3.5 py-2 rounded-lg inline-flex items-center w-full">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 mr-3 animate-pulse"></span>
                                        <code class="text-indigo-400 font-bold text-xs select-all break-all">{{ url('/api/v1') }}</code>
                                    </div>
                                </div>

                                <div class="bg-slate-900/60 p-5 rounded-xl border border-slate-800">
                                    <h4 class="font-semibold text-slate-500 mb-2.5 text-[10px] uppercase tracking-widest">Global Parameters</h4>
                                    <div class="text-xs font-mono space-y-1.5 text-slate-300">
                                        <div class="flex"><span class="text-purple-400 w-28 shrink-0">Accept:</span> <span>application/json</span></div>
                                        <div class="flex"><span class="text-purple-400 w-28 shrink-0">Authorization:</span> <span>Bearer <span class="text-emerald-400">sk_live_...</span></span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="h-px bg-slate-800"></div>

                            <div>
                                <div class="flex items-center mb-3">
                                    <span class="bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 px-2.5 py-1 rounded font-mono text-[10px] font-bold tracking-widest uppercase mr-3">POST</span> 
                                    <h4 class="font-mono text-base font-bold text-white">/buy-data</h4>
                                </div>
                                <p class="mb-4 text-slate-400 text-sm">Deploy automated packages via account balancing tools. Assure payload volume scales below parameters limit.</p>
                                
                                <h5 class="font-semibold text-slate-500 mb-2 text-[10px] uppercase tracking-widest">Payload Protocol</h5>
                                <div class="bg-slate-950 rounded-xl p-4 shadow-inner relative group border border-slate-800">
                                    <div class="absolute right-3 top-3 text-slate-600 text-[9px] uppercase font-mono tracking-widest opacity-50">JSON</div>
<pre class="text-slate-300 m-0 text-xs code-scroll overflow-x-auto leading-relaxed">
{
  <span class="text-purple-400">"network"</span>: <span class="text-emerald-400">"MTN"</span>,
  <span class="text-purple-400">"plan_id"</span>: <span class="text-emerald-400">"1gb"</span>,
  <span class="text-purple-400">"phone"</span>: <span class="text-emerald-400">"024XXXXXXX"</span>,
  <span class="text-purple-400">"reference"</span>: <span class="text-emerald-400">"txn_uniq_123"</span> <span class="text-slate-500 italic">// Trace parameters reference identifier</span>
}
</pre>
                                </div>
                            </div>
                            
                            <div class="h-px bg-slate-800"></div>

                            <div>
                                <div class="flex items-center mb-3">
                                    <span class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-2.5 py-1 rounded font-mono text-[10px] font-bold tracking-widest uppercase mr-3">GET</span> 
                                    <h4 class="font-mono text-base font-bold text-white">/status/{reference}</h4>
                                </div>
                                <p class="mb-4 text-slate-400 text-sm">Query synchronous state machines and tracking details for individual batch deliveries.</p>
                                
                                <h5 class="font-semibold text-slate-500 mb-2 text-[10px] uppercase tracking-widest">Fulfillment Return Payload</h5>
                                <div class="bg-slate-950 rounded-xl p-4 shadow-inner relative group border border-slate-800">
                                    <div class="absolute right-3 top-3 text-slate-600 text-[9px] uppercase font-mono tracking-widest opacity-50">JSON</div>
<pre class="text-slate-300 m-0 text-xs code-scroll overflow-x-auto leading-relaxed">
{
  <span class="text-purple-400">"status"</span>: <span class="text-emerald-400">"success"</span>,
  <span class="text-purple-400">"message"</span>: <span class="text-emerald-400">"Order status retrieved"</span>,
  <span class="text-purple-400">"data"</span>: {
    <span class="text-purple-400">"reference"</span>: <span class="text-emerald-400">"txn_uniq_123"</span>,
    <span class="text-purple-400">"delivery_status"</span>: <span class="text-emerald-400">"delivered"</span>
  }
}
</pre>
                                </div>
                            </div>
                                
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>