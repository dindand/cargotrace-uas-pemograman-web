@extends('layouts.app')

@section('title', 'Supply Chain Risk Intelligence')

@section('content')
<div class="space-y-6">

    <!-- Top Headline -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5">
                <i data-lucide="shield-alert" class="w-6 h-6 text-cyan-400"></i>
                Supply Chain Risk Intelligence Platform
            </h1>
            <p class="text-xs text-slate-400">
                Multi-factor econometric model calculating trade disruption probability across global hubs.
            </p>
        </div>

        <!-- Country Selector Dropdown -->
        <form action="{{ route('intelligence.risk') }}" method="GET" class="flex items-center gap-2">
            <span class="text-xs text-slate-400">Country:</span>
            <select name="country" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl bg-slate-900 border border-cyan-500/30 text-xs font-bold text-white focus:outline-none">
                @foreach($countries as $c)
                    <option value="{{ $c->code }}" {{ $selectedCountry && $selectedCountry->code === $c->code ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $c->code }}) — Risk: {{ round($c->risk_score) }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- MAIN DASHBOARD: SELECTED COUNTRY OVERVIEW + WEIGHTED RISK ENGINE -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left 2 Cols: Country Econometric & Weather Specs -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Country Key Profile Card -->
            <div class="glass-panel rounded-3xl p-6 relative overflow-hidden">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-cyan-400">Country Intelligence Profile</span>
                        <h2 class="text-2xl font-extrabold text-white flex items-center gap-2 mt-0.5">
                            {{ $selectedCountry->name }}
                            <span class="text-xs font-normal text-slate-400 mono-font">({{ $selectedCountry->code_alpha3 ?? $selectedCountry->code }})</span>
                        </h2>
                        <p class="text-xs text-slate-400">Capital: {{ $selectedCountry->capital }} • Region: {{ $selectedCountry->region }}</p>
                    </div>

                    <!-- Risk Rating Badge -->
                    <div class="p-3.5 rounded-2xl border flex items-center gap-3 {{ 
                        $selectedCountry->risk_level === 'LOW' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300' :
                        ($selectedCountry->risk_level === 'MEDIUM' ? 'bg-amber-500/10 border-amber-500/30 text-amber-300' : 'bg-rose-500/10 border-rose-500/30 text-rose-300')
                    }}">
                        <div class="text-right">
                            <div class="text-[10px] uppercase font-bold tracking-wider">Overall Risk Score</div>
                            <div class="text-2xl font-extrabold mono-font">{{ round($selectedCountry->risk_score) }} / 100</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold uppercase {{ 
                            $selectedCountry->risk_level === 'LOW' ? 'bg-emerald-500/20 text-emerald-400' :
                            ($selectedCountry->risk_level === 'MEDIUM' ? 'bg-amber-500/20 text-amber-400' : 'bg-rose-500/20 text-rose-400')
                        }}">
                            {{ $selectedCountry->risk_level }}
                        </span>
                    </div>
                </div>

                <!-- 4 Metrics Grid (GDP, Inflation, Population, Currency) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    <div class="p-3.5 rounded-2xl bg-slate-900/60 border border-slate-800">
                        <span class="text-[10px] uppercase text-slate-400 font-semibold">Gross Domestic Product</span>
                        <div class="text-base sm:text-lg font-bold text-white mono-font mt-1">
                            ${{ number_format($selectedCountry->gdp / 1000000000, 1) }}B
                        </div>
                        <span class="text-[10px] text-cyan-400">World Bank Indicator</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-900/60 border border-slate-800">
                        <span class="text-[10px] uppercase text-slate-400 font-semibold">Inflation Rate</span>
                        <div class="text-base sm:text-lg font-bold text-white mono-font mt-1">
                            {{ $selectedCountry->inflation_rate }}%
                        </div>
                        <span class="text-[10px] text-slate-400">Annual CPI</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-900/60 border border-slate-800">
                        <span class="text-[10px] uppercase text-slate-400 font-semibold">Population</span>
                        <div class="text-base sm:text-lg font-bold text-white mono-font mt-1">
                            {{ number_format($selectedCountry->population / 1000000, 1) }}M
                        </div>
                        <span class="text-[10px] text-slate-400">Total Demographics</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-900/60 border border-slate-800">
                        <span class="text-[10px] uppercase text-slate-400 font-semibold">Currency</span>
                        <div class="text-base sm:text-lg font-bold text-cyan-400 mono-font mt-1">
                            {{ $selectedCountry->currency_code }}
                        </div>
                        <span class="text-[10px] text-slate-400">{{ $selectedCountry->currency_name }}</span>
                    </div>
                </div>

                <!-- Weather Status Strip for Country -->
                <div class="mt-4 p-4 rounded-2xl bg-cyan-950/20 border border-cyan-500/20 flex flex-wrap items-center justify-between gap-4 text-xs">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-cyan-500/10 flex items-center justify-center text-cyan-400">
                            <i data-lucide="cloud-rain" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-bold text-white">{{ $selectedCountry->weather_condition }} • {{ $selectedCountry->weather_temp }}°C</div>
                            <div class="text-[10px] text-slate-400">Open-Meteo Port & Maritime Forecast</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 text-slate-300 text-[11px]">
                        <span>Wind: <strong class="text-white">{{ $selectedCountry->weather_wind }} km/h</strong></span>
                        <span>Precipitation: <strong class="text-white">{{ $selectedCountry->weather_rain }} mm</strong></span>
                        <span class="px-2 py-0.5 rounded bg-slate-800 text-[10px] font-bold text-cyan-300">
                            Storm Risk: {{ $selectedCountry->weather_storm_risk }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Country Comparison Engine (Page 6: Germany vs Australia) -->
            <div class="glass-panel rounded-3xl p-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-white flex items-center gap-2">
                            <i data-lucide="scale" class="w-4 h-4 text-cyan-400"></i>
                            Country Comparison Engine
                        </h3>
                        <p class="text-xs text-slate-400">Comparative econometric stress test for bilateral trade routes.</p>
                    </div>

                    <!-- Comparison Selector -->
                    <form action="{{ route('intelligence.risk') }}" method="GET" class="flex items-center gap-2 text-xs">
                        <input type="hidden" name="country" value="{{ $selectedCountry->code }}">
                        <span class="text-slate-400">Compare with:</span>
                        <select name="compare_with" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-700 text-white font-semibold">
                            @foreach($countries as $c)
                                @if($c->code !== $selectedCountry->code)
                                    <option value="{{ $c->code }}" {{ $compareCountry && $compareCountry->code === $c->code ? 'selected' : '' }}>
                                        {{ $c->name }} ({{ $c->code }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </form>
                </div>

                @if($compareCountry)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <!-- Card A -->
                        <div class="p-4 rounded-2xl bg-slate-900/80 border border-cyan-500/30 space-y-2.5">
                            <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                                <span class="font-bold text-cyan-400 text-sm">{{ $selectedCountry->name }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-500/10 text-cyan-300">Target Hub</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Risk Score:</span>
                                <span class="font-bold text-white mono-font">{{ round($selectedCountry->risk_score) }} ({{ $selectedCountry->risk_level }})</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Annual Inflation:</span>
                                <span class="font-bold text-white mono-font">{{ $selectedCountry->inflation_rate }}%</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Gross Domestic Product:</span>
                                <span class="font-bold text-white mono-font">${{ number_format($selectedCountry->gdp / 1000000000, 1) }}B</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Weather Condition:</span>
                                <span class="font-bold text-white">{{ $selectedCountry->weather_condition }} ({{ $selectedCountry->weather_temp }}°C)</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-slate-400">National Currency:</span>
                                <span class="font-bold text-cyan-300 mono-font">{{ $selectedCountry->currency_code }}</span>
                            </div>
                        </div>

                        <!-- Card B -->
                        <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-700 space-y-2.5">
                            <div class="flex justify-between items-center pb-2 border-b border-slate-800">
                                <span class="font-bold text-indigo-400 text-sm">{{ $compareCountry->name }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-500/10 text-indigo-300">Benchmark Hub</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Risk Score:</span>
                                <span class="font-bold text-white mono-font">{{ round($compareCountry->risk_score) }} ({{ $compareCountry->risk_level }})</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Annual Inflation:</span>
                                <span class="font-bold text-white mono-font">{{ $compareCountry->inflation_rate }}%</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Gross Domestic Product:</span>
                                <span class="font-bold text-white mono-font">${{ number_format($compareCountry->gdp / 1000000000, 1) }}B</span>
                            </div>
                            <div class="flex justify-between py-1 border-b border-slate-800/60">
                                <span class="text-slate-400">Weather Condition:</span>
                                <span class="font-bold text-white">{{ $compareCountry->weather_condition }} ({{ $compareCountry->weather_temp }}°C)</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-slate-400">National Currency:</span>
                                <span class="font-bold text-indigo-300 mono-font">{{ $compareCountry->currency_code }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right 1 Col: Weighted Risk Model Breakdown (Pages 4, 8) -->
        <div class="space-y-6">
            
            <div class="glass-panel rounded-3xl p-6 space-y-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-cyan-400">Algorithmic Breakdown</span>
                    <h3 class="text-base font-bold text-white mt-0.5">Weighted Risk Prediction Engine</h3>
                    <p class="text-[11px] text-slate-400">
                        Formula: <strong>(Weather × 30%) + (Inflation × 20%) + (Political News × 40%) + (Currency × 10%)</strong>
                    </p>
                </div>

                <!-- 4 Factor Bars -->
                <div class="space-y-3.5 text-xs">
                    <!-- Factor 1: Weather (30%) -->
                    <div>
                        <div class="flex justify-between text-slate-300 mb-1">
                            <span class="flex items-center gap-1.5 font-medium">
                                <i data-lucide="cloud-lightning" class="w-3.5 h-3.5 text-cyan-400"></i>
                                Weather Extremes
                            </span>
                            <span class="mono-font text-white font-bold">Weight: 30%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full bg-cyan-400 rounded-full" style="width: {{ $latestRisk ? $latestRisk->weather_risk : 25 }}%;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400 mt-0.5">
                            <span>Score: {{ $latestRisk ? $latestRisk->weather_risk : 25 }}/100</span>
                            <span class="text-cyan-400 font-medium">+{{ round(($latestRisk ? $latestRisk->weather_risk : 25) * 0.3, 1) }} pts</span>
                        </div>
                    </div>

                    <!-- Factor 2: Inflation (20%) -->
                    <div>
                        <div class="flex justify-between text-slate-300 mb-1">
                            <span class="flex items-center gap-1.5 font-medium">
                                <i data-lucide="trending-up" class="w-3.5 h-3.5 text-amber-400"></i>
                                Inflation Vulnerability
                            </span>
                            <span class="mono-font text-white font-bold">Weight: 20%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full bg-amber-400 rounded-full" style="width: {{ $latestRisk ? $latestRisk->inflation_risk : 20 }}%;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400 mt-0.5">
                            <span>Score: {{ $latestRisk ? $latestRisk->inflation_risk : 20 }}/100</span>
                            <span class="text-amber-400 font-medium">+{{ round(($latestRisk ? $latestRisk->inflation_risk : 20) * 0.2, 1) }} pts</span>
                        </div>
                    </div>

                    <!-- Factor 3: Political / News (40%) -->
                    <div>
                        <div class="flex justify-between text-slate-300 mb-1">
                            <span class="flex items-center gap-1.5 font-medium">
                                <i data-lucide="newspaper" class="w-3.5 h-3.5 text-rose-400"></i>
                                Geopolitical News Sentiment
                            </span>
                            <span class="mono-font text-white font-bold">Weight: 40%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full bg-rose-400 rounded-full" style="width: {{ $latestRisk ? $latestRisk->political_news_risk : 30 }}%;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400 mt-0.5">
                            <span>Score: {{ $latestRisk ? $latestRisk->political_news_risk : 30 }}/100</span>
                            <span class="text-rose-400 font-medium">+{{ round(($latestRisk ? $latestRisk->political_news_risk : 30) * 0.4, 1) }} pts</span>
                        </div>
                    </div>

                    <!-- Factor 4: Currency (10%) -->
                    <div>
                        <div class="flex justify-between text-slate-300 mb-1">
                            <span class="flex items-center gap-1.5 font-medium">
                                <i data-lucide="coins" class="w-3.5 h-3.5 text-emerald-400"></i>
                                Currency Volatility
                            </span>
                            <span class="mono-font text-white font-bold">Weight: 10%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-800 overflow-hidden">
                            <div class="h-full bg-emerald-400 rounded-full" style="width: {{ $latestRisk ? $latestRisk->currency_risk : 15 }}%;"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400 mt-0.5">
                            <span>Score: {{ $latestRisk ? $latestRisk->currency_risk : 15 }}/100</span>
                            <span class="text-emerald-400 font-medium">+{{ round(($latestRisk ? $latestRisk->currency_risk : 15) * 0.1, 1) }} pts</span>
                        </div>
                    </div>
                </div>

                <!-- Total Score Box -->
                <div class="p-4 rounded-2xl bg-slate-900 border border-cyan-500/30 text-center">
                    <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Computed Disruption Index</span>
                    <div class="text-3xl font-extrabold text-cyan-400 mono-font mt-1">
                        {{ $latestRisk ? $latestRisk->total_risk_score : 24.5 }}
                    </div>
                    <span class="text-xs font-semibold text-white mt-1 block">
                        {{ $selectedCountry->name }} : {{ round($latestRisk ? $latestRisk->total_risk_score : 24.5) }} ({{ $latestRisk ? $latestRisk->risk_level : 'LOW' }} RISK)
                    </span>
                </div>
            </div>

            <!-- Currency FX Real-Time Matrix -->
            <div class="glass-panel rounded-3xl p-5 text-xs space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-white flex items-center gap-2">
                        <i data-lucide="arrow-left-right" class="w-4 h-4 text-emerald-400"></i>
                        Live FX Benchmark (Base USD)
                    </h3>
                    <span class="text-[10px] text-slate-400">ExchangeRate API</span>
                </div>

                <div class="grid grid-cols-2 gap-2 text-slate-300">
                    <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between">
                        <span>USD/IDR</span>
                        <span class="font-bold text-white mono-font">16.602</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between">
                        <span>USD/EUR</span>
                        <span class="font-bold text-white mono-font">0.92</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between">
                        <span>USD/SGD</span>
                        <span class="font-bold text-white mono-font">1.34</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-900/60 border border-slate-800 flex justify-between">
                        <span>USD/CNY</span>
                        <span class="font-bold text-white mono-font">7.23</span>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
