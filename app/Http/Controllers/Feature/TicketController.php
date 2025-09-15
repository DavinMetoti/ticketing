<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use App\Services\Features\TicketService;
use App\Services\Utilities\ResponseService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private TicketService $ticketService)
    {
        //
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.tickets.index');
    }

    /**
     * Get tickets data for datatable.
     */
    public function datatable(Request $request)
    {
        try {
            $tickets = $this->ticketService->getAllTickets();
            return ResponseService::success(data: $tickets, message: 'Tickets retrieved successfully');
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Failed to retrieve tickets', code: 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'stage_id' => 'required|exists:stages,id',
                'product_id' => 'required|exists:products,id',
                'level' => 'nullable|string',
            ]);

            $this->ticketService->createTicket($validatedData);
            return ResponseService::success(message: 'Ticket created successfully', code: 201);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Ticket creation failed', code: 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'stage_id' => 'required|exists:stages,id',
                'product_id' => 'required|exists:products,id',
                'level' => 'nullable|string',
            ]);

            $ticket = $this->ticketService->findTicket($id);
            if (!$ticket) {
                return ResponseService::error(message: 'Ticket not found', code: 404);
            }

            $this->ticketService->updateTicket($id, $validatedData);
            return ResponseService::success(message: 'Ticket updated successfully');
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Ticket update failed', code: 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $result = $this->ticketService->deleteTicket($id);
            if ($result) {
                return ResponseService::success(message: 'Ticket deleted successfully');
            }
            return ResponseService::error(message: 'Ticket not found', code: 404);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Ticket deletion failed', code: 500);
        }
    }
}
