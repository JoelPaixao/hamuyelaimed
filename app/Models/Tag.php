<?php

namespace App\Models;

use App\Models\News;
use App\Models\FootballMatch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Tag extends Model
{
    //
    use SoftDeletes;

    protected $table = "tags";

    protected $guarded = ['id'];
    
    /* protected $fillable = [
        "name",
        "description",
    ]; */

    /* função para criar o relacionamento N:N entre notícias e tags */
    public function news()
    {
        return $this->belongsToMany(News::class, 'news_tags');
    }

    public function footballmatch()
    {
        return $this->belongsToMany(FootballMatch::class, 'match_tags');
    }
}
