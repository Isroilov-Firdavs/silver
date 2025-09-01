<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'senderPhone',
        'postTypeId',
        'senderRegionId',
        'senderCityId',
        'senderBranchId',
        'senderAddress',
        'weight',
        'senderReal',
        'senderData',
        'receiverDelivery',
        'receiverPhone',
        'receiverPhone1',
        'receiver',
        'receiverRegionId',
        'receiverCityId',
        'receiverBranchId',
        'receiverAddress',
        'receiverReal',
        'price',
        'receiverData',
    ];

}
