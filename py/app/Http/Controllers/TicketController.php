<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        return view('tickets.index', ['tickets' => Ticket::all()]);
    }

    public function index1()
    {
        return view('admin.dashboard', ['tickets' => Ticket::all()]);
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:5|unique:tickets,name',
            'description' => 'required|min:0',
            'price' => 'required|numeric|min:0',
            'flight_time' => 'required|date_format:H:i',
            'arrival' => 'required|date',
            'departure_time' => 'required|date'
        ]);

        Ticket::create($data);
        return back()->with('success', 'Билет доабвлен');
    }

    public function update(Request $request, Ticket $ticket)
    {
        $date = $request->validate
        ([
            'name' => 'nullable|min:5|unique:tickets,name,' . $ticket->id,
            'description' => 'nullable|min:0',
            'price' => 'nullable|numeric|min:0',
            'flight_time' => 'nullable|date_format:H:i',
            'arrival' => 'nullable|date',
            'departure_time' => 'nullable|date'
        ]);

        $ticket->update($date);
        return back()->with('success', 'Билет обновлен');

    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return back();
    }

    public function book(Ticket $ticket)
    {
        Order::create([
            'user_id' => auth()->id(),
            'ticket_id' => $ticket->id,
        ]);

        return redirect()->route('profile')->with('success', 'Билет успешно забронирован!');
    }

    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        return view('admin.edit', compact('ticket'));
    }
}
