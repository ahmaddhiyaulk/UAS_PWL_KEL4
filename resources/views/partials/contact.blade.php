@php
    $cfg = config('store');
    $now = now($cfg['timezone']);
    $isOpen = false;
    foreach ($cfg['hours'] as $h) {
        if ($h['open'] && in_array($now->dayOfWeek, $h['days'], true)
            && $now->format('H:i') >= $h['open'] && $now->format('H:i') < $h['close']) { $isOpen = true; }
    }
    $greet = "Halo TB. Nusantara Ilmu, saya ingin bertanya.\n\n"
        .(auth()->check() ? 'Nama: '.auth()->user()->name."\n" : '')
        ."Pertanyaan: ";
    $waUrl = 'https://wa.me/'.$cfg['whatsapp'].'?text='.rawurlencode($greet);
@endphp
<div class="pp-chat d-print-none" id="ppChat">
    <div class="pp-chat-panel" id="ppChatPanel" hidden>
        <div class="pp-chat-head">
            <div><strong>Hubungi Kami</strong>
                <small><span class="pp-dot {{ $isOpen ? 'on' : '' }}"></span>{{ $isOpen ? 'Kami sedang buka' : 'Kami sedang tutup' }}</small></div>
            <button type="button" class="btn-close btn-close-white" aria-label="Tutup" data-chat-toggle></button>
        </div>
        <div class="pp-chat-body">
            <div class="pp-bubble">Halo! 👋 Ada yang bisa kami bantu seputar buku, stok, atau pesananmu?</div>
            <div class="pp-chat-hours">
                <div class="pp-chat-title"><i class="bi bi-clock"></i> Jam Kerja</div>
                @foreach($cfg['hours'] as $h)
                    <div class="d-flex justify-content-between"><span>{{ $h['label'] }}</span>
                        <strong>{{ $h['open'] ? str_replace(':', '.', $h['open']).' - '.str_replace(':', '.', $h['close']).' WIB' : 'Tutup' }}</strong></div>
                @endforeach
            </div>
            <p class="small text-muted mb-3">Di luar jam kerja, tinggalkan pesan dan kami balas saat toko buka.</p>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn pp-chat-btn w-100"><i class="bi bi-whatsapp"></i> Chat Sekarang</a>
        </div>
    </div>
    <button type="button" class="pp-chat-fab" data-chat-toggle aria-label="Hubungi kami"><i class="bi bi-chat-dots-fill"></i><span>Hubungi Kami</span></button>
</div>
@push('scripts')
<script>
document.querySelectorAll('[data-chat-toggle]').forEach(function (b) {
    b.addEventListener('click', function (e) { e.preventDefault(); var p = document.getElementById('ppChatPanel'); p.hidden = !p.hidden; });
});
</script>
@endpush
