<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Check - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] bg-gradient-to-tr from-indigo-300/30 to-purple-400/30 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-3 group">
                <div class="w-9 h-9 bg-[#13111C] rounded-full flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-extrabold text-lg text-[#13111C] tracking-tight">PrimePeak</span>
            </a>
            <a href="{{ route('dashboard') }}" class="text-sm font-extrabold text-slate-500 hover:text-[#13111C] transition-all flex items-center bg-white border border-slate-200 hover:border-slate-300 hover:shadow-sm px-5 py-2.5 rounded-full">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                Dashboard
            </a>
        </nav>
    </div>

    <main class="flex-1 flex items-center justify-center pt-32 pb-12 relative z-10 px-4 sm:px-6">
        <div class="w-full max-w-md">
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center py-1.5 px-4 rounded-full bg-rose-50 border border-rose-100 text-rose-700 text-[10px] font-black uppercase tracking-widest mb-4 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-2 animate-pulse"></span> Security Check
                </div>
                <h2 class="text-4xl font-extrabold text-[#13111C] tracking-tight mb-2">Confirm Access</h2>
                <p class="text-slate-500 font-medium text-lg px-2">This is a secure area. Please verify your password to continue.</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 p-8 md:p-10 relative overflow-hidden">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-rose-500/10 rounded-full blur-[40px] pointer-events-none"></div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6 relative z-10">
                    @csrf

                    <div>
                        <label for="password" class="block text-[11px] font-extrabold text-slate-400 uppercase tracking-widest mb-2">Your Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition py-4 px-5 text-[#13111C] font-bold placeholder-slate-400 outline-none font-mono tracking-widest">
                        @error('password') <span class="text-rose-500 text-xs font-bold mt-1.5 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 mt-6 border-t border-slate-100">
                        <button type="submit" class="w-full py-4 rounded-2xl font-extrabold text-white bg-[#13111C] hover:bg-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all transform hover:-translate-y-1 shadow-[0_8px_30px_rgb(0,0,0,0.12)] flex justify-center items-center group">
                            Confirm Password
                            <svg class="w-5 h-5 ml-2 text-slate-400 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

</body>
</html>