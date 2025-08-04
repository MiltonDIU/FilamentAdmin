<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class Task extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        // TODO: Implement getActivitylogOptions() method.
        return LogOptions::defaults()
            ->logAll()
//            ->logOnly(['id','name', 'email', 'sort_order'])
            ->setDescriptionForEvent(fn(string $eventName) => "User {$eventName}");
    }
    // Add this method to log IP address
    public function tapActivity(Activity $activity, string $eventName)
    {
        $activity->properties = $activity->properties->put('ip_address', request()->ip());
        $activity->properties = $activity->properties->put('user_agent', request()->userAgent());
    }

    protected static function boot()
    {
        parent::boot();

        // Automatically set created_by when creating a new task
        static::creating(function ($task) {
            if (empty($task->created_by)) {
                $task->created_by = auth()->id();
            }
        });
    }
    protected $fillable = [
        'project_id', 'title', 'description', 'status','priority', 'due_date', 'main_assignee_id', 'created_by'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function mainAssignee()
    {
        return $this->belongsTo(User::class, 'main_assignee_id');
    }

    public function assignedUsers()
    {
        return $this->belongsToMany(User::class)->withPivot('role', 'added_by')->withTimestamps();
    }

    public function notes()
    {
        return $this->hasMany(TaskNote::class);
    }

    public function helpRequests()
    {
        return $this->hasMany(HelpRequest::class);
    }

    public function dependencies()
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'task_id', 'depends_on_id');
    }
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'task_team')->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'task_user')->withPivot('role', 'added_by')->withTimestamps();
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
