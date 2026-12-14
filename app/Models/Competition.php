<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_id',
        'name',
        'country',
    ];

    public function games()
    {
        return $this->hasMany(Game::class, 'competition_id');
    }

    public function predictions()
    {
        return $this->hasManyThrough(Prediction::class, Game::class);
    }
}
