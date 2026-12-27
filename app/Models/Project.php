<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasUlids;

    protected $fillable = ['name', 'client', 'type', 'status', 'phase', 'progress', 'health', 'start', 'due', 'budget', 'spent', 'lead', 'team', 'stack', 'tasks', 'priority'];

    protected $casts = ['team' => 'array', 'stack' => 'array', 'tasks' => 'array'];

    /** The shape the console scripts expect. Without $full, budgets and staffing stay out. */
    public function toConsole(bool $full = true): array
    {
        $row = ['id' => $this->id] + $this->only($this->fillable);
        $row = array_merge($row, ['team' => $this->team ?? [], 'stack' => $this->stack ?? [], 'budget' => $this->budget ?? 0, 'spent' => $this->spent ?? 0]);
        if ($this->tasks === null) {
            unset($row['tasks']); // the page builds a starting checklist
        }

        return $full ? $row : array_merge($row, ['budget' => 0, 'spent' => 0, 'team' => [], 'stack' => [], 'tasks' => [], 'lead' => null]);
    }
}
