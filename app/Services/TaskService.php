<?php
namespace App\Services;

use App\Models\Task;

class TaskService
{
    public function create(array $data)
    {
        return Task::create($data);
    }

    public function update($id, array $data)
    {
        $task = Task::findorFail($id);
        $task ->update($data);

        return $task;
    }

    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return true;
    }
    
    public function toggle($id)
    {
        $task = Task::findorFail($id);

        $task->done = !$task->done;
        $task->save();
        return $task;
    }
}