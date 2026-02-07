<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products=Product::get();
        return view('index',compact('products'));
    }
    public function create(){
        return view('create');
    }
    public function store(StoreProductRequest $request){
        $validate=$request->validated();
        Product::create([
            'name'=>[
                'en'=>$validate['name']['en'],
                'ar'=>$validate['name']['ar'],
            ],
            'description'=>[
                'en'=>$validate['description']['en'],
                'ar'=>$validate['description']['ar'],
            ],
            'pice'=>$validate['price'],
        ]);
        return redirect()->back()->with(
            'success',
            'Product created successfully',
        );
    }

}
