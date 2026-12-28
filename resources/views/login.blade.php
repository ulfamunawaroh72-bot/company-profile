<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login Pengelola — Sriwijaya Digital CMS</title> 
    <script src="https://cdn.tailwindcss.com"></script> 
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" 
rel="stylesheet"> 
    <style>body { font-family: 'Inter', sans-serif; }</style> 
</head> 
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4"> 

    <div class="w-full max-w-md bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl p-8"> 
        <!-- Header Logo Login --> 
        <div class="text-center mb-8"> 
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-2 mb-3"> 
                <span class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text
white font-extrabold text-xl"> 
                    SD 
                </span> 
            </a> 
            <h1 class="text-2xl font-extrabold text-white">Portal Back-Office CMS</h1> 
            <p class="text-xs text-slate-400 mt-1">Masuk untuk mengelola konten Company Profile</p> 
        </div> 

        <!-- Notifikasi Sukses Logout --> 
        @if(session('success')) 
            <div class="mb-5 p-3.5 rounded-lg bg-emerald-500/20 border border-emerald-400 text-emerald
200 text-xs font-medium"> 
                ✓ {{ session('success') }} 
            </div> 
        @endif 

        <!-- Form Login --> 
        <form action="{{ route('login.process') }}" method="POST" class="space-y-5"> 
            @csrf 

            <div> 
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text
slate-300 mb-2"> 
                    Alamat Email 
                </label> 
                <input type="email" id="email" name="email" value="{{ old('email') }}" required 
autofocus 
                        placeholder="admin@sriwijayadigital.com" 
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border @error('email') border
rose-500 @else border-slate-700 @enderror text-white text-sm focus:outline-none focus:border-blue-500"> 
                @error('email') 
                    <p class="text-rose-400 text-xs mt-1.5">{{ $message }}</p> 
                @enderror 
            </div> 

            <div> 
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text
slate-300 mb-2"> 
                    Kata Sandi 
                </label> 
                <input type="password" id="password" name="password" required 
                        placeholder="••••••••" 
                        class="w-full px-4 py-2.5 rounded-lg bg-slate-900 border border-slate-700 text
white text-sm focus:outline-none focus:border-blue-500"> 
            </div> 

            <div class="flex items-center justify-between text-xs text-slate-400"> 
                <label class="flex items-center space-x-2 cursor-pointer"> 
                    <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 
text-blue-600"> 
                    <span>Ingat Saya</span> 
                </label> 
                <a href="{{ route('home') }}" class="text-blue-400 hover:underline">&larr; Kembali ke 
Beranda</a> 
            </div> 

            <button type="submit" class="w-full py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white 
font-semibold text-sm shadow-lg transition"> 
                Masuk ke Dashboard 
            </button> 
        </form> 
    </div> 

</body> 
</html> 