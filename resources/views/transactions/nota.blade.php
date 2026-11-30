@extends('layouts.app')
@section('title', 'Nota '.$trx->invoice_no)
@section('content')
<div class="row justify-content-center"><div class="col-md-7">
<div class="card" id="nota"><div class="card-body p-4">
    <div class="text-center mb-3">
        <h5 class="mb-0">TB. NUSANTARA ILMU</h5><small class="text-muted">Nota Pembelian</small>
    </div>
    <table class="table table-sm table-borderless w-auto">
        <tr><td class="text-muted pe-3">No. Invoice</td><td>{{ $trx->invoice_no }}</td></tr>
        <tr><td class="text-muted">Tanggal</td><td>{{ $trx->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td class="text-muted">Pelanggan</td><td>{{ $trx->buyer->name ?? $trx->customer_name ?? 'Umum' }}</td></tr>
        @if($trx->cashier)<tr><td class="text-muted">Kasir</td><td>{{ $trx->cashier->name }}</td></tr>@endif
        <tr><td class="text-muted">Channel</td><td>{{ ucfirst($trx->channel) }}@if($trx->pickup_method) (ambil sendiri)@endif</td></tr>
    </table>
    <table class="table table-sm">
        <thead><tr><th>Buku</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead><tbody>
        @foreach($trx->items as $i)
            <tr><td>{{ $i->title }}</td><td class="text-end">@rp($i->price)</td><td class="text-center">{{ $i->qty }}</td><td class="text-end">@rp($i->subtotal)</td></tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="3" class="text-end">Total</th><th class="text-end">@rp($trx->total)</th></tr>
            @if($trx->payment_method === 'cash')
                <tr><td colspan="3" class="text-end">Bayar (Tunai)</td><td class="text-end">@rp($trx->paid_amount)</td></tr>
                <tr><td colspan="3" class="text-end">Kembalian</td><td class="text-end">@rp($trx->change_amount)</td></tr>
            @else
                <tr><td colspan="3" class="text-end">Metode</td><td class="text-end">Transfer{{ $trx->payment_detail ? ' ('.$trx->payment_detail.')' : '' }}</td></tr>
            @endif
            <tr><td colspan="3" class="text-end">Status pembayaran</td><td class="text-end">@include('partials.status-badge', ['trx' => $trx])</td></tr>
            <tr><td colspan="3" class="text-end">Status pesanan</td><td class="text-end">{{ \App\Models\Transaction::ORDER_STATUSES[$trx->order_status] ?? $trx->order_status }}</td></tr>
        </tfoot>
    </table>
    @if($trx->note)<p class="small text-muted">Catatan: {{ $trx->note }}</p>@endif
    <p class="text-center small text-muted mb-0">Terima kasih telah berbelanja!</p>
</div></div>
<div class="d-flex gap-2 mt-3 d-print-none">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak Nota</button>
    @if($trx->payment_status === 'pending')<a href="{{ route('payment.show', $trx) }}" class="btn btn-warning">Lanjutkan Pembayaran</a>@endif
    <a href="{{ auth()->user()->isPembeli() ? route('orders.history') : route('kasir.pos') }}" class="btn btn-light">Kembali</a>
</div>
</div></div>
@endsection
@push('scripts')
<style>@media print { nav, footer, .alert { display:none !important } body { background:#fff } .card { box-shadow:none } }</style>
@endpush
