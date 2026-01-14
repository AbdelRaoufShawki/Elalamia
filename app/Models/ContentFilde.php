<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Filde;

class ContentFilde extends Model
{
    use HasFactory;


 protected $casts = [
    'title' => 'array',
    'description' => 'array',
];


 public function filde()
    {
        return $this->belongsTo(Filde::class, 'filde_id');
    }
}
