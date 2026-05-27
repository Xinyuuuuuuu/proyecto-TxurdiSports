<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Championship extends Model
{
    /** @use HasFactory<\Database\Factories\ChampionshipFactory> */
    use HasFactory;

    protected $fillable =['name', 'sport', 'start_date', 'end_date', 'location'];

    public function teams():BelongsToMany 
    {
        return $this->belongsToMany(Team::class) 
        ->withPivot('position','status') //atributo extra PIVOT 
        ->withTimestamps();
    }
}
