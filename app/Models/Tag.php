<?php

namespace App\Models;

use App\Models\product;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    public $timestamps = false;
    protected $fillable = [
       'name'
    ];
    
    public function products(){
        return $this->belongsToMany(Product::class);
    }
}
