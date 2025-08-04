<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class TaskNote extends Model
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
            if (empty($task->user_id)) {
                $task->user_id = auth()->id();
            }
        });
    }
    protected $fillable = ['task_id', 'user_id', 'note'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
