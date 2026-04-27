<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'author_id',
        'users_id'
    ];

    public function order() {
        return $this->belongsTo(Order::class);
    }

}
