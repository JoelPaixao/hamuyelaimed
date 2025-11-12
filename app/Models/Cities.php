<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\State;

class Cities extends Model
{
    use SoftDeletes;

    protected $table = 'cities';
    protected $guarded = ['id'];

    /* protected $fillable = ['name', 'state_id']; */

    public function state()
    {
        return $this->belongsTo(State::class);
    }
    public function events()
    {
        return $this->hasMany(Event::class);
    }

}
