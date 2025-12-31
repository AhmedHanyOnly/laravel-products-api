<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{

    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ], [
            'product_id.required' => 'معرف المنتج مطلوب',
            'product_id.exists' => 'المنتج غير موجود',
            'quantity.required' => 'الكمية مطلوبة',
            'quantity.integer' => 'الكمية يجب أن تكون رقم صحيح',
            'quantity.min' => 'الكمية يجب أن تكون على الأقل 1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::find($request->product_id);

        if ($product->quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'الكمية المطلوبة غير متوفرة في المخزون',
                'available_quantity' => $product->quantity
            ], 400);
        }

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;

            if ($product->quantity < $newQuantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'الكمية الإجمالية المطلوبة غير متوفرة في المخزون',
                    'available_quantity' => $product->quantity,
                    'current_cart_quantity' => $cartItem->quantity
                ], 400);
            }

            $cartItem->update([
                'quantity' => $newQuantity
            ]);

            $message = 'تم تحديث كمية المنتج في السلة';
        } else {
            $cartItem = Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);

            $message = 'تم إضافة المنتج إلى السلة بنجاح';
        }

        $cartItem->load('product');

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $cartItem
        ], 200);
    }


    public function getCart()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $totalItems = $cartItems->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'تم جلب السلة بنجاح',
            'data' => [
                'cart_items' => $cartItems,
                'summary' => [
                    'total_items' => $totalItems,
                    'total_price' => number_format($total, 2),
                    'currency' => 'ريال'
                ]
            ]
        ], 200);
    }


    public function updateCartItem(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ], [
            'quantity.required' => 'الكمية مطلوبة',
            'quantity.integer' => 'الكمية يجب أن تكون رقم صحيح',
            'quantity.min' => 'الكمية يجب أن تكون على الأقل 1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $validator->errors()
            ], 422);
        }

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('id', $id)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود في السلة'
            ], 404);
        }

        $product = $cartItem->product;

        if ($product->quantity < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'الكمية المطلوبة غير متوفرة في المخزون',
                'available_quantity' => $product->quantity
            ], 400);
        }

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        $cartItem->load('product');

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الكمية بنجاح',
            'data' => $cartItem
        ], 200);
    }


    public function removeFromCart($id)
    {
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('id', $id)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود في السلة'
            ], 404);
        }

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج من السلة بنجاح'
        ], 200);
    }


    public function clearCart()
    {
        Cart::where('user_id', auth()->id())->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تفريغ السلة بنجاح'
        ], 200);
    }
}
