<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

class Team extends Model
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
    protected $fillable = ['name', 'created_by'];
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
    public function tasks()
    {
        return $this->belongsToMany(Task::class);
    }

}
