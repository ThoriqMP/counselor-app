<x-public-layout>
    @php
        $filled = (int) ceil(($step / max(1, $total)) * 10);
        $prev = max(1, $step - 1);
        $next = min($total, $step + 1);
        $isLast = $step >= $total;
        $selectedOptionId = $answer?->question_option_id;
        $essayValue = $answer?->value_text;
    @endphp

    <div id="ticketStepRoot"
        data-save-url="{{ route('ticket.answer', $token) }}"
        data-question-id="{{ $question->id }}"
        data-question-type="{{ $question->type }}"
        data-deadline="{{ (int) ($deadline ?? 0) }}">
        <div class="max-w-3xl mx-auto space-y-6">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Asesmen</div>
                        <div class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $instrument->name }}</div>
                        <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">Soal {{ $step }} dari {{ $total }}</div>
                    </div>
                    <div class="text-right">
                        <div id="hitungMundur" class="text-xs font-extrabold text-slate-700 dark:text-slate-200">--:--</div>
                        <div id="saveStatus" class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">Belum disimpan</div>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-10 gap-1">
                    @for($i = 1; $i <= 10; $i++)
                        <div class="h-2 rounded-full {{ $i <= $filled ? 'bg-teal-600' : 'bg-slate-200 dark:bg-slate-700' }}"></div>
                    @endfor
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <div class="text-sm text-slate-500 dark:text-slate-400 mb-2">Pertanyaan</div>
                <div class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $question->content }}</div>

                <div class="mt-6">
                    @if($question->type === 'essay')
                        <textarea id="essayInput" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-teal-500 focus:ring-teal-500 shadow-sm transition-all" rows="5" placeholder="Tulis jawaban Anda...">{{ $essayValue }}</textarea>
                    @else
                        <div class="space-y-3">
                            @foreach($question->choices as $opt)
                                <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-teal-500 dark:hover:border-teal-500 bg-slate-50 dark:bg-slate-900/50 cursor-pointer transition-all">
                                    <input type="radio" name="choice" value="{{ $opt->id }}" class="mt-1 w-4 h-4 border-slate-300 text-teal-600 focus:ring-teal-500" {{ $selectedOptionId === $opt->id ? 'checked' : '' }}>
                                    <div class="flex-1">
                                        <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $opt->label }}</div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="fixed bottom-6 left-6 right-6 rounded-2xl bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl shadow-lg border border-white/20 dark:border-slate-700/50 z-40 transition-all duration-300">
            <div class="p-3 flex items-center gap-3">
                <a href="{{ route('ticket.step', ['token' => $token, 'step' => $prev]) }}" class="flex-1 flex items-center justify-center px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 bg-white/60 dark:bg-slate-800/60 font-bold transition-all {{ $step <= 1 ? 'opacity-50 pointer-events-none' : '' }}">
                    Sebelumnya
                </a>

                @if($isLast)
                    <form method="POST" action="{{ route('ticket.finish', $token) }}" class="flex-1">
                        @csrf
                        <button type="submit" id="finishBtn" class="w-full flex items-center justify-center px-4 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-extrabold shadow-lg shadow-teal-500/20 transition-all">
                            Selesai
                        </button>
                    </form>
                @else
                    <a href="{{ route('ticket.step', ['token' => $token, 'step' => $next]) }}" id="nextBtn" class="flex-1 flex items-center justify-center px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-extrabold shadow-lg shadow-blue-500/20 transition-all">
                        Lanjut
                    </a>
                @endif
            </div>
        </div>
    </div>

    <form id="formSelesaiOtomatis" method="POST" action="{{ route('ticket.finish', $token) }}" class="hidden">
        @csrf
    </form>

    <script>
        (function () {
            const root = document.getElementById('ticketStepRoot');
            const saveUrl = root ? root.dataset.saveUrl : '';
            const questionId = root ? root.dataset.questionId : '';
            const questionType = root ? root.dataset.questionType : '';
            const saveStatus = document.getElementById('saveStatus');
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const deadline = Number(root ? root.dataset.deadline : 0);
            const hitungMundur = document.getElementById('hitungMundur');

            let pendingTimer = null;
            let lastPayload = null;

            function setStatus(text, tone) {
                if (!saveStatus) return;
                saveStatus.textContent = text;
                saveStatus.className = 'text-xs font-semibold ' + tone;
            }

            async function post(payload) {
                lastPayload = payload;
                setStatus('Menyimpan...', 'text-blue-600 dark:text-blue-400');
                const res = await fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify(payload),
                });
                if (!res.ok) {
                    const data = await res.json().catch(() => ({}));
                    setStatus(data.message || 'Gagal menyimpan', 'text-red-600 dark:text-red-400');
                    return false;
                }
                setStatus('Tersimpan', 'text-emerald-600 dark:text-emerald-400');
                return true;
            }

            function scheduleSave(payload) {
                if (pendingTimer) clearTimeout(pendingTimer);
                pendingTimer = setTimeout(() => post(payload), 350);
            }

            function buildPayload() {
                const payload = { question_id: questionId, question_option_id: null, value_text: null };
                if (questionType === 'essay') {
                    const el = document.getElementById('essayInput');
                    payload.value_text = el ? el.value : '';
                } else {
                    const selected = document.querySelector('input[name="choice"]:checked');
                    payload.question_option_id = selected ? selected.value : null;
                }
                return payload;
            }

            if (questionType === 'essay') {
                const el = document.getElementById('essayInput');
                if (el) el.addEventListener('input', () => scheduleSave(buildPayload()));
            } else {
                document.querySelectorAll('input[name="choice"]').forEach((radio) => {
                    radio.addEventListener('change', () => post(buildPayload()));
                });
            }

            const nextBtn = document.getElementById('nextBtn');
            if (nextBtn) {
                nextBtn.addEventListener('click', async (e) => {
                    const href = nextBtn.getAttribute('href');
                    if (!href) return;
                    e.preventDefault();
                    const ok = await post(buildPayload());
                    if (ok) window.location.href = href;
                });
            }

            const finishBtn = document.getElementById('finishBtn');
            if (finishBtn) {
                finishBtn.addEventListener('click', async () => {
                    if (pendingTimer) clearTimeout(pendingTimer);
                    const payload = buildPayload();
                    if (JSON.stringify(payload) === JSON.stringify(lastPayload)) return;
                    await post(payload);
                });
            }

            function formatDetik(sisaDetik) {
                const menit = Math.max(0, Math.floor(sisaDetik / 60));
                const detik = Math.max(0, sisaDetik % 60);
                const mm = String(menit).padStart(2, '0');
                const ss = String(detik).padStart(2, '0');
                return `${mm}:${ss}`;
            }

            async function submitOtomatisJikaHabis() {
                const payload = buildPayload();
                await post(payload);
                const form = document.getElementById('formSelesaiOtomatis');
                if (form) form.submit();
            }

            if (deadline > 0 && hitungMundur) {
                const interval = setInterval(() => {
                    const sekarang = Math.floor(Date.now() / 1000);
                    const sisa = deadline - sekarang;
                    hitungMundur.textContent = formatDetik(sisa);

                    if (sisa <= 60) {
                        hitungMundur.className = 'text-xs font-extrabold text-red-600 dark:text-red-400';
                    } else if (sisa <= 180) {
                        hitungMundur.className = 'text-xs font-extrabold text-amber-600 dark:text-amber-300';
                    } else {
                        hitungMundur.className = 'text-xs font-extrabold text-slate-700 dark:text-slate-200';
                    }

                    if (sisa <= 0) {
                        clearInterval(interval);
                        submitOtomatisJikaHabis();
                    }
                }, 250);
            }
        })();
    </script>
</x-public-layout>
