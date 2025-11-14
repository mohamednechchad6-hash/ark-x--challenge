<?php

namespace App\Repositories;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use PhpParser\Node\Expr\FuncCall;

class TaskRepository implements TaskRepositoryInterface
{

    public function getAll()
    {
        return Task::all();
    }

    public function getById($id)
    {
        return Task::findOrFail($id);
    }

    public function create(array $data, $userId)
    {

        $data['user_id'] = $userId;
        return Task::create($data);
    }
    public function update(array $data, $id)
    {
        $Task = Task::findOrFail($id);
        $Task->update($data);
        return $Task;
    }

    public function delete($id)
    {
        $Task = Task::findOrFail($id);
        return $Task->delete();
    }

    //

    /*  public function search(string $keyword)
    {
        return Task::where('name', 'LIKE', "%{$keyword}%")
            ->orWhere('email', 'LIKE', "%{$keyword}%")
            ->get();
    } */
}
