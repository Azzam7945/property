<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;
    const STATUS_PENDING=1;
    const STATUS_ACCEPT=2;
    const STATUS_REJECT=3;
    protected $fillable = [
        'user_id',
        'plan_id',
        'status_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
    public function status()
    {
        return $this->belongsTo(Status::class);
    }


   /* public function scopeActive($query)
{
    return $query->where('status_id', self::STATUS_ACCEPT)
                 ->whereDate('created_at', '>=', now()->subMonth()->endOfDay());
}

public function markAsExpired()
{
    $this->status_id = self::STATUS_REJECT;
    $this->save();
}*/



}
