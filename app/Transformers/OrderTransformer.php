<?php

namespace App\Transformers;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use League\Fractal\Resource\Item;
use League\Fractal\Resource\Primitive;
use League\Fractal\TransformerAbstract;

class OrderTransformer extends TransformerAbstract
{
    /**
     * List of resources possible to include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'product'
    ];

    /**
     * A Fractal transformer.
     *
     * @param Order $order
     * @return array
     */
    public function transform(Order $order)
    {
        return [
            'id' => $order->id,
            'operation_number' => '#' . $order->id,
            'name' => $order->name,
            'phone' => $order->phone,
            'product_id' => $order->product_id,
            'delivery_address' => $order->delivery_address,
            'lat' => $order->lat,
            'long' => $order->long,
            'notes' => $order->notes,
            'quantity' => $order->quantity,
            'status' => $order->status->value,
            'status_text' => __('aks.order_status.' . $order->status->value),
            'total_amount' => $order->total_amount,
            'payment_receipt' => $order->payment_receipt ? Storage::disk('public')->url($order->payment_receipt) : null,
            'date' => $order->created_at->translatedFormat('d/m/Y'),
            'time' => $order->created_at->translatedFormat('h:i A'),
            'created_at' => $order->created_at->toDateTimeString(),
        ];
    }

    /**
     * Include product data
     *
     * @param Order $order
     * @return Item|Primitive
     */
    public function includeProduct(Order $order)
    {
        return $order->product
            ? $this->item($order->product, function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'image' => $product->image ? \Illuminate\Support\Facades\Storage::disk('public')->url($product->image) : null,
                ];
            })
            : $this->primitive(null);
    }
}

