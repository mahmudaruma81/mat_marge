<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpCenterCategory extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function questions(){
        return $this->hasMany(HelpCenter::class);
    }
}
