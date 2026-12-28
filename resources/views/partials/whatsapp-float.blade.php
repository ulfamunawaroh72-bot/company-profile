@php
    $waNumber = '6281234567890'; // ganti dengan nomor WhatsApp kamu (awali 62)
    $waText   = rawurlencode('Halo Sriwijaya Digital Solution, saya ingin berkonsultasi mengenai proyek.');
@endphp

<a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener noreferrer"
   aria-label="Chat via WhatsApp"
   class="fixed bottom-5 right-5 z-50 flex items-center gap-2 px-4 py-3 rounded-full bg-emerald-500 hover:bg-emerald-400 text-white font-semibold text-sm shadow-lg transition hover:-translate-y-0.5">
    <i class="bi bi-whatsapp text-lg"></i>
    <span class="hidden sm:inline">Chat WhatsApp</span>
</a>