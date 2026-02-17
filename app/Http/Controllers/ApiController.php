<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\{Product, user_cart, Post, Profile};
use Illuminate\Validation\Rule;

class ApiController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $request->headers->set('Accept', 'application/json');

            return $next($request);
        });
    }

    public function products(Request $request){
        
        $products = Product::orderBy('id', 'DESC')->paginate(8);
        if(!empty($products)){
            foreach($products as $product){
                $image = $product->image;
                if(!is_null($image)){
                    $imageURL = asset('storage/image_uploads/'.$image);
                    $product->image = $imageURL;
                }
            }
        }

        return response()->json([
            'error' => false,
            'products' => $products
        ]);
    }

    public function productDetails($slug = null){

        if(!is_null($slug)){
            $product = Product::where('sku', $slug)->get()->first();
            $image = $product->image;
            if(!is_null($image)){
                $imageURL = asset('storage/image_uploads/'.$image);
                $product->image = $imageURL;
            }
            return response()->json([
                'error' => false,
                'product' => $product,
                'slug' => $slug
            ]);
        }
        else{
            return response()->json([
                'error' => true,
                'product' => []
            ]);    
        }
    }

    public function getProduct($product_id){
        return Product::where('id',$product_id)->get()->first();
    }

    public function createcart(Request $request){
        // Implementation for adding a product to the cart

        $validate = validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'cookie_id' => 'nullable|string',
            'product_price' => 'nullable'
        ]);
        if ($validate->fails()) {
            return response()->json(['error'=>true,'messages'=>$data->errors()->all()], 422);
        }

        $data = $validate->validated();
        if($request->product_price && !is_null($request->product_price)){
            $data['product_price'] = $request->product_price;
        }

        if($request->type && ($request->type == 'inc_qty' || $request->type == 'dec_qty')){
            $cart_pro_exist = user_cart::where(['user_id'=>$data['user_id'],'product_id'=>$data['product_id']])->count();
            if($cart_pro_exist == 0){
                return response()->json([
                    'error' => true,
                    'message' => 'invalid_cart_product',
                    'type' => $request->type
                ]);
            }
        }

        $user_cart = new user_cart;
        $isCreated = $user_cart->isCartCreatedForUser($data['product_id'], $data['user_id'], $data['cookie_id']);
        // echo '<pre>';print_r($isCreated);die();
        if($isCreated>0){
            $resultCart = $user_cart->where(['user_id'=>$data['user_id'],'product_id'=>$data['product_id']])->get()->first();
            $resultCart->quantity = $data['quantity'];
            $resultCart->save();
        }
        else{
           $resultCart = $user_cart->create($data);
        }

        $cartValues = $this->getCartTotalwithCount($data['user_id']);

        return response()->json([
            'error' => false,
            'message' => 'Product added to cart successfully',
            'quantity' => $user_cart->where('user_id', $data['user_id'])->where('product_id', $data['product_id'])->value('quantity'),
            'cart_count' => $cartValues['count'],
            'cart_total' => $cartValues['total'],
            'cart_id' => $resultCart->id,
        ]);
    }

    public function managecart(Request $request){
        // Implementation for managing cart items (increment/decrement quantity)
        $cart = $request->cart;
        $user_id = isset($cart['user_id']) && !is_null($cart['user_id']) ? $cart['user_id'] : null;

        if(isset($cart['type']) && $cart['type'] == 'remove'){
            user_cart::where(['cookie_id' => $cart['id'],'product_id'=>$cart['product_id']])->delete();
            return response()->json([
                'error' => false,
                'message' => 'Cart removed successfully',
            ]);
        }
        
        if(isset($cart['type']) && ($cart['type'] == 'increase' || $cart['type'] == 'decrease')){
            $data = [
                'cookie_id' => $cart['id'],
                'user_id' => $user_id,
                'product_id' => $cart['product_id'],
                'quantity' => $cart['qty'],
            ];
        }
        else{
            $data = [
                'cookie_id' => $cart['id'],
                'user_id' => $user_id,
                'product_id' => $cart['product_id'],
                'product_price' => $cart['price'],
                'quantity' => $cart['qty'],
            ];
        }

        $user_cart = new user_cart;
        $isCreated = $user_cart->isCartCreatedForUser($data['product_id'], $user_id, $data['cookie_id']);
        if($isCreated>0){

            $where = ['product_id' => $data['product_id']];
            if (!is_null($user_id)) {
                $where['user_id'] = $user_id;
            } elseif (!is_null($data['cookie_id'])) {
                $where['cookie_id'] = $data['cookie_id'];
            }

            $resultCart = $user_cart->where($where)->get()->first();
            $resultCart->quantity = $data['quantity'];
            $resultCart->save();
        }
        else{
           $resultCart = $user_cart->create($data);
        }

        return response()->json([
            'error' => false,
            'message' => 'Cart updated successfully'
        ]);
    }

    public function handleCart(Request $request){

        $message = 'Cart updated successfully';
        $user_id = null;
        if($request->has('user_id')){
            if(!is_null($request->user_id)){
                $user_id = $request->user_id;
            }
        }

        $cart_id = null;
        if($request->has('cookie_id')){
            if(!is_null($request->cookie_id)){
                $cart_id = $request->cookie_id;
            }
        }

        if($request->type == 'remove'){
            user_cart::where(['id' => $request->id])->delete();
            $message = 'Cart removed successfully';
        }

        if($request->type == 'increase' || $request->type == 'decrease'){
            user_cart::where(['id' => $request->id])->update(['quantity'=>$request->quantity]);
        }

        if($request->type == 'add_to_cart'){

            $user_cart = new user_cart;
            $isCreated = $user_cart->isCartCreatedForUser($request->product_id, $user_id, $cart_id);
            if($isCreated>0){
    
                $where = ['product_id' => $request->product_id];
                if (!is_null($user_id)) {
                    $where['user_id'] = $user_id;
                }
                if (!is_null($cart_id)) {
                    $where['cookie_id'] = $cart_id;
                }
    
                $resultCart = $user_cart->where($where)->get()->first();
                $resultCart->quantity = $request->quantity + 1;
                $resultCart->save();
            }
            else{
               $resultCart = $user_cart->create([
                'cookie_id' => $cart_id,
                'user_id' => $user_id,
                'product_id' => $request->product_id,
                'product_price' => $request->product_price,
                'quantity' => $request->quantity
               ]);
            }
        }


        $cartValues = $this->getCartTotalwithCount($request->user_id);

        return response()->json([
            'error' => false,
            'message' => $message,
            'cart_count' => $cartValues['count'],
            'cart_total' => $cartValues['total'],
            'data' => isset($resultCart) ? $resultCart : []
        ]);        

    }

    public function getCartCount(Request $request){
        $uid = $request->user_id;
        // Implementation for getting cart count
        $cart_count = user_cart::where('user_id', $uid)->count();
        return response()->json([
            'error' => false,
            'cart_count' => $cart_count
        ]);
    }

    public function getCartItems(Request $request){
        $uid = $request->user_id;
        // Implementation for getting cart items
        $cart_items = user_cart::where('user_id', $uid)->get();
        return response()->json([
            'error' => false,
            'cart_items' => $cart_items
        ]);
    }

    public function getUserCart(Request $request)
    {
        $data = [];
        $user_id = $request->user_id;
        $carts = user_cart::with('products')
            ->where('user_id', $user_id)
            ->get();
        if(!empty($carts)){
            // $carts = $carts->toArray();
            // echo '<pre>';
            // print_r($carts);
            // echo '</pre>';

            foreach($carts as $cart){
                $image = $cart->products->image;
                if(!is_null($image)){
                    $image = asset('storage/image_uploads/'.$cart->products->image);
                }
                
                $productPrice = $cart->product_price;
                $productPriceNew = $productPrice;
                // if($cart->products->discount_status == 'yes'){
                    if($cart->products->discount_status == 'yes' && $cart->products->discount_type == 'fixed'){
                        $productPriceNew = $cart->products->discount_value;
                    }
                    elseif($cart->products->discount_status == 'yes' && $cart->products->discount_type == 'percentage'){
                        $calcPrice = ($cart->products->price * $cart->products->discount_value) / 100;
                        $productPriceNew = $cart->products->price - $calcPrice;
                    }
                    else{
                        $productPriceNew = $cart->products->price;
                    }
                // }
                if($productPrice!=$productPriceNew){
                    user_cart::where('id', $cart->id)->update(['product_price'=>$productPriceNew]);
                }

                $data[] = [
                    'id' => $cart->cookie_id,
                    'cart_id' => $cart->id,
                    'user_id' => $cart->user_id,
                    'product_id' => $cart->product_id,
                    'name' => $cart->products->name,
                    'slug' => $cart->products->sku,
                    // 'price' => $cart->products->price,
                    'price' => $productPrice,
                    'qty' => $cart->quantity,
                    'image' => $image
                ];
            }
        }
        return response()->json([
            'error' => false,
            'data' => $data
        ]);
    }

    public function getCartTotalwithCount($user_id){
        $total = 0;
        $count = 0;
        $fullCart = user_cart::where('user_id', $user_id)->get();
        if(!is_null($fullCart)){
            $count = count($fullCart);
            foreach($fullCart as $ucart){
                $total+= ($ucart->quantity * $ucart->product_price);
            }
        }
        return ['count'=>$count,'total'=>$total];
    }

    public function removeCart(Request $request){
        $cart_id = $request->cart_id;
        $user_id = $request->user_id;
        $product_id = $request->product_id;
        user_cart::where('id', $cart_id)->delete();

        // $cart_items_count = user_cart::where('user_id', $user_id)->count();

        $cartData = $this->getCartTotalwithCount($user_id);
        
        $product_data = $this->getProduct($product_id);
        $message = 'Successfully removed this item from your cart';
        if(!is_null($product_data)){
            $message = 'Successfully removed '.$product_data->name.' from your cart';
        }
        
        return response()->json([
            'error' => false,
            'message' => $message,
            'cart_count' => $cartData['count'],
            'cart_total' => $cartData['total']
        ]);
    }

    public function checkCartProductExist(Request $request){
        $user_id = $request->user_id;
        $product_id = $request->product_id;
        $cart_id = null;
        if($request->has('cart_id')){
            if(!is_null($request->cart_id)){
                $cart_id = $request->cart_id;
            }
        }

        $user_cart = new user_cart;
        $isCreated = $user_cart->isCartCreatedForUser($product_id, $user_id, $cart_id);
        if($isCreated>0){
            $cartExist = true;
        }
        else{
            $cartExist = false;
        }
        return response()->json([
            'error' => false,
            'cartExist' => $cartExist
        ]);

    }

    public function getPosts(Request $request){

        $offset = $request->offset ?? 0;
        $limit = $request->limit ?? 5;

        $posts = Post::latest()
             ->offset($offset)
             ->limit($limit)
             ->get();

        // Calculate new offset
        $nextOffset = $offset + $limit;

        $hasMore = Post::count() > $nextOffset;

        return response()->json([
            'error' => false,
            'posts' => $posts,
            'next_offset' => $nextOffset,
            'limit' => $limit,
            'hasMore' => $hasMore
        ]); 
    }
    
    public function userProfile($user_id){
        $user_profile = [];
        $profile = Profile::where('user_id', $user_id)->get();
        if(!is_null($profile)){
            $user_profile = $profile->first();
        }
        return response()->json([
            'error' => false,
            'data' => $user_profile
        ]);
    }

    public function updateProfile(Request $request){
        $validatedData = $request->validate([
            'mobile_number' => [
                'required',
                'numeric',
                'regex:/^\d{10}$/',
                Rule::unique('profiles', 'mobile_number')->ignore($request->user_id, 'user_id')
            ],
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string'
        ]);

        Profile::updateOrCreate(
            ['user_id' => $request->user_id], // Search condition
            $validatedData
        );

        return response()->json([
            'error' => false,
            // 'data' => $validatedData,
            'message' => 'Profile updated sucessfully'
        ]); 
    }

    public function validateCart(Request $request){
        
        $msgDefault = 'Invalid cart products. Please return to the cart page and try again.';
        
        if($request->has('items') && $request->filled('items')){
            
            $items = $request->items;
            // echo '<pre>';
            // print_r($items);
            // echo '</pre>';
            
            foreach($items as $item){
                $product_id = $item['product_id'];
                $price = $item['price'];
                $isValidPrice = Product::where(['id' => $product_id, 'price' => $price])->exists();
                if($isValidPrice === false)
                {
                    return response()->json(['error' => true,'message' => $msgDefault]);
                }   
            }
        }
        else{
            return response()->json(['error' => true,'message' => $msgDefault]);
        }

        return response()->json(['error' => false,'message' => 'Continue to checkout...']);
    }
}
