@extends('layouts.app')

@section('title', 'News Intelligence & Lexicon Sentiment AI')

@section('content')
<div class="space-y-6">

    <!-- Top Headline -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5">
                <i data-lucide="newspaper" class="w-6 h-6 text-cyan-400"></i>
                Maritime News & Lexicon Sentiment Engine
            </h1>
            <p class="text-xs text-slate-400">
                Rule-based PHP natural language parser analyzing geopolitical disruptions without expensive AI APIs.
            </p>
        </div>

        <!-- Filter Category Tabs -->
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('intelligence.news', ['category' => 'ALL']) }}"
                class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'ALL' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                All Topics
            </a>
            <a href="{{ route('intelligence.news', ['category' => 'shipping']) }}"
                class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'shipping' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                🚢 Shipping
            </a>
            <a href="{{ route('intelligence.news', ['category' => 'logistics']) }}"
                class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'logistics' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                📦 Logistics
            </a>
            <a href="{{ route('intelligence.news', ['category' => 'economy']) }}"
                class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'economy' ? 'border-cyan-400/40 bg-cyan-500/20 text-cyan-300' : 'border-slate-700 bg-slate-900/60 text-slate-300' }}">
                📈 Economy
            </a>
        </div>
    </div>

    <!-- INTERACTIVE LEXICON SENTIMENT TEST BENCH (DOCUMENT 2 PAGE 7-8) -->
    <div class="glass-panel rounded-3xl p-6 border-cyan-400/30 shadow-xl shadow-cyan-950/30">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                <h3 class="text-base font-bold text-white">Live Lexicon Sentiment Analysis Test Bench (PHP Engine)</h3>
            </div>
            <span class="text-[10px] uppercase font-bold tracking-wider text-cyan-400 px-2 py-0.5 rounded bg-cyan-500/10 border border-cyan-500/20">
                Interactive QA Tool
            </span>
        </div>

        <p class="text-xs text-slate-300 leading-relaxed mb-4">
            Test the tokenization algorithm described in Document 2 Page 7. Type or paste any logistics news sentence below to evaluate matched dictionary tokens:
        </p>

        <div class="space-y-4">
            <div class="relative">
                <textarea id="sentimentInput" rows="3"
                    class="w-full px-4 py-3 rounded-2xl bg-slate-900/90 border border-slate-700 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400"
                    placeholder="Example: Inflation increases while exports decrease due to war."></textarea>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Preset Buttons -->
                <div class="flex items-center gap-2 text-xs text-slate-400">
                    <span>Try Sample:</span>
                    <button type="button" onclick="loadSample(1)" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200">
                        Negative War/Delay
                    </button>
                    <button type="button" onclick="loadSample(2)" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200">
                        Positive Growth
                    </button>
                </div>

                <button type="button" onclick="runSentimentAnalysis()" id="runAnalysisBtn"
                    class="px-5 py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs tracking-wide flex items-center gap-2 shadow-lg shadow-cyan-400/20 transition-all">
                    <i data-lucide="cpu" class="w-4 h-4"></i>
                    <span>Run PHP Sentiment Parser</span>
                </button>
            </div>

            <!-- Analysis Live Results Panel -->
            <div id="sentimentResult" class="hidden mt-4 p-4 rounded-2xl bg-slate-900 border border-cyan-500/30 text-xs space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-800">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-400 font-semibold">Algorithm Verdict:</span>
                        <span id="resSentimentBadge" class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[11px]"></span>
                    </div>
                    <div class="text-[11px] text-slate-400 mono-font">
                        Positive: <span id="resPosScore" class="text-emerald-400 font-bold">0</span> | 
                        Negative: <span id="resNegScore" class="text-rose-400 font-bold">0</span>
                    </div>
                </div>

                <!-- Matched tokens breakdown -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-[11px]">
                    <div class="p-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                        <span class="font-bold text-emerald-400 block mb-1">Matched Positive Tokens:</span>
                        <div id="resPosMatches" class="text-slate-200 mono-font">-</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-rose-500/10 border border-rose-500/20">
                        <span class="font-bold text-rose-400 block mb-1">Matched Negative Tokens:</span>
                        <div id="resNegMatches" class="text-slate-200 mono-font">-</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ARTICLES FEED & HISTORICAL INTELLIGENCE -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($articles as $a)
            <div class="glass-panel rounded-3xl p-5 flex flex-col justify-between space-y-4 hover:border-cyan-400/40 transition-all">
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="px-2 py-0.5 rounded bg-slate-800 text-cyan-300 font-bold uppercase">
                            {{ $a->category }}
                        </span>
                        <span class="text-slate-400 mono-font">
                            {{ $a->published_at ? $a->published_at->diffForHumans() : 'Recently' }}
                        </span>
                    </div>

                    <h4 class="font-bold text-white text-sm leading-snug line-clamp-2">
                        {{ $a->title }}
                    </h4>

                    <p class="text-xs text-slate-300/80 leading-relaxed line-clamp-3">
                        {{ $a->content_preview }}
                    </p>
                </div>

                <!-- Sentiment Metadata Footer -->
                <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between text-[11px]">
                    <span class="text-slate-400">{{ $a->source ?? 'GNews Maritime' }}</span>

                    <!-- Sentiment Badge -->
                    <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px] {{ 
                        $a->sentiment === 'Positive' ? 'bg-emerald-500/10 text-emerald-300 border border-emerald-500/30' :
                        ($a->sentiment === 'Negative' ? 'bg-rose-500/10 text-rose-300 border border-rose-500/30' : 'bg-slate-700/30 text-slate-300 border border-slate-600')
                    }}">
                        {{ $a->sentiment }}
                    </span>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 text-slate-400 text-xs">
                No articles found in this category.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $articles->links() }}
    </div>

