<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdImpression extends Model
{
    use HasFactory;

    protected $fillable = ['ad_id', 'viewer_ip', 'user_agent'];

    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
