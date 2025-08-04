<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class Project extends Model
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
    protected $fillable = [
        'name', 'description', 'start_date', 'end_date', 'status', 'created_by'
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'project_team')->withTimestamps();
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
