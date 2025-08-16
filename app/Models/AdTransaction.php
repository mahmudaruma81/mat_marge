<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdTransaction extends Model
{
    use HasFactory;


    protected $fillable = ['ad_id', 'type', 'amount', 'note'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
