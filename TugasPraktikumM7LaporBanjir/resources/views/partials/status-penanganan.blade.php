{{-- Variabel: $status (Menunggu | Diproses | Selesai) --}}
<span class="badge-status status-{{ strtolower($status ?? 'menunggu') }}">{{ $status ?? 'Menunggu' }}</span>
