<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer API Hub - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        code, pre { font-family: 'JetBrains Mono', monospace; }
        .glass-panel { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .glass-dark { background: rgba(19, 17, 28, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.05); }
        /* Custom Scrollbar for Code Blocks */
        .code-scroll::-webkit-scrollbar { height: 6px; }
        .code-scroll::-webkit-scrollbar-track { background: rgba(0,0,0,0.2); border-radius: 4px; }
        .code-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col">

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-7xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-[#13111C] rounded-full flex items-center justify-center shadow-md">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <a href="{{ route('dashboard') }}" class="font-extrabold text-lg text-[#13111C] tracking-tight hover:text-indigo-600 transition">PrimePeak</a>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-4 text-sm font-bold">
                <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-[#13111C] transition px-2">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-[#13111C] text-white px-5 py-2.5 rounded-full hover:bg-indigo-600 transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Log Out</button>
                </form>
            </div>
        </nav>
    </div>

    <main class="relative flex-1 pt-32 pb-20 overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5"></div>
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-gradient-to-bl from-indigo-300/20 to-purple-400/20 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
            
            <div class="mb-10">
                <h1 class="text-4xl md:text-5xl font-extrabold text-[#13111C] tracking-tight mb-3">
                    Developer <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">API Hub</span>
                </h1>
                <p class="text-slate-500 font-medium text-lg">Generate keys and programmatically integrate Prime Peak into your infrastructure.</p>
            </div>

            @if (session('success'))
                <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center backdrop-blur-sm max-w-2xl">
                    <svg class="w-6 h-6 mr-3 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div><span class="font-extrabold text-emerald-800">Success!</span> {{ session('success') }}</div>
                </div>
            @endif

            @if (session('api_key'))
                <div class="mb-12 relative group" x-data="{ copied: false, key: '{{ session('api_key') }}' }">
                    <div class="absolute -inset-1 bg-gradient-to-r from-rose-500 to-orange-500 rounded-[2.5rem] blur opacity-40 group-hover:opacity-60 transition duration-500"></div>
                    <div class="bg-[#1A1829] border border-white/10 rounded-[2.5rem] p-8 md:p-10 shadow-2xl relative flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
                        <div class="bg-rose-500/20 p-4 rounded-full text-rose-400 shrink-0 shadow-inner">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div class="flex-1 w-full text-center md:text-left">
                            <h3 class="text-2xl font-black text-rose-400 mb-2 tracking-tight">Copy Your API Key Now!</h3>
                            <p class="text-slate-400 font-medium mb-6">For security reasons, this key will <strong class="text-white">never be shown again</strong>. Store it securely in your `.env` file.</p>
                            
                            <div class="glass-dark p-2 rounded-2xl flex items-center justify-between group/code shadow-inner">
                                <code class="text-lg text-emerald-400 select-all break-all px-4 py-3 flex-1">{{ session('api_key') }}</code>
                                <button @click="navigator.clipboard.writeText(key); copied = true; setTimeout(() => copied = false, 2000)" 
                                        class="shrink-0 bg-white hover:bg-slate-100 text-[#13111C] px-6 py-3 rounded-xl text-sm font-bold transition-all shadow-md">
                                    <span x-show="!copied">Copy Key</span>
                                    <span x-show="copied" x-cloak class="text-emerald-600">Copied!</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
                
                <div class="xl:col-span-4 flex flex-col gap-6">
                    
                    <div class="bg-gradient-to-br from-[#1A1829] via-[#13111C] to-[#0A090F] rounded-[2rem] shadow-2xl p-8 text-white relative overflow-hidden group">
                        <div class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-500/20 rounded-full blur-[40px] pointer-events-none"></div>
                        <div class="relative z-10">
                            <div class="flex items-center mb-6">
                                <div class="w-10 h-10 glass-panel rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                                </div>
                                <h3 class="text-xl font-extrabold tracking-tight">Authentication</h3>
                            </div>
                            <p class="text-slate-400 text-sm font-medium mb-8">Generate a Bearer token to authorize requests. <span class="text-rose-400 font-bold">Warning:</span> Generating a new key invalidates the old one.</p>
                            
                            <form method="POST" action="{{ route('developer.generate-key') }}" onsubmit="return confirm('Are you sure? Generating a new key will instantly break any applications currently using your old key.');">
                                @csrf
                                <button type="submit" class="w-full flex justify-center items-center py-4 px-4 rounded-xl font-extrabold text-[#13111C] bg-white hover:bg-indigo-50 focus:ring-4 focus:ring-white/20 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(255,255,255,0.2)]">
                                    Roll API Key
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 p-8">
                        <h3 class="text-lg font-extrabold text-[#13111C] mb-6 tracking-tight">Connection Status</h3>
                        
                        @if($tokens->count() > 0)
                            <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-5 flex items-start space-x-4">
                                <span class="relative flex h-3.5 w-3.5 mt-1 shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                                </span>
                                <div>
                                    <p class="text-emerald-800 font-bold text-sm">API Key is Active</p>
                                    <p class="text-xs text-emerald-600 font-semibold mt-1 uppercase tracking-wider">Last Ping: {{ $tokens->first()->last_used_at ? $tokens->first()->last_used_at->diffForHumans() : 'Never' }}</p>
                                </div>
                            </div>
                        @else
                            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex items-start space-x-4">
                                <div class="w-3.5 h-3.5 rounded-full bg-slate-300 mt-1 shrink-0"></div>
                                <div>
                                    <p class="text-[#13111C] font-bold text-sm">No Active Keys</p>
                                    <p class="text-xs text-slate-500 font-medium mt-1">Generate a key above to initialize.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="xl:col-span-8">
                    <div class="bg-white rounded-[2rem] shadow-lg border border-slate-100 overflow-hidden h-full flex flex-col">
                        <div class="p-8 md:p-10 flex-1">
                            
                            <div class="flex items-center mb-8 border-b border-slate-100 pb-6">
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mr-4">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                </div>
                                <h3 class="text-2xl font-extrabold text-[#13111C] tracking-tight">API Reference</h3>
                            </div>
                            
                            <div class="text-slate-500 text-sm font-medium">
                                <p class="mb-8 text-base">All requests to the Prime Peak API must be made over HTTPS and authenticated using your secret Bearer Token passed in the headers.</p>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                                    <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                                        <h4 class="font-extrabold text-slate-400 mb-3 text-[10px] uppercase tracking-widest">Base Endpoint</h4>
                                        <div class="bg-white border border-slate-200 px-4 py-2.5 rounded-xl shadow-sm inline-flex items-center">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-3"></span>
                                            <code class="text-indigo-600 font-bold text-sm">{{ url('/api/v1') }}</code>
                                        </div>
                                    </div>

                                    <div class="bg-[#1A1829] p-6 rounded-2xl relative overflow-hidden group shadow-inner">
                                        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full blur-[30px] pointer-events-none"></div>
                                        <h4 class="font-extrabold text-slate-500 mb-3 text-[10px] uppercase tracking-widest relative z-10">Required Headers</h4>
                                        <div class="text-xs space-y-2 relative z-10">
                                            <div class="flex"><span class="text-indigo-400 w-32 shrink-0">Accept:</span> <span class="text-slate-300">application/json</span></div>
                                            <div class="flex"><span class="text-indigo-400 w-32 shrink-0">Authorization:</span> <span class="text-slate-300">Bearer <span class="text-emerald-400">sk_live_...</span></span></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="w-full h-px bg-slate-100 my-10"></div>

                                <div class="mb-12">
                                    <div class="flex items-center mb-4">
                                        <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg font-black text-[10px] mr-4 tracking-widest uppercase shadow-sm">POST</span> 
                                        <h4 class="font-extrabold text-[#13111C] text-xl">/buy-data</h4>
                                    </div>
                                    <p class="mb-6 text-slate-500">Initiate a data top-up using funds from your wallet balance. Requires sufficient ledger balance prior to execution.</p>
                                    
                                    <h5 class="font-extrabold text-slate-400 mb-3 text-[10px] uppercase tracking-widest">Request Payload</h5>
                                    <div class="bg-[#13111C] rounded-2xl p-6 shadow-inner relative group border border-white/5">
                                        <div class="absolute right-4 top-4 text-slate-600 text-[10px] uppercase font-black tracking-widest opacity-50">JSON</div>
<pre class="text-slate-300 m-0 text-sm code-scroll overflow-x-auto leading-loose">
{
  <span class="text-indigo-300">"network"</span>: <span class="text-emerald-300">"MTN"</span>,
  <span class="text-indigo-300">"plan_id"</span>: <span class="text-emerald-300">"1gb"</span>,
  <span class="text-indigo-300">"phone"</span>: <span class="text-emerald-300">"024XXXXXXX"</span>,
  <span class="text-indigo-300">"reference"</span>: <span class="text-emerald-300">"txn_uniq_123"</span> <span class="text-slate-500 italic">// Optional custom ID</span>
}
</pre>
                                    </div>
                                </div>
                                
                                <div class="w-full h-px bg-slate-100 my-10"></div>

                                <div>
                                    <div class="flex items-center mb-4">
                                        <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg font-black text-[10px] mr-4 tracking-widest uppercase shadow-sm">GET</span> 
                                        <h4 class="font-extrabold text-[#13111C] text-xl">/status/{reference}</h4>
                                    </div>
                                    <p class="mb-6 text-slate-500">Query the fulfillment state of a previously submitted top-up request.</p>
                                    
                                    <h5 class="font-extrabold text-slate-400 mb-3 text-[10px] uppercase tracking-widest">Success Response</h5>
                                    <div class="bg-[#13111C] rounded-2xl p-6 shadow-inner relative group border border-white/5">
                                        <div class="absolute right-4 top-4 text-slate-600 text-[10px] uppercase font-black tracking-widest opacity-50">JSON</div>
<pre class="text-slate-300 m-0 text-sm code-scroll overflow-x-auto leading-loose">
{
  <span class="text-indigo-300">"status"</span>: <span class="text-emerald-300">"success"</span>,
  <span class="text-indigo-300">"message"</span>: <span class="text-emerald-300">"Order status retrieved"</span>,
  <span class="text-indigo-300">"data"</span>: {
    <span class="text-indigo-300">"reference"</span>: <span class="text-emerald-300">"txn_uniq_123"</span>,
    <span class="text-indigo-300">"delivery_status"</span>: <span class="text-emerald-300">"delivered"</span>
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
        </div>
    </main>
</body>
</html>