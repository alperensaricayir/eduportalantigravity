<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        return view('tickets.index');
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        // Placeholder for storing a ticket
        return redirect()->route('tickets.index')->with('success', 'Destek talebiniz alındı.');
    }
}
