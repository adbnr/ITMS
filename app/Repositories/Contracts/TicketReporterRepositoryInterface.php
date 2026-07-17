<?php

namespace App\Repositories\Contracts;

interface TicketReporterRepositoryInterface extends BaseRepositoryInterface
{
    public function findByDepartmentAndEmail(string $department, string $email);
    public function findOrCreateByData(array $data);
}
