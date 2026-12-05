<?php

namespace App\Observers;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Events\TaskCreated;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        Log::info('task created', ['id' => $task->id, 'title' => $task->title]);
        TaskCreated::dispatch($task);
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
    {
        if($task->wasChanged('status')){
            Log::info('task status updated', ['task_id' => $task->id, 'old_status' => $task->getOriginal('status'),
                'new_status' => $task->status]);
        }
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        Log::info('task deleted', ['task' => $task]);
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        Log::info('task restored', ['task' => $task]);
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
