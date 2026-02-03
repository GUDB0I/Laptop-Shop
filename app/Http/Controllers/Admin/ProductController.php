<?php
namespace App\Http\Controllers\Admin;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Hiển thị danh sách sản phẩm 
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '-' . $file->getClientOriginalName();
            $imagePath = $file->storeAs('images', $filename, 'public');
        }

        Product::create([
            'category_id'     => $request->category_id,
            'name'            => $request->name,
            'price'           => $request->price,
            'description'     => $request->description,
            'stock_quantity'  => $request->stock_quantity,
            'sold_quantity'   => 0,
            'image'           => $imagePath ?? null,
        ]);
        return redirect()->route('product.index')->with('message', 'Tạo sản phẩm mới thành công');
    }

    
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product.update', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Nếu có ảnh mới, xóa ảnh cũ (nếu có)
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            // Lưu ảnh mới
            $file = $request->file('image');
            $filename = time() . '-' . $file->getClientOriginalName();
            $imagePath = $file->storeAs('images', $filename, 'public');

            }
        }
        // Cập nhật thông tin sản phẩm
        $product->update([
            'category_id'    => $request->category_id,
            'name'           => $request->name,
            'price'          => $request->price,
            'description'    => $request->description,
            'stock_quantity' => $request->stock_quantity,
            'image'          => $imagePath,
        ]);

        return redirect()->route('product.index')->with('message', 'Cập nhật sản phẩm thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $products = Product::findOrFail($id);
        Storage::delete($products->image);
        $products->delete();
        return redirect()->route('product.index')->with('message', 'Xóa sản phẩm thành công');
    }
}
