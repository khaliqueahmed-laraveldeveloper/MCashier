<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Invoice;
use Laravel\Cashier\Subscription;

class Plan extends Model
{
    protected $fillable = [
        'business_id',
        'name',
        'price',
        'description',
    ];
    //one plan belongs to one business
    public function business(){
        return $this->belongsTo(Business::class);
    }
    public function subscriptions(){
        return $this->hasMany(\Laravel\Cashier\Subscription::class, 'stripe_price', 'stripe_id');

    }
    public function invoices(){
        return $this->hasMany(Invoice::class);
    }
}
