<?php

namespace App\Contrats\Features;

interface TicketRepositoryInterface
{
    /**
     * Define the methods that any Ticket repository must implement.
     * This ensures a consistent API for managing Ticket entities.
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * Update a Ticket by its ID with the given data.
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data);

    /**
     * Delete a Ticket by its ID.
     * @param int $id
     * @return mixed
     */
    public function delete(int $id);

    /**
     * Find a Ticket by its ID.
     * @param int $id
     * @return mixed
     */
    public function find(int $id);

    /**
     * Get all Tickets.
     * @return mixed
     */
    public function all();

    /**
     * Get all Tickets with relationships.
     * @return mixed
     */
    public function allWithRelations();
}
