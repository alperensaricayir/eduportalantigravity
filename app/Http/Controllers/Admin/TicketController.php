<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        // Yöneticiler tüm biletleri görebilmeli, kullanıcı detaylarıyla birlikte yüklüyoruz.
        $tickets = Ticket::with('user')->latest()->paginate(10);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('user');
        return view('admin.tickets.show', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:açık,işlemde,kapalı',
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.tickets.index')->with('success', 'Bilet durumu güncellendi.');
    }

    public function storeReply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        // Opsiyonel: Admin yanıt verdiğinde durumu otomatik "işlemde" yapabilir
        if ($ticket->status === 'açık') {
            $ticket->update(['status' => 'işlemde']);
        }

        return redirect()->back()->with('success', 'Yanıtınız başarıyla eklendi.');
    }
}
