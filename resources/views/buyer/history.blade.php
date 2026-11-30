@extends('layouts.app')
@section('title', 'Riwayat Pembelian')
@section('content')
<h4 class="mb-3">Riwayat Pembelian</h4>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Invoice</th><th>Tanggal</th><th>Item</th><th class="text-end">Total</th><th>Pembayaran</th><th>Status Pesanan</th><th></th></tr></thead><tbody>
    @forelse($orders as $o)
        <tr><td>{{ $o->invoice_no }}</td><td>{{ $o->created_at->format('d/m/Y H:i') }}</td><td>{{ $o->items_count }}</td>
            <td class="text-end">@rp($o->total)</td>
            <td>@include('partials.status-badge', ['trx' => $o])</td>
            <td>{{ \App\Models\Transaction::ORDER_STATUSES[$o->order_status] ?? $o->order_status }}</td>
            <td class="text-end">
                @if($o->payment_status === 'pending')<a href="{{ route('payment.show', $o) }}" class="btn btn-sm btn-warning">Bayar</a>@endif
                <a href="{{ route('nota.show', $o) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted">Belum ada pembelian.</td></tr> @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
