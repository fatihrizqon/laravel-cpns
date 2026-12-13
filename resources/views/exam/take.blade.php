<x-exam-layout :title="$attempt->package->title">
<div id="exam" class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-20 bg-white border-b border-gray-200 dark:bg-neutral-800 dark:border-neutral-700">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
            <h1 class="font-semibold truncate">{{ $attempt->package->title }}</h1>
            <span id="save-state" role="status" class="text-xs text-gray-400">Tersimpan</span>
            <div class="ms-auto flex items-center gap-3">
                <span id="timer" class="font-mono text-lg font-semibold tabular-nums">--:--:--</span>
                <button type="button" id="btn-finish" class="py-2 px-3 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700">Selesai</button>
            </div>
        </div>
    </header>

    <main id="exam-content" class="max-w-7xl mx-auto w-full px-4 py-6 grid gap-6 lg:grid-cols-[1fr_320px] flex-1">
        <section class="bg-white border border-gray-200 rounded-xl p-6 dark:bg-neutral-800 dark:border-neutral-700">
            <div class="flex items-center gap-2 mb-4 text-sm text-gray-500 dark:text-neutral-400">
                <span id="q-section" class="font-semibold"></span>
                <span id="q-number"></span>
            </div>
            <div id="q-stimulus" class="hidden mb-4 p-4 rounded-lg bg-gray-50 text-sm dark:bg-neutral-900"></div>
            <div id="q-body" class="mb-4 leading-relaxed"></div>
            <img id="q-image" class="hidden max-h-72 mb-4 rounded" alt="">
            <div id="q-options" class="grid gap-2"></div>

            <div class="mt-6 flex flex-wrap items-center gap-2">
                <button type="button" id="btn-prev" class="py-2 px-3 text-sm rounded-lg border border-gray-200 dark:border-neutral-700">&larr; Sebelumnya</button>
                <button type="button" id="btn-flag" class="py-2 px-3 text-sm rounded-lg border border-yellow-300 text-yellow-700 dark:text-yellow-500">Ragu-ragu</button>
                <button type="button" id="btn-clear" class="py-2 px-3 text-sm rounded-lg border border-gray-200 dark:border-neutral-700">Hapus jawaban</button>
                <button type="button" id="btn-next" class="ms-auto py-2 px-3 text-sm rounded-lg bg-blue-600 text-white">Berikutnya &rarr;</button>
            </div>
        </section>

        <aside class="bg-white border border-gray-200 rounded-xl p-4 h-fit dark:bg-neutral-800 dark:border-neutral-700">
            <div id="grid" class="grid grid-cols-6 gap-2"></div>
            <p class="mt-4 text-xs text-gray-500 dark:text-neutral-400 space-y-1">
                <span class="inline-block w-3 h-3 rounded bg-blue-600 align-middle"></span> dijawab
                <span class="inline-block w-3 h-3 rounded bg-yellow-400 align-middle ms-2"></span> ragu-ragu
                <span class="inline-block w-3 h-3 rounded border border-gray-300 align-middle ms-2"></span> kosong
            </p>
        </aside>
    </main>
</div>

<div id="confirm" class="hidden fixed inset-0 z-30 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-neutral-800 rounded-xl p-6 max-w-sm w-full">
        <h2 id="confirm-title" class="font-semibold mb-2">Selesaikan ujian?</h2>
        <p id="confirm-text" class="text-sm text-gray-600 dark:text-neutral-300 mb-4"></p>
        <div class="flex justify-end gap-2">
            <button type="button" id="confirm-cancel" class="py-2 px-3 text-sm rounded-lg border border-gray-200 dark:border-neutral-700">Kembali</button>
            <button type="button" id="confirm-ok" class="py-2 px-3 text-sm rounded-lg bg-red-600 text-white">Ya, selesai</button>
        </div>
    </div>
</div>

<form id="submit-form" method="POST" action="{{ route('exam.submit', $attempt) }}" class="hidden">@csrf</form>

