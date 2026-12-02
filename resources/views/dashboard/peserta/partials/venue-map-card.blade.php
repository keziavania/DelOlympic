@php
    $mapId = $mapId ?? 'venue-map-'.$competition->id;
    $compact = $compact ?? false;
    $venueName = $competition->resolvedVenueName();
    $venueAddress = $competition->resolvedVenueAddress();
    $embedUrl = $competition->googleMapsEmbedUrl();
    $directionsUrl = $competition->googleMapsDirectionsUrl();
@endphp

<div class="rounded-2xl border border-blue-100 bg-gradient-to-br from-blue-50/70 via-white to-slate-50 p-4 sm:p-5 space-y-3.5" data-venue-card="{{ $mapId }}">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-start gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Lokasi Pelaksanaan Ujian (IT Del)</span>
                    @if (! empty($registration))
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $registration->statusBadgeClasses() }}">
                            {{ $registration->statusLabel() }}
                        </span>
                    @endif
                </div>
                <h3 id="{{ $mapId }}-name" class="text-sm font-bold text-slate-900 mt-0.5 leading-snug">
                    {{ $venueName }}
                </h3>
                <p id="{{ $mapId }}-address" class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                    {{ $venueAddress }}
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
            @if ($compact)
                <button type="button"
                        onclick="toggleEmbeddedVenueMap('{{ $mapId }}', '{{ $embedUrl }}')"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 hover:text-blue-700 text-slate-700 text-xs font-semibold transition cursor-pointer">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                    <span id="{{ $mapId }}-toggle-label">Lihat Peta</span>
                </button>
            @else
                <button type="button"
                        onclick="copyVenueAddress('{{ $mapId }}', this)"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 text-slate-700 text-xs font-semibold transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    <span>Salin Alamat</span>
                </button>
            @endif

            <a id="{{ $mapId }}-directions"
               href="{{ $directionsUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                <span>Buka Rute Google Maps</span>
            </a>
        </div>
    </div>

    <div id="{{ $mapId }}-wrapper" class="{{ $compact ? 'hidden ' : '' }}overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
        <iframe id="{{ $mapId }}-iframe"
                title="Peta Lokasi {{ $venueName }}"
                src="{{ $compact ? '' : $embedUrl }}"
                @if ($compact) data-src="{{ $embedUrl }}" @endif
                class="w-full {{ $compact ? 'h-56' : 'h-64 sm:h-72' }} border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
        </iframe>
    </div>
</div>

@once
    @push('scripts')
        <script>
            function toggleEmbeddedVenueMap(mapId, embedUrl) {
                const wrapper = document.getElementById(mapId + '-wrapper');
                const iframe = document.getElementById(mapId + '-iframe');
                const label = document.getElementById(mapId + '-toggle-label');
                if (!wrapper || !iframe) return;

                const isHidden = wrapper.classList.contains('hidden');
                if (isHidden) {
                    if (!iframe.getAttribute('src')) {
                        iframe.setAttribute('src', embedUrl || iframe.getAttribute('data-src') || '');
                    }
                    wrapper.classList.remove('hidden');
                    if (label) label.textContent = 'Sembunyikan Peta';
                } else {
                    wrapper.classList.add('hidden');
                    if (label) label.textContent = 'Lihat Peta';
                }
            }

            function copyVenueAddress(mapId, button) {
                const addressEl = document.getElementById(mapId + '-address');
                if (!addressEl || !navigator.clipboard) return;

                const text = addressEl.textContent.trim();
                navigator.clipboard.writeText(text).then(() => {
                    const span = button.querySelector('span');
                    if (!span) return;
                    const original = span.textContent;
                    span.textContent = 'Alamat Disalin ✓';
                    setTimeout(() => {
                        span.textContent = original;
                    }, 1800);
                });
            }
        </script>
    @endpush
@endonce
