<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropertyFeature extends Model
{
    use HasFactory,SoftDeletes;
    protected $fillable = ['property_id','feature_id'];


    public function feature(){

        return $this->belongsTo(Feature::class);


    }


}
