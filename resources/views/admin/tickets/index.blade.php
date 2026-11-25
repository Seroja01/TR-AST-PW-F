<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Semua Tiket</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
        @endif

        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode / nama / email"
                   class="border-gray-300 rounded px-3 py-2 w-64">
            <select name="status" class="border-gray-300 rounded px-3 py-2">
                <option value="">Semua status</option>
                @foreach (['pending', 'verified', 'rejected', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Filter</button>
            <a href="{{ route('admin.tickets.index') }}" class="px-4 py-2 border rounded">Reset</a>
        </form>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Kode</th>
                        <th class="p-3">User</th>
                        <th class="p-3">Rute</th>
                        <th class="p-3">Penumpang</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($tickets as $t)
                    <tr class="border-t">
                        <td class="p-3">{{ $t->ticket_code ?? '-' }}</td>
                        <td class="p-3">{{ $t->user->name }}</td>
                        <td class="p-3">{{ $t->schedule->route->origin }} &rarr; {{ $t->schedule->route->destination }}</td>
                        <td class="p-3">{{ $t->passenger_count }}</td>
                        <td class="p-3">Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                        <td class="p-3">
                            @php
                                $color = ['pending'   => 'bg-yellow-100 text-yellow-800',
                                          'verified'  => 'bg-green-100 text-green-800',
                                          'rejected'  => 'bg-red-100 text-red-800',
                                          'cancelled' => 'bg-gray-100 text-gray-800'][$t->status] ?? 'bg-gray-100';
                            @endphp
                            <span class="px-2 py-1 rounded text-xs {{ $color }}">{{ ucfirst($t->status) }}</span>
                        </td>
                        <td class="p-3">
                            <a href="{{ route('admin.tickets.show', $t) }}" class="text-indigo-600 underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">Tidak ada tiket.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
</x-app-layout>