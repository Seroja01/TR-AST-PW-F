<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard Admin</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach ([
                ['Total User', $stats['total_users'], 'text-gray-800'],
                ['Pending', $stats['pending'], 'text-yellow-600'],
                ['Verified', $stats['verified'], 'text-green-600'],
                ['Rejected', $stats['rejected'], 'text-red-600'],
                ['Pendapatan', 'Rp ' . number_format($stats['revenue'], 0, ',', '.'), 'text-indigo-600'],
            ] as [$label, $value, $color])
                <div class="bg-white shadow rounded p-4">
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                    <p class="text-2xl font-bold {{ $color }}">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">Kursi Menipis (&le; 5)</h3>
                @forelse ($lowSeats as $s)
                    <div class="flex justify-between border-t py-2 text-sm">
                        <span>
                            {{ $s->route->origin }} &rarr; {{ $s->route->destination }}
                            ({{ \Carbon\Carbon::parse($s->departure_at)->format('d M Y, H:i') }})
                        </span>
                        <span class="font-bold text-red-600">{{ $s->available_seats }} kursi</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Aman. Tidak ada jadwal menipis.</p>
                @endforelse
            </div>

            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">Tiket Terbaru</h3>
                @forelse ($latestTickets as $t)
                    <div class="flex justify-between border-t py-2 text-sm">
                        <a class="text-indigo-600 underline" href="{{ route('admin.tickets.show', $t) }}">
                            {{ $t->user->name }}
                        </a>
                        <span>{{ ucfirst($t->status) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada tiket.</p>
                @endforelse
            </div>
        </div>

        <a href="{{ route('admin.tickets.index') }}" class="inline-block bg-indigo-600 text-white px-4 py-2 rounded">
            Kelola Semua Tiket
        </a>
    </div>
</x-app-layout>