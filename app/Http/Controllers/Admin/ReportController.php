<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index()
    {
       // Tổng hàng tồn
        $totalStock = Product::sum('stock_quantity');

        // Tổng hàng đã bán
        $totalSold = Product::sum('sold_quantity');

        // Tổng doanh thu ước tính
        $revenue = Product::sum(\DB::raw('price * sold_quantity'));

        return view('admin.reports.index', compact('totalStock', 'totalSold', 'revenue'));
    }
}
