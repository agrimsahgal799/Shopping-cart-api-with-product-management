<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('id', 'DESC')->paginate(8);
        // $products = Product::orderBy('id', 'DESC')->simplePaginate(8);
        // dd($products);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity_status' => 'required|in:yes,no',
            'stock_quantity' => 'nullable|required_if:quantity_status,yes|integer|min:0',
            'is_active' => 'required|in:yes,no',
            'discount_status' => 'required|in:yes,no',
            'discount_type' => 'nullable|required_if:discount_status,yes|in:fixed,percentage',
            'discount_value' => 'nullable|required_if:discount_status,yes|numeric|min:0',
        ]);

        $validatedData['stock_quantity'] = $validatedData['quantity_status'] == 'yes' ? $validatedData['stock_quantity'] : 0;

        $uniqueSKU = $this->generateUniqueSKU($validatedData['name']);
        // echo $uniqueSKU;
        $validatedData['sku'] = $uniqueSKU;

        if($request->has('file')){
            $request->validate([
                'file' => 'file|mimes:jpg,jpeg,png,webp'
            ]);
            $file = $request->file('file');
            $filename = $this->productImage($file,'create');
            if($filename){
                $validatedData['image'] = $filename;
            }
        }

        // echo '<pre>';print_r($validatedData);echo '</pre>';die();
        Product::create($validatedData);
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::where('id', $id)->get()->first();
        return view('admin.products.edit', compact('product'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // dd($request->all());
        $product_id = decrypt_data($request->product_id);
        
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => [
                'required',
                'string',
                Rule::unique('products', 'sku')->ignore($product_id)
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity_status' => 'required|in:yes,no',
            'stock_quantity' => 'nullable|required_if:quantity_status,yes|integer|min:0',
            'is_active' => 'required|in:yes,no',
            'discount_status' => 'required|in:yes,no',
            'discount_type' => 'nullable|required_if:discount_status,yes|in:fixed,percentage',
            'discount_value' => 'nullable|required_if:discount_status,yes|numeric|min:0',
        ]);

        $validatedData['discount_type'] = $validatedData['discount_status'] == 'yes' ? $validatedData['discount_type'] : null;
        $validatedData['discount_value'] = $validatedData['discount_status'] == 'yes' ? $validatedData['discount_value'] : null;
        $validatedData['stock_quantity'] = $validatedData['quantity_status'] == 'yes' ? $validatedData['stock_quantity'] : 0;

        $remove = isset($request->remove_image) && $request->remove_image == 'true' ? true : false;
        if($request->has('file')){
            $request->validate([
                'file' => 'file|mimes:jpg,jpeg,png,webp'
            ]);
            $file = $request->file('file');
            
            $filename = $this->productImage($file,'update',$remove,$product_id);
            if($filename){
                $validatedData['image'] = $filename;
            }
        }

        if($remove){
            $this->removeUploadedImg($product_id);
            $validatedData['image'] = null;
        }

        // echo '<pre>';print_r($validatedData);// echo '</pre>';// die();
        Product::where('id', $product_id)->update($validatedData);
        return redirect()->route('admin.products.index')->with('success', 'Product <strong>'.e($validatedData['name']).'</strong> updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }

    public function generateUniqueSKU($pname = ''){

        if($pname === '') return '';

        $words = explode(" ", $pname);
        if(count($words) >= 1){
            $initials = strtolower(implode("-", $words)); 
        }else{
            $initials = strtolower($words[0]);
        }

        $sku = $initials.'-' . strtolower(bin2hex(random_bytes(4)));
        while (Product::where('sku', $sku)->exists()) {
            $sku = $initials.'-' . strtolower(bin2hex(random_bytes(4)));
        }
        return $sku;
    }

    public function productImage($fileObj = null,$type = null,$remove=false,$product_id = null)
    {
        if(!is_null($fileObj) && !is_null($type)){
            
            $name =  pathinfo($fileObj->getClientOriginalName(), PATHINFO_FILENAME);
            $slug = Str::slug($name);
            $filename = $slug . '-' . time() . '.' . $fileObj->getClientOriginalExtension();
            
            if($type == 'update'){
                $this->removeUploadedImg($product_id);
            }

            if(!$remove){
                $fileObj->storeAs('image_uploads',$filename,'public');
                return $filename;
            }
            else{
                return false;
            }

        }
        return false;
    }

    public function removeUploadedImg($product_id) {
        $product = Product::where('id',$product_id)->get()->first();
        if(!is_null($product->image)){
            $path = 'image_uploads/' . $product->image;
            if(Storage::disk('public')->exists($path)){
                Storage::disk('public')->delete($path);
            }
        }
        return true;
    }
}
