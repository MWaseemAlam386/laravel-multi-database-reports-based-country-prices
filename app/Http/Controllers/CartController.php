<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\ReportService;

class CartController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function showCart()
    {
        // Fetch the user's cart items
        $user = Auth::user();
    
        // Retrieve the cart items for the user
        $cartItems = Cart::where('user_id', $user->id)->get();
    
        // Initialize an empty collection to hold the report details for each cart item
        $cartWithReports = collect();
        
        // Initialize total price to 0
        $totalPrice = 0;
    
        // Loop through each cart item and fetch the report based on the associated database
        foreach ($cartItems as $cartItem) {
            // Dynamically fetch the report from the specified database (mysql_sg or mysql_mx)
            $report = DB::connection($cartItem->database)  // Use the database specified in the cart item
                        ->table('reports')
                        ->where('id', $cartItem->report_id)  // Fetch the specific report by report_id
                        ->first();
    
            // Add the report details to the cart item
            $cartWithReports->push([
                'cart_item' => $cartItem,
                'report' => $report
            ]);
    
            // Add the report's amount to the total price
            $totalPrice += $cartItem->amount;
        }
    
        // Now, pass the data to the view
        return view('cart.index', compact('cartWithReports', 'totalPrice'));
    }
    
    public function addToCart($database, $reportId)
    {
        $report = $this->reportService->getReportById($database, $reportId);
        if (!$report) {
            return redirect()->back()->with('error', 'Report not found.');
        }

        $user = Auth::user();
        $existingCartItem = Cart::where('user_id', $user->id)
            ->where('report_id', $reportId)
            ->where('database', $database)
            ->first();

        if ($existingCartItem) {
            return redirect()->back()->with('message', 'Item is already in your cart.');
        }
        $added=Cart::create([
            'user_id' => $user->id,
            'database' => $database,
            'report_id' => $reportId,
            'amount' => $report->amount,
        ]);
        return redirect()->route('cart.index')->with('message', 'Report added to cart successfully!');
    }

    public function remove($id)
    {
        $user = Auth::user();
        $cartItem = Cart::where('user_id', $user->id)
                        ->where('report_id', $id)
                        ->first();

        if ($cartItem) {
            $cartItem->delete();
            return redirect()->route('cart.index')->with('message', 'Item removed from cart.');
        }

        return redirect()->route('cart.index')->with('error', 'Item not found in cart.');
    }
}
