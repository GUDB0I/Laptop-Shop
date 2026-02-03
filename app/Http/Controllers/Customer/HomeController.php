<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with('product')->get();
        return view('customer.home.index', compact('categories'));
    }
        public function show(string $id){
        $product = Product::with('category')->findOrFail($id);
        return view('customer.home.show' ,compact('product'));
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

    // Nếu không nhập gì thì quay về trang chủ hoặc trả về trống
    if (empty($keyword)) {
        return redirect()->back()->with('message', 'Vui lòng nhập từ khóa tìm kiếm');
    }

    $products = Product::where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('description', 'like', '%' . $keyword . '%')
                        ->get();

    return view('customer.home.search', compact('products', 'keyword'));
    }

    // Liên hệ
    public function contact(){
        return view('customer.home.contact');
    }
}
