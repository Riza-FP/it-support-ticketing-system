<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        Ticket::create($validated);

        return redirect()->back()->with('success', 'Your ticket has been submitted successfully. Our team will review it shortly!');
    }

    /**
     * Display the admin dashboard with tickets.
     */
    public function index()
    {
        // Fetch all tickets, newest first
        $tickets = Ticket::orderBy('created_at', 'desc')->get();
        
        return view('dashboard', compact('tickets'));
    }

    /**
     * Update the ticket status via AJAX/Modal form.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return redirect()->route('dashboard')->with('status', 'Ticket status updated to ' . $validated['status']);
    }

    /**
     * Delete a ticket.
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('dashboard')->with('status', 'Ticket deleted successfully.');
    }
}
