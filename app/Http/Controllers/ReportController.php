<?php

namespace App\Http\Controllers;

use App\Models\Dispatch;
use App\Models\DispatchItem;
use App\Models\ItemBasicPrice;
use App\Models\ItemSize;
use App\Models\Sauda;
use App\Models\SaudaItem;

// use App\Http\Controllers\Sauda;
use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;
use App\Models\ItemName;
use App\Models\StockTransaction;
use App\Models\Warehouse;
use App\Models\Payment;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:SalesOrderReport-Index', ['only' => ['sauda_report', 'get_sauda_report']]);
        $this->middleware('permission:SalesOrderPendingReport-Index', ['only' => ['so_pending_report', 'get_so_pending_report']]);
        $this->middleware('permission:StockTransactionReport-Index', ['only' => ['stk_transaction', 'get_stock_transaction']]);
        $this->middleware('permission:DispatchReport-Index', ['only' => ['dispatch_report', 'get_dispatch_report']]);
        $this->middleware('permission:DispatchItemReport-Index', ['only' => ['dispatch_item_report', 'get_dispatch_item_report']]);
        $this->middleware('permission:InvoiceReport-Index', ['only' => ['invoice_report', 'get_invoice_report']]);
        $this->middleware('permission:CustomerReport-Index', ['only' => ['customer_report', 'get_customer']]);
        $this->middleware('permission:BasicPriceReport-Index', ['only' => ['basic_price_report', 'get_basic_price_report']]);
    }

    public function stk_transaction()
    {
        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();

        return view('reports.stock_transaction', compact('itemNames', 'warehouses'));
    }
    public function get_stock_transaction(Request $req)
    {
        $filterFromdate = $req->from_date;
        $filterTodate = $req->to_date;
        $filterCategory = $req->item_id;
        $filterSize = $req->size_id;
        // dd($filterSize);
        $filterLength = $req->length;
        $filterType = $req->type;
        $filterWarehouse = $req->warehouse_id;

        $query = StockTransaction::with([
            'reference',
            'user',
            'warehouse',
            'customer',
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])->latest('updated_at');
        // $data = $query->get();

        if ($filterFromdate && $filterTodate) {
            $query->whereBetween('created_at', [$filterFromdate, $filterTodate]);
        }

        if ($filterCategory !== 'all') {
            $query->where('item_id', $filterCategory);
        }

        if ($filterSize && $filterSize !== 'all') {
            $query->where('size_id', $filterSize);
        }

        if ($filterLength) {
            $query->where('length', $filterLength);
        }

        if ($filterType !== 'all') {
            $query->where('type', $filterType);
        }

        if ($filterWarehouse !== 'all') {
            $query->where('warehouse_id', $filterWarehouse);
        }

        $data = $query->get();

        return response()->json($data);
    }

    public function overview_report()
    {
        $today = now()->toDateString(); // aaj ki date (Y-m-d format)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();
        // dd($today);

        // 🔹 Sauda
        $sauda = Sauda::whereNot('status', 'Pending')->whereDate('date', $today)->count();
        $sauda_Qty = Sauda::whereNot('status', 'Pending')->whereDate('date', $today)->sum('sauda_quantity');
        $opening_sauda_Qty = Sauda::where('status', 'Approved')->whereBetween('date', [$startOfMonth, $endOfMonth])->count();

        // 🔹 Dispatch
        $Dispatch = Dispatch::whereNot('status', 'Pending')->whereDate('date', $today)->count();
        $Dispatch_Qty = Dispatch::whereNot('status', 'Pending')->whereDate('date', $today)->sum('total__dis_quantity');

        // 🔹 Invoice
        $invoice = Invoice::whereNot('status', 'Pending')->whereDate('date', $today)->count();
        $invoice_Amt = Invoice::whereNot('status', 'Pending')->whereDate('date', $today)->sum('amount');

        // 🔹 Payment
        $payment = Payment::whereNot('status', 'Pending')->whereDate('date', $today)->count();
        $appr_payment = Payment::whereNot('status', 'Pending')->whereDate('date', $today)->sum('amount');

        // 🔹 Stock
        $stocks = Stock::with(['users', 'itemName', 'size', 'warehouse'])
            ->orderByDesc('updated_at') // latest updated first
            ->get();

        return view('reports.overview', compact(
            'sauda',
            'sauda_Qty',
            'opening_sauda_Qty',
            'Dispatch',
            'Dispatch_Qty',
            'invoice',
            'invoice_Amt',
            'payment',
            'appr_payment',
            'stocks',
        ));
    }


    public function sauda_report(Request $request, $id = null)
    {
        // dd($id);
        $selectedId = $id;

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        $saudas = Sauda::all();
        // dd($saudas);
        return view('reports.sauda', compact('itemNames', 'warehouses', 'customers', 'saudas', 'selectedId'));
    }


    public function get_sauda_report(Request $request)
    {

        $query = Sauda::query();
        // dd($request->from_date);

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
            // dd($query);
        }
        if ($request->filled('sauda_number') && $request->sauda_number !== 'all') {
            $query->where('id',  $request->sauda_number);
        }


        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('item_id') && $request->item_id !== 'all') {
            // if item_id refers to some SaudaItem id, filter via whereHas
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('id', $request->item_id);
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        if ($request->filled('sauda_status') && $request->sauda_status !== 'all') {
            if ($request->sauda_status === 'Not Equal To Pending') {
                $query->whereNot('status', 'Pending');
            } else {
                $query->where('status', $request->sauda_status);
            }
        }
        $items = $query
            ->with([
                'customer',
                'creator',
                'items',
                'groups',
                'dispatch_item' => function ($q) {
                    $q->where('status', 'dispatched');
                }
            ])
            ->withSum(['dispatch_item as total_dispatched_qty' => function ($q) {
                $q->where('status', 'dispatched');
            }], 'dis_quantity')
            ->get();
        // Log the final result of the query


        // Add computed fields manually so old logic still works
        $items->each(function ($sauda) {
            $sauda->total_remaining = number_format($sauda->items->sum('remaining'), 3, '.', '');
            $sauda->item_sauda_quantity = number_format($sauda->items->sum('quantity'), 3, '.', '');

            // For compatibility with frontend usage like item.item?.quantity / remaining
            $sauda->item = [
                'quantity' => $sauda->item_sauda_quantity,
                'remaining' => $sauda->total_remaining,
            ];
        });


        Log::info('Sauda Items:', ['items' => $items]);
        return response()->json($items);
    }


    public function sauda_item_report($id = null)
    {
        $selectedId = $id;

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        $saudas = Sauda::all();

        $saudaItems = SaudaItem::all();

        // dd($saudaItems);
        return view('reports.sauda_item_report', compact('itemNames', 'warehouses', 'customers', 'saudas', 'saudaItems', 'selectedId'));
    }
    // sauda item report

    public function get_sauda_item_report(Request $request)
    {

        $query = SaudaItem::with([
            'sauda.customer',
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ]);
        // dd($query->all());

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from = $request->from_date . ' 00:00:00';
            $to = $request->to_date . ' 23:59:59';

            $query->whereBetween('created_at', [$from, $to]);
        }

        if ($request->filled('sauda_number') && $request->sauda_number !== 'all') {
            $query->where('sauda_id',   $request->sauda_number);
        }


        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->whereHas('sauda', function ($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            });
        }

        if ($request->filled('item_id') && $request->item_id !== 'all') {
            // if item_id refers to some SaudaItem id, filter via whereHas
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('id', $request->item_id);
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $items = $query->get();
        // $items = $query->get();

        // Log the final result of the query
        Log::info('Sauda Items:', ['items' => $items]);
        return response()->json($items);
    }

    // SO pending item report
    public function so_pending_report($id = null)
    {
        $selectedId = $id;

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        // $saudas = Sauda::whereIn('status', ['Approved', 'Partial Dispatched'])->get();
        $saudas = Sauda::whereIn('status', ['Approved', 'Partial Dispatched'])
            ->get()
            ->sortByDesc(function ($sauda) {
                preg_match('/SO_(\d{1,2}[A-Za-z]{3}\d{4})_(\d+)/', $sauda->sauda_number, $matches);

                $datePart = isset($matches[1]) ? strtotime($matches[1]) : 0;
                $serialPart = isset($matches[2]) ? (int)$matches[2] : 0;

                // Combine both for proper sorting
                return $datePart * 1000 + $serialPart;
            })
            ->values(); // reindex for clean order



        $saudaItems = SaudaItem::all();

        // dd($saudas);
        return view('reports.so_pending_item_report', compact('itemNames', 'warehouses', 'customers', 'saudas', 'saudaItems', 'selectedId'));
    }

    // SO pending item report
    public function get_so_pending_report(Request $request)
    {
        // $query = SaudaItem::with(['sauda.customer', 'sauda.groups', 'item', 'size']);
        // $query = SaudaItem::with(['sauda.customer', 'sauda.groups', 'item', 'size'])->whereIn('status', ['Approved', 'Partial Dispatched']);

        // if ($request->filled('from_date') && $request->filled('to_date')) {
        //     $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        // }

        // if ($request->filled('sauda_number') && $request->sauda_number !== 'all') {
        //     $query->where('sauda_id',   $request->sauda_number);
        // }

        // if ($request->filled('customer_id') && $request->customer_id !== 'all') {
        //     $query->whereHas('sauda', function ($q) use ($request) {
        //         $q->where('customer_id', $request->customer_id);
        //     });
        // }


        // $items = $query->get();
        // foreach ($items as $item) {
        //     $item->total_dispatch  = DispatchItem::where('sauda_id', $item->sauda_id)
        //         ->where('status', 'Dispatched')
        //         ->sum('dis_quantity');

        //     $dis_item  = DispatchItem::where('sauda_id', $item->sauda_id)
        //         ->where('item_id', $item->item_id)
        //         ->where('size_id', $item->size_id)
        //         ->where('length', $item->length)
        //         ->where('status', 'Dispatched')
        //         // ->first();
        //         ->sum('dis_quantity');
        //     // dd($item);

        //     // Calculate pending item quantity (always 3 decimal places)
        //     $item->peding_item = number_format($item->quantity - $dis_item, 3, '.', '');
        // }

        // dd($items);

        // Log::info('Sauda Items:', ['items' => $items]);
        // return response()->json($items);



        $query = Sauda::with(['items' => function ($q) {
            $q->whereIn('status', ['Approved', 'Partial Dispatched'])
                ->with([
                    'item' => function ($query) {
                        $query->withTrashed();
                    },
                    'sauda',
                    'size' => function ($query) {
                        $query->withTrashed();
                    }
                ]);
        }, 'items.item', 'items.sauda', 'items.size', 'customer', 'groups',])
            ->whereIn('status', ['Approved', 'Partial Dispatched']);

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('sauda_number') && $request->sauda_number !== 'all') {
            $query->where('id',   $request->sauda_number);
        }

        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        $query->orderBy('date', 'ASC');
        $items = $query->get();
        // dd($items);

        foreach ($items as $so_data) {
            $so_data->total_dispatch  = DispatchItem::where('sauda_id', $so_data->id)
                ->where('status', 'Dispatched')
                ->sum('dis_quantity');


            foreach ($so_data->items as $item) {

                $dis_item  = DispatchItem::where('sauda_id', $item->sauda_id)
                    ->where('item_id', $item->item_id)
                    ->where('size_id', $item->size_id)
                    ->where('length', $item->length)
                    ->where('status', 'Dispatched')
                    // ->first();
                    ->sum('dis_quantity');
                // dd($item);

                // Calculate pending item quantity (always 3 decimal places)
                $item->peding_item = number_format($item->quantity - $dis_item, 3, '.', '');
            }
            // dd($so_data);
        }

        Log::info('Sauda Items:', ['items' => $items]);
        return response()->json($items);
    }


    // Dispatch Report
    public function dispatch_report($id = null)
    {
        // dd($id);

        $selectedId = $id;

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        $dispatchs = Dispatch::all();
        // dd($dispatchs);
        return view('reports.dispatch', compact('itemNames', 'warehouses', 'customers', 'dispatchs', 'selectedId'));
    }

    public function get_dispatch_report(Request $request)
    {
        $query = Dispatch::query();
        // dd($request->all());


        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
            // dd($query);
        }
        if ($request->filled('dispatch_number') && $request->dispatch_number !== 'all') {
            $query->where('id',   $request->dispatch_number);
        }
        // dd($query);

        if ($request->filled('dispatch_status') && $request->dispatch_status !== 'all') {
            $query->where('status', 'LIKE', '%' . $request->dispatch_status . '%');
        }


        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        // Warehouse
        if ($request->filled('warehouse_id') && $request->warehouse_id !== 'all') {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        $items = $query->with(['customer', 'warehouse', 'party', 'creator', 'items.sauda', 'invoice'])->get();

        foreach ($items as $invoice) {
            $invoice->total_invoice = $invoice->invoice->count();
        }
        // dd($items);
        // Log the final result of the query
        $items->each(function ($dispatch) {
            // Group items by sauda_id
            $uniqueSaudas = $dispatch->items
                ->groupBy('sauda_id')
                ->map(function ($group) {
                    return [
                        'sauda_id' => $group->first()->sauda_id,
                        'sauda_number' => $group->first()->sauda?->sauda_number,
                        'total_quantity' => $group->first()->sauda?->sauda_quantity,
                    ];
                })
                ->values(); // re-index

            $dispatch->unique_sauda_count = $uniqueSaudas->count();
            $dispatch->unique_saudas = $uniqueSaudas; // attach to model
        });

        Log::info('Dispatch:', ['items' => $items]);
        return response()->json($items);
    }

    // Dispatch Items Report
    public function dispatch_item_report($id = null)
    {
        $selectedId = $id;
        // dd($id);
        $itemNames = ItemName::with('sizes')->get();
        $sizes = $itemNames->pluck('sizes')->flatten()->pluck('size')->unique();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();
        $saudas = Sauda::all();
        $dispatchs = Dispatch::all();

        $dispatchItems = DispatchItem::all();

        // dd($dispatchItems);
        return view('reports.dispatch_item_report', compact('itemNames', 'selectedId', 'warehouses', 'customers', 'dispatchs', 'dispatchItems', 'sizes', 'saudas'));
    }
    // sauda item report

    public function get_dispatch_item_report(Request $request)
    {

        $query = DispatchItem::query();
        // dd($request->all());

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $from = $request->from_date . ' 00:00:00';
            $to = $request->to_date . ' 23:59:59';

            $query->whereBetween('created_at', [$from, $to]);
        }

        if ($request->filled('dispatch_id') && $request->dispatch_id !== 'all') {
            $query->where('dispatch_id',  $request->dispatch_id);
        }

        // Customer filter
        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->whereHas('dispatch.customer', function ($q) use ($request) {
                $q->where('id', $request->customer_id);
            });
        }

        // Sauda number
        if ($request->filled('sauda_id') && $request->sauda_id !== 'all') {
            $query->where('sauda_id', $request->sauda_id);
        }

        // Item name
        if ($request->filled('item_name_id') && $request->item_name_id !== 'all') {
            $query->where('item_id', $request->item_name_id);
        }

        // Size
        if ($request->filled('item_size_id') && $request->item_size_id !== 'all') {
            $query->where('size_id', $request->item_size_id);
        }

        // Warehouse
        if ($request->filled('warehouse_id') && $request->warehouse_id !== 'all') {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $items = $query->with([
            'sauda',
            'dispatch.customer',
            'dispatch.party',
            'dispatch.warehouse',
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])->get();

        // Sort in PHP by dispatch date
        $items = $items->sortBy(function ($item) {
            return $item->dispatch?->date ?? now();
        })->values();

        // Log the final result of the query
        // Log::info('Dispatch Items:', ['items' => $items]);
        return response()->json($items);
    }

    // Invoice Report
    public function invoice_report($invoiceId = null, $dispatchId = null)
    {
        $selectedId = $invoiceId;
        $dispatchId = $dispatchId;
        // dd($dispatchId);

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        $invoices = Invoice::all();
        $dispatchs = Dispatch::all();
        // dd($invoices);
        return view('reports.invoice', compact('itemNames', 'warehouses', 'customers', 'dispatchs', 'invoices', 'selectedId', 'dispatchId'));
    }

    public function get_invoice_report(Request $request)
    {
        $query = Invoice::with(['customer', 'dispatch.warehouse', 'payment']);

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('invoice_id') && $request->invoice_id !== 'all') {
            $query->where('id', $request->invoice_id);
        }

        if ($request->filled('dispatch_id') && $request->dispatch_id !== 'all') {
            $query->where('dispatch_id', $request->dispatch_id);
        }

        if ($request->filled('invoice_status') && $request->invoice_status !== 'all') {
            $query->where('status', 'LIKE', '%' . $request->invoice_status . '%');
        }

        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        // Warehouse filter via relation
        if ($request->filled('warehouse_id') && $request->warehouse_id !== 'all') {
            $query->whereHas('dispatch', function ($q) use ($request) {
                $q->where('warehouse_id', $request->warehouse_id);
            });
        }

        $items = $query->get();


        foreach ($items as $invoice) {
            $invoice->paid_amt = number_format($invoice->payment->where('status', 'Approved')->sum('amount'), 2, '.', '');
        }

        // dd($items);

        Log::info('Invoices:', ['items' => $items]);
        return response()->json($items);
    }

    public function payment_report($id = null)
    {
        $selectedId = $id;
        // dd($selectedId);

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        $payments = Payment::all();
        $invoices = Invoice::all();
        $dispatchs = Dispatch::all();
        // dd($invoices);
        return view('reports.payment', compact('itemNames', 'warehouses', 'customers', 'dispatchs', 'payments', 'invoices', 'selectedId'));
    }

    public function get_payment_report(Request $request)
    {
        $query = Payment::query();
        // dd($request->all());


        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
            // dd($query);
        }
        if ($request->filled('invoice_id') && $request->invoice_id !== 'all') {
            $query->where('invoice_id',   $request->invoice_id);
        }

        if ($request->filled('payment_id') && $request->payment_id !== 'all') {
            $query->where('id',   $request->payment_id);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', 'LIKE', '%' . $request->status . '%');
        }


        if ($request->filled('dispatch_id') && $request->dispatch_id !== 'all') {
            $query->whereHas('invoice', function ($q) use ($request) {
                $q->where('dispatch_id', $request->dispatch_id);
            });
        }

        // Warehouse
        // if ($request->filled('warehouse_id') && $request->warehouse_id !== 'all') {
        //     $query->where('warehouse_id', $request->warehouse_id);
        // }

        $items = $query->with(['invoice.dispatch'])->get();

        Log::info('Invoices:', ['items' => $items]);
        return response()->json($items);
    }
    public function basic_price_report($id = null)
    {
        $selectedId = $id;
        // dd($selectedId);

        $itemNames = ItemName::with('sizes')->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $customers = Customer::all();

        $payments = Payment::all();
        $invoices = Invoice::all();
        $dispatchs = Dispatch::all();
        // dd($invoices);
        return view('reports.basic_price_report', compact('itemNames', 'warehouses', 'customers', 'dispatchs', 'payments', 'invoices', 'selectedId'));
    }


    public function get_basic_price_report(Request $request)
    {
        $query = ItemBasicPrice::query();
        // dd($request->all());


        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('updated_at', [$request->from_date, $request->to_date]);
            // dd($query);
        }

        if ($request->filled('group_name') && $request->group_name !== 'all') {
            $query->whereHas('itemName', function ($q) use ($request) {
                $q->where('item_group', $request->group_name);
            });
        }


        $items = $query->with(['itemName'])
            ->where('status', 'approved')
            ->orderBy('id', 'desc')
            ->get();
        // dd($items);

        Log::info('Basic Prices:', ['items' => $items]);
        return response()->json($items);
    }


    public function customer_report()
    {
        $parties = Customer::all();

        // dd($invoices);
        return view('reports.customer', compact(
            'parties',
        ));
    }

    public function get_customer(Request $request)
    {
        // 🟡 Sauda IDs (Approved / Partial Dispatched)
        $query = Sauda::query();

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('customer_id') && $request->customer_id !== 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        $query->whereIn('status', ['Approved', 'Partial Dispatched', 'Completed']);

        $sauda_ids = $query->pluck('id');


        if ($sauda_ids->isEmpty()) {
            return response()->json([]);
        }

        // Only approved dispatches
        $dispatches = Dispatch::with(['customer', 'broker', 'party'])
            ->where('status', 'Approved')
            ->where(function ($q) use ($sauda_ids) {
                foreach ($sauda_ids as $id) {
                    $q->orWhereJsonContains('sauda_id', (string) $id);
                }
            })
            ->get();

        // Group by customer
        // $grouped = $dispatches->groupBy('customer_id')->map(function ($customerDispatches) {
        //     $customer = $customerDispatches->first()->customer;
        //     $customerName = optional($customer)->name ?? 'N/A';

        //     // Order type set karo (first dispatch se)
        //     $firstDispatch = $customerDispatches->first();
        //     $orderType = ($firstDispatch->dispatch_for == 'Self') ? 'Direct' : 'Broker';
        //     // dd($orderType);
        //     $mobile = optional($customer)->phone ?? '';
        //     $totalQty = $customerDispatches->sum('total__dis_quantity');

        //     // Group brokers/parties (EXCLUDE 'NA' entries)
        //     $brokers = $customerDispatches->groupBy(function ($d) {
        //         if (!empty($d->broker_id)) return 'broker_' . $d->broker_id;
        //         if (!empty($d->party_id)) return 'party_' . $d->party_id;
        //         return 'NA';
        //     })->map(function ($group, $key) {
        //         $first = $group->first();
        //         $name = str_starts_with($key, 'broker_')
        //             ? (optional($first->broker)->name ?? 'NA')
        //             : (str_starts_with($key, 'party_')
        //                 ? (optional($first->party)->name ?? 'NA')
        //                 : 'NA');

        //         return [
        //             'broker_name' => $name,
        //             'qty' => $group->sum('total__dis_quantity'),
        //         ];
        //     })->filter(function ($broker) { // ✅ NA को filter out करें
        //         return $broker['broker_name'] !== 'NA';
        //     })->values();

        //     return [
        //         'customer_name' => $customerName,
        //         'mobile' => $mobile,
        //         'order_type' => $orderType,
        //         'total_qty' => $totalQty,
        //         'brokers' => $brokers,
        //     ];
        // })->values();


        $grouped = $dispatches->groupBy('customer_id')->map(function ($customerDispatches) {
            $customer = $customerDispatches->first()->customer;
            $customerName = optional($customer)->name ?? 'N/A';

            // Order type set karo (first dispatch se)
            $firstDispatch = $customerDispatches->first();
            $orderType = ($firstDispatch->dispatch_for == 'Self') ? 'Direct' : 'Broker';

            $mobile = optional($customer)->phone ?? '';
            $totalQty = $customerDispatches->sum('total__dis_quantity');

            // Group brokers/parties (EXCLUDE 'NA' entries)
            $brokers = $customerDispatches->groupBy(function ($d) {
                if (!empty($d->broker_id)) return 'broker_' . $d->broker_id;
                if (!empty($d->party_id)) return 'party_' . $d->party_id;
                return 'NA';
            })->map(function ($group, $key) {
                $first = $group->first();
                $name = str_starts_with($key, 'broker_')
                    ? (optional($first->broker)->name ?? 'NA')
                    : (str_starts_with($key, 'party_')
                        ? (optional($first->party)->name ?? 'NA')
                        : 'NA');

                return [
                    'broker_name' => $name,
                    'qty' => $group->sum('total__dis_quantity'),
                ];
            })->filter(function ($broker) {
                // ✅ NA को हटा दो
                return $broker['broker_name'] !== 'NA';
            })->values();

            // ✅ Agar brokers group me data hai to totalQty null kar do
            if ($brokers->isNotEmpty()) {
                $totalQty = null;
            }

            return [
                'customer_name' => $customerName,
                'mobile' => $mobile,
                'order_type' => $orderType,
                'total_qty' => $totalQty, // will be null if brokers exist
                'brokers' => $brokers,
            ];
        })->values();


        // dd($grouped);

        return response()->json($grouped);
    }
}
