<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
class CreateTaskInteractive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:create-interactive';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $data = [
            'title' => $this->ask('Enter task title'),
            'description' => $this->ask('Enter task description') ?: null,
            'project_id' => $this->ask('Enter project ID'),
            'author_id' => $this->ask('author ID'),
            'assigned_to' => $this->ask('Enter assigned to ID') ?: null,
            'due_date' => $this->ask('Enter due date') ?: null,
            'status' => $this->choice('Enter task status', ['new', 'in_progress', 'done'], 0),
        ];

        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|integer|exists:projects,id',
            'author_id' => 'required|integer|exists:users,id',
            'assigned_to' => 'nullable|integer|exists:users,id',
            'due_date' => 'nullable|date',
            'status' => 'required|string|in:new,in_progress,done',
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed. Please try again.');
            return self::FAILURE;
        }

        if (! $this->confirm('Do you want to create this task?')) {
            $this->warn('Task creation cancelled.');
            return self::SUCCESS;
        }

        $task = Task::create($validator->validated());

        $this->info('Task created successfully.' . $task->id);

        return self::SUCCESS;
    }
}
