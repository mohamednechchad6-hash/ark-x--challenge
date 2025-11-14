<?php

namespace App\Services;

use App\Interfaces\TaskRepositoryInterface;

class TaskServices
{
    protected $repository;

    public function __construct(TaskRepositoryInterface $repository)
    {

        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function getById($id)
    {
        return $this->repository->getById($id);
    }

    public function create($data, $userId)
    {
        return $this->repository->create($data, $userId);
    }

    public function update($id, $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
