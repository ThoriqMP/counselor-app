<x-admin-layout>
    <x-slot name="header">Asesmen</x-slot>

    @php
        $filled = (int) ceil(($step / max(1, $total)) * 10);
        $prev = max(1, $step - 1);
        $next = min($total, $step + 1);
        $isLast = $step >= $total;
        $selectedOptionId = $answer?->question_option_id;
        $essayValue = $answer?->value_text;
    @endphp

    <div id="assessmentStep" data-save-url="{{ route('user.assessments.answer', $registration->id) }}" data-question-id="{{ $question->id }}" data-question-type="{{ $question->type }}">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Instrumen</div>
                    <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $registration->instrument->name }}</div>
                    <div class="mt-1 text-sm text-slate-600 dark:text-slate-400">Soal {{ $step }} dari {{ $total }}</div>
                </div>
                <div class="text-right">
                    <div id="saveStatus" class="text-xs font-medium text-slate-500 dark:text-slate-400">Belum disimpan</div>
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
            <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $question->content }}</div>

            <div class="mt-6">
                @if($question->type === 'essay')
                    <textarea id="essayInput" class="w-full rounded-xl border-slate-300 dark:border-slate-600 dark:bg-slate-900/50 dark:text-white focus:border-blue-500 focus:ring-blue-500 shadow-sm transition-all" rows="5" placeholder="Tulis jawaban Anda...">{{ $essayValue }}</textarea>
                @else
                    <div class="space-y-3">
                        @foreach($question->choices as $opt)
                            <label class="flex items-start gap-3 p-4 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-blue-500 dark:hover:border-blue-500 bg-slate-50 dark:bg-slate-900/50 cursor-pointer transition-all">
                                <input type="radio" name="choice" value="{{ $opt->id }}" class="mt-1 w-4 h-4 border-slate-300 text-blue-600 focus:ring-blue-500" {{ $selectedOptionId === $opt->id ? 'checked' : '' }}>
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-slate-900 dark:text-white">{{ $opt->label }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="hidden md:flex items-center justify-between gap-3 bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl p-4 border border-gray-100 dark:border-slate-700">
            <a href="{{ route('user.assessments.step', ['registration' => $registration->id, 'step' => $prev]) }}" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-medium transition-all {{ $step <= 1 ? 'opacity-50 pointer-events-none' : '' }}">
                Sebelumnya
            </a>
            <div class="flex items-center gap-3">
                @if($isLast)
                    <form method="POST" action="{{ route('user.assessments.finish', $registration->id) }}">
                        @csrf
                        <button type="submit" id="finishBtnDesktop" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl shadow-lg shadow-teal-500/20 font-bold transition-all">
                            Selesai
                        </button>
                    </form>
                @else
                    <a href="{{ route('user.assessments.step', ['registration' => $registration->id, 'step' => $next]) }}" id="nextBtnDesktop" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-500/20 font-bold transition-all">
                        Lanjut
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="fixed bottom-6 left-6 right-6 rounded-2xl bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl shadow-lg border border-white/20 dark:border-slate-700/50 md:hidden z-40 transition-all duration-300">
        <div class="p-3 flex items-center gap-3">
            <a href="{{ route('user.assessments.step', ['registration' => $registration->id, 'step' => $prev]) }}" class="flex-1 flex items-center justify-center px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 bg-white/60 dark:bg-slate-800/60 font-medium transition-all {{ $step <= 1 ? 'opacity-50 pointer-events-none' : '' }}">
                Sebelumnya
            </a>

            @if($isLast)
                <form method="POST" action="{{ route('user.assessments.finish', $registration->id) }}" class="flex-1">
                    @csrf
                    <button type="submit" id="finishBtn" class="w-full flex items-center justify-center px-4 py-3 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold shadow-lg shadow-teal-500/20 transition-all">
                        Selesai
                    </button>
                </form>
            @else
                <a href="{{ route('user.assessments.step', ['registration' => $registration->id, 'step' => $next]) }}" id="nextBtn" class="flex-1 flex items-center justify-center px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-lg shadow-blue-500/20 transition-all">
                    Lanjut
                </a>
            @endif
        </div>
    </div>
    </div>

    <script>
        (function () {
            const root = document.getElementById('assessmentStep');
            const saveUrl = root ? root.dataset.saveUrl : '';
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const questionId = root ? root.dataset.questionId : '';
            const questionType = root ? root.dataset.questionType : '';
            const saveStatus = document.getElementById('saveStatus');

            let pendingTimer = null;
            let lastPayload = null;

            function setStatus(text, tone) {
                saveStatus.textContent = text;
                saveStatus.className = 'text-xs font-medium ' + tone;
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
                if (el) {
                    el.addEventListener('input', () => scheduleSave(buildPayload()));
                }
            } else {
                document.querySelectorAll('input[name="choice"]').forEach((radio) => {
                    radio.addEventListener('change', () => post(buildPayload()));
                });
            }

            ['nextBtn', 'nextBtnDesktop'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('click', async (e) => {
                    const href = el.getAttribute('href');
                    if (!href) return;
                    e.preventDefault();
                    const ok = await post(buildPayload());
                    if (ok) window.location.href = href;
                });
            });

            ['finishBtn', 'finishBtnDesktop'].forEach((id) => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('click', async () => {
                    if (pendingTimer) clearTimeout(pendingTimer);
                    const payload = buildPayload();
                    if (JSON.stringify(payload) === JSON.stringify(lastPayload)) return;
                    await post(payload);
                });
            });
        })();
    </script>
</x-admin-layout>
