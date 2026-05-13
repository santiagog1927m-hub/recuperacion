<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soldier extends Model
{
    use HasFactory;

     public function army_corp (){
        return $this->belongsTo(Armycorp::class);
    }
    public function quarter (){
        return $this->belongsTo(Quarter::class);
    }
    public function companie (){
        return $this->belongsTo(Companie::class);
    }
    public function services (){
        return $this->belongsToMany(Service::class);
    }
}

     

