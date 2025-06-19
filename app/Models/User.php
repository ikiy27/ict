<?php

namespace App\Models;

//use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
// use Serializable; 
use Illuminate\Support\Facades\Log;
// use Spatie\Permission\Traits\HasRoles; // Import the HasRoles trait
// use Spatie\Permission\Models\Role;
use App\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;//, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        'name',
        'username',
        'password',
        'role_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function peranan()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // public function hasRoleById()
    // {
    //     return $this->roles()->where('role_id', 'id')->exists();
    // }

    // public function getUserRole($userId)
    // {
    //     // Find the user by ID
    //     $user = User::find($userId);
        
    //     // Check if the user exists
    //     if (!$user) {
    //         return response()->json(['error' => 'User not found'], 404);
    //     }

    //     // Get all role names
    //     $roleNames = $user->getRoleNames(); // This returns a collection of role names

    //     // If you only need the first role name
    //     $firstRoleName = $roleNames->first();

    //     return response()->json([
    //         'user' => $user,
    //         'first_role_name' => $firstRoleName,
    //         'all_role_names' => $roleNames,
    //     ]);
    // }

}
