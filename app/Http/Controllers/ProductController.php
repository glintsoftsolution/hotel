<?php

namespace App\Http\Controllers;

use App\Product;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Resources\product as productResource;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
        
    //     return Product::All();
    // }

    public function index()
    {
        $allProduct = Product::select()
        ->join('service_places', 'service_places.id', '=', 'products.service_places_id')
        ->orderBy('products.name')
        ->whereNull('products.deleted_at')
        ->select('products.*','service_places.name as serviceName')
        ->get();

        return $allProduct;
    }

    public function getProductsWithFilters(Request $request)
    {
        $daysToExpire = $request->input('days_to_expire', 30);
        
        // Single query with conditional aggregation (most efficient for large datasets)
        $summary = Product::selectRaw('
            COUNT(*) as totalProducts,
            SUM(CASE WHEN miniStockLevel > 0 AND stock <= miniStockLevel THEN 1 ELSE 0 END) as lowStockCount,
            SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) as finishedProductsCount,
            SUM(CASE WHEN expiryDate IS NOT NULL AND DATE(expiryDate) < CURDATE() THEN 1 ELSE 0 END) as expiredCount,
            SUM(CASE WHEN expiryDate IS NOT NULL 
                    AND DATE(expiryDate) >= CURDATE() 
                    AND DATE(expiryDate) <= DATE_ADD(CURDATE(), INTERVAL ? DAY) 
                    THEN 1 ELSE 0 END) as nearExpiryCount
        ', [$daysToExpire])->first();
        
        return response()->json([
            'success' => true,
            'summary' => [
                'totalProducts' => (int) $summary->totalProducts,
                'lowStockCount' => (int) $summary->lowStockCount,
                'nearExpiryCount' => (int) $summary->nearExpiryCount,
                'finishedProductsCount' => (int) $summary->finishedProductsCount,
                'expiredCount' => (int) $summary->expiredCount,
            ]
        ]);
    }

    public function getUsedCategories()
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return response()->json(['All']);
            }

            // Get store IDs for the user
            $storeIds = $user->store_user->pluck('store_id')->toArray();
            
            if (empty($storeIds)) {
                return response()->json(['All']);
            }

            // Query for used categories in the user's stores
            $categories = Product::select('products.category')
                ->join('stocked_items', 'products.id', '=', 'stocked_items.product_id')
                ->whereIn('stocked_items.store_id', $storeIds)
                ->where('products.available', 'Yes')
                ->whereNotNull('products.category')
                ->where('products.category', '!=', '')
                ->where('products.type', 'Restaurant') // Filter by restaurant type
                ->distinct()
                ->orderBy('products.category')
                ->pluck('products.category')
                ->filter(function($category) {
                    return !empty(trim($category));
                })
                ->map(function($category) {
                    return ucfirst(strtolower(trim($category)));
                })
                ->values()
                ->toArray();

            // Remove duplicates and sort
            $categories = array_unique($categories);
            sort($categories);

            // Add "All" category
            array_unshift($categories, 'All');

            return response()->json($categories);
            
        } catch (\Exception $e) {
            \Log::error('Error fetching categories: ' . $e->getMessage());
            return response()->json(['All']);
        }
    }

    // ONLY FOR INITIAL STOCK
    // Displays items that have not been initiated
    public function warehouseInitialStockProducts()
    {
        $user = Auth::user();
    
        if ($user) {
            // Get the user's store IDs
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id');
    
            // Get the product IDs that are already stocked
            $stockedProductIds = DB::table('warehouse_stocked_items')
                ->whereIn('store_id', $storeIds)
                ->pluck('product_id');
    
            // Get products that are not in the stocked items and order by name
            $products = Product::whereNotIn('id', $stockedProductIds)
                ->orderBy('name')
                ->select('products.*')
                ->get();
    
            return $products;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    public function initialStockProducts()
    {
        $user = Auth::user();
    
        if ($user) {
            // Get the user's store IDs
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id');
    
            // Get the product IDs that are already stocked
            $stockedProductIds = DB::table('stocked_items')
                ->whereIn('store_id', $storeIds)
                ->pluck('product_id');
    
            // Get products that are not in the stocked items and order by name
            $products = Product::whereNotIn('id', $stockedProductIds)
                ->orderBy('name')
                ->select('products.*')
                ->get();
    
            return $products;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }
    
    public function warehouseInitialStockPagination()
    {
        $user = Auth::user();
    
        if ($user) {
            // Get the user's store IDs
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id');
    
            // Get the product IDs that are already stocked
            $stockedProductIds = DB::table('warehouse_stocked_items')
                ->whereIn('store_id', $storeIds)
                ->pluck('product_id');
    
            // Get products that are not in the stocked items and order by name, with pagination
            $products = Product::whereNotIn('id', $stockedProductIds)
                ->orderBy('name')
                ->select('products.*')
                ->paginate(10); // 10 items per page
    
            return response()->json($products);
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }

    public function initialStockPagination()
    {
        $user = Auth::user();
    
        if ($user) {
            // Get the user's store IDs
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id');
    
            // Get the product IDs that are already stocked
            $stockedProductIds = DB::table('stocked_items')
                ->whereIn('store_id', $storeIds)
                ->pluck('product_id');
    
            // Get products that are not in the stocked items and order by name, with pagination
            $products = Product::whereNotIn('id', $stockedProductIds)
                ->orderBy('name')
                ->select('products.*')
                ->paginate(10); // 10 items per page
    
            return response()->json($products);
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }

    public function warehouseInitialStockSearch($searchTerm = null)
    {
        $user = Auth::user();

        if ($user) {
            // Get the user's store IDs
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id');

            // Get the product IDs that are already stocked
            $stockedProductIds = DB::table('warehouse_stocked_items')
                ->whereIn('store_id', $storeIds)
                ->pluck('product_id');

            // Get products that are not in the stocked items and order by name
            $query = Product::whereNotIn('id', $stockedProductIds)
                ->orderBy('name')
                ->select('products.*');

            // If a search term is provided, add a 'where' clause to filter by name
            if ($searchTerm) {
                $query->where('name', 'like', '%' . $searchTerm . '%');
            }

            $products = $query->get();

            return $products;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }

    public function initialStockSearch($searchTerm = null)
    {
        $user = Auth::user();

        if ($user) {
            // Get the user's store IDs
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id');

            // Get the product IDs that are already stocked
            $stockedProductIds = DB::table('stocked_items')
                ->whereIn('store_id', $storeIds)
                ->pluck('product_id');

            // Get products that are not in the stocked items and order by name
            $query = Product::whereNotIn('id', $stockedProductIds)
                ->orderBy('name')
                ->select('products.*');

            // If a search term is provided, add a 'where' clause to filter by name
            if ($searchTerm) {
                $query->where('name', 'like', '%' . $searchTerm . '%');
            }

            $products = $query->get();

            return $products;
        } else {
            return response()->json(['error' => 'User not authenticated'], 401);
        }
    }

    // END ONLY FOR INITIAL STOCK


    public function activeProducts()
    {
        $products = Product::orderBy('name')
                ->where('available', '=', 'Yes')
                ->get();

        return $products;
    }

    public function inactiveProducts()
    {
        $products = Product::orderBy('name')
                ->where('available', '=', 'No')
                ->get();

        return $products;
    }

    public function mainStorePagination()
    {
        $products = Product::orderBy('name')
        ->where('available', '=', 'Yes')
        ->paginate(17);
    
        return $products;
    }   

    public function countFinishedItems()
    {
        $countProduct = Product::select()
        ->where('stock', '=', 0)
        ->count();

        return $countProduct;
    }

    public function startWithFilter($parameter)
    {
        $filter = Product::select()
        ->where('name', 'like', $parameter.'%')
        ->orderBy('id')
        ->get();
        return $filter;
    }

    public function storeContainFilter($parameter)
    {
        $filter = Product::select()
        ->where('name', 'like', '%'.$parameter.'%')
        ->where('deleted_at', NULL)
        ->orderBy('name')
        ->get();
        return $filter;
    }

    // public function containFilter($parameter)
    // {
    //     // Get the authenticated user
    //     $user = Auth::user();

    //     // Ensure the user is authenticated
    //     if ($user) {
    //         $products = Product::leftJoin('stocked_items', 'products.id', '=', 'stocked_items.product_id')
    //             ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
    //             ->leftJoin('store_users', 'stores.id', '=', 'store_users.store_id')
    //             ->where('store_users.user_id', $user->id)
    //             ->where('products.name', 'like', '%' . $parameter . '%')
    //             ->whereNull('products.deleted_at')
    //             ->select('products.*', 'stocked_items.stock', 'store_users.user_id', 'store_users.role', 'stores.storeName')
    //             ->orderBy('products.name')
    //             ->get();

    //         // Return the filtered products
    //         return $products;
    //     } else {
    //         // Handle the case where the user is not authenticated
    //         return response()->json(['error' => 'User not authenticated'], 401);
    //     }
    // }

    public function searchSoftDeletedProducts($parameter)
    {
    $filter = Product::onlyTrashed()
            ->where('name', 'like', '%'.$parameter.'%')
            ->orderBy('name')
            ->get();

        return $filter;
    }


    // WAREHOUSE STORE TALLYCARD
    public function warehouseTallyCard(Request $request, $id)
    {
        $user = Auth::user();
    
        // Restrict to authenticated user's stores
        $storeIds = [];
        if ($user) {
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id')
                ->toArray();
        }
    
        if (empty($storeIds)) {
            return response()->json(['error' => 'No stores assigned to the user'], 403);
        }
    
        $itemTallyCard = Product::with([
            'warehouseStockedItems' => function ($query) use ($storeIds) {
                $query->join('stores', 'stores.id', '=', 'warehouse_stocked_items.store_id')
                    ->where('stores.function', 'mainStore')
                    ->whereIn('stores.id', $storeIds)
                    ->select('warehouse_stocked_items.*', 'stores.storeName as store_name');
            },
            'stockAdjustmentWarehouseDetail' => function ($query) use ($storeIds) {
                $query->join('stores', 'stores.id', '=', 'stock_adjustment_warehouse_details.store_id')
                    ->where('stores.function', 'mainStore')
                    ->whereIn('stores.id', $storeIds)
                    ->select('stock_adjustment_warehouse_details.*', 'stores.storeName as store_name');
            },
            'purchaseOrderReceival' => function ($query) use ($storeIds) {
                $query->join('stores', 'stores.id', '=', 'purchase_order_receivals.store_id')
                    ->where('stores.function', 'mainStore')
                    ->whereIn('stores.id', $storeIds)
                    ->select(
                        'purchase_order_receivals.id',
                        'purchase_order_receivals.purchase_order_id',
                        'purchase_order_receivals.product_id',
                        'purchase_order_receivals.warehouse_stocked_item_id',
                        'purchase_order_receivals.store_id',
                        'purchase_order_receivals.supplier_id',
                        'purchase_order_receivals.orderedQuantity',
                        'purchase_order_receivals.approvedQuantity',
                        'purchase_order_receivals.receivedQuantity',
                        'purchase_order_receivals.oldStock as po_old_stock',
                        'purchase_order_receivals.newStockInUnits',
                        'purchase_order_receivals.received_by',
                        'purchase_order_receivals.CpricePack',
                        'purchase_order_receivals.batchNumber',
                        'purchase_order_receivals.expiryDate',
                        'purchase_order_receivals.dept_id',
                        'purchase_order_receivals.client',
                        'purchase_order_receivals.created_at',
                        DB::raw('purchase_order_receivals.newStockInUnits + purchase_order_receivals.oldStock as po_new_stock'),
                        'stores.storeName as store_name'
                    );
            },
            'requisitionDetail' => function ($query) use ($storeIds) {
                $query->join('stores', 'stores.id', '=', 'requisition_details.warehouse_store_id')
                    ->join('products', 'requisition_details.product_id', '=', 'products.id')
                    ->join('requisition_issues', 'requisition_details.id', '=', 'requisition_issues.requisition_detail_id')
                    ->whereIn('stores.id', $storeIds)
                    ->select(
                        'requisition_details.id',
                        'requisition_details.requisition_id',
                        'requisition_details.product_id',
                        'requisition_details.warehouse_stocked_item_id',
                        'requisition_details.stocked_item_id',
                        'requisition_details.store_id',
                        'requisition_details.oldStock as requisition_old_stock',
                        'requisition_details.dept_id',
                        'requisition_details.userName as requested_by',
                        'requisition_details.client',
                        'requisition_details.date',
                        'requisition_details.quantity as request_quantity',
                        'requisition_issues.quantity_issued',
                        'requisition_issues.requester_stock',
                        'requisition_issues.requester_current_stock',
                        'requisition_issues.issuer_remaining_stock',
                        'requisition_issues.issued_by',
                        'requisition_issues.created_at',
                        'stores.storeName as store_name',
                        'stores.function',
                        'stores.service_places_id'
                    );
            }
        ])->findOrFail($id);
    
        return $itemTallyCard;
    }
    
    public function otherItemTallyCard(Request $request, $id)
    {
        $user = Auth::user();
    
        // Restrict to authenticated user's stores
        $storeIds = [];
        if ($user) {
            $storeIds = DB::table('store_users')
                ->where('user_id', $user->id)
                ->pluck('store_id')
                ->toArray();
        }
    
        if (empty($storeIds)) {
            return response()->json(['error' => 'No stores assigned to the user'], 403);
        }
    
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
    
        $itemTallyCard = Product::with([
            'orderDetail' => function ($query) use ($startDate, $endDate, $storeIds) {
                $query->join('stores', 'stores.id', '=', 'order_details.store_id')
                    ->select('order_details.*', 'stores.storeName as store_name')
                    ->whereIn('stores.id', $storeIds); // Restrict to user's stores
                if ($startDate && $endDate) {
                    $query->whereBetween('order_details.created_at', [$startDate, $endDate]);
                }
            },
            'stockedItems' => function ($query) use ($startDate, $endDate, $storeIds) {
                $query->join('stores', 'stores.id', '=', 'stocked_items.store_id')
                    ->select('stocked_items.*', 'stores.storeName as store_name')
                    ->whereIn('stores.id', $storeIds); // Restrict to user's stores
                if ($startDate && $endDate) {
                    $query->whereBetween('stocked_items.created_at', [$startDate, $endDate]);
                }
            },
            'stockAdjustmentDetail' => function ($query) use ($startDate, $endDate, $storeIds) {
                $query->join('stores', 'stores.id', '=', 'stock_adjustment_details.store_id')
                    ->select('stock_adjustment_details.*', 'stores.storeName as store_name')
                    ->whereIn('stores.id', $storeIds); // Restrict to user's stores
                if ($startDate && $endDate) {
                    $query->whereBetween('stock_adjustment_details.created_at', [$startDate, $endDate]);
                }
            },
            'internalUsageDetail' => function ($query) use ($startDate, $endDate, $storeIds) {
                $query->join('stores', 'stores.id', '=', 'internal_usage_details.store_id')
                    ->select('internal_usage_details.*', 'stores.storeName as store_name')
                    ->whereIn('stores.id', $storeIds); // Restrict to user's stores
                if ($startDate && $endDate) {
                    $query->whereBetween('internal_usage_details.created_at', [$startDate, $endDate]);
                }
            }
        ])
        ->with(['requisitionDetail' => function ($query) use ($startDate, $endDate, $storeIds) {
            $query->join('stores', 'stores.id', '=', 'requisition_details.store_id')
                ->join('products', 'requisition_details.product_id', '=', 'products.id')
                ->join('requisition_issues', 'requisition_details.id', '=', 'requisition_issues.requisition_detail_id')
                ->select(
                    'requisition_details.id',
                    'requisition_details.requisition_id',
                    'requisition_details.product_id',
                    'requisition_details.warehouse_stocked_item_id',
                    'requisition_details.stocked_item_id',
                    'requisition_details.store_id',
                    'requisition_details.oldStock as requisition_old_stock',
                    'requisition_details.dept_id',
                    'requisition_details.userName as requested_by',
                    'requisition_details.client',
                    'requisition_details.date',
                    'requisition_details.quantity as request_quantity',
                    'requisition_issues.quantity_issued',
                    'requisition_issues.requester_stock',
                    'requisition_issues.requester_current_stock',
                    'requisition_issues.issuer_remaining_stock',
                    'requisition_issues.issued_by',
                    'requisition_issues.created_at',
                    'products.name as product_name',
                    'stores.storeName as store_name'
                )
                ->whereIn('stores.id', $storeIds); // Restrict to user's stores
            if ($startDate && $endDate) {
                $query->whereBetween('requisition_issues.created_at', [$startDate, $endDate]);
            }
        }])
        ->where('id', $id)
        ->orderBy('products.created_at', 'asc')
        ->findOrFail($id);
    
        return $itemTallyCard;
    }
    

    // public function otherItemTallyCard(Request $request, $id)
    // {
    //     // Validate the date range inputs
    //     $request->validate([
    //         'from_date' => 'nullable|date',
    //         'to_date' => 'nullable|date',
    //     ]);
    
    //     $fromDate = $request->input('from_date');
    //     $toDate = $request->input('to_date');
    
    //     $itemTallyCard = Product::with([
    //         'orderDetail' => function ($query) use ($fromDate, $toDate) {
    //             $query->join('stores', 'stores.id', '=', 'order_details.store_id')
    //                 ->select('order_details.*', 'stores.storeName as store_name');
                
    //             // Apply date range filter if provided
    //             if ($fromDate && $toDate) {
    //                 $query->whereBetween('order_details.created_at', [$fromDate, $toDate]);
    //             }
    //         },
    //         'stockedItems' => function ($query) use ($fromDate, $toDate) {
    //             $query->join('stores', 'stores.id', '=', 'stocked_items.store_id')
    //                 ->select('stocked_items.*', 'stores.storeName as store_name');
                
    //             // Apply date range filter if provided
    //             if ($fromDate && $toDate) {
    //                 $query->whereBetween('stocked_items.created_at', [$fromDate, $toDate]);
    //             }
    //         },
    //         'stockAdjustmentDetail' => function ($query) use ($fromDate, $toDate) {
    //             $query->join('stores', 'stores.id', '=', 'stock_adjustment_details.store_id')
    //                 ->select('stock_adjustment_details.*', 'stores.storeName as store_name');
                
    //             // Apply date range filter if provided
    //             if ($fromDate && $toDate) {
    //                 $query->whereBetween('stock_adjustment_details.created_at', [$fromDate, $toDate]);
    //             }
    //         },
    //         'internalUsageDetail' => function ($query) use ($fromDate, $toDate) {
    //             $query->join('stores', 'stores.id', '=', 'internal_usage_details.store_id')
    //                 ->select('internal_usage_details.*', 'stores.storeName as store_name');
                
    //             // Apply date range filter if provided
    //             if ($fromDate && $toDate) {
    //                 $query->whereBetween('internal_usage_details.created_at', [$fromDate, $toDate]);
    //             }
    //         }
    //     ])
    //     ->with(['requisitionDetail' => function ($query) use ($fromDate, $toDate) {
    //         $query->join('stores', 'stores.id', '=', 'requisition_details.store_id')
    //             ->join('products', 'requisition_details.product_id', '=', 'products.id')
    //             ->join('requisition_issues', 'requisition_details.id', '=', 'requisition_issues.requisition_detail_id')
    //             ->select(
    //                 'requisition_details.*',
    //                 'requisition_issues.quantity_issued',
    //                 'requisition_issues.requester_stock',
    //                 'requisition_issues.requester_current_stock',
    //                 'requisition_issues.issuer_remaining_stock',
    //                 'requisition_issues.created_at',
    //                 'products.name as product_name',
    //                 'stores.storeName as store_name'
    //             );
            
    //         // Apply date range filter if provided
    //         if ($fromDate && $toDate) {
    //             $query->whereBetween('requisition_details.created_at', [$fromDate, $toDate]);
    //         }
    //     }])
    //     ->orderBy('products.created_at', 'asc')
    //     ->findOrFail($id);
    
    //     return $itemTallyCard;
    // }
    

    public function purchasedProductDetail(Request $request, $id)
    {
        $itemTallyCard = Product::with('purchaseOrderDetail.purchaseOrder')
        ->findOrFail($id);

        return $itemTallyCard;
    }

    public function itemTallyCardId(Request $request, $id)
    {
        $itemTallyCard = Product::with(['purchaseOrderDetail.purchase_order' => function($query){
            $query->select('id','supplier');
        }])
        ->findOrFail($id);

        return $itemTallyCard;
    }

    public function productSalesCategory() {
        $itemTallyCardId = DB::table('Products')        
        ->join('order_details', 'Products.id', '=', 'order_details.product_id')
        ->join('orders', 'orders.id', '=', 'order_details.order_id')
        ->join('internal_Usage_Details', 'Products.id', '=', 'internal_Usage_Details.product_id')
        ->select(
            'order_details.id',
            'Products.name', 
            'Products.category', 
            'order_details.SpriceSingle',
            'order_details.leastIssueQty',
            'orders.invoice',
            'orders.cartTotal',
            'orders.totalCost',
            'order_details.created_at'
            )
        ->get();

        return $itemTallyCardId;
    }

    public function userProfile() {
        
        // return response()->json(auth()->user());

        $user = Auth::user();
        $user->load('AccessLevel')->load('Permission')->load('ProfilePic');

        return $user;
    }

    public function countexpiredItems()
    {
        $product = Product::select()
        // ->where('available', '=', "Yes")
        ->where('expiryDate', '!=', "")
        ->where('expiryDate', '!=', "expiryDate")
        ->where('expire', '=', 1)
        ->whereDate('expiryDate', '<=', Carbon::today())
        ->orderBy('name')
        ->count();
        
        return $product;
    }

    public function expiredItems()
    {
        $product = Product::select()
        ->where('available', '=', "Yes")
        ->where('expiryDate', '!=', "")
        ->where('expiryDate', '!=', "expiryDate")
        ->where('expire', '=', 1)
        ->whereDate('expiryDate', '<=', Carbon::today())
        ->orderBy('name')
        ->get();
        
        return $product;
    }

    
    public function aboutToExpireItems()
    {
        $product = Product::select()
        ->where('available', '=', "Yes")
        ->where('expiryDate', '!=', "")
        ->where('expiryDate', '!=', "expiryDate")
        ->where('expire', '=', 1)
        ->whereDate('expiryDate', '>=', Carbon::today())
        ->orderBy('name')
        ->get();
        
        return $product;
    }

    // BEFORE EXPIRY ALERT
    public function beforeExpiryAlert()
    {
        $product = Product::select()
        ->where('available', '=', "Yes")
        ->where('expiryDate', '!=', "")
        ->where('expiryDate', '!=', "expiryDate")
        ->where('expire', '=', 1)
        // ->whereDate('expiryDate', '<=', Carbon::today())
        ->orderBy('name')
        ->get();
        
        return $product;
    }
    // get Records for the month
    public function monthlyProducts()
    {
        $monthlyProduct = Product::whereMonth('created_at', Carbon::now()->month)
        ->get();

        return $monthlyProduct;
    }

    public function stockBalanceByStore() {
        // Step 1: Fetch data with necessary joins
        $data = Product::leftJoin('stocked_items', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->select(
                'products.id as product_id',
                'products.name',
                'products.stock as main_store', 
                DB::raw('"main_store" as store_name'), // Add the default store_name field
                'stores.storeName as store_name', 
                DB::raw('IFNULL(stocked_items.stock, 0) as store_stock')
            )
            ->orderBy('products.name') // Order by product name
            ->get();
    
        // Step 2: Group and format the data
        $stockLevelByStore = $data->groupBy('product_id')->map(function ($productGroup) {
            $product = $productGroup->first();
            $stores = $productGroup->pluck('store_stock', 'store_name');
            
            $formattedProduct = [
                'product_id' => $product->product_id,
                'name' => $product->name,
                'main_store' => [
                    'store_name' => 'Main Store',
                    'store_stock' => $product->main_store
                ],
            ];
    
            // Define the maximum number of stores you expect
            $maxStores = 2; // Adjust this number as needed
            $storeCounter = 1;
            foreach ($stores as $pharmacyName => $storeStock) {
                $formattedProduct['store_' . $storeCounter] = [
                    'store_name' => $pharmacyName,
                    'store_stock' => $storeStock
                ];
                $storeCounter++;
            }
    
            // Ensure there are placeholders for store_2, store_3, etc. if they don't exist
            while ($storeCounter <= $maxStores) {
                $formattedProduct['store_' . $storeCounter] = [
                    'store_name' => null,
                    'store_stock' => 0
                ];
                $storeCounter++;
            }
    
            return $formattedProduct;
        })->values();
    
        return $stockLevelByStore;
    }
    
    public function warehouseStockBalanceByStore() {
        // Step 1: Fetch data with necessary joins
        $data = Product::leftJoin('stocked_items', 'stocked_items.product_id', '=', 'products.id')
            ->leftJoin('stores', 'stocked_items.store_id', '=', 'stores.id')
            ->select(
                'products.id as product_id',
                'products.name',
                'products.stock as main_store', 
                DB::raw('"main_store" as store_name'), // Add the default store_name field
                'stores.storeName as store_name', 
                DB::raw('IFNULL(stocked_items.stock, 0) as store_stock')
            )
            ->orderBy('products.name') // Order by product name
            ->get();
    
        // Step 2: Group and format the data
        $stockLevelByStore = $data->groupBy('product_id')->map(function ($productGroup) {
            $product = $productGroup->first();
            $stores = $productGroup->pluck('store_stock', 'store_name');
            
            $formattedProduct = [
                'product_id' => $product->product_id,
                'name' => $product->name,
                'main_store' => [
                    'store_name' => 'Main Store',
                    'store_stock' => $product->main_store
                ],
            ];
    
            // Define the maximum number of stores you expect
            $maxStores = 2; // Adjust this number as needed
            $storeCounter = 1;
            foreach ($stores as $pharmacyName => $storeStock) {
                $formattedProduct['store_' . $storeCounter] = [
                    'store_name' => $pharmacyName,
                    'store_stock' => $storeStock
                ];
                $storeCounter++;
            }
    
            // Ensure there are placeholders for store_2, store_3, etc. if they don't exist
            while ($storeCounter <= $maxStores) {
                $formattedProduct['store_' . $storeCounter] = [
                    'store_name' => null,
                    'store_stock' => 0
                ];
                $storeCounter++;
            }
    
            return $formattedProduct;
        })->values();
    
        return $stockLevelByStore;
    }
    

    // get Records for the YEAR
    public function yearlyProducts()
    {
        $yearlyProducts = Product::whereDate('created_at', Carbon::now()->year)
        ->get();

        return $yearlyProducts;
    }

    // get expired expiredProducts
    public function expiredProducts()
    {
        $expiredProducts = Product::where('expiryDate', '!=', null)
        // ->whereDate('expiryDate', '<', Carbon::now())
        ->where('expiryDate', '!=', "")
        ->whereDate('expiryDate', '<=', Carbon::today())
        ->orderBy('name')
        ->get();
        
        return $expiredProducts;
    }

    // get Minimum Level items
    public function minStockLevel()
    {
        $minStockLevel = Product::whereRaw('miniStockLevel >= stock')
        ->orWhere('miniStockLevel', '>', 'stock')
        ->orderBy('name')
        ->get();

        return $minStockLevel;
    }

    // count All Products
    public function countAllProducts()
    {
        $countAllProducts = Product::select()
        ->count();

        return $countAllProducts;
    }

    public function countMinStockLevel()
    {
        $countMinStockLevel = Product::whereRaw('miniStockLevel >= stock')
        ->count();

        return $countMinStockLevel;
    }

    public function searchProducts(Request $request)
    {    
        $searchProducts = Product::where('created_at','>=',$request->start_date)
        ->where('created_at','<=',$request->end_date)
        ->get();
        
        return $searchProducts;
    }

    public function upload(Request $request)
    {
        // Validate the request
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle the file upload
        if ($request->hasFile('image')) {
            // Get the file from the request
            $file = $request->file('image');

            // Generate a unique filename
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Store the file in the 'public/images' directory
            $path = $file->storeAs('public/images', $filename);

            // Return the file URL
            $url = Storage::url($path);

            return response()->json(['imageUrl' => $url], 200);
        }

        return response()->json(['error' => 'No image uploaded'], 400);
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
    public function store(Request $request)
    {
        return Product::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\product  $product
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return Product::findOrFail($id);
    }

    public function getProductStock($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json(['stock' => $product->stock]);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->all()); 
        
        return $product;
    }

    public function updateStock(Request $request)
    {
        $updatedProducts = $request->input('updatedProducts');

        foreach ($updatedProducts as $productId => $newStock) {
            // Fetch the product by ID
            $product = Product::find($productId);

            if ($product) {
                // Update the product's stock
                $product->stock = $newStock;
                $product->save();
            }
        }

        // Return a response (if needed)
        return response()->json(['message' => 'Product stock updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\product  $product
     * @return \Illuminate\Http\Response
     */
    
    //  PERMANENT DELETE
    public function delete(Request $request, $id){
        $product = Product::findOrFail($id);
        $product->delete();
        
        return 204;
    }

    // SOFT DELETE
    public function softDelete($id){

        $softDelete = Product::destroy($id);
        if ($softDelete) {
            $response = $this->successfulMessage(200, 'Archived Successfully', true,0, $softDelete);
        } else {

            $response = $this->notFoundMessage();
        }
        return response($response);
    }

    //    GET SOFT DELETED ITEMS
    public function softDeleted()
    {
        $softDeleted = Product::onlyTrashed()->get();

        $response = $this->successfulMessage(200, 'Successfully', true, $softDeleted->count(), $softDeleted);
        return response($response);
    }


    // RESTORE SOFT DELETED ITEMS
    public function restore($id){

        $restore = Product::onlyTrashed()->find($id);

        if (!is_null($restore)) {

            $restore->restore();
            $response = $this->successfulMessage(200, 'Successfully restored', true, $restore->count(), $restore);
        } else {

            return response($response);
        }
        return response($response);
    }

    //  PERMANENT DELETE
    public function permanentDeleteSoftDeleted($id)
    {
        $deleteSoftDeletedPermanent = Product::onlyTrashed()->find($id);

        if (!is_null($deleteSoftDeletedPermanent)) {

            $deleteSoftDeletedPermanent->forceDelete();
            $response = $this->successfulMessage(200, 'Successfully deleted', true, 0, $deleteSoftDeletedPermanent);
        } else {

            return response($response);
        }
        return response($response);
    }

    //returns both non-deleted and softDeleted
    public function notesWithSoftDelete()
    {

        $notesWithSoftDelete = Product::withTrashed()->get();
        $response = $this->successfulMessage(200, 'Successfully', true, $notesWithSoftDelete->count(), $notesWithSoftDelete);
        return response($response);

    }


    // MESSAGE
    private function notFoundMessage()
    {

        return [
            'code' => 404,
            'message' => 'Product not found',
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

    // Stock level
    public function stockLevelReport(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'date' => 'required|date'
        ]);
    
        $user = Auth::user();
    
        // Get the user's permitted store IDs
        $storeIds = DB::table('store_users')
            ->where('user_id', $user->id)
            ->pluck('store_id')
            ->toArray();
    
        if (empty($storeIds)) {
            return response()->json(['error' => 'No stores assigned to the user'], 403);
        }
    
        $storeId = $request->store_id;
        $selectedDate = $request->date;
    
        // Fetch store name
        $storeName = DB::table('stores')->where('id', $storeId)->value('storeName');
    
        // Get all products available in the selected store
        $products = Product::whereHas('warehouseStockedItems', function ($query) use ($storeId) {
            $query->where('store_id', $storeId);
        })->with([
            'warehouseStockedItems' => function ($query) use ($storeId, $selectedDate) {
                $query->where('store_id', $storeId)
                    ->where('created_at', '<=', $selectedDate)
                    ->orderBy('created_at', 'desc')
                    ->select('product_id', 'stock as last_stock', 'created_at');
            },
            'stockAdjustmentWarehouseDetail' => function ($query) use ($storeId, $selectedDate) {
                $query->where('store_id', $storeId)
                    ->where('created_at', '<=', $selectedDate)
                    ->orderBy('created_at', 'desc')
                    ->select('product_id', 'newStock as last_stock', 'created_at');
            },
            'purchaseOrderReceival' => function ($query) use ($storeId, $selectedDate) {
                $query->where('store_id', $storeId)
                    ->where('created_at', '<=', $selectedDate)
                    ->orderBy('created_at', 'desc')
                    ->select('product_id', 'newStockInUnits as last_stock', 'created_at');
            },
            'requisitionDetail' => function ($query) use ($storeId, $selectedDate) {
                $query->where('warehouse_store_id', $storeId)
                    ->where('date', '<=', $selectedDate)
                    ->join('requisition_issues', 'requisition_issues.requisition_detail_id', '=', 'requisition_details.id')
                    ->orderBy('requisition_issues.created_at', 'desc')  // Ensure latest transaction is prioritized
                    ->select('requisition_details.product_id', 'requisition_issues.issuer_remaining_stock as last_stock', 'requisition_issues.created_at');
            }
        ])->orderBy('name', 'asc')->get();  // Order by product name
    
        // Format the stock level data
        $stockReport = $products->map(function ($product) use ($storeName, $selectedDate) {
            // Collect stock values and their dates
            $stockEntries = collect([
                ['source' => 'warehouseStockedItems', 'stock' => optional($product->warehouseStockedItems->first())->last_stock, 'date' => optional($product->warehouseStockedItems->first())->created_at],
                ['source' => 'stockAdjustmentWarehouseDetail', 'stock' => optional($product->stockAdjustmentWarehouseDetail->first())->last_stock, 'date' => optional($product->stockAdjustmentWarehouseDetail->first())->created_at],
                ['source' => 'purchaseOrderReceival', 'stock' => optional($product->purchaseOrderReceival->first())->last_stock, 'date' => optional($product->purchaseOrderReceival->first())->created_at],
                ['source' => 'requisitionDetail', 'stock' => optional($product->requisitionDetail->first())->last_stock, 'date' => optional($product->requisitionDetail->first())->created_at]
            ]);
    
            // Filter out null values, sort by date descending, and get the latest stock entry
            $latestStockEntry = $stockEntries->filter(fn($entry) => !is_null($entry['stock']))
                                             ->sortByDesc('date')
                                             ->first();
    
            return [
                'store_name' => $storeName,
                'date' => $selectedDate,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'stock' => $latestStockEntry['stock'] ?? 0, // Select the latest stock value
                'stock_source' => $latestStockEntry['source'] ?? 'No data', // Indicate source
                'stock_sources_details' => $stockEntries // Include all sources with dates for debugging
            ];
        })->sortBy('product_name')->values();  // Sort after mapping
    
        return response()->json([
            'store' => $storeId,
            'store_name' => $storeName,
            'date' => $selectedDate,
            'products' => $stockReport
        ]);
    }
    

    // public function stockLevelReport(Request $request)
    // {
    //     $request->validate([
    //         'store_id' => 'required|exists:stores,id',
    //         'date' => 'required|date'
    //     ]);

    //     $user = Auth::user();

    //     // Get the user's permitted store IDs
    //     $storeIds = DB::table('store_users')
    //         ->where('user_id', $user->id)
    //         ->pluck('store_id')
    //         ->toArray();

    //     if (empty($storeIds)) {
    //         return response()->json(['error' => 'No stores assigned to the user'], 403);
    //     }

    //     $storeId = $request->store_id;
    //     $selectedDate = $request->date;

    //     // Fetch store name
    //     $storeName = DB::table('stores')->where('id', $storeId)->value('storeName');

    //     // Get all products available in the selected store
    //     $products = Product::whereHas('warehouseStockedItems', function ($query) use ($storeId) {
    //         $query->where('store_id', $storeId);
    //     })->with([
    //         'warehouseStockedItems' => function ($query) use ($storeId, $selectedDate) {
    //             $query->where('store_id', $storeId)
    //                 ->where('created_at', '<=', $selectedDate)
    //                 ->orderBy('created_at', 'desc')
    //                 ->select('product_id', 'stock as last_stock', 'created_at');
    //         },
    //         'stockAdjustmentWarehouseDetail' => function ($query) use ($storeId, $selectedDate) {
    //             $query->where('store_id', $storeId)
    //                 ->where('created_at', '<=', $selectedDate)
    //                 ->orderBy('created_at', 'desc')
    //                 ->select('product_id', 'newStock as last_stock', 'created_at');
    //         },
    //         'purchaseOrderReceival' => function ($query) use ($storeId, $selectedDate) {
    //             $query->where('store_id', $storeId)
    //                 ->where('created_at', '<=', $selectedDate)
    //                 ->orderBy('created_at', 'desc')
    //                 ->select('product_id', 'newStockInUnits as last_stock', 'created_at');
    //         },
    //         'requisitionDetail' => function ($query) use ($storeId, $selectedDate) {
    //             $query->where('warehouse_store_id', $storeId)
    //                 ->where('date', '<=', $selectedDate)
    //                 ->join('requisition_issues', 'requisition_issues.requisition_detail_id', '=', 'requisition_details.id')
    //                 ->orderBy('requisition_issues.created_at', 'desc')
    //                 ->select('requisition_details.product_id', 'requisition_issues.issuer_remaining_stock as last_stock', 'requisition_issues.created_at');
    //         }
    //     ])->orderBy('name', 'asc')->get();

    //     // Format the stock level data
    //     $stockReport = $products->map(function ($product) use ($storeName, $selectedDate) {
    //         // Collect stock values and their dates
    //         $stockEntries = collect([
    //             ['source' => 'warehouseStockedItems', 'stock' => optional($product->warehouseStockedItems->first())->last_stock, 'date' => optional($product->warehouseStockedItems->first())->created_at],
    //             ['source' => 'stockAdjustmentWarehouseDetail', 'stock' => optional($product->stockAdjustmentWarehouseDetail->first())->last_stock, 'date' => optional($product->stockAdjustmentWarehouseDetail->first())->created_at],
    //             ['source' => 'purchaseOrderReceival', 'stock' => optional($product->purchaseOrderReceival->first())->last_stock, 'date' => optional($product->purchaseOrderReceival->first())->created_at],
    //             ['source' => 'requisitionDetail', 'stock' => optional($product->requisitionDetail->first())->last_stock, 'date' => optional($product->requisitionDetail->first())->created_at]
    //         ]);

    //         // Get the latest transaction date excluding warehouseStockedItems
    //         $latestTransactionDate = $stockEntries->whereIn('source', ['stockAdjustmentWarehouseDetail', 'purchaseOrderReceival', 'requisitionDetail'])
    //                                             ->max('date');

    //         // Determine the latest stock entry
    //         $latestStockEntry = $stockEntries->filter(fn($entry) => !is_null($entry['stock']))
    //                                         ->sortByDesc('date')
    //                                         ->first();

    //         // If selectedDate is greater than the latest transaction, use warehouseStockedItems
    //         if ($selectedDate > $latestTransactionDate) {
    //             $warehouseStockEntry = $stockEntries->where('source', 'warehouseStockedItems')->first();
    //             if ($warehouseStockEntry) {
    //                 $latestStockEntry = $warehouseStockEntry;
    //             }
    //         }

    //         return [
    //             'store_name' => $storeName,
    //             'date' => $selectedDate,
    //             'product_id' => $product->id,
    //             'product_name' => $product->name,
    //             'stock' => $latestStockEntry['stock'] ?? 0,
    //             'stock_source' => $latestStockEntry['source'] ?? 'No data',
    //             'stock_sources_details' => $stockEntries
    //         ];
    //     })->sortBy('product_name')->values();

    //     return response()->json([
    //         'store' => $storeId,
    //         'store_name' => $storeName,
    //         'date' => $selectedDate,
    //         'products' => $stockReport
    //     ]);
    // }


}
