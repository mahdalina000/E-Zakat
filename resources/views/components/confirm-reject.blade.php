<div id="confirmRejectModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="confirmRejectTitle">
    <div id="confirmRejectBackdrop" class="confirm-delete-backdrop absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div id="confirmRejectPanel" class="avatar-modal relative w-full max-w-md rounded-3xl shadow-2xl p-6">
        <div class="flex items-start gap-3">
            <div class="avatar-modal-icon flex-none w-11 h-11 rounded-full flex items-center justify-center"><i id="confirmRejectIcon" class="fa-solid fa-xmark"></i></div>
            <div class="flex-1 min-w-0 pt-0.5">
                <h3 id="confirmRejectTitle" class="avatar-modal-title font-extrabold">{{ __('Tolak Usulan') }}</h3>
                <p id="confirmRejectText" class="avatar-modal-text mt-1 text-sm">{{ __('Apakah Anda yakin ingin menolak usulan ini?') }}</p>
            </div>
        </div>

        <div class="mt-5">
            <label for="confirmRejectNote" class="block text-xs font-semibold text-oliveDark dark:text-white mb-1.5">{{ __('Catatan penolakan (opsional)') }}</label>
            <textarea id="confirmRejectNote" rows="3" placeholder="{{ __('Tulis alasan / catatan penolakan...') }}" class="w-full rounded-xl border border-cream3 dark:border-white/15 bg-cream2 dark:bg-white/10 text-oliveDark dark:text-white px-4 py-2.5 text-sm placeholder:text-olive/40 dark:placeholder:text-white/30 focus:outline-none focus:ring-2 focus:ring-olive/30"></textarea>
        </div>

        <div class="mt-6 flex flex-col-reverse sm:flex-row gap-2 sm:justify-end">
            <button type="button" id="confirmRejectCancel" class="avatar-modal-btn-neutral px-5 py-2.5 rounded-full text-sm font-bold transition">{{ __('Tidak / Batal') }}</button>
            <form id="confirmRejectForm" method="POST" action="#">
                @csrf
                <input type="hidden" name="admin_note" id="confirmRejectNoteInput" value="">
                <button type="submit" id="confirmRejectSubmit" class="w-full px-5 py-2.5 rounded-full text-sm font-bold text-white transition bg-red-600 hover:bg-red-700">{{ __('Ya, Tolak Usulan') }}</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('confirmRejectModal');
    if (! modal) return;
    var backdrop = document.getElementById('confirmRejectBackdrop');
    var form = document.getElementById('confirmRejectForm');
    var noteEl = document.getElementById('confirmRejectNote');
    var noteInput = document.getElementById('confirmRejectNoteInput');
    var cancelBtn = document.getElementById('confirmRejectCancel');

    function show() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        noteEl.value = '';
        setTimeout(function () { noteEl.focus(); }, 80);
    }
    function hide() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    function open(cfg) {
        cfg = cfg || {};
        form.setAttribute('action', cfg.action || '#');
        show();
    }
    // Sinkronkan textarea → hidden input saat submit
    form.addEventListener('submit', function () {
        noteInput.value = noteEl.value;
    });

    window.confirmReject = open;
    window.closeConfirmReject = hide;
    backdrop.addEventListener('click', hide);
    cancelBtn.addEventListener('click', hide);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hide(); });
})();
</script>
