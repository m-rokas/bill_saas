<!DOCTYPE html>
<html lang="lt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - BillSaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>

<body class="bg-slate-950 min-h-screen flex items-center justify-center p-4" style="font-family: 'Inter', sans-serif;">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center space-x-3 mb-4">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span
                    class="text-2xl font-bold bg-gradient-to-r from-violet-400 to-fuchsia-400 bg-clip-text text-transparent">BillSaaS</span>
            </div>
            <p class="text-slate-400">Sukurkite savo paskyrą</p>
        </div>

        <!-- Form -->
        <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-8">
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-400 text-sm">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Vardas</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0 focus:outline-none"
                        placeholder="Jonas Jonaitis">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">El. paštas</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0 focus:outline-none"
                        placeholder="jusu@email.lt">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Slaptažodis</label>
                    <input type="password" name="password" required
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0 focus:outline-none"
                        placeholder="Min. 8 simboliai">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Pakartokite slaptažodį</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0 focus:outline-none"
                        placeholder="••••••••">
                </div>

                <button type="submit" class="w-full btn-gradient px-6 py-3 rounded-xl text-white font-medium"
                    style="background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);">
                    Registruotis
                </button>
            </form>
        </div>

        <p class="text-center mt-6 text-slate-400">
            Jau turite paskyrą?
            <a href="{{ route('login') }}" class="text-violet-400 hover:text-violet-300 font-medium">Prisijungti</a>
        </p>

        <!-- Pricing Hint -->
        <div class="mt-8 text-center">
            <p class="text-slate-500 text-sm">Pradėkite nemokamai • 3 sąskaitos per mėnesį</p>
        </div>
    </div>
</body>

</html>