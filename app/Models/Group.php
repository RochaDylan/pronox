<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'visibility',
        'invitation_code',
        'competition_id',
        'created_by',
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class, 'competition_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'group_users')->withPivot('role', 'points');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function rank(int $points): int
    {
        return $this->users()->wherePivot('points', '>', $points)->count() + 1;
    }
}
