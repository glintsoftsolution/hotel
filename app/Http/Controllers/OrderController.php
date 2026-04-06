<?php

namespace App\Http\Controllers;

use App\order;
use App\orderDetail;
use App\stockedItem;
use App\payment;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Resources\order as orderResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class orderController extends Controller
{
    protected $results;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $orders = Order::with('orderDetail.product')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Left join with stores table
            ->orderBy('orders.created_at', 'desc')
            ->select('orders.*', 'stores.storeName')  // Select orders fields and storeName from stores
            ->distinct()  // Ensure distinct rows
            ->get();

        return $orders;
    }

    public function OrdersPendingPayment()
    {
        $orders = Order::with('orderDetail.product')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Left join with stores table
            ->orderBy('orders.created_at', 'desc')
            ->where('orders.undertaking', 0)
            ->where('orders.checkin_id', null)
            ->where('orders.paid', 0)
            ->select('orders.*', 'stores.storeName')  // Select orders fields and storeName from stores
            ->distinct()  // Ensure distinct rows
            ->get();

        return $orders;
    }

    public function OrdersUndertakingPayment()
    {
        $orders = Order::with('orderDetail.product')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Left join with stores table
            ->orderBy('orders.created_at', 'desc')
            ->where('orders.undertaking', 1)
            ->where('orders.paid', 0)
            ->select('orders.*', 'stores.storeName')  // Select orders fields and storeName from stores
            ->distinct()  // Ensure distinct rows
            ->get();

        return $orders;
    }

    public function allSalesByDateRange(Request $request)
    {
        $user = auth()->user(); // Get the authenticated user
    
        $query = Order::with('orderDetail.product')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')
            ->leftJoin('store_users', 'store_users.store_id', '=', 'orders.store_id')
            // ->where('store_users.user_id', $user->id) // Restrict to stores the user is mapped to
            ->orderBy('orders.created_at', 'desc')
            ->select('orders.*', 'stores.storeName');
    
        // Apply date range filters if provided
        if ($request->has('startDate') && $request->startDate) {
            $query->whereDate('orders.created_at', '>=', $request->startDate);
        }
    
        if ($request->has('endDate') && $request->endDate) {
            $query->whereDate('orders.created_at', '<=', $request->endDate);
        }
    
        $orders = $query->distinct()->get();
    
        return response()->json($orders);
    }

    public function allSalesByDateRangeFilter(Request $request)
    {
        $query = Order::with('orderDetail.product')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id') // Join with users table
            ->orderBy('orders.created_at', 'desc')
            ->select('orders.*', 'stores.storeName', 'users.FullName as userName'); // Get user name
    
        // Date range filters
        if ($request->has('startDate') && $request->startDate) {
            $query->whereDate('orders.date', '>=', $request->startDate);
        }
    
        if ($request->has('endDate') && $request->endDate) {
            $query->whereDate('orders.date', '<=', $request->endDate);
        }
    
        // Store filter
        if ($request->has('store_id') && $request->store_id) {
            $query->where('orders.store_id', $request->store_id);
        }
    
        // User filter
        if ($request->has('user_id') && $request->user_id) {
            $query->where('orders.user_id', $request->user_id);
        }
    
        $orders = $query->distinct()->get();
    
        return response()->json($orders);
    }

    public function allSalesByDateRangeReport(Request $request)
    {
        $query = Order::with([
                'orderDetail.product',
                'store:id,storeName',
                'user:id,name'
            ])
            ->select('orders.*')
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->orderBy('orders.created_at', 'desc');

        // Date range filters
        if ($request->has('startDate') && $request->startDate) {
            $query->whereDate('orders.created_at', '>=', $request->startDate);
        }

        if ($request->has('endDate') && $request->endDate) {
            $query->whereDate('orders.created_at', '<=', $request->endDate);
        }

        // Store filter (accepts both ID and Name)
        if ($request->has('store_id') && $request->store_id) {
            $query->where('orders.store_id', $request->store_id);
        } elseif ($request->has('storeName') && $request->storeName && $request->storeName !== 'All') {
            $query->where('stores.storeName', $request->storeName);
        }

        // Cashier filter (accepts both ID and Name)
        if ($request->has('user_id') && $request->user_id) {
            $query->where('orders.user_id', $request->user_id);
        } elseif ($request->has('cashierName') && $request->cashierName && $request->cashierName !== 'All') {
            $query->where('users.FullName', $request->cashierName);
        }

        return response()->json($query->get());
    }

    public function posSalesByDateRange(Request $request)
    {
        $user = Auth::user(); // Get authenticated user
        
        if ($user) {
            $query = Order::with('orderDetail.product')
                ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  
                ->leftJoin('store_users', 'store_users.store_id', '=', 'orders.store_id')
                ->where('store_users.user_id', $user->id) // Restrict to stores assigned to the user
                ->where('orders.user_id', $user->id) // Ensure the orders belong to the logged-in user
                ->orderBy('orders.created_at', 'desc')
                ->select('orders.*', 'stores.storeName');
    
            // Apply date range filters if provided
            if ($request->has('startDate') && $request->startDate) {
                $query->whereDate('orders.created_at', '>=', $request->startDate);
            }
    
            if ($request->has('endDate') && $request->endDate) {
                $query->whereDate('orders.created_at', '<=', $request->endDate);
            }
    
            $orders = $query->distinct()->get();
    
            return response()->json($orders);
        }
    
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    

    public function cashierItemReport(Request $request)
    {
        $query = Order::join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Join with stores table
            ->orderBy('orders.created_at', 'desc')
            ->select(
                'orders.*',
                'order_details.name',
                'order_details.leastIssueQty as quantity',
                'order_details.SpriceSingle as price',
                'stores.storeName'
            );  // Select relevant fields

        // Apply date range filters if provided
        if ($request->has('startDate') && $request->startDate) {
            $query->whereDate('orders.created_at', '>=', $request->startDate);
        }

        if ($request->has('endDate') && $request->endDate) {
            $query->whereDate('orders.created_at', '<=', $request->endDate);
        }

        // Fetch the data
        $orders = $query->distinct()->get();

        return response()->json($orders);
    }

    public function cashierItemReportFilter(Request $request)
    {
        $query = Order::join('order_details', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id') // Join with users table for cashier name
            ->orderBy('orders.created_at', 'desc')
            ->select(
                'orders.*',
                'order_details.name',
                'order_details.leastIssueQty as quantity',
                'order_details.SpriceSingle as price',
                'stores.storeName',
                'users.FullName as userName' // Select cashier name
            );

        // Apply date range filters if provided
        if ($request->has('startDate') && $request->startDate) {
            $query->whereDate('orders.created_at', '>=', $request->startDate);
        }

        if ($request->has('endDate') && $request->endDate) {
            $query->whereDate('orders.created_at', '<=', $request->endDate);
        }

        // Apply store filter if provided
        if ($request->has('storeName') && $request->storeName) {
            $query->where('stores.storeName', $request->storeName);
        }

        // Apply cashier filter if provided
        if ($request->has('userName') && $request->userName) {
            $query->where('users.FullName', $request->userName);
        }

        // Fetch the data
        $orders = $query->get();

        return response()->json($orders);
    }

    public function dailyReturnSales()
    {
        $orders = Order::with(['orderDetail' => function ($query) {
            $query->join('stocked_items', 'stocked_items.id', '=', 'order_details.stocked_item_id')
            ->select('order_details.*','stocked_items.stock');
        }])
        ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Left join with stores table
        ->orderBy('orders.created_at', 'desc')
        ->select('orders.*', 'stores.storeName')  // Select orders fields and storeName from stores
        ->distinct()  // Ensure distinct rows
        ->whereDate('orders.created_at', Carbon::today())
        ->get();

        return $orders;
    }

    public function returnSales()
    {
        $orders = Order::with(['orderDetail' => function ($query) {
            $query->join('stocked_items', 'stocked_items.id', '=', 'order_details.stocked_item_id')
            ->select('order_details.*','stocked_items.stock');
        }])
        ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Left join with stores table
        ->orderBy('orders.created_at', 'desc')
        ->select('orders.*', 'stores.storeName')  // Select orders fields and storeName from stores
        ->distinct()  // Ensure distinct rows
        // ->Limit(1)
        ->get();

        return $orders;
    }

    public function posReturnSales()
    {
        $orders = Order::with(['orderDetail' => function ($query) {
            $query->join('stocked_items', 'stocked_items.id', '=', 'order_details.stocked_item_id')
            ->select('order_details.*','stocked_items.stock');
        }])
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')  // Left join with stores table
            ->orderBy('orders.created_at', 'desc')
            ->where('orders.user_id', auth()->id()) // Filter by authenticated user's ID
            ->select('orders.*', 'stores.storeName')  // Select orders fields and storeName from stores
            ->distinct()  // Ensure distinct rows
            ->get();

        return $orders;
    }

    public function orderWithDetails() {
        $orderItems = order::with('orderDetail.product')
            ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')
            ->whereMonth('orders.created_at', Carbon::now()->month)
            ->orderBy('orders.created_at', 'desc')
            ->distinct() 
            // ->select('orders.*', 'stores.storeName')  // Select all orders fields and storeName
            ->get();    
        return $orderItems;
    }
    
    public function posStartWithFilter($parameter)
    {
        $filter = order::select()
        ->where('invoice', 'like', $parameter.'%')
        ->orderBy('id')
        ->get();
        return $filter;
    }

    public function posContainFilter($parameter)
    {
        $filter = order::with('orderDetail.product')
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->select('stores.storeName', 'stores.function', 'orders.*') // Select storeName, function, and all order fields
            ->where(function($query) use ($parameter) {
                $query->where('invoice', 'like', '%'.$parameter.'%')
                      ->orWhere('customer', 'like', '%'.$parameter.'%'); // Allow filtering by invoice or customer
            })
            ->where('orders.deleted_at', NULL)
            ->where('orders.user_id', auth()->id()) // Ensure the user can only search their entries
            ->orderBy('orders.date')
            ->get();
        
        return $filter;
    }
        
    
    public function adminPosContainFilter($parameter)
    {
        $filter = order::with('orderDetail.product')
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->select('stores.storeName', 'stores.function', 'orders.*') // Select storeName, function, and all order fields
            ->where(function($query) use ($parameter) {
                $query->where('invoice', 'like', '%'.$parameter.'%')
                      ->orWhere('customer', 'like', '%'.$parameter.'%'); // Allow filtering by invoice or customer
            })
            ->where('orders.deleted_at', NULL)
            // ->where('orders.user_id', auth()->id()) // Ensure the user can only search their entries
            ->orderBy('orders.date')
            ->get();
        
        return $filter;
    }
    

    // get Records for today
    public function dailySalesCalculation(){
        $dailySalesCalculation = order::select()
        ->whereDate('created_at', Carbon::today())
        // ->orderB\y('created_at', 'desc')
        ->get();

        return $dailySalesCalculation;
    }

    public function dailySales()
    {
        $orders = Order::with('orderDetail.product')
            ->join('stores', 'orders.store_id', '=', 'stores.id')
            ->select('stores.storeName', 'stores.function', 'orders.*')
            ->whereDate('orders.created_at', Carbon::today())
            ->whereNull('orders.deleted_at')
            ->where('orders.paid', 1)
            ->orderBy('orders.created_at', 'desc')
            ->get();

        $orderIds = $orders->pluck('id');
        
        // Get single payment per order (no summing needed)
        $payments = Payment::whereIn('order_id', $orderIds)
            ->select('order_id', 'amount_paid')
            ->get()
            ->keyBy('order_id');

        return $orders->map(function($order) use ($payments) {
            $order->amount_paid = $payments[$order->id]->amount_paid ?? 0;
            return $order;
        });
    }

    // get Records for the week (sunday & saturday)
    public function weeklySales(){
        $weeklySales = order::with('orderDetail.product')
        ->whereBetween('created_at', [
            now()->locale('en')->startOfWeek(),
            now()->locale('en')->endOfWeek(),
        ])
        // ->orderBy('created_at', 'desc')
        ->where('orders.paid', 1)
        ->whereNull('deleted_at')
        ->get();

        // $weeklySales = order::whereBetween('created_at', [
        //     now()->locale('en')->startOfWeek(),
        //     now()->locale('en')->endOfWeek(),
        // ])
        // ->get();
        return $weeklySales;
    }
    // get Records for the month
    public function monthlySales(){
        $monthlySales = Order::with('orderDetail.product')
        ->leftJoin('stores', 'orders.store_id', '=', 'stores.id')
        ->whereMonth('orders.created_at', Carbon::now()->month)
        ->whereYear('orders.created_at', Carbon::now()->year) // Filter by current year
        ->whereNull('orders.deleted_at')
        ->where('orders.paid', 1)
        ->orderBy('orders.created_at', 'desc')
        ->distinct() 
        ->get();
    
        return $monthlySales;
    }
  

    public function lastMonthlySales()
    {
        $lastMonth = Carbon::now()->subMonth(); // Get the date for the last month

        $lastMonthlySales = Order::whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month)
            ->whereNull('deleted_at')
            ->where('orders.paid', 1)
            ->get();

        return $lastMonthlySales;
    }


    // get Cashiers
    // get Records for the month
    public function cashiers()
    {
        $cashiers = order::select('user_id','userName','cartTotal','created_at')
        ->whereDate('created_at', Carbon::today())
        ->where('orders.paid', 1)
        ->whereNull('deleted_at')
        ->get();
        // ->groupBy('userName');
        
        return $cashiers;
    }

    // GET UNIQUE NUMBER
    public function salesInvoice()
    {
        $record = order::select('id')
        ->orderBy('created_at','desc')
        ->withTrashed()
        ->first();

        $id = $record ? $record->id : '0';   

        return $id + 1;
    }

    // GET LAST INVOICE NUMBER
    // public function salesInvoice()
    // {
    //     $salesInvoice = order::withTrashed()
    //     ->whereDate('created_at', Carbon::today())
    //     ->orderByDesc('created_at')
    //     ->get();

    //     return $salesInvoice;
    // }

    public function topOneSales()
    {
        $topOneSales = order::withTrashed()
        ->Limit(1)
        ->orderByDesc('created_at')
        ->get();

        return $topOneSales;
    }


    public function orderDetailList()
    {
        $orderDetail = order::join('order_details', 'orders.id', '=', 'order_details.order_id')
        // ->where('order.created_at', Carbon::today())       
        ->get();

        return $orderDetail;
    }

    // public function orderDetailList()
    // {
        // $orderDetail = orderDetail::join('order', 'orderDetail.order_id', '=', 'order.order_id')
        // ->where('order.created_at', Carbon::today())       
        // ->get(['orderDetail.*', 'order.*']);

        // return $orderDetail;


        // $orderDetail = Order::select('order.*', 'orders.price' )
        // ->join('contacts', function ($join) {
        //     $join->on('users.id', '=', 'contacts.user_id')->On('`contacts`.`phone`','');
        // })
        // return $orderDetail;
    // }


    public function orderItems(Request $request, $id)
    {
        $orderItems = Order::with('orderDetail.product')
            ->join('stores', 'stores.id', '=', 'orders.store_id')
            ->select('orders.*', 'stores.storeName') // Select the fields you want
            ->where('orders.id', $id)
            ->firstOrFail();
    
        return response()->json($orderItems);
    }
     
//    
    public function cashiersTotal()
    {    
        // $Orders = order::all()->modelKeys();

        $results = array();
        $itemsId = array();
        $orders =  order::select('items')
        ->whereDate('created_at', Carbon::today())
        ->Limit(1)
        ->orderByDesc('created_at')
        ->get();
        // $orderItem = $order->items->modelKeys();

        // foreach ($Orders as $cartItem) {
        //     $results = $cartItem->find('key');
        //     $itemsId = json_encode($request->id);
        //     $orderItem = $results->modelKeys();
        // };        
         
        return $orders;
    }

    // GET CART ITEMS
    public function itemtDetails()
    {    
        $productId = product::select()->id;
        $child  = DB::table('')
        ->where('company_id', $userCompany)->where('id',$request->id)->first();

    }

    public function searchOrders(Request $request)
    {    
        $searchOrders = order::whereIn('items', $items)
        ->get();
        // DB::table('posts')->whereIn('slug', $slugs)->get();
        
        return $searchOrders;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    private function generateTransactionToken($transactionId) {
        // Create a more secure random part and append the transaction ID
        $randomString = bin2hex(random_bytes(5)); // 10 characters of random data
        $timestamp = dechex(time()); // Time-based uniqueness (hexadecimal representation)
        return $randomString . $transactionId . $timestamp;
    }

    // public function store(Request $request)
    // {
    //     DB::beginTransaction();

    //     try {
    //         $transactionToken = $request->input('transactionToken');
    //         $existingOrder = Order::where('transaction_token', $transactionToken)->first();

    //         if ($existingOrder) {
    //             DB::rollBack();
    //             return response()->json([
    //                 'error' => 'Duplicate transaction. Order already saved.',
    //                 'order_id' => $existingOrder->id
    //             ], 409);
    //         }

    //         $userId = Auth::id();
    //         $servicePlacesId = $request->input('service_places_id');

    //         // Validate required fields
    //         if (!$servicePlacesId) {
    //             throw new \Exception('service_places_id is required');
    //         }

    //         // Step 1: Create Order
    //         $order = Order::create([
    //             'user_id' => $userId,
    //             'invoice' => null,
    //             'transaction_token' => $transactionToken,
    //             'checkin_id' => $request->input('checkin_id'),
    //             'discount' => $request->input('discount'),
    //             'serviceCharge' => $request->input('serviceCharge'),
    //             'PMethod' => $request->input('PMethod'),
    //             'cartTotal' => $request->input('cartTotal'),
    //             'amtTendered' => $request->input('amtTendered'),
    //             'change' => $request->input('change'),
    //             'totalCost' => $request->input('totalCost'),
    //             'userName' => $request->input('userName'),
    //             'refund' => $request->input('refund'),
    //             'stocked' => $request->input('stocked'),
    //             'customer' => $request->input('customer'),
    //             'momoNumber' => $request->input('momoNumber'),
    //             'networkProvider' => $request->input('networkProvider'),
    //             'store_id' => $request->input('store_id'),
    //             'paid' => $request->input('paid'),
    //             'service_places_id' => $servicePlacesId,
    //             'date' => $request->input('date')
    //         ]);

    //         // Step 2: Generate invoice and update order
    //         $currentDate = Carbon::now()->format('Ymd');
    //         $invoiceNo = 'PAY-' . $currentDate . $order->id;
    //         $order->update(['invoice' => $invoiceNo]);

    //         // Step 3: Create order details
    //         foreach ($request->input('orderDetails') as $detail) {
    //             $updatedStock = $detail['oldStock']; // Default

    //             // Get product from DB to validate if it's stocked
    //             $product = \App\Product::find($detail['product_id']);
    //             $isStocked = $product && $product->stocked;

    //             if ($isStocked) {
    //                 DB::table('stocked_items')
    //                     ->where('id', $detail['stocked_item_id'])
    //                     ->where('store_id', $detail['store_id'])
    //                     ->decrement('stock', $detail['leastIssueQty']);

    //                 // Fetch updated stock value
    //                 $updatedStock = DB::table('stocked_items')
    //                     ->where('id', $detail['stocked_item_id'])
    //                     ->where('store_id', $detail['store_id'])
    //                     ->value('stock');
    //             }

    //             // Create order detail
    //             $orderDetail = new OrderDetail([
    //                 'product_id' => $detail['product_id'],
    //                 'stocked_item_id' => $detail['stocked_item_id'],
    //                 'name' => $detail['name'],
    //                 'stocked' => $isStocked,
    //                 'SpriceSingle' => $detail['SpriceSingle'],
    //                 'CpriceSingle' => $detail['CpriceSingle'],
    //                 'leastIssueQty' => $detail['leastIssueQty'],
    //                 'oldStock' => $detail['oldStock'],
    //                 'newStock' => $updatedStock,
    //                 'userName' => $detail['userName'],
    //                 'client' => $detail['client'],
    //                 'returned' => $detail['returned'],
    //                 'store_id' => $detail['store_id'],
    //                 'dept_id' => $detail['dept_id'],
    //             ]);
    //             $orderDetail->order_id = $order->id;
    //             $orderDetail->save();
    //         }

    //         // Step 4: Create payment if paid
    //         if ($request->input('paid')) {
    //             Payment::create([
    //                 'reference' => $invoiceNo,
    //                 'order_id' => $order->id,
    //                 'total_bill' => $request->input('cartTotal'),
    //                 'amount_paid' => $request->input('cartTotal'),
    //                 'outstanding_balance' => 0,
    //                 'duration' => 1,
    //                 'user_id' => $userId,
    //                 'date' => now(),
    //                 'createdBy' => $request->input('userName'),
    //                 'service_places_id' => $servicePlacesId,
    //                 'type' => 'initial',
    //             ]);
    //         }

    //         DB::commit();

    //         return response()->json([
    //             'message' => 'Order created successfully',
    //             'order' => $order,
    //             'orderDetails' => $order->orderDetails,
    //             'payment' => $order->payments
    //         ], 201);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         \Log::error('Order creation failed: ' . $e->getMessage(), [
    //             'exception' => $e,
    //             'request' => $request->all()
    //         ]);

    //         return response()->json([
    //             'error' => 'Failed to create order: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $transactionToken = $request->input('transactionToken');
            $existingOrder = Order::where('transaction_token', $transactionToken)->first();

            if ($existingOrder) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Duplicate transaction. Order already saved.',
                    'order_id' => $existingOrder->id
                ], 409);
            }

            $userId = Auth::id();
            $servicePlacesId = $request->input('service_places_id');

            // Validate required fields
            if (!$servicePlacesId) {
                throw new \Exception('service_places_id is required');
            }

            // Step 1: Create Order
            $order = Order::create([
                'user_id' => $userId,
                'invoice' => null,
                'transaction_token' => $transactionToken,
                'checkin_id' => $request->input('checkin_id'),
                'discount' => $request->input('discount'),
                'serviceCharge' => $request->input('serviceCharge'),
                'PMethod' => $request->input('PMethod'),
                'cartTotal' => $request->input('cartTotal'),
                'amtTendered' => $request->input('amtTendered'),
                'change' => $request->input('change'),
                'totalCost' => $request->input('totalCost'),
                'userName' => $request->input('userName'),
                'refund' => $request->input('refund'),
                'stocked' => $request->input('stocked'),
                'customer' => $request->input('customer'),
                'momoNumber' => $request->input('momoNumber'),
                'networkProvider' => $request->input('networkProvider'),
                'store_id' => $request->input('store_id'),
                'paid' => $request->input('paid'),
                'undertaking' => $request->input('undertaking'),
                'partPayment' => $request->input('partPayment'),
                'service_places_id' => $servicePlacesId,
                'date' => $request->input('date')
            ]);

            // Step 2: Generate invoice and update order
            $currentDate = Carbon::now()->format('Ymd');
            $invoiceNo = 'PAY-OR' . $currentDate . $order->id;
            $order->update(['invoice' => $invoiceNo]);

            // Step 3: Create order details
            foreach ($request->input('orderDetails') as $detail) {
                $updatedStock = $detail['oldStock']; // Default

                // Get product from DB to validate if it's stocked
                $product = \App\Product::find($detail['product_id']);
                $isStocked = $product && $product->stocked;

                if ($isStocked) {
                    DB::table('stocked_items')
                        ->where('id', $detail['stocked_item_id'])
                        ->where('store_id', $detail['store_id'])
                        ->decrement('stock', $detail['leastIssueQty']);

                    // Fetch updated stock value
                    $updatedStock = DB::table('stocked_items')
                        ->where('id', $detail['stocked_item_id'])
                        ->where('store_id', $detail['store_id'])
                        ->value('stock');
                }

                // Create order detail
                $orderDetail = new OrderDetail([
                    'product_id' => $detail['product_id'],
                    'stocked_item_id' => $detail['stocked_item_id'],
                    'name' => $detail['name'],
                    'stocked' => $isStocked,
                    'SpriceSingle' => $detail['SpriceSingle'],
                    'CpriceSingle' => $detail['CpriceSingle'],
                    'leastIssueQty' => $detail['leastIssueQty'],
                    'oldStock' => $detail['oldStock'],
                    'newStock' => $updatedStock,
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                    'returned' => $detail['returned'],
                    'store_id' => $detail['store_id'],
                    'dept_id' => $detail['dept_id'],
                ]);
                $orderDetail->order_id = $order->id;
                $orderDetail->save();
            }

            // Step 4: Create payment if paid
            if ($request->input('paid')) {
                Payment::create([
                    'reference' => $invoiceNo,
                    'order_id' => $order->id,
                    'total_bill' => $request->input('cartTotal'),
                    'amount_paid' => $request->input('cartTotal'),
                    'order_amount' => $request['cartTotal'],
                    'outstanding_balance' => 0,
                    'duration' => 1,
                    'user_id' => $userId,
                    'date' => now(),
                    'createdBy' => $request->input('userName'),
                    'service_places_id' => $servicePlacesId,
                    'type' => 'Order payment',
                    'previous_payment' => $request['previous_payment'] ?? 0,
                    'payment_method' => $request['PMethod'],
                    'payment_for' => 'order',
                    'room_amount' => 0,
                    'order_amount' => $request['cartTotal'],
                    'outstanding_balance' => max(0, $request['outstanding_balance']),        
                ]);
            }

            // Update checkin paid status if checkin_id exists and order is not paid
            if ($request->input('checkin_id') && !$request->input('paid')) {
                DB::table('checkins')
                    ->where('id', $request->input('checkin_id'))
                    ->update(['paid' => 0]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order,
                'orderDetails' => $order->orderDetails,
                'payment' => $order->payments
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function orderPayment(Request $request)
    {
        DB::beginTransaction();

        try {
            $orderId = $request->input('order_id');
            $transactionToken = $request->input('transaction_token');
            $userId = Auth::id();
            $servicePlacesId = $request->input('service_places_id');

            // Validate required fields
            if (!$orderId) {
                throw new \Exception('order_id is required');
            }

            if (!$servicePlacesId) {
                throw new \Exception('service_places_id is required');
            }

            // Find the existing order
            $order = Order::find($orderId);
            
            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Order not found.'
                ], 404);
            }

            // Check if order is already paid
            if ($order->paid) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Order is already paid.',
                    'order_id' => $order->id
                ], 409);
            }

            // Check for duplicate transaction token if provided
            if ($transactionToken) {
                $existingPayment = Payment::where('transaction_token', $transactionToken)->first();
                if ($existingPayment) {
                    DB::rollBack();
                    return response()->json([
                        'error' => 'Duplicate transaction. Payment already processed.',
                        'payment_id' => $existingPayment->id
                    ], 409);
                }
            }

            // Calculate payment amounts
            $cartTotal = $request->input('cartTotal', $order->cartTotal);
            $amountPaid = $request->input('amount_paid', $cartTotal);
            $previousPayment = $request->input('previous_payment', 0);
            $outstandingBalance = $request->input('outstanding_balance', 0);
            
            // If paying the full amount, set outstanding balance to 0
            if ($amountPaid >= $cartTotal) {
                $outstandingBalance = 0;
            }

            // Step 1: Update order paid status
            $order->update([
                'paid' => 1,
                'PMethod' => $request->input('PMethod', $order->PMethod),
                'amtTendered' => $request->input('amtTendered', $order->amtTendered),
                'change' => $request->input('change', $order->change),
                'momoNumber' => $request->input('momoNumber', $order->momoNumber),
                'networkProvider' => $request->input('networkProvider', $order->networkProvider),
                'transaction_token' => $transactionToken ?? $order->transaction_token,
            ]);

            // Step 2: Create payment record
            $payment = Payment::create([
                'reference' => $order->invoice, // Use existing order invoice
                'order_id' => $order->id,
                'total_bill' => $cartTotal,
                'amount_paid' => $amountPaid,
                'order_amount' => $cartTotal,
                'outstanding_balance' => $outstandingBalance,
                'duration' => 1,
                'user_id' => $userId,
                'date' => now(),
                'createdBy' => $request->input('userName', Auth::user()->name),
                'service_places_id' => $servicePlacesId,
                'type' => 'Order payment',
                'previous_payment' => $previousPayment,
                'payment_method' => $request->input('PMethod', 'Cash'),
                'payment_for' => 'order',
                'room_amount' => 0,
                'transaction_token' => $transactionToken,
            ]);

            // Step 3: Update checkin paid status if checkin_id exists
            if ($order->checkin_id) {
                DB::table('checkins')
                    ->where('id', $order->checkin_id)
                    ->update(['paid' => 1]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Payment processed successfully',
                'order' => $order->fresh(), // Get updated order with relationships
                'payment' => $payment
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order payment processing failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'Failed to process payment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function hotelOrders(Request $request)
    {
        DB::beginTransaction();

        try {
            $transactionToken = $request->input('transactionToken');
            $existingOrder = Order::where('transaction_token', $transactionToken)->first();

            if ($existingOrder) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Duplicate transaction. Order already saved.',
                    'order_id' => $existingOrder->id
                ], 409);
            }

            $userId = Auth::id();
            $servicePlacesId = $request->input('service_places_id');

            // Validate required fields
            if (!$servicePlacesId) {
                throw new \Exception('service_places_id is required');
            }

            // Step 1: Create Order
            $order = Order::create([
                'user_id' => $userId,
                'invoice' => null,
                'transaction_token' => $transactionToken,
                'checkin_id' => $request->input('checkin_id'),
                'discount' => $request->input('discount'),
                'serviceCharge' => $request->input('serviceCharge'),
                'PMethod' => $request->input('PMethod'),
                'cartTotal' => $request->input('cartTotal'),
                'amtTendered' => $request->input('amtTendered'),
                'change' => $request->input('change'),
                'totalCost' => $request->input('totalCost'),
                'userName' => $request->input('userName'),
                'refund' => $request->input('refund'),
                'stocked' => $request->input('stocked'),
                'customer' => $request->input('customer'),
                'momoNumber' => $request->input('momoNumber'),
                'networkProvider' => $request->input('networkProvider'),
                'store_id' => $request->input('store_id'),
                'paid' => $request->input('paid'),
                'service_places_id' => $servicePlacesId,
                'date' => $request->input('date')
            ]);

            // Step 2: Generate invoice and update order
            $currentDate = Carbon::now()->format('Ymd');
            $invoiceNo = 'PAY-OR' . $currentDate . $order->id;
            $order->update(['invoice' => $invoiceNo]);

            // Step 3: Create order details
            foreach ($request->input('orderDetails') as $detail) {
                $updatedStock = $detail['oldStock']; // Default

                // Get product from DB to validate if it's stocked
                $product = \App\Product::find($detail['product_id']);
                $isStocked = $product && $product->stocked;

                if ($isStocked) {
                    DB::table('stocked_items')
                        ->where('id', $detail['stocked_item_id'])
                        ->where('store_id', $detail['store_id'])
                        ->decrement('stock', $detail['leastIssueQty']);

                    // Fetch updated stock value
                    $updatedStock = DB::table('stocked_items')
                        ->where('id', $detail['stocked_item_id'])
                        ->where('store_id', $detail['store_id'])
                        ->value('stock');
                }

                // Create order detail
                $orderDetail = new OrderDetail([
                    'product_id' => $detail['product_id'],
                    'stocked_item_id' => $detail['stocked_item_id'],
                    'name' => $detail['name'],
                    'stocked' => $isStocked,
                    'SpriceSingle' => $detail['SpriceSingle'],
                    'CpriceSingle' => $detail['CpriceSingle'],
                    'leastIssueQty' => $detail['leastIssueQty'],
                    'oldStock' => $detail['oldStock'],
                    'newStock' => $updatedStock,
                    'userName' => $detail['userName'],
                    'client' => $detail['client'],
                    'returned' => $detail['returned'],
                    'store_id' => $detail['store_id'],
                    'dept_id' => $detail['dept_id'],
                ]);
                $orderDetail->order_id = $order->id;
                $orderDetail->save();
            }

            // Step 4: Create payment if paid
            if ($request->input('paid')) {
                Payment::create([
                    'reference' => $invoiceNo,
                    'order_id' => $order->id,
                    'checkin_id' => $request->input('checkin_id'),
                    'total_bill' => $request->input('cartTotal'),
                    'amount_paid' => $request->input('cartTotal'),
                    'order_amount' => $request['cartTotal'],
                    'outstanding_balance' => 0,
                    'duration' => 1,
                    'user_id' => $userId,
                    'date' => now(),
                    'createdBy' => $request->input('userName'),
                    'service_places_id' => $servicePlacesId,
                    'type' => 'Order payment',
                    'previous_payment' => $request['previous_payment'] ?? 0,
                    'payment_method' => $request['PMethod'],
                    'payment_for' => 'order',
                    'room_amount' => 0,
                    'order_amount' => $request['cartTotal'],
                    'outstanding_balance' => max(0, $request['outstanding_balance']),        
                ]);
            }

            // Update checkin paid status if checkin_id exists and order is not paid
            if ($request->input('checkin_id') && !$request->input('paid')) {
                DB::table('checkins')
                    ->where('id', $request->input('checkin_id'))
                    ->update(['paid' => 0]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Order created successfully',
                'order' => $order,
                'orderDetails' => $order->orderDetails,
                'payment' => $order->payments
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Order creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function show($id)
    // {
    //     $order = order::findOrFail($id);

    //     return new orderResource($order);
    // }

    public function show($id)
    {
        return order::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $order = order::findOrFail($id);
        $order->update($request->all()); 
        return $order;
    }

        public function cashierSalesDetail(Request $request, $id)
    {
        $cashierSalesDetail = order::with(
        'orderDetail',
        )
        ->findOrFail($id);

        return $cashierSalesDetail;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    //  PERMANENT DELETE
    public function delete(Request $request, $id){
        $product = order::findOrFail($id);
        $product->delete();
        
        return 204;
    }

    // SOFT DELETE
    public function softDelete($id)
    {
        // Retrieve the order with its details
        $order = Order::with('orderDetail')->find($id);
    
        if (!$order) {
            return response($this->notFoundMessage());
        }
    
        // Ensure orderDetail exists before looping
        if ($order->orderDetail->isNotEmpty()) {
            foreach ($order->orderDetail as $detail) {
                StockedItem::where('id', $detail->stocked_item_id)
                    ->increment('stock', $detail->leastIssueQty);
            }
        }
    
        // Soft delete the order
        $softDelete = $order->delete();
    
        $response = $softDelete
            ? $this->successfulMessage(200, 'Archived Successfully, Stock Updated', true, 0, $softDelete)
            : $this->notFoundMessage();
    
        return response($response);
    }    

    //    GET SOFT DELETED ITEMS
    public function softDeleted()
    {
        // $softDeleted = order::onlyTrashed()->get();

        $softDeleted = order::with('orderDetail.product')
        ->orderBy('created_at', 'desc')
        ->onlyTrashed()
        ->get();

        return response($softDeleted);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = order::onlyTrashed()->find($id);

        if (!is_null($restore)) {

            $restore->restore();
        } else {

            return response($restore);
        }
    }

    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = order::onlyTrashed()->find($id);

        if (!is_null($deleteSoftDeletedPermanent)) {

            $deleteSoftDeletedPermanent->forceDelete();
            $response = $this->successfulMessage(200, 'Successfully deleted', true, 0, $deleteSoftDeletedPermanent);
        } else {

            return response($response);
        }
        return response($response);
    }


    // MESSAGE
    private function notFoundMessage()
    {
        return [
            'code' => 404,
            'message' => 'Note not found',
            'success' => false,
        ];

    }

    private function successfulMessage($code, $message, $status, $count, $payload)
    {

        return [
            'code' => $code,
            'message' => $message,
            'success' => $status,
            'count' => $count,
            'data' => $payload,
        ];
    }

}

