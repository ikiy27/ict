<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Progress extends Model
{
    use HasFactory;
        use LogsActivity;

    protected $table = 'progress';

    protected $fillable = [
        'surat_permohonan_id',
        'progress_note',
        'progress_attachment',
    ];

    // Specify which attributes you want to log
    protected static $logAttributes = ['surat_permohonan_id', 'progress_note', 'progress_attachment',
    'created_by', 'created_at', 'updated_by', 'updated_at'];

    // Customize the log name if needed
    protected static $logName = 'progress';

    // Define the getActivitylogOptions method
    public function getActivitylogOptions(): LogOptions
    {
        return (new LogOptions())
        ->logAll()
        ->setDescriptionForEvent(fn(string $eventName) => "This progress has been {$eventName}");
    }

    // Optionally, customize the description of the log
    public function getDescriptionForEvent(string $eventName): string
    {
        return "This model has been {$eventName}";
    }

    // Automatically set created_by and updated_by
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_by = Auth::id(); // Set created_by to the logged-in user's ID
            $model->updated_by = Auth::id(); // Set updated_by to the logged-in user's ID
        });

        static::updating(function ($model) {
            $model->updated_by = Auth::id(); // Set updated_by to the logged-in user's ID
        });
    }

    // Define relationships if applicable (e.g., with users)
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function suratPermohonan()
    {
        return $this->belongsTo(SuratPermohonan::class);
    }

}
