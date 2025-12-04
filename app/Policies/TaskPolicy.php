<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool    { return $task->user_id === $user->id; }
    public function update(User $user, Task $task): bool  { return $task->user_id === $user->id; }
    public function delete(User $user, Task $task): bool  { return $task->user_id === $user->id; }
    public function restore(User $user, Task $task): bool { return $task->user_id === $user->id; }
    public function forceDelete(User $user, Task $task): bool { return false; } // منع الحذف النهائي
    public function create(User $user): bool              { return $user !== null; }
}
