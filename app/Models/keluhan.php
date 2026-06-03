<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class keluhan extends Model
{
    public function pelapor()
    {
        return $this->belongsTO(masyarakat::class);
    }
}
