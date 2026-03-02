<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->tickets()->latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // Maksimum 5MB
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('ticket-attachments', 'public');
        }

        auth()->user()->tickets()->create([
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'attachment' => $attachmentPath,
            'status' => 'açık', // Varsayılan durum: açık
        ]);

        return redirect()->route('tickets.index')->with('success', 'Destek talebiniz başarıyla oluşturuldu.');
    }

    public function show(Ticket $ticket)
    {
        // Yalnızca biletin sahibi görebilir (Güvenlik Önlemi)
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        $ticket->load('replies.user'); // Yanıtları ve o yanıtları yazan kullanıcıyı getir

        return view('tickets.show', compact('ticket'));
    }

    public function storeReply(Request $request, Ticket $ticket)
    {
        // Sadece kendi biletine yanıt yazabilir
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        $ticket->replies()->create([
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        return redirect()->back()->with('success', 'Yanıtınız eklendi.');
    }
}