</div>
@endsection

@push('scripts')
<script>
    function loadSample(type) {
        const input = document.getElementById('sentimentInput');
        if (type === 1) {
            input.value = "Inflation increases while exports decrease due to war and port congestion.";
        } else {
            input.value = "Port of Rotterdam reports stable growth, efficient turnaround, and increased profit.";
        }
    }

    async function runSentimentAnalysis() {
        const text = document.getElementById('sentimentInput').value.trim();
        if (!text) {
            alert('Please enter a sentence to test.');
            return;
        }

        const btn = document.getElementById('runAnalysisBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="animate-spin">⚙️</span> Processing...';

        try {
            const res = await fetch("{{ route('intelligence.sentiment.test') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ text })
            });

            const data = await res.json();

            // Display results
            const resultBox = document.getElementById('sentimentResult');
            const badge = document.getElementById('resSentimentBadge');
            const posScore = document.getElementById('resPosScore');
            const negScore = document.getElementById('resNegScore');
            const posMatches = document.getElementById('resPosMatches');
            const negMatches = document.getElementById('resNegMatches');

            resultBox.classList.remove('hidden');
            badge.innerText = `${data.sentiment} (${data.positive_pct}% Pos / ${data.negative_pct}% Neg)`;

            if (data.sentiment === 'Positive') {
                badge.className = "px-2.5 py-0.5 rounded-full font-bold uppercase text-[11px] bg-emerald-500/20 text-emerald-400 border border-emerald-500/40";
            } else if (data.sentiment === 'Negative') {
                badge.className = "px-2.5 py-0.5 rounded-full font-bold uppercase text-[11px] bg-rose-500/20 text-rose-400 border border-rose-500/40";
            } else {
                badge.className = "px-2.5 py-0.5 rounded-full font-bold uppercase text-[11px] bg-slate-700/50 text-slate-300 border border-slate-600";
            }

            posScore.innerText = data.positive_score;
            negScore.innerText = data.negative_score;

            posMatches.innerText = data.matched_positive.length > 0 ? data.matched_positive.join(', ') : 'None';
            negMatches.innerText = data.matched_negative.length > 0 ? data.matched_negative.join(', ') : 'None';

        } catch (err) {
            alert('Failed to analyze sentiment.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i data-lucide="cpu" class="w-4 h-4"></i><span>Run PHP Sentiment Parser</span>';
            lucide.createIcons();
        }
    }
</script>
@endpush
