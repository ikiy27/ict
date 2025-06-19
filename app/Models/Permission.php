<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Permission extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $table = 'permissions'; // Specify the table name if different from the model name

    protected $fillable = [
        'name',
    ];

    // Specify which attributes you want to log
    protected static $logAttributes = ['name'];

    // Customize the log name if needed
    protected static $logName = 'Akses';

    // Define the getActivitylogOptions method
    public function getActivitylogOptions(): LogOptions
    {
        return (new LogOptions())
        ->logAll()
        ->setDescriptionForEvent(fn(string $eventName) => "This record has been {$eventName}");
    }

    // Optionally, customize the description of the log
    public function getDescriptionForEvent(string $eventName): string
    {
        return "This model has been {$eventName}";
    }

    // // Automatically set created_by and updated_by
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($model) {
    //         $model->created_by = Auth::id(); // Set created_by to the logged-in user's ID
    //         $model->updated_by = Auth::id(); // Set updated_by to the logged-in user's ID
    //     });

    //     static::updating(function ($model) {
    //         $model->updated_by = Auth::id(); // Set updated_by to the logged-in user's ID
    //     });
    // }

    // // Define relationships if applicable (e.g., with users)
    // public function createdBy()
    // {
    //     return $this->belongsTo(User::class, 'created_by');
    // }

    // public function updatedBy()
    // {
    //     return $this->belongsTo(User::class, 'updated_by');
    // }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }

}
