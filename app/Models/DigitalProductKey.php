<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\PreventDemoModeChanges;

class DigitalProductKey extends Model
{
   // use PreventDemoModeChanges;

   protected $fillable = [
    'key_values'
   ];
     protected $casts = ['key_values'=>'object'];

    public function product(){
    	return $this->belongsTo(Product::class);
    }
}
