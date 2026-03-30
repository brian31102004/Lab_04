<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{

    // Hiển thị danh sách sản phẩm
    public function index()
    {
        $products = DB::table('products')->get();
        return view('products.index', compact('products'));
    }

    // Hiển thị form thêm
    public function create()
    {
        return view('products.create');
    }

    // Lưu sản phẩm
    public function store(Request $request)
    {
        DB::table('products')->insert([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity
        ]);

        return redirect('/products');
    }

    // Xóa sản phẩm
    public function delete($id)
    {
        DB::table('products')->where('id',$id)->delete();

        return redirect('/products');
    }

}