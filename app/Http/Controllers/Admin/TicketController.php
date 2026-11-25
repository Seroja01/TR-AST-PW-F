<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class TicketController extends Controller
{
    // Daftar semua tiket + cari + filter status + pagination
    public function index(Request $request)
    {
        $tickets = Ticket::with(['user', 'schedule.route'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($q) use ($s) {
                    $q->where('ticket_code', 'like', "%{$s}%")
                      ->orWhereHas('user', fn ($u) => $u
                          ->where('name', 'like', "%{$s}%")
                          ->orWhere('email', 'like', "%{$s}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'schedule.route']);

        return view('admin.tickets.show', compact('ticket'));
    }

    // VERIFY / APPROVE: kurangi kursi + terbitkan kode tiket (atomik)
    public function approve(Ticket $ticket)
    {
        try {
            DB::transaction(function () use ($ticket) {
                $ticket   = Ticket::lockForUpdate()->findOrFail($ticket->id);
                $schedule = Schedule::lockForUpdate()->findOrFail($ticket->schedule_id);

                if ($ticket->status !== 'pending') {
                    throw new RuntimeException('Tiket sudah diproses sebelumnya.');
                }
                if ($schedule->available_seats < $ticket->passenger_count) {
                    throw new RuntimeException('Sisa kursi tidak cukup untuk tiket ini.');
                }

                $schedule->decrement('available_seats', $ticket->passenger_count);

                $ticket->update([
                    'status'      => 'verified',
                    'ticket_code' => $this->generateTicketCode(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Tiket berhasil diverifikasi! Kursi dikurangi & kode tiket terbit.');
    }

    public function reject(Ticket $ticket)
    {
        if ($ticket->status !== 'pending') {
            return back()->with('error', 'Hanya tiket Pending yang bisa ditolak.');
        }

        $ticket->update(['status' => 'rejected']);

        return back()->with('success', 'Tiket ditolak.');
    }

    private function generateTicketCode(): string
    {
        do {
            $code = 'TKT-' . strtoupper(Str::random(8));
        } while (Ticket::where('ticket_code', $code)->exists());

        return $code;
    }
}