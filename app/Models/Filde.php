<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ContentFilde;

class Filde extends Model
{
    use HasFactory;


    protected $casts = [
    'title' => 'array',
    'details' => 'array',
];



    public function content()
    {
        return $this->hasMany(ContentFilde::class, 'filde_id');
    }

}
