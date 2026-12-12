@php
    $waContacts = [
        [
            'initials' => 'YS',
            'name' => 'Yesika Saragih',
            'display_phone' => '+62 878-6046-3635',
            'wa_number' => '6287860463635',
            'avatar_bg' => 'bg-emerald-100 text-emerald-700',
        ],
        [
            'initials' => 'KM',
            'name' => 'Kelvin Marpaung',
            'display_phone' => '+62 813-6150-7704',
            'wa_number' => '6281361507704',
            'avatar_bg' => 'bg-blue-100 text-blue-700',
        ],
        [
            'initials' => 'KP',
            'name' => 'Kezia Pasaribu',
            'display_phone' => '+62 821-6453-7166',
            'wa_number' => '6282164537166',
            'avatar_bg' => 'bg-violet-100 text-violet-700',
        ],
        [
            'initials' => 'JS',
            'name' => 'Jaya Simbolon',
            'display_phone' => '+62 813-9630-5139',
            'wa_number' => '6281396305139',
            'avatar_bg' => 'bg-amber-100 text-amber-700',
        ],
    ];

    $senderIdentity = Auth::check()
        ? Auth::user()->name.' ('.ucfirst((string) Auth::user()->role).')'
        : 'peserta';
@endphp

{{-- Modal Kontak WhatsApp (Dipicu dari Sidebar Dashboard Peserta) --}}
<div id="wa-helpdesk-modal"
     class="no-print print:hidden fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-label="Butuh bantuan? Hubungi nomor ini">
    <div class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-600 to-green-600 px-5 py-4 text-white flex items-start justify-between gap-3">
            <div>
                <h3 class="text-sm sm:text-base font-bold leading-snug">Butuh bantuan? Hubungi nomor ini</h3>
                <p class="text-[11px] text-emerald-50/90 mt-0.5">
                    Pilih kontak di bawah untuk chat langsung via WhatsApp
                </p>
            </div>
            <button type="button"
                    onclick="closeWaHelpdeskModal()"
                    class="p-1 rounded-lg text-emerald-100 hover:text-white hover:bg-white/15 transition cursor-pointer"
                    aria-label="Tutup daftar kontak WhatsApp">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach ($waContacts as $contact)
                @php
                    $prefillText = "Halo Kak {$contact['name']}, saya {$senderIdentity} di website Del Olympic butuh bantuan terkait pendaftaran.";
                    $waUrl = 'https://wa.me/'.$contact['wa_number'].'?text='.rawurlencode($prefillText);
                @endphp
                <div class="px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/80 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full {{ $contact['avatar_bg'] }} flex items-center justify-center text-xs font-bold flex-shrink-0">
                            {{ $contact['initials'] }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-semibold text-slate-900 truncate">{{ $contact['name'] }}</p>
                            <p class="text-[11px] text-slate-500 font-mono truncate">{{ $contact['display_phone'] }}</p>
                        </div>
                    </div>

                    <a href="{{ $waUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-1.984 1.422-.531.078-1.203.109-1.938-.125-.453-.141-1.031-.344-1.766-.656-3.094-1.328-5.109-4.469-5.266-4.672-.156-.203-1.266-1.688-1.266-3.219s.797-2.281 1.078-2.594c.281-.312.609-.391.813-.391.203 0 .406.016.578.016.188 0 .438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.625.172.297.781 1.281 1.672 2.078 1.156 1.031 2.125 1.344 2.422 1.5.297.156.469.125.641-.078.172-.203.75-.875.953-1.172.203-.297.406-.25.672-.156.266.094 1.719.813 2.016.953.297.141.484.219.563.344.078.125.078.734-.172 1.438z"/>
                        </svg>
                        <span>Chat WA</span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="bg-slate-50 px-4 py-2.5 border-t border-slate-100 text-center">
            <p class="text-[11px] text-slate-500">
                Klik <strong>Chat WA</strong> untuk membuka WhatsApp dengan pesan otomatis.
            </p>
        </div>
    </div>
</div>

@once
<script>
    function openWaHelpdeskModal() {
        const modal = document.getElementById('wa-helpdesk-modal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeWaHelpdeskModal() {
        const modal = document.getElementById('wa-helpdesk-modal');
        if (modal) modal.classList.add('hidden');
    }

    document.addEventListener('click', function (event) {
        const modal = document.getElementById('wa-helpdesk-modal');
        if (modal && event.target === modal) {
            closeWaHelpdeskModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeWaHelpdeskModal();
        }
    });
</script>
@endonce
