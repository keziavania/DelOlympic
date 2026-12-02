<script>
    // Auto-dismiss notifikasi sukses/info setelah 6 detik
    setTimeout(() => {
        document.querySelectorAll('[data-auto-dismiss]').forEach((el) => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 6000);

    // Loading state pada form POST/PUT agar terhindar dari klik ganda
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        if (method === 'GET' || form.hasAttribute('data-no-loading')) return;

        const submitBtn = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
        if (!submitBtn || submitBtn.disabled) return;

        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75', 'cursor-wait');
        if (submitBtn.tagName === 'BUTTON' && !submitBtn.dataset.loadingApplied) {
            submitBtn.dataset.loadingApplied = '1';
            submitBtn.innerHTML = '<svg class="inline-block w-4 h-4 mr-1.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>Memproses...';
        }
    });
</script>
