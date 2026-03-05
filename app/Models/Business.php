<?php

namespace App\Models;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Invoice;
use Laravel\Cashier\Subscription;

class Business extends Model
{
    protected $filable = [
        'user_id',
        'name',
        'address',
        'phone',
    ];
    //one business belongs to one user
    public function user(){
        return $this->belongsTo(User::class);
    }
    //one business may contain many plans
    public function plans(){
        return $this->hasMany(Plan::class);
    }
    // //one business may contain many subscriptions
    // public function subscriptions(){
    //     return $this->hasMany(Subscription::class);
    // }
    //one business may contain many invoices through subscriptions
    public function invoices(){
        return $this->hasManyThrough(Invoice::class,Subscription::class);
    }
    //one business may contain many subscriptions
    public function subscriptions(){
        return $this->hasManyThrough(Subscription::class, Plan::class);
    }
}
