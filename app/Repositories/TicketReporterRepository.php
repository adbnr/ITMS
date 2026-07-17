<?php

namespace App\Repositories;

use App\Models\TicketReporter;
use App\Repositories\Contracts\TicketReporterRepositoryInterface;

class TicketReporterRepository extends BaseRepository implements TicketReporterRepositoryInterface
{
    public function __construct(TicketReporter $model)
    {
        parent::__construct($model);
    }

    public function findByDepartmentAndEmail(string $department, string $email): ?TicketReporter
    {
        return $this->model->where('department', $department)->where('email', $email)->first();
    }

    public function findOrCreateByData(array $data): TicketReporter
    {
        return TicketReporter::findOrCreateByDepartment($data);
    }
}
