<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use HasFactory,SoftDeletes;
        protected $fillable = ['title_en','title_ar'];
        public function areas(){
            return $this->hasMany(Area::class);
        }
        public function properties()
        {
            return $this->hasMany(Property::class, 'cities_id');
        }
}
