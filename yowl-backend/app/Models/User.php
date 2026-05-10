<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @mixin IdeHelperUser
 */
/**
 * @OA\Schema(
 * schema="User",
 * type="object",
 * title="User Model",
 * description="Represents a user in the system.",
 * @OA\Property(property="id", type="integer", description="User ID"),
 * @OA\Property(property="pseudo", type="string", description="User's unique pseudo"),
 * @OA\Property(property="firstname", type="string", description="User's first name"),
 * @OA\Property(property="lastname", type="string", description="User's last name"),
 * @OA\Property(property="email", type="string", format="email", description="User's email address"),
 * @OA\Property(property="email_verified_at", type="string", format="date-time", description="Timestamp of email verification"),
 * @OA\Property(property="created_at", type="string", format="date-time", description="Creation timestamp"),
 * @OA\Property(property="updated_at", type="string", format="date-time", description="Last update timestamp")
 * )
 */
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'pseudo',
        'firstname',
        'lastname',
        'email',
        'phone',
        'password',
        'birth_date',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }


    public function votes()
    {
        return $this->hasMany(CommentVote::class);
    }

    public function commentReports()
    {
        $this->hasMany(CommentReport::class, 'repoerter_id');
    }

    public function warnings()
    {
        return $this->hasMany(UserWarning::class);
    }
}
