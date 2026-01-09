<!DOCTYPE html>
<html lang="lt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasirinkite planą - BillSaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-900 min-h-screen">
    <div class="max-w-6xl mx-auto px-6 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center text-slate-400 hover:text-white mb-6 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Grįžti į dashboard
            </a>
            <h1 class="text-4xl font-bold text-white mb-4">Pasirinkite savo planą</h1>
            <p class="text-slate-400 text-lg">Atnaujinkite ir gaukite daugiau galimybių</p>
        </div>

        @if(session('error'))
            <div class="mb-8 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-400 text-center">
                {{ session('error') }}
            </div>
        @endif

        @if(session('message'))
            <div class="mb-8 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400 text-center">
                {{ session('message') }}
            </div>
        @endif

        <!-- Current Plan Badge -->
        <div class="text-center mb-8">
            <span
                class="inline-flex items-center px-4 py-2 bg-slate-800 border border-slate-700 rounded-full text-slate-300">
                Dabartinis planas:
                <span
                    class="ml-2 px-3 py-0.5 rounded-full font-semibold {{ $currentPlan === 'business' ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white' : ($currentPlan === 'pro' ? 'bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white' : 'bg-slate-600 text-slate-200') }}">
                    {{ ucfirst($currentPlan) }}
                </span>
            </span>
        </div>

        <!-- Plans Grid -->
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($plans as $plan)
                <div
                    class="relative bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border {{ $plan->slug === 'pro' ? 'border-violet-500/50' : 'border-slate-700/50' }} p-8 {{ $currentPlan === $plan->slug ? 'ring-2 ring-emerald-500' : '' }}">
                    @if($plan->slug === 'pro')
                        <div
                            class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white text-sm font-semibold rounded-full">
                            Populiariausias
                        </div>
                    @endif

                    @if($currentPlan === $plan->slug)
                        <div
                            class="absolute -top-3 right-4 px-3 py-1 bg-emerald-500 text-white text-xs font-semibold rounded-full">
                            Dabartinis
                        </div>
                    @endif

                    <h3 class="text-2xl font-bold text-white mb-2">{{ $plan->name }}</h3>

                    <div class="mb-6">
                        <span class="text-4xl font-bold text-white">€{{ number_format($plan->price, 0) }}</span>
                        @if($plan->price > 0)
                            <span class="text-slate-400">/mėn</span>
                        @endif
                    </div>

                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center text-slate-300">
                            <svg class="w-5 h-5 mr-3 {{ $plan->invoice_limit ? 'text-slate-400' : 'text-emerald-400' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            {{ $plan->invoice_limit ? $plan->invoice_limit . ' sąskaitos/mėn' : 'Neribotai sąskaitų' }}
                        </li>
                        <li class="flex items-center text-slate-300">
                            <svg class="w-5 h-5 mr-3 text-emerald-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            PDF eksportas
                        </li>
                        <li class="flex items-center {{ $plan->client_portal ? 'text-slate-300' : 'text-slate-500' }}">
                            <svg class="w-5 h-5 mr-3 {{ $plan->client_portal ? 'text-emerald-400' : 'text-slate-600' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($plan->client_portal)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                @endif
                            </svg>
                            Kliento portalas
                        </li>
                        <li class="flex items-center {{ $plan->custom_branding ? 'text-slate-300' : 'text-slate-500' }}">
                            <svg class="w-5 h-5 mr-3 {{ $plan->custom_branding ? 'text-emerald-400' : 'text-slate-600' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($plan->custom_branding)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                @endif
                            </svg>
                            Logo & spalvos
                        </li>
                        <li class="flex items-center {{ $plan->api_access ? 'text-slate-300' : 'text-slate-500' }}">
                            <svg class="w-5 h-5 mr-3 {{ $plan->api_access ? 'text-emerald-400' : 'text-slate-600' }}"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($plan->api_access)
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                @endif
                            </svg>
                            API prieiga
                        </li>
                    </ul>

                    @if($currentPlan === $plan->slug)
                        <button disabled class="w-full py-3 bg-slate-700 text-slate-400 rounded-xl cursor-not-allowed">
                            Dabartinis planas
                        </button>
                    @elseif($plan->price == 0)
                        <a href="{{ route('subscription.checkout', $plan->slug) }}"
                            class="block w-full py-3 bg-slate-700 text-white text-center rounded-xl hover:bg-slate-600 transition-colors">
                            Pakeisti į Free
                        </a>
                    @else
                        <a href="{{ route('subscription.checkout', $plan->slug) }}"
                            class="block w-full py-3 {{ $plan->slug === 'pro' ? 'bg-gradient-to-r from-violet-500 to-fuchsia-500' : 'bg-gradient-to-r from-amber-500 to-orange-500' }} text-white text-center font-semibold rounded-xl hover:opacity-90 transition-opacity">
                            Atnaujinti į {{ $plan->name }}
                        </a>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- FAQ -->
        <div class="mt-16 text-center">
            <p class="text-slate-400">
                Klausimai? <a href="{{ route('contact') }}" class="text-violet-400 hover:text-violet-300">Susisiekite su
                    mumis</a>
            </p>
            <p class="text-slate-500 text-sm mt-4">
                Mokėjimai apdorojami saugiai per Stripe. Galite atšaukti bet kada.
            </p>
        </div>
    </div>
</body>

</html>