<?php
namespace Modules\Shipment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Order\Models\Order;

class Shipment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'provider',
        'provider_shipment_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }


}