@push('script')
<script>
(function () {
    const data = @json($payload);
    const answerUrl = @json(route('exam.answer', $attempt));
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const qs = data.questions;
    let cur = 0;

    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const img = (p) => !p ? '' : (/^(https?:)?\//.test(p) ? p : '/storage/questions/' + p.replace(/^questions\//, ''));
    const fmt = (body, format) => format === 'html' ? (body ?? '') : esc(body).replace(/\n/g, '<br>');

    // ---- timer (server is the authority; this is display only) ----
    const endAt = performance.now() + data.seconds_left * 1000;
    let submitting = false;
    let expired = false;
    let closed = false;
    function tick() {
        const left = Math.max(0, Math.ceil((endAt - performance.now()) / 1000));
        const h = String(Math.floor(left / 3600)).padStart(2, '0');
        const m = String(Math.floor(left % 3600 / 60)).padStart(2, '0');
        const s = String(left % 60).padStart(2, '0');
        $('timer').textContent = `${h}:${m}:${s}`;
        $('timer').classList.toggle('text-red-600', left <= 300);
        if (left === 0 && !expired) {
            expired = true;
            finish();
        }
    }

    // Keep the latest unacknowledged fields together, including explicit nulls.
    const pending = new Map();
    let chain = Promise.resolve();
    let queued = 0;

    function save(change) {
        const id = change.question_id;
        const payload = { ...pending.get(id), ...change };
        pending.set(id, payload);
        queued++;
        $('save-state').textContent = 'Menyimpan…';
        chain = chain.then(async () => {
            // A newer queued snapshot includes these changes.
            if (closed || pending.get(id) !== payload) return;
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 3500);
            try {
                const response = await fetch(answerUrl, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
                    body: JSON.stringify(payload),
                    signal: controller.signal,
                });
                if (response.status === 409) {
                    const result = await response.json();
                    closed = true;
                    location.href = result.redirect;
                    return;
                }
                if (response.ok && pending.get(id) === payload) pending.delete(id);
            } catch {
                // Keep the snapshot for retry on reconnect or finish.
            } finally {
                clearTimeout(timeout);
            }
        }).finally(() => {
            if (--queued === 0 && !closed) {
                $('save-state').textContent = pending.size
                    ? 'Gagal menyimpan — periksa koneksi' : 'Tersimpan';
            }
        });
    }

    function retryPending() {
        for (const change of [...pending.values()]) save(change);
    }

    async function finish() {
        if (submitting || closed) return;
        submitting = true;
        $('exam-content').inert = true;
        $('btn-finish').disabled = true;
        $('confirm-ok').disabled = true;
        $('confirm-cancel').disabled = true;
        $('confirm-text').textContent = 'Menunggu konfirmasi penyimpanan…';
        await chain;
        if (closed) return;
        if (pending.size) {
            retryPending();
            await chain;
        }
        if (closed) return;
        if (!pending.size) {
            $('submit-form').submit();
            return;
        }

        submitting = false;
        $('exam-content').inert = expired;
        $('btn-finish').disabled = expired;
        $('confirm-title').textContent = expired ? 'Waktu habis' : 'Ujian belum dikirim';
        const numbers = qs.filter(q => pending.has(q.id)).map(q => q.position).join(', ');
        $('confirm-text').textContent = 'Perubahan soal ' + numbers +
            ' belum terkonfirmasi. Periksa koneksi dan coba lagi.' +
            (expired ? ' Hanya jawaban yang diterima server dalam batas waktu yang dinilai.' : '');
        $('confirm-cancel').disabled = expired;
        $('confirm-ok').disabled = false;
        $('confirm-ok').textContent = 'Coba lagi dan selesaikan';
        $('confirm').classList.remove('hidden');
    }

    window.addEventListener('online', () => {
        if (closed || submitting) return;
        if (expired) finish();
        else if (!queued) retryPending();
    });

    // ---- rendering ----
    function renderGrid() {
        $('grid').innerHTML = qs.map((q, i) => {
            const cls = q.is_flagged ? 'bg-yellow-400 text-white border-yellow-400'
                : q.option_id ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300';
            const ring = i === cur ? ' ring-2 ring-offset-1 ring-blue-400' : '';
            return `<button type="button" data-i="${i}" class="h-9 text-xs rounded border ${cls}${ring}">${q.position}</button>`;
        }).join('');
    }

    function render() {
        const q = qs[cur];
        $('q-section').textContent = q.section ?? '';
        $('q-number').textContent = `Soal ${q.position} dari ${qs.length}`;

        const st = $('q-stimulus');
        if (q.stimulus) {
            st.innerHTML = (q.stimulus.title ? `<p class="font-semibold mb-1">${esc(q.stimulus.title)}</p>` : '')
                + fmt(q.stimulus.body, q.stimulus.body_format)
                + (q.stimulus.image ? `<img class="mt-2 max-h-64 rounded" src="${esc(img(q.stimulus.image))}" alt="">` : '');
            st.classList.remove('hidden');
        } else st.classList.add('hidden');

        $('q-body').innerHTML = fmt(q.body, q.body_format);
        const qi = $('q-image');
        if (q.image) { qi.src = img(q.image); qi.classList.remove('hidden'); } else qi.classList.add('hidden');

        $('q-options').innerHTML = q.options.map(o => `
            <label class="flex items-start gap-3 p-3 rounded-lg border cursor-pointer ${q.option_id === o.id ? 'border-blue-600 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-neutral-700'}">
                <input type="radio" name="opt" value="${o.id}" class="mt-1" ${q.option_id === o.id ? 'checked' : ''}>
                <span class="font-semibold">${o.label}.</span>
                <span>${fmt(o.body, 'text')}${o.image ? `<img class="mt-2 max-h-40 rounded" src="${esc(img(o.image))}" alt="">` : ''}</span>
            </label>`).join('');

        $('btn-flag').textContent = q.is_flagged ? 'Batal ragu-ragu' : 'Ragu-ragu';
        $('btn-prev').disabled = cur === 0;
        $('btn-next').disabled = cur === qs.length - 1;
        renderGrid();
    }

    function go(i) { cur = Math.min(qs.length - 1, Math.max(0, i)); render(); window.scrollTo({top: 0}); }

    $('q-options').addEventListener('change', (e) => {
        const q = qs[cur]; q.option_id = parseInt(e.target.value, 10);
        save({question_id: q.id, option_id: q.option_id}); render();
    });
    $('btn-clear').onclick = () => { const q = qs[cur]; if (!q.option_id) return; q.option_id = null; save({question_id: q.id, option_id: null}); render(); };
    $('btn-flag').onclick = () => { const q = qs[cur]; q.is_flagged = !q.is_flagged; save({question_id: q.id, is_flagged: q.is_flagged}); render(); };
    $('btn-prev').onclick = () => go(cur - 1);
    $('btn-next').onclick = () => go(cur + 1);
    $('grid').addEventListener('click', (e) => { const b = e.target.closest('button[data-i]'); if (b) go(+b.dataset.i); });

    $('btn-finish').onclick = () => {
        $('confirm-title').textContent = 'Selesaikan ujian?';
        $('confirm-ok').textContent = 'Ya, selesai';
        const blank = qs.filter(q => !q.option_id).length, flagged = qs.filter(q => q.is_flagged).length;
        const warn = pending.size > 0 ? ` PERHATIAN: ${pending.size} perubahan belum terkonfirmasi dan akan dicoba ulang saat selesai.` : '';
        $('confirm-text').textContent = `${blank} soal belum dijawab dan ${flagged} ditandai ragu-ragu. Jawaban tidak bisa diubah setelah ini.${warn}`;
        $('confirm').classList.remove('hidden');
    };
    $('confirm-cancel').onclick = () => $('confirm').classList.add('hidden');
    $('confirm-ok').onclick = finish;

    render();
    setInterval(tick, 500);
    tick();
})();
</script>
@endpush
</x-exam-layout>
