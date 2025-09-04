<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    const STATUS_PENDING=1;
    const STATUS_ACCEPT=2;
    const STATUS_REJECT=3;
    protected $fillable = [
        'user_id',
        'status_id',
        'address',
        'cities_id',
        'area_id',
        'category_id',
        'views_count',
        'size',
        'type',
        'num_bedrooms',
        'num_bathrooms',
        'description',
        'price',
        'cancel_reason',
        'latitude',
        'longitude'
    ];

    public function media(){

        return $this->hasMany(PropertyMedia::class);
    }
    public function category(){

        return $this->belongsTo(PropertyCategory::class);
    }
    public function features(){

        return $this->belongsToMany(Feature::class,'property_features','property_id','feature_id');

    }

    public function user(){

        return $this->belongsTo(User::class);
    }

    public function status(){

        return $this->belongsTo(Status::class);
    }
    public function city(){
        return $this->belongsTo(City::class,'cities_id');
    }
    public function area(){
        return $this->belongsTo(Area::class);
    }


    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }


    
        public function getTypeAttribute($value){
            if($value == 1){
                return [
                    'title_en'=>'Rent',
                    'title_ar'=>'أجار'
                ];
            }

           elseif($value == 2){


                return [

                  'title_en'=>'Buy',

                  'title_ar'=>'بيع'
                ];
            }
        }

}
