<div class="table-responsive">
<table class="table table-sm table-hover align-middle mb-0">
    <thead><tr><th>Invoice</th><th>Tanggal</th><th>Channel</th><th>Pelanggan</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($rows as $t)
        <tr>
            <td>{{ $t->invoice_no }}</td>
            <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ ucfirst($t->channel) }}</td>
            <td>{{ $t->buyer->name ?? $t->customer_name ?? '-' }}</td>
            <td class="text-end">@rp($t->total)</td>
            <td>@include('partials.status-badge', ['trx' => $t])</td>
            <td><a class="btn btn-outline-secondary btn-sm" href="{{ route('nota.show', $t) }}">Nota</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table></div>
