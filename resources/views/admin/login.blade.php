<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk CMS — Engku Helmy</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#060608] text-white min-h-screen flex items-center justify-center p-5">
    <div class="w-full max-w-md border border-white/15 bg-[#111114] p-8 sm:p-10 shadow-2xl">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 border border-[#C0C0C0]/60 flex items-center justify-center font-extrabold text-sm tracking-[0.14em]">
                    EH
                </span>
                <div>
                    <div class="text-sm font-bold tracking-tight">Engku Helmy CMS</div>
                    <div class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#8E8E93]">Laravel Admin Panel</div>
                </div>
            </div>
            <a href="{{ route('home') }}" class="font-mono text-[11px] text-[#8E8E93] hover:text-white transition">&larr; Profil</a>
        </div>

        <h1 class="text-2xl font-extrabold tracking-tight mb-2">Log Masuk Admin</h1>
        <p class="text-xs text-[#8E8E93] mb-6 leading-relaxed">
            Sunting kandungan profil, muat naik potret korporat, tukar tema, dan urus ekosistem projek secara langsung.
        </p>

        @if($errors->any())
            <div class="mb-5 border border-red-500/40 bg-red-500/10 text-red-200 px-4 py-3 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block font-mono text-[11px] uppercase tracking-wider text-[#A1A1AA] mb-1.5">E-mel Admin</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full bg-[#070709] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#C0C0C0] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block font-mono text-[11px] uppercase tracking-wider text-[#A1A1AA] mb-1.5">Kata Laluan</label>
                <input id="password" type="password" name="password" required
                       class="w-full bg-[#070709] border border-white/15 px-3.5 py-2.5 text-sm text-white focus:border-[#C0C0C0] focus:outline-none">
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="inline-flex items-center gap-2 text-xs text-[#A1A1AA] cursor-pointer">
                    <input type="checkbox" name="remember" checked class="accent-white">
                    <span>Ingat sesi saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-white text-black font-bold text-sm tracking-wide hover:bg-[#E5E5E7] transition mt-2">
                Masuk ke Panel CMS
            </button>
        </form>

    </div>
</body>
</html>
