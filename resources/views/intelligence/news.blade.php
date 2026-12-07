@extends('layouts.app')

@section('title', 'News Intelligence & Lexicon Sentiment AI')

@section('content')
<div class="space-y-6">

    <!-- Top Headline -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-bold text-white flex items-center gap-2.5">
                    <i data-lucide="newspaper" class="w-6 h-6 text-emerald-600"></i>
                    Berita Perdagangan & Dampak Ekspor–Impor
                </h1>
                @if($isLiveFeed ?? false)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-ping"></span> LIVE REAL-TIME
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-0.5">
                Berita asli terkini dari ANTARA Ekonomi, gCaptain Maritime & CNBC Trade — klik kartu berita untuk melihat penjelasan & sumber asli.
            </p>
        </div>

        <!-- Filter Category & Impact Tabs -->
        <div class="flex flex-col items-start lg:items-end gap-2 text-xs">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('intelligence.news', ['category' => $category, 'impact' => $impact, 'refresh' => 1]) }}"
                    class="px-3 py-1.5 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold inline-flex items-center gap-1">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                    <span>Refresh Berita</span>
                </a>
                <a href="{{ route('intelligence.news', ['category' => 'ALL', 'impact' => $impact]) }}"
                    class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'ALL' ? 'border-emerald-500 bg-emerald-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                    Semua Topik
                </a>
                <a href="{{ route('intelligence.news', ['category' => 'shipping', 'impact' => $impact]) }}"
                    class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'shipping' ? 'border-emerald-500 bg-emerald-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                    Kapal & Pelabuhan
                </a>
                <a href="{{ route('intelligence.news', ['category' => 'logistics', 'impact' => $impact]) }}"
                    class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'logistics' ? 'border-emerald-500 bg-emerald-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                    Logistik & Kargo
                </a>
                <a href="{{ route('intelligence.news', ['category' => 'economy', 'impact' => $impact]) }}"
                    class="px-3 py-1.5 rounded-xl border font-semibold {{ $category === 'economy' ? 'border-emerald-500 bg-emerald-600 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                    Ekonomi & Tarif
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-[11px]">
                <a href="{{ route('intelligence.news', ['category' => $category, 'impact' => 'ALL']) }}"
                    class="px-2.5 py-1 rounded-lg border font-semibold {{ $impact === 'ALL' ? 'border-slate-700 bg-slate-800 text-white' : 'border-slate-300 bg-white text-slate-600' }}">
                    Semua Dampak
                </a>
                <a href="{{ route('intelligence.news', ['category' => $category, 'impact' => 'Negative']) }}"
                    class="px-2.5 py-1 rounded-lg border font-semibold {{ $impact === 'Negative' ? 'border-rose-600 bg-rose-600 text-white' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    Penghambat / Risiko
                </a>
                <a href="{{ route('intelligence.news', ['category' => $category, 'impact' => 'Positive']) }}"
                    class="px-2.5 py-1 rounded-lg border font-semibold {{ $impact === 'Positive' ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                    Menguntungkan / Peluang
                </a>
            </div>
        </div>
    </div>

    <!-- ARTICLES FEED WITH IMAGES & CLICKABLE DETAIL MODAL -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($articles as $a)
            @php
                $isNeg = $a->sentiment === 'Negative';
                $isPos = $a->sentiment === 'Positive';
                $fallbackImg = ($loop->index % 2 === 0)
                    ? asset('images/cargotrace_login_gold.jpg')
                    : asset('images/cargotrace_login_hd.jpg');
                $coverImg = !empty($a->image) ? $a->image : $fallbackImg;
                $impactLabel = $isNeg ? 'Penghambat / Risiko' : ($isPos ? 'Menguntungkan / Peluang' : 'Info Netral');
                $impactExplain = $a->decision_note ?? ($isNeg
                    ? 'Berita ini berpotensi menghambat jadwal pengiriman (keterlambatan kapal/pesawat, kepadatan pelabuhan, atau kenaikan biaya). Disarankan menyiapkan rute cadangan dan memperketat pantauan ETA.'
                    : ($isPos
                        ? 'Berita ini berdampak positif bagi ekspor–impor: berpotensi mempercepat arus bongkar muat, menurunkan biaya operasional, atau membuka peluang pasar baru.'
                        : 'Informasi perkembangan jalur perdagangan global yang dapat dijadikan referensi pemantauan operasional.'));
            @endphp
            <div onclick="openNewsModal(this)"
                data-title="{{ $a->title }}"
                data-category="{{ strtoupper($a->category) }}"
                data-sentiment="{{ $a->sentiment }}"
                data-impact-label="{{ $impactLabel }}"
                data-source="{{ $a->source ?? 'GNews Maritime' }}"
                data-date="{{ $a->published_at ? $a->published_at->format('d M Y, H:i') : 'Terbaru' }}"
                data-img="{{ $coverImg }}"
                data-url="{{ $a->url ?? '' }}"
                data-content="{{ $a->full_content ?? $a->content_preview }}"
                data-explain="{{ $impactExplain }}"
                class="glass-panel rounded-2xl overflow-hidden flex flex-col justify-between cursor-pointer hover:shadow-xl hover:-translate-y-0.5 transition-all group border {{ $isNeg ? 'border-rose-200' : ($isPos ? 'border-emerald-200' : 'border-slate-200') }}">

                <div>
                    <!-- News Cover Image -->
                    <div class="relative h-40 w-full overflow-hidden bg-slate-900">
                        <img src="{{ $coverImg }}" onerror="this.src='{{ $fallbackImg }}'" alt="{{ $a->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                        <div class="absolute top-3 left-3 flex items-center gap-1.5">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-white/90 text-slate-900">
                                {{ $a->category }}
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase shadow-sm {{ $isNeg ? 'bg-rose-600 text-white' : ($isPos ? 'bg-emerald-600 text-white' : 'bg-slate-600 text-white') }}">
                                {{ $impactLabel }}
                            </span>
                        </div>
                        <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-[10px] text-slate-200">
                            <span class="font-semibold">{{ $a->source ?? 'GNews Maritime' }}</span>
                            <span class="mono-font">{{ $a->published_at ? $a->published_at->diffForHumans() : 'Baru saja' }}</span>
                        </div>
                    </div>

                    <!-- News Body -->
                    <div class="p-4 space-y-2.5">
                        <h4 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2 group-hover:text-emerald-700 transition-colors">
                            {{ $a->title }}
                        </h4>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                            {{ $a->content_preview }}
                        </p>
                        <div class="p-2.5 rounded-xl text-[11px] leading-snug border {{ $isNeg ? 'bg-rose-50/80 border-rose-200 text-rose-900' : ($isPos ? 'bg-emerald-50/80 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-700') }}">
                            {{ $impactExplain }}
                        </div>
                    </div>
                </div>

                <!-- Card Footer -->
                <div class="px-4 py-3 border-t border-slate-100 flex items-center justify-between text-[11px] bg-slate-50/70">
                    <span class="font-semibold {{ $isNeg ? 'text-rose-600' : ($isPos ? 'text-emerald-700' : 'text-slate-600') }}">
                        {{ $isNeg ? '⚠️ Berpotensi Menghambat' : ($isPos ? '✅ Menguntungkan Rute' : 'ℹ️ Berita Umum') }}
                    </span>
                    <span class="text-emerald-700 font-bold group-hover:underline">Baca Penjelasan →</span>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-10 text-slate-500 text-xs">
                Belum ada berita pada kategori ini.
            </div>
        @endforelse
    </div>

    @if(Auth::user()->isStaff())
    <!-- INTERACTIVE LEXICON SENTIMENT TEST BENCH (FOR STAFF & ADMIN) -->
    <div class="glass-panel rounded-3xl p-6 border-emerald-200">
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
    @endif

    <!-- NEWS DETAIL EXPLANATION MODAL -->
    <div id="newsModal" class="hidden fixed inset-0 z-[1200] bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target===this) closeNewsModal()">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="relative h-52 w-full bg-slate-900">
                <img id="modalNewsImg" src="" alt="" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-transparent"></div>
                <button type="button" onclick="closeNewsModal()" class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 hover:bg-white text-slate-900 flex items-center justify-center font-bold shadow">✕</button>
                <div class="absolute bottom-3 left-5 right-5 flex flex-wrap items-center justify-between gap-2">
                    <span id="modalNewsBadge" class="px-3 py-1 rounded-full text-[11px] font-bold uppercase"></span>
                    <span id="modalNewsMeta" class="text-xs text-slate-200 font-medium"></span>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <h2 id="modalNewsTitle" class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug"></h2>
                <p id="modalNewsContent" class="text-sm text-slate-600 leading-relaxed"></p>
                <div id="modalNewsExplainBox" class="p-4 rounded-2xl border text-xs leading-relaxed">
                    <div class="font-bold uppercase tracking-wider mb-1 text-[11px]">Analisis Dampak untuk Ekspor–Impor:</div>
                    <p id="modalNewsExplain"></p>
                </div>
                <div class="flex items-center justify-between pt-2">
                    <a id="modalNewsSourceLink" href="#" target="_blank" rel="noopener" class="hidden px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs">Baca di Sumber Asli ↗</a>
                    <button type="button" onclick="closeNewsModal()" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs ml-auto">Tutup Penjelasan</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function openNewsModal(card) {
        const d = card.dataset;
        document.getElementById('modalNewsImg').src = d.img;
        document.getElementById('modalNewsTitle').innerText = d.title;
        document.getElementById('modalNewsContent').innerText = d.content;
        document.getElementById('modalNewsExplain').innerText = d.explain;
        document.getElementById('modalNewsMeta').innerText = `${d.source} • ${d.date}`;

        const sourceLink = document.getElementById('modalNewsSourceLink');
        if (d.url) {
            sourceLink.href = d.url;
            sourceLink.classList.remove('hidden');
        } else {
            sourceLink.classList.add('hidden');
        }

        const badge = document.getElementById('modalNewsBadge');
        const box = document.getElementById('modalNewsExplainBox');
        badge.innerText = d.impactLabel;

        if (d.sentiment === 'Negative') {
            badge.className = 'px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-rose-600 text-white';
            box.className = 'p-4 rounded-2xl border border-rose-200 bg-rose-50 text-rose-900 text-xs leading-relaxed';
        } else if (d.sentiment === 'Positive') {
            badge.className = 'px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-emerald-600 text-white';
            box.className = 'p-4 rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-900 text-xs leading-relaxed';
        } else {
            badge.className = 'px-3 py-1 rounded-full text-[11px] font-bold uppercase bg-slate-700 text-white';
            box.className = 'p-4 rounded-2xl border border-slate-200 bg-slate-50 text-slate-800 text-xs leading-relaxed';
        }

        document.getElementById('newsModal').classList.remove('hidden');
    }

    function closeNewsModal() {
        document.getElementById('newsModal').classList.add('hidden');
    }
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
