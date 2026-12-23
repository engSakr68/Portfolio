<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProfile extends Model
{
    protected $fillable = ['photo', 'avatar', 'previous_photo', 'previous_avatar'];
}
