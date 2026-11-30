@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
<div class="row justify-content-center"><div class="col-md-6"><div class="card"><div class="card-body p-4 text-center">
    <h4><i class="bi bi-credit-card"></i> Pembayaran</h4>
    <p class="text-muted mb-1">No. Invoice</p><div class="fw-bold mb-3">{{ $trx->invoice_no }}</div>
    <p class="text-muted mb-1">Total yang harus dibayar</p><div class="display-6 fw-bold text-primary mb-3">@rp($trx->total)</div>
    <button id="pay-button" class="btn btn-success btn-lg w-100 mb-2"><i class="bi bi-wallet2"></i> Bayar Sekarang</button>
    <a href="{{ route('payment.check', $trx) }}" class="btn btn-outline-secondary w-100">Saya sudah membayar — cek status</a>
    <p class="small text-muted mt-3 mb-0">Mode sandbox: pembayaran non-tunai melalui Transfer Bank (Virtual Account) Payment Gateway.</p>
</div></div></div></div>

@if(! $isConfigured)
<div class="modal fade" id="sandboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-bank"></i> Transfer Bank (Payment Gateway Sandbox)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" action="{{ route('payment.simulate', $trx) }}">
                @csrf
                <div class="modal-body">
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
                        <span class="text-muted">Invoice {{ $trx->invoice_no }}</span>
                        <strong class="text-primary">@rp($trx->total)</strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Bank Transfer (Virtual Account)</label>
                        <select name="channel" class="form-select" required>
                            <option value="bca">BCA Virtual Account</option>
                            <option value="bni">BNI Virtual Account</option>
                            <option value="bri">BRI Virtual Account</option>
                            <option value="mandiri">Mandiri Virtual Account</option>
                            <option value="permata">Permata Virtual Account</option>
                        </select>
                    </div>
                    <p class="small text-muted mb-0">Simulasi transfer bank sandbox aktif karena kunci Midtrans belum diisi pada <code>.env</code>.</p>
                </div>
                <div class="modal-footer flex-column gap-2">
                    <button type="submit" name="action" value="success" class="btn btn-success w-100">Bayar &amp; Konfirmasi Lunas</button>
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" name="action" value="failed" class="btn btn-outline-danger w-50">Batalkan</button>
                        <button type="submit" name="action" value="expired" class="btn btn-outline-secondary w-50">Simulasi Kedaluwarsa</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
@push('scripts')
@if($isConfigured)
<script src="{{ config('midtrans.snap_js') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
const checkUrl = @json(route('payment.check', $trx));
function pay() {
    snap.pay(@json($token), {
        onSuccess: () => location.href = checkUrl,
        onPending: () => location.href = checkUrl,
        onError:   () => location.href = checkUrl,
        onClose:   () => {}
    });
}
document.getElementById('pay-button').addEventListener('click', pay);
</script>
@else
<script>
document.getElementById('pay-button').addEventListener('click', () => {
    new bootstrap.Modal(document.getElementById('sandboxModal')).show();
});
</script>
@endif
@endpush
