<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class aboutUs extends Model
{
  protected $fillable=[
      'title',
      'description',
      'image',
      'image_title',
      'image_subtitle',
    ];
}
