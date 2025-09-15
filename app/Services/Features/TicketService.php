<?php

namespace App\Services\Features;

use App\Contrats\Features\TicketRepositoryInterface;

class TicketService
{
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    /**
     * Create a new Ticket with the given data.
     * @param array $data
     * @return mixed
     */
    public function createTicket(array $data)
    {
        return $this->ticketRepository->create($data);
    }

    /**
     * Update a Ticket by its ID with the given data.
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function updateTicket(int $id, array $data)
    {
        return $this->ticketRepository->update($id, $data);
    }

    /**
     * Delete a Ticket by its ID.
     * @param int $id
     * @return mixed
     */
    public function deleteTicket(int $id)
    {
        return $this->ticketRepository->delete($id);
    }

    /**
     * Find a Ticket by its ID.
     * @param int $id
     * @return mixed
     */
    public function findTicket(int $id)
    {
        return $this->ticketRepository->find($id);
    }

    /**
     * Get all Tickets.
     * @return mixed
     */
    public function getAllTickets()
    {
        return $this->ticketRepository->allWithRelations();
    }
}