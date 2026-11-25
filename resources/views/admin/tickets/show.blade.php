<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Detail Tiket</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <div class="bg-white shadow rounded p-6 space-y-2">
            <p><b>Kode tiket:</b> {{ $ticket->ticket_code ?? '-' }}</p>
            <p><b>User:</b> {{ $ticket->user->name }} ({{ $ticket->user->email }})</p>
            <p><b>Rute:</b> {{ $ticket->schedule->route->origin }} &rarr; {{ $ticket->schedule->route->destination }}</p>
            <p><b>Berangkat:</b> {{ \Carbon\Carbon::parse($ticket->schedule->departure_at)->format('d M Y, H:i') }}</p>
            <p><b>Penumpang:</b> {{ $ticket->passenger_count }}</p>
            <p><b>Sisa kursi jadwal:</b> {{ $ticket->schedule->available_seats }}</p>
            <p><b>Total bayar:</b> Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</p>
            <p><b>Status:</b> {{ ucfirst($ticket->status) }}</p>

            @if ($ticket->payment_proof)
                <div>
                    <b>Bukti transfer:</b><br>
                    <a href="{{ asset('storage/' . $ticket->payment_proof) }}" target="_blank">
                        <img src="{{ asset('storage/' . $ticket->payment_proof) }}"
                             class="mt-2 max-h-72 rounded border" alt="Bukti transfer">
                    </a>
                </div>
            @endif
        </div>

        <div class="mt-4 flex gap-2">
            @if ($ticket->status === 'pending')
             <form method="POST" action="{{ route('admin.tickets.approve', $ticket) }}"
                  onsubmit="return confirm('Verifikasi & setujui tiket ini? Kursi akan dikurangi.')">
                @csrf @method('PATCH')
                <button class="bg-green-600 text-white px-4 py-2 rounded">Approve & Verifikasi</button>
            </form>
            <form method="POST" action="{{ route('admin.tickets.reject', $ticket) }}"
                  onsubmit="return confirm('Tolak tiket ini?')">
                @csrf @method('PATCH')
                <button class="bg-red-600 text-white px-4 py-2 rounded">Reject</button>
            </form>
            @endif

            <a href="{{ route('admin.tickets.index') }}" class="px-4 py-2 border rounded">Kembali</a>
        </div>
    </div>
</x-app-layout>