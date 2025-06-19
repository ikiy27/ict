<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;


class PerananAkses extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $table = 'peranan_akses'; // Specify the table name if different from the model name

    protected $fillable = [
        'role_id',
        'permission_id',
        'action_id'
    ];

    // Specify which attributes you want to log
    protected static $logAttributes = ['role_id', 'permission_id'];

    // Customize the log name if needed
    protected static $logName = 'Akses Peranan';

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

}
