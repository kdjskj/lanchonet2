<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Settings;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $settings = Settings::first();
        
        return view('frontend.checkout', compact('cart', 'total', 'settings'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_whatsapp' => 'required|string|max:255',
            'customer_address' => 'required|string',
            'customer_address_reference' => 'nullable|string|max:255',
            'payment_method' => 'required|string|max:255',
            'change_due' => 'nullable|numeric|min:0',
        ]);
        
        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio!');
        }
        
        // Calcular total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Criar pedido
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_whatsapp' => $request->customer_whatsapp,
            'customer_address' => $request->customer_address,
            'customer_address_reference' => $request->customer_address_reference,
            'payment_method' => $request->payment_method,
            'change_due' => $request->change_due,
            'total_price' => $total,
            'status' => 'pending',
        ]);
        
        // Criar itens do pedido
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'selected_flavors' => isset($item['variants']['flavor']) ? [$item['variants']['flavor']] : [],
                'selected_addons' => $item['variants']['addons'] ?? [],
                'selected_complements' => $item['variants']['complements'] ?? [],
                'selected_drinks' => $item['variants']['drinks'] ?? [],
                'observations' => $item['observations'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }
        
        // Limpar carrinho
        session()->forget('cart');
        
        return redirect()->route('checkout.success', $order->id);
    }
    
    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        $settings = Settings::first();
        
        return view('frontend.checkout-success', compact('order', 'settings'));
    }
}
