<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - Prime Peak Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F6F6F9] antialiased selection:bg-indigo-500 selection:text-white min-h-screen flex flex-col relative">

    <div class="absolute inset-<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - Legacy Star Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #E2E8F0; }
        .glass-card { background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glow-effect { box-shadow: 0 0 40px -10px rgba(245, 158, 11, 0.15); }
    </style>
</head>
<body class="antialiased selection:bg-amber-500 selection:text-white min-h-screen flex flex-col relative overflow-x-hidden">

    <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[500px] bg-amber-600/10 rounded-full blur-[120px] z-0 pointer-events-none"></div>
    <div class="absolute bottom-10 right-10 w-[400px] h-[400px] bg-blue-600/10 rounded-full blur-[100px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto glass-card rounded-2xl py-3 px-6 flex justify-between items-center shadow-lg">
            <div class="flex items-center space-x-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                </div>
                <span class="font-extrabold text-xl text-white tracking-wide">Legacy Star</span>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-sm font-bold text-slate-300 hover:text-rose-400 transition-all flex items-center bg-slate-800/80 border border-slate-700 hover:border-rose-500/30 hover:bg-rose-950/20 px-5 py-2.5 rounded-xl">
                    Log Out
                </button>
            </form>
        </nav>
    </div>

    <main class="flex-1 flex items-center justify-center pt-36 pb-12 relative z-10 px-4 sm:px-6">
        <div class="w-full max-w-lg">
            
            <div class="text-center mb-10">
                <div class="w-20 h-20 bg-amber-500/10 border border-amber-500/20 text-amber-400 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-md transform -rotate-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h2 class="text-4xl font-extrabold text-white tracking-tight mb-3">Verify Your Email</h2>
                <p class="text-slate-400 font-medium text-base px-4">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?</p>
            </div>

            <div class="glass-card glow-effect rounded-3xl p-8 md:p-10 relative overflow-hidden text-center border border-slate-700/50">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/10 rounded-full blur-[40px] pointer-events-none"></div>

                <div class="relative z-10">
                    
                    @if (session('status') == 'verification-link-sent')
                        <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-6 py-4 rounded-xl shadow-sm flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-bold text-sm text-left">A new verification link has been sent to the email address you provided during registration.</span>
                        </div>
                    @endif

                    <p class="text-sm text-slate-400 font-semibold mb-8">If you didn't receive the email, we will gladly send you another.</p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto py-3.5 px-6 rounded-xl font-bold text-slate-900 bg-amber-500 hover:bg-amber-400 transition-all transform hover:-translate-y-1 shadow-[0_0_20px_rgba(245,158,11,0.2)]">
                                Resend Verification Email
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto py-3.5 px-6 rounded-xl font-bold text-slate-300 bg-slate-800/80 border border-slate-700 hover:bg-slate-700 hover:text-white transition-all">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            
        </div>
    </main>

</body>
</html>0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[600px] bg-gradient-to-tr from-indigo-300/30 to-purple-400/30 rounded-full blur-[120px] z-0 pointer-events-none"></div>

    <div class="fixed w-full top-6 z-50 px-4 sm:px-6">
        <nav class="max-w-5xl mx-auto bg-white/80 backdrop-blur-xl border border-white/40 shadow-sm rounded-full py-3 px-6 flex justify-between items-center">
            <div class="flex items-center space-x-3 group">
                <div class="w-9 h-9 bg-[#13111C] rounded-full flex items-center justify-center shadow-md">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-extrabold text-lg text-[#13111C] tracking-tight">PrimePeak</span>
            </div>
            
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-sm font-extrabold text-slate-500 hover:text-rose-600 transition-all flex items-center bg-white border border-slate-200 hover:border-rose-200 hover:bg-rose-50 hover:shadow-sm px-5 py-2.5 rounded-full">
                    Log Out
                </button>
            </form>
        </nav>
    </div>

    <main class="flex-1 flex items-center justify-center pt-32 pb-12 relative z-10 px-4 sm:px-6">
        <div class="w-full max-w-lg">
            
            <div class="text-center mb-10">
                <div class="w-20 h-20 bg-indigo-50 border border-indigo-100 text-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm transform -rotate-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h2 class="text-4xl font-extrabold text-[#13111C] tracking-tight mb-3">Verify Your Email</h2>
                <p class="text-slate-500 font-medium text-lg px-2">Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?</p>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 p-8 md:p-10 relative overflow-hidden text-center">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-[40px] pointer-events-none"></div>

                <div class="relative z-10">
                    
                    @if (session('status') == 'verification-link-sent')
                        <div class="mb-8 bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 px-6 py-4 rounded-2xl shadow-sm flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-bold text-sm">A new verification link has been sent to the email address you provided during registration.</span>
                        </div>
                    @endif

                    <p class="text-sm text-slate-500 font-bold mb-8">If you didn't receive the email, we will gladly send you another.</p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto py-3.5 px-6 rounded-2xl font-extrabold text-white bg-[#13111C] hover:bg-indigo-600 focus:ring-4 focus:ring-indigo-100 transition-all transform hover:-translate-y-1 shadow-[0_8px_30px_rgb(0,0,0,0.12)]">
                                Resend Verification Email
                            </button>
                        </form>

                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto py-3.5 px-6 rounded-2xl font-extrabold text-slate-500 bg-slate-50 border border-slate-200 hover:bg-slate-100 hover:text-[#13111C] transition-all">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            
        </div>
    </main>

</body>
</html>