<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - PrimePeak Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 antialiased font-sans flex flex-col min-h-screen relative overflow-hidden">

    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-5 z-0 pointer-events-none"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-tr from-green-300/20 to-blue-500/20 rounded-full blur-[100px] z-0 pointer-events-none"></div>

    <div class="flex-1 flex items-center justify-center p-4 sm:p-6 relative z-10">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 p-8 md:p-10 max-w-lg w-full text-center relative overflow-hidden">
            
            <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-green-100 shadow-inner">
                <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h2 class="text-3xl md:text-4xl font-black text-slate-900 mb-4 tracking-tight">Order Received!</h2>

            @if(session('message'))
                <p class="text-slate-600 font-medium mb-8 text-lg">{{ session('message') }}</p>
            @else
                <p class="text-slate-600 font-medium mb-8 text-lg">Your payment was successful and your data is currently processing.</p>
            @endif

            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100 rounded-2xl p-6 mb-8 text-left shadow-sm">
                <h3 class="font-extrabold text-blue-900 mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Never type your number again.
                </h3>
                <p class="text-sm text-blue-700 mb-5 font-medium">Create a free account to track your orders, save your phone numbers, and unlock bulk purchasing.</p>
                <a href="{{ route('register') }}" class="inline-flex justify-center items-center w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-3 px-4 rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    Create Free Account
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <a href="{{ url('/') }}" class="text-slate-400 hover:text-slate-700 font-bold text-sm transition flex items-center justify-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Return to Home
            </a>
        </div>
    </div>
</body>
</html>