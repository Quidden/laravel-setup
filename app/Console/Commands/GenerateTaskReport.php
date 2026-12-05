<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:report {--project_id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle() : int
    {
        $protectedId = $this->option('project_id');

        $query = Task::query();

        if ($protectedId !== null) {
            $query->where('project_id', $protectedId);
        }

        $tasks = $query->get([
            'id',
            'title',
            'status',
            'due_date'
        ]);

        if ($tasks->isEmpty()) {
            $this->warn('No tasks found.');
            return self::SUCCESS;
        }

        $this->info('Task count {' . $tasks->count() . '}');

        $this->table(['ID', 'Title', 'Status', 'Due Date'], $tasks->map(fn(Task $task) => [
            $task->id,
            $task->title,
            $task->status,
            $task->due_date ?? 'not exist'
        ])->all());

        return self::SUCCESS;
    }
}
