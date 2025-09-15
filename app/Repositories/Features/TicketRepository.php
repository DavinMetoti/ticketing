<?php

namespace App\Repositories\Features;
use App\Contrats\Features\TicketRepositoryInterface;
use App\Models\Ticket;

class TicketRepository implements TicketRepositoryInterface
{
    /**
     * Create a new Ticket with the given data.
     * @param array $data
     * @return mixed
     */
    public function create(array $data)
    {
        return Ticket::create($data);
    }

    /**
     * Update a Ticket by its ID with the given data.
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data)
    {
        $ticket = Ticket::find($id);
        if ($ticket) {
            $ticket->update($data);
            return $ticket;
        }
        return null;
    }

    /**
     * Delete a Ticket by its ID.
     * @param int $id
     * @return mixed
     */
    public function delete(int $id)
    {
        $ticket = Ticket::find($id);
        if ($ticket) {
            $ticket->delete();
            return true;
        }
        return false;
    }

    /**
     * Find a Ticket by its ID.
     * @param int $id
     * @return mixed
     */
    public function find(int $id)
    {
        return Ticket::find($id);
    }

    /**
     * Get all Tickets.
     * @return mixed
     */
    public function all()
    {
        return Ticket::all();
    }

    /**
     * Get all Tickets with relationships.
     * @return mixed
     */
    public function allWithRelations()
    {
        return Ticket::with(['stage', 'product'])->get();
    }
}