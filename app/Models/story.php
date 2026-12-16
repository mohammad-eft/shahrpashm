<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class story extends Model
{
    protected $fillable = [
        'title',
        'summry',
        'path',
        'format',
        'main_story_id'
    ];  
    public function main_story(){
        return $this->belongsTo(main_story::class , 'main_story_id');
    } 
}
