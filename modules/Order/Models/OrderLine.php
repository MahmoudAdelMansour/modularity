<?php
namespace Modules\Order\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Product\Models\Product;

/**
 * @property int $id
 * @property int|null $order_id
 * @property int|null $product_id
 * @property string|null $product_price_in_cents
 * @property string|null $quantity
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Modules\Order\Models\Order|null $order
 * @property-read Product|null $product
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereProductPriceInCents($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderLine withoutTrashed()
 * @mixin \Eloquent
 */
class OrderLine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_price_in_cents',
        'quantity',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
