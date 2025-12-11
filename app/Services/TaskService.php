<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskService   
{
    public function getAll()
    {
        return Task::where('user_id', Auth::id())->latest()->get();
    }

    public function create(array $data)
    {
        $data['user_id'] = Auth::id();
        return Task::create($data);
    }

    public function update(Task $task, array $data)
    {
        $this->authorize($task);
        $task->update($data);
        return $task;
    }

    public function delete(Task $task)
    {
        $this->authorize($task);
        return $task->delete();
    }

    public function authorize(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
    }
}
