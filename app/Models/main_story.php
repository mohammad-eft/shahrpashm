<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class main_story extends Model
{
       protected $fillable = [
        'title',
        'summry',
        'img'
    ];   
    public function story(){
        return $this->hasMany(story::class , 'main_story_id');
    }
}
