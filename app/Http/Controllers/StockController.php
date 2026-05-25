<?php

namespace App\Http\Controllers;

use App\Exports\StockExport;
use App\Imports\StockImport;
use App\Models\Stock;
use App\Models\ItemName;
use App\Models\ItemSize;
use App\Models\LengthMaster;
use App\Models\SaudaGroup;
use App\Models\SaudaItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\StockTransactionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StockController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Stock-Index', ['only' => ['index']]);
        $this->middleware('permission:Stock-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Stock-Index', ['only' => ['index']]);
        $this->middleware('permission:Stock-SunilSponge-PDF', ['only' => ['downloadPDF']]);
        $this->middleware('permission:Stock-SunilSteel-PDF', ['only' => ['SunilSponge_downloadPDF']]);
    }
    // Show list of stocks
    public function index()
    {
        $stocks = Stock::with([
            'users',
            'itemName' => function ($q) {
                $q->withTrashed();
            },
            'size' => function ($q) {
                $q->withTrashed();
            },
            'warehouse'
        ])
            ->orderByRaw('CASE WHEN reserved_qty > 0 THEN 0 ELSE 1 END') // 0 => top, 1 => bottom
            ->orderByDesc('updated_at') // latest updated first
            ->get();

        foreach ($stocks as $stock) {
            $stock->reserved_qty = $stock->reserved_qty ?? 0;
            $saudaitems = SaudaItem::with([
                'sauda',
                'item' => function ($q) {
                    $q->withTrashed();
                },
                'size' => function ($q) {
                    $q->withTrashed();
                }
            ])->where('item_id', $stock->item_id)
                ->where('size_id', $stock->size_id)
                ->where('length', $stock->length)
                ->whereIn('status', ['Approved', 'Partial Dispatched'])
                ->latest('updated_at')
                ->get();
            // ->sum('quantity');

            $stock->sauda_items = $saudaitems;
        }

        $warehouses = Warehouse::select('id', 'prefix')->get();
        $groups = SaudaGroup::select('id', 'sauda_group')->get();
        $users = User::where('user_type', 'web')->select('id', 'name', 'last_name')->get();
        // dd($stocks);

        return view('stocks.index', compact('stocks',  'warehouses', 'users', 'groups'));
    }

    // Show beam channel stock create
    public function beam_channel_stock_create()
    {
        $itemNames = ItemName::whereIn('item_group', ['Light Channel', 'Heavy Channel'])->select('id', 'name')->distinct()->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $lengths = LengthMaster::select('id', 'length')->get();
        $users = User::where('user_type', 'web')->select('id', 'name', 'last_name')->get();

        return view('stocks.beam_channel_create', compact('itemNames', 'warehouses', 'users', 'lengths'));
    }
    // Show create stock form
    public function create()
    {
        $itemNames = ItemName::select('id', 'name')->distinct()->get();
        $warehouses = Warehouse::select('id', 'prefix')->latest('updated_at')->get();
        $lengths = LengthMaster::select('id', 'length')->get();
        $users = User::where('user_type', 'web')->select('id', 'name', 'last_name')->get();

        return view('stocks.create', compact('itemNames', 'warehouses', 'users', 'lengths'));
    }

    public function store(Request $request)
    {
        try {
            // Check for existing stock with same combination
            if ($request->has('item_id') && is_array($request->item_id)) {
                // Loop for multiple items (create)
                foreach ($request->item_id as $index => $item_id) {
                    $size_id = $request->size_id[$index] ?? null;
                    $length = $request->length[$index] ?? null;

                    // Check if stock already exists
                    $stock = Stock::where('item_id', $item_id)
                        ->where('size_id', $size_id)
                        ->where('length', $length)
                        ->first();

                    if ($stock) {

                        if ($request->warehouse_id == 1) {
                            // If exists, update available quantity
                            $stock->sunil_sponge += $request->quantity[$index];
                        } else {
                            // If exists, update available quantity
                            $stock->sunil_steel += $request->quantity[$index];
                        }

                        $stock->save();
                    } else {
                        // dd($item_data);
                        if ($request->warehouse_id == 1) {
                            Stock::create([
                                'item_id'       => $item_id,
                                'size_id'       => $size_id,
                                'length'       => $length,
                                'sunil_sponge'     => $request->quantity[$index],
                            ]);
                        } else {
                            Stock::create([
                                'item_id'       => $item_id,
                                'size_id'       => $size_id,
                                'length'       => $length,
                                'sunil_steel'      => $request->quantity[$index],
                            ]);
                        }
                    }

                    StockTransactionService::record([
                        'user_id' => $request->user_id,
                        'warehouse_id' => $request->warehouse_id,
                        'customer_id' =>  null,
                        'refrence_id' =>  null,
                        'item_id' => $item_id,
                        'size_id' => $size_id,
                        'length' =>  $length,
                        'quantity' => $request->quantity[$index],
                        'remark' =>  null,
                        'type' => 'Add Stock',
                        'operation' => 'Addition',
                    ]);
                }
            }


            return redirect()->route('stocks.index')->with('success', 'Stock saved successfully.');
        } catch (\Exception $e) {
            Log::error('Stock Store Error: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong while saving stock.');
        }
    }
    // Show stock detail
    public function show($id)
    {
        //
    }

    // Show stock edit form
    public function edit($id)
    {
        $stock = Stock::with(['itemName', 'size', 'warehouse'])->findOrFail($id);
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::where('item_name_id', $stock->item_name_id)->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();

        return view('stocks.edit', compact('stock', 'itemNames', 'itemSizes', 'warehouses'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|numeric|min:1',
            'remark'   => 'nullable|string|max:255',
        ]);

        try {
            $stock = Stock::findOrFail($id);

            $stock->quantity = $request->quantity;
            $stock->remark   = $request->remark;
            $stock->save();

            return redirect()->route('stocks.index')->with('success', 'Stock updated successfully.');
        } catch (\Exception $e) {
            Log::error('Stock Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update stock. Please try again.');
        }
    }

    // Delete stock
    public function destroy($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();
        return redirect()->route('stocks.index')->with('delete', 'Stock deleted successfully.');
    }


    // Controller method
    public function getSizesByItem($id)
    {
        $sizes = ItemSize::where('item_name_id', $id)->get(['id', 'size', 'weight']);
        return response()->json(['sizes' => $sizes]);
    }


    public function getWeightBySize($id)
    {
        $size = ItemSize::find($id);
        return response()->json([
            'weight' => $size?->weight
        ]);
    }



    public function exportTemplate(Request $request)
    {
        $warehouseId = $request->input('warehouse_id');

        return Excel::download(new StockExport($warehouseId), 'stocks.xlsx');
    }

    public function importStock(Request $request)
    {
        // dd($request->all());

        $request->validate([

            'file' => 'required|mimes:xlsx',
        ]);

        try {
            $import = new StockImport;
            Excel::import($import, $request->file('file'));

            if (!empty(session('import_errors'))) {
                return back()->with('error', 'Import failed due to validation errors.');
            }

            if (!$import->changed) {
                return back()->with('info', 'No changes found. Nothing was imported.');
            }

            return back()->with('success', 'Stock imported successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }



    public function downloadExcel(Request $request)
    {
        $groupName = $request->group_name;
        $warehouseId = $request->warehouse_id;

        if ($groupName == 'All') {
            return $this->downloadAllExcel($warehouseId);
        } elseif ($groupName == 'FSR') {
            return $this->downloadFSRExcel($groupName, $warehouseId);
        } elseif ($groupName == "Light Channel") {
            return $this->downloadLightChannelExcel($groupName, $warehouseId);
        } elseif ($groupName == "Heavy Channel") {
            return $this->downloadHeavyChannelExcel($groupName, $warehouseId);
        } elseif ($groupName == "Beam") {
            return $this->downloadHeavyChannelExcel($groupName, $warehouseId);
        } else {
            return $this->downloadDefaultExcel($groupName, $warehouseId);
        }

        abort(404, 'Invalid Group ID');
    }

    private function downloadAllExcel($warehouseId)
    {
        $warehouse = Warehouse::find($warehouseId);
        // dd($warehouse);

        $spreadsheet = new Spreadsheet();

        // 1. FSR Sheets
        $this->appendFSRSheets($spreadsheet, $warehouseId);

        // 2. Light Channel Sheets
        $this->appendChannelSheets($spreadsheet, "Light Channel", $warehouseId, [4 => 'Light Channel']);

        // 3. Heavy Channel Sheets
        $this->appendChannelSheets($spreadsheet, "Heavy Channel", $warehouseId, [
            5 => 'Heavy Channel',
            6 => 'Beam'
        ]);

        // 4. Default (other groups if needed)
        // $this->appendDefaultSheets($spreadsheet, $warehouseId);

        // Remove the blank default sheet (index 0)
        if ($spreadsheet->getSheetCount() > 0) {
            $spreadsheet->removeSheetByIndex(0);
        }

        $spreadsheet->setActiveSheetIndex(0);

        //  Make file name from prefix
        $prefix = strtolower($warehouse->prefix ?? 'warehouse');
        $prefix = preg_replace('/[^a-z0-9]+/', '_', $prefix); // replace spaces/specials with _
        $fileName = "stock_all_" . $prefix . ".xlsx";


        return $this->DownloadReport($spreadsheet, $fileName);
    }


    private function appendFSRSheets($spreadsheet, $warehouseId)
    {
        $warehouse = Warehouse::find($warehouseId);
        $itemName = ItemName::select('id')->where('item_group', 'FSR')->distinct()->get();

        $itemSizes = ItemSize::whereIn('item_name_id', $itemName->pluck('id'))
            ->orderBy('item_name_id')
            ->orderBy('size')
            ->get()
            ->groupBy('item_name_id');

        $sheetTitles = [1 => 'Round', 2 => 'Square', 3 => 'Flat'];

        $stocks = Stock::with('itemName', 'size', 'warehouse')->get();

        foreach ($sheetTitles as $itemId => $title) {
            if (isset($itemSizes[$itemId]) && $itemSizes[$itemId]->isNotEmpty()) {
                $headers = ['Item', 'R', '18', '20', '22', 'SL', 'FL'];
                $items = $itemSizes[$itemId]->pluck('size')->toArray();

                $this->buildSheet($spreadsheet, $title, $headers, $items, $stocks, $itemId, $warehouse->prefix);
            }
        }
    }

    private function appendChannelSheets($spreadsheet, $groupName, $warehouseId, $sheetConfig)
    {
        $warehouse = Warehouse::find($warehouseId);
        $itemIds = ItemName::select('id')->where('item_group', $groupName)->distinct()->get();

        $itemSizes = ItemSize::whereIn('item_name_id', $itemIds->pluck('id'))
            ->orderBy('item_name_id')
            ->orderBy('size')
            ->get()
            ->groupBy('item_name_id');

        $stocks = Stock::with('itemName', 'size', 'warehouse')
            ->whereIn('item_id', $itemIds->pluck('id'))
            ->get();

        foreach ($sheetConfig as $itemId => $title) {
            if (isset($itemSizes[$itemId]) && $itemSizes[$itemId]->isNotEmpty()) {
                $headers = ['FT', 'MT.'];
                $items = $itemSizes[$itemId]->pluck('size')->toArray();

                $this->buildChannelSheet($spreadsheet, $title, $headers, $items, $stocks, $itemId, $warehouse->prefix);
            }
        }
    }

    public function downloadFSRExcel($groupName, $warehouseId)
    {
        $warehouse = Warehouse::find($warehouseId);

        $itemName = ItemName::select('id')->where('item_group', $groupName)->distinct()->get();

        $spreadsheet = new Spreadsheet();

        // Get all item sizes grouped by item_name_id
        $itemSizes = ItemSize::whereIn('item_name_id', $itemName->pluck('id'))
            ->orderBy('item_name_id')
            ->orderBy('size')
            ->get()
            ->groupBy('item_name_id');

        // Define sheets dynamically
        $sheets = [];
        $sheetTitles = [1 => 'Round', 2 => 'Square', 3 => 'Flat'];

        foreach ($sheetTitles as $itemId => $title) {
            if (isset($itemSizes[$itemId]) && $itemSizes[$itemId]->isNotEmpty()) {
                $sheets[] = [
                    'title'   => $title,
                    'headers' => ['Item', 'R', '18', '20', '22', 'SL', 'FL'],
                    'items'   => $itemSizes[$itemId]->pluck('size')->toArray(),
                    'item_id' => $itemId,
                ];
            }
        }

        $stocks = Stock::with('itemName', 'size', 'warehouse')->get();

        // Build all sheets - pass warehouse prefix
        foreach ($sheets as $sheetData) {
            $this->buildSheet($spreadsheet, $sheetData['title'], $sheetData['headers'], $sheetData['items'], $stocks, $sheetData['item_id'], $warehouse->prefix);
        }

        // Remove default worksheet if not used
        if ($spreadsheet->getSheetCount() > count($sheets)) {
            $spreadsheet->removeSheetByIndex(0);
        }

        // Set default active sheet
        $spreadsheet->setActiveSheetIndexByName('Round');

        return $this->DownloadReport($spreadsheet, "stock_fsr_report_download.xlsx");
    }

    /**
     * Build single sheet with items in rows and lengths in columns
     */
    private function buildSheet($spreadsheet, $title, $headers, $items, $stocks, $itemId, $warehousePrefix)
    {
        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle($title);

        $lastColLetter = Coordinate::stringFromColumnIndex(count($headers));

        // Reduce merge range to leave space for date (merge all columns except the last one)
        $lastColIndex = Coordinate::columnIndexFromString($lastColLetter);
        $mergeEndCol = Coordinate::stringFromColumnIndex($lastColIndex - 1);

        // Warehouse prefix name on top - dynamic (merged except last column)
        $sheet->mergeCells("A1:{$mergeEndCol}1");
        // Concatenate warehouse prefix with current date and time in the desired format
        $currentDateTime = now()->format('(d/m/Y h:i A)');
        $sheet->setCellValue('A1', $warehousePrefix . " " . $currentDateTime);

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center')->setVertical('center');




        // Title (Round, Square, Flat) - moved to row 3
        $sheet->mergeCells("A2:{$lastColLetter}2");
        $sheet->setCellValue('A2', strtoupper($title));
        $sheet->getStyle('A2')->getFont()->setBold(true);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center')->setVertical('center');

        // Headers (Lengths will be in columns) - moved to row 4
        $sheet->fromArray($headers, null, 'A3');
        $sheet->getStyle("A3:{$lastColLetter}3")->getFont()->setBold(true);

        // //  Set fixed column widths (not auto)
        // foreach (range('A', $lastColLetter) as $col) {
        //     $sheet->getColumnDimension($col)->setWidth(20); // You can adjust (15, 18, 25 etc.)
        // }

        // Freeze header row and first column for better navigation
        $sheet->freezePane('B4'); // Changed to row 5

        // Items in rows - starting from row 4
        $row = 4;
        $rowMap = [];

        // Pre-process items to add "MM" only if item_id is 1
        $items = array_map(function ($item) use ($itemId) {
            if ($itemId === 1 && is_numeric($item) && !str_ends_with($item, 'MM')) {
                return $item . ' MM';
            }
            return $item;
        }, $items);

        foreach ($items as $item) {
            // Put item name in first column (A)
            $sheet->setCellValue("A{$row}", $item);

            // Create mapping for item sizes to row numbers
            if (preg_match('/\d+/', $item, $m)) {
                $rowMap[$m[0]] = $row;
            }
            $row++;
        }

        // Columns map - map header values to column letters
        $colMap = [];
        foreach ($headers as $i => $header) {
            $colMap[$header] = Coordinate::stringFromColumnIndex($i + 1);
        }

        // Process stock data using the separate function
        $this->processStockData($sheet, $stocks, $itemId, $headers, $colMap, $lastColLetter, $rowMap, $warehousePrefix);

        // Borders for the entire data area
        $sheet->getStyle("A1:{$lastColLetter}" . ($row - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $sheet->getStyle("A2:{$lastColLetter}2")
            ->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('D9E1F2'); // light blue shade


    }

    private function processStockData($sheet, $stocks, $itemId, &$headers, &$colMap, &$lastColLetter, $rowMap, $warehousePrefix)
    {
        // dd($warehousePrefix);

        foreach ($stocks as $stock) {
            if ($stock->item_id != $itemId) continue;

            $sizeName = $stock->size->size ?? null;
            if (!$sizeName) continue;

            // Extract numeric part from size name for row mapping
            $rowKey = null;
            if (preg_match('/\d+/', $sizeName, $m)) {
                $rowKey = $m[0];
            }

            $length = trim((string)$stock->length);

            $qty = ($warehousePrefix == "Sunil Sponge") ? $stock->sunil_sponge : $stock->sunil_steel;

            // Find the correct row and column
            if ($rowKey && isset($rowMap[$rowKey])) {
                // Look for matching column in headers
                $targetColumn = null;

                // Convert length to string for consistent comparison
                $searchLength = (string)$length;

                // Check if the length exists as a header (exact match)
                if (isset($colMap[$searchLength])) {
                    $targetColumn = $colMap[$searchLength];
                }
                // If not found, try case-insensitive match for string headers
                elseif (!is_numeric($searchLength)) {
                    foreach ($colMap as $header => $columnLetter) {
                        // For string headers, do case-insensitive comparison
                        if (strcasecmp((string)$header, $searchLength) === 0) {
                            $targetColumn = $columnLetter;
                            break;
                        }
                    }
                }

                // If column found, use it
                if ($targetColumn) {
                    $cell = $targetColumn . $rowMap[$rowKey];
                }
                // If still not found, add to the column AFTER the last header
                else {
                    // Get the last column letter and move to next column
                    $lastHeader = $headers[count($headers) - 1]; // Safe way to get last header
                    $lastColumnLetter = $colMap[$lastHeader];

                    // Convert column letter to index, increment, and convert back to letter
                    $lastColumnIndex = Coordinate::columnIndexFromString($lastColumnLetter);
                    $nextColumnIndex = $lastColumnIndex + 1;
                    $targetColumn = Coordinate::stringFromColumnIndex($nextColumnIndex);

                    // Add the new header if it doesn't exist
                    $newHeader = $searchLength;
                    if (!in_array($newHeader, $headers)) {
                        // Add header to the next column
                        $headerCell = $targetColumn . '3'; // Header row is row 3
                        $sheet->setCellValue($headerCell, $newHeader);
                        $sheet->getStyle($headerCell)->getFont()->setBold(true);

                        // Update headers array and colMap for future reference
                        $headers[] = $newHeader;
                        $colMap[$newHeader] = $targetColumn;

                        // Update last column letter
                        $lastColLetter = Coordinate::stringFromColumnIndex(count($headers));
                    }
                }

                $cell = $targetColumn . $rowMap[$rowKey];

                // Format quantity with 3 decimals
                $sheet->setCellValue($cell, number_format((float)$qty, 3, '.', ''));
                $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('0.000');

                // Add background color for better visibility
                // if ($qty > 0) {
                //     $sheet->getStyle($cell)->getFill()
                //         ->setFillType(Fill::FILL_SOLID)
                //         ->getStartColor()->setARGB('FFE6F3FF');
                // }
            }
        }
    }


    /**
     * Download Excel file
     */
    private function DownloadReport($spreadsheet, $fileName)
    {
        $writer = new Xlsx($spreadsheet);
        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="' . $fileName . '"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }



    // separated one part
    private function addTotalRows($sheet, $items, $maxDataRows)
    {
        $currentCol = 1;
        $commonTotalRow = max($maxDataRows) + 3; // Find the maximum row and add 3 for spacing

        foreach ($items as $itemIndex => $itemName) {
            $ftCol = Coordinate::stringFromColumnIndex($currentCol);
            $mtCol = Coordinate::stringFromColumnIndex($currentCol + 1);

            $startRow = 4; // Headers are in row 3, so data starts at row 4
            $endRow = $startRow + $maxDataRows[$currentCol] - 1;

            // Add Total row
            $sheet->setCellValue("{$ftCol}{$commonTotalRow}", "Total");
            $sheet->setCellValue("{$mtCol}{$commonTotalRow}", "=SUM({$mtCol}{$startRow}:{$mtCol}{$endRow})");

            // Style the Total row
            $sheet->getStyle("{$ftCol}{$commonTotalRow}:{$mtCol}{$commonTotalRow}")->getFont()->setBold(true);
            $sheet->getStyle("{$mtCol}{$commonTotalRow}")->getNumberFormat()->setFormatCode('0.000');

            $currentCol += 2;
        }
    }


    private function findLastDataRow($sheet, $items)
    {
        $maxRow = 0;
        foreach ($items as $index => $item) {
            $col = Coordinate::stringFromColumnIndex(($index * 2) + 2); // MT column for each group (2 columns per group)
            for ($row = 1; $row <= 100; $row++) {
                if ($sheet->getCell("{$col}{$row}")->getValue() !== null) {
                    $maxRow = max($maxRow, $row);
                }
            }
        }
        return $maxRow;
    }

    // end light channel

    private function downloadChannelExcel($groupName, $warehouseId, $sheetConfig, $fileName)
    {
        $warehouse = Warehouse::find($warehouseId);
        if ($groupName == 'Beam') {
            $itemIds = ItemName::select('id')->where('name', 'Beam')->where('item_group', 'Heavy Channel')->distinct()->get();
            // dd($itemIds);
        } else {
            $itemIds = ItemName::select('id')->where('item_group', $groupName)->distinct()->get();
        }

        $spreadsheet = new Spreadsheet();

        // Get all item sizes grouped by item_name_id
        $itemSizes = ItemSize::whereIn('item_name_id', $itemIds->pluck('id'))
            ->orderBy('item_name_id')
            ->orderBy('size')
            ->get()
            ->groupBy('item_name_id');

        $sheets = [];

        foreach ($sheetConfig as $itemId => $title) {
            if (isset($itemSizes[$itemId]) && $itemSizes[$itemId]->isNotEmpty()) {
                $sheets[] = [
                    'title'   => $title,
                    'headers' => ['FT', 'MT.'],
                    'items'   => $itemSizes[$itemId]->pluck('size')->toArray(),
                    'item_id' => $itemId,
                ];
            }
        }

        // dd($itemSizes);
        $stocks = Stock::with('itemName', 'size', 'warehouse')
            ->whereIn('item_id', $itemIds->pluck('id'))
            ->get();

        // dd($stocks);
        // Build all sheets
        foreach ($sheets as $sheetData) {
            $this->buildChannelSheet($spreadsheet, $sheetData['title'], $sheetData['headers'], $sheetData['items'], $stocks, $sheetData['item_id'], $warehouse->prefix);
        }

        // Remove default worksheet if not used
        if ($spreadsheet->getSheetCount() > count($sheets)) {
            $spreadsheet->removeSheetByIndex(0);
        }

        // Set default active sheet to first available sheet
        if (!empty($sheets)) {
            $spreadsheet->setActiveSheetIndexByName($sheets[0]['title']);
        }


        return $this->DownloadReport($spreadsheet, $fileName);
    }

    // Light Channel Excel
    public function downloadLightChannelExcel($groupName, $warehouseId)
    {

        $sheetConfig = [4 => 'Channels']; // Light Channel configuration
        return $this->downloadChannelExcel($groupName, $warehouseId, $sheetConfig, "stock_light_channel_report.xlsx");
    }

    // Heavy Channel Excel
    public function downloadHeavyChannelExcel($groupName, $warehouseId)
    {
        $sheetConfig = [
            5 => 'Channels',
            6 => 'Beam'
        ]; // Heavy Channel configuration
        // dd($sheetConfig);
        return $this->downloadChannelExcel($groupName, $warehouseId, $sheetConfig, "stock_heavy_channel_report.xlsx");
    }

    private function buildChannelSheet($spreadsheet, $title, $headers, $items, $stocks, $itemId, $warehousePrefix)
    {

        $sheet = $spreadsheet->createSheet();
        $sheet->setTitle($title);

        $columnsPerGroup = 2;
        $totalColumns = count($items) * $columnsPerGroup;
        $lastColLetter = Coordinate::stringFromColumnIndex($totalColumns);

        // Set header with dynamic warehouse name
        $this->setSheetHeader($sheet, $warehousePrefix, $lastColLetter);

        $currentCol = 1;
        $row = 2;
        $maxDataRows = [];

        foreach ($items as $itemIndex => $itemName) {
            $this->setItemHeader($sheet, $itemName, $currentCol, $row);
            $this->setColumnHeaders($sheet, $currentCol, $row + 1);

            $dataRowCount = $this->processChannelStockData($sheet, $stocks, $itemName, $currentCol, $row + 2, $warehousePrefix);
            // dd($items);
            $maxDataRows[$currentCol] = $dataRowCount;

            $currentCol += 2;
            $row = 2;
        }

        // $this->addTotalRows($sheet, $items, $maxDataRows);
        $this->applyStyles($sheet, $items, $lastColLetter);
    }

    private function processChannelStockData($sheet, $stocks, $itemName, $startCol, $row, $warehousePrefix)
    {
        $ftCol = Coordinate::stringFromColumnIndex($startCol);
        $mtCol = Coordinate::stringFromColumnIndex($startCol + 1);

        $filteredStocks = $stocks->filter(function ($stock) use ($itemName) {
            return $stock->size->size == $itemName;
        });
        // dd($filteredStocks);
        $startRow = $row; // Remember the starting row for SUM formula


        foreach ($filteredStocks as $stock) {
            $length = trim((string)$stock->length);

            $qty = $warehousePrefix == "Sunil Sponge" ? $stock->sunil_sponge : $stock->sunil_steel;

            $sheet->setCellValue("{$ftCol}{$row}", $length); // FT column gets length
            $sheet->setCellValue("{$mtCol}{$row}", number_format((float)$qty, 3, '.', '')); // MT column gets quantity

            $sheet->getStyle("{$mtCol}{$row}")->getNumberFormat()->setFormatCode('0.000');


            $row++;
        }
        // Add Total row after all stock entries
        if ($filteredStocks->count() > 0) {
            $sheet->setCellValue("{$ftCol}{$row}", "Total");
            $sheet->setCellValue("{$mtCol}{$row}", "=SUM({$mtCol}{$startRow}:{$mtCol}" . ($row - 1) . ")");

            // Style the Total row
            $sheet->getStyle("{$ftCol}{$row}:{$mtCol}{$row}")->getFont()->setBold(true);
            $sheet->getStyle("{$mtCol}{$row}")->getNumberFormat()->setFormatCode('0.000');

            $row++; // Move to next row after total
        }
    }

    private function setSheetHeader($sheet, $warehousePrefix, $lastColLetter)
    {
        $sheet->mergeCells("A1:{$lastColLetter}1");
        // Concatenate warehouse prefix with current date and time in the desired format
        $currentDateTime = now()->format('(d/m/Y h:i A)');
        $sheet->setCellValue('A1', $warehousePrefix . " " . $currentDateTime);

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center')->setVertical('center');

        $currentDateTime = now()->format('d-m-Y H:i:s');
        $sheet->setCellValue($lastColLetter . '1', $currentDateTime);
        $sheet->getStyle($lastColLetter . '1')->getFont()->setBold(true)->setSize(10);
        $sheet->getStyle($lastColLetter . '1')->getAlignment()->setHorizontal('right')->setVertical('center');
    }

    private function setItemHeader($sheet, $itemName, $currentCol, $row)
    {
        $startCol = Coordinate::stringFromColumnIndex($currentCol);
        $endCol = Coordinate::stringFromColumnIndex($currentCol + 1);

        $sheet->mergeCells("{$startCol}{$row}:{$endCol}{$row}");
        $sheet->setCellValue("{$startCol}{$row}", $itemName);
        $sheet->getStyle("{$startCol}{$row}")->getFont()->setBold(true);
        $sheet->getStyle("{$startCol}{$row}")->getAlignment()->setHorizontal('center');
    }

    private function setColumnHeaders($sheet, $currentCol, $row)
    {
        $ftCol = Coordinate::stringFromColumnIndex($currentCol);
        $mtCol = Coordinate::stringFromColumnIndex($currentCol + 1);

        $sheet->setCellValue("{$ftCol}{$row}", "FT");
        $sheet->setCellValue("{$mtCol}{$row}", "MT.");
        $sheet->getStyle("{$ftCol}{$row}:{$mtCol}{$row}")->getFont()->setBold(true);
    }

    private function applyStyles($sheet, $items, $lastColLetter)
    {
        $lastDataRow = $this->findLastDataRow($sheet, $items);
        $sheet->getStyle("A1:{$lastColLetter}{$lastDataRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        // foreach (range('A', $lastColLetter) as $column) {
        //     $sheet->getColumnDimension($column)->setAutoSize(true);
        // }

        // ✅ Apply yellow fill for all header rows (row 3, 4… depending)
        foreach ([2, 3] as $headerRow) { // adjust if headers vary
            $sheet->getStyle("A{$headerRow}:{$lastColLetter}{$headerRow}")
                ->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFFE0'); // light yellow
        }
    }

    // public function downloadPDF()
    // {
    //     // dd('hii');
    //     // 1️⃣ Get data from DB
    //     // $stocks = Stock::with(['itemName', 'size'])->get();

    //     $stocks = Stock::with(['itemName', 'size'])
    //         ->whereHas('itemName', function ($query) {
    //             $query->whereIn('name', [
    //                 'M.S.ROUND',
    //                 'M.S.SQUARE',
    //                 'M.S.FLAT',
    //                 'M.S.LIGHT CHANNEL'
    //             ]);
    //         })
    //         ->where(function ($query) {
    //             $query->whereHas('itemName', function ($q) {
    //                 $q->whereIn('name', ['M.S.ROUND', 'M.S.SQUARE', 'M.S.FLAT']);
    //             })
    //                 ->orWhere(function ($q) {
    //                     $q->whereHas('itemName', function ($itemQuery) {
    //                         $itemQuery->where('name', 'M.S.LIGHT CHANNEL');
    //                     })
    //                         ->whereHas('size', function ($sizeQuery) {
    //                             $sizeQuery->where('size', 'NOT LIKE', '100x%')
    //                                 ->whereRaw("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(size, 'x', 1), ' ', -1) AS UNSIGNED) < 100");
    //                         });
    //                 });
    //         })
    //         ->get();
    //     // Calculate totals based on categories (case insensitive)
    //     $totals = [
    //         'round' => 0,
    //         'square' => 0,
    //         'flat' => 0,
    //         'channel' => 0
    //     ];

    //     foreach ($stocks as $stock) {
    //         $category = strtoupper($stock->itemName->name ?? 'Other');
    //         $weight = $stock->sunil_steel ?? 0;

    //         if (str_contains($category, 'ROUND')) {
    //             $totals['round'] += $weight;
    //         } elseif (str_contains($category, 'SQUARE')) {
    //             $totals['square'] += $weight;
    //         } elseif (str_contains($category, 'FLAT')) {
    //             $totals['flat'] += $weight;
    //         } elseif (str_contains($category, 'CHANNEL')) {
    //             $totals['channel'] += $weight;
    //         }
    //     }

    //     $grouped = $stocks->groupBy(function ($stock) {
    //         return $stock->itemName->name ?? 'Other';
    //     });

    //     $totals['total'] = $totals['round'] + $totals['square'] + $totals['flat'] + $totals['channel'];

    //     // Format all totals to 2 decimal places
    //     foreach ($totals as $key => $value) {
    //         $totals[$key] = number_format($value, 2);
    //     }

    //     $pdf = Pdf::loadView('pdf.stocks_report', [
    //         'grouped' => $grouped,
    //         'date' => now()->format('d.m.y'),
    //         'totals' => $totals // Pass totals to view
    //     ])->setPaper('a4', 'portrait');

    //     // dd($pdf);
    //     // 4️⃣ Download PDF
    //     return $pdf->download('SunillSteel_Stock_Report' . '.pdf');
    // }

    // With New logic Of Tested & Rejected 

    public function downloadPDF()
    {
        // 1️⃣ Fetch stocks with conditions
        $stocks = Stock::with(['itemName', 'size'])
            ->whereHas('itemName', function ($query) {
                $query->whereIn('name', [
                    'M.S.ROUND',
                    'M.S.SQUARE',
                    'M.S.FLAT',
                    'M.S.LIGHT CHANNEL'
                ]);
            })
            ->where(function ($query) {
                $query->whereHas('itemName', function ($q) {
                    $q->whereIn('name', ['M.S.ROUND', 'M.S.SQUARE', 'M.S.FLAT']);
                })
                    ->orWhere(function ($q) {
                        $q->whereHas('itemName', function ($itemQuery) {
                            $itemQuery->where('name', 'M.S.LIGHT CHANNEL');
                        })
                            ->whereHas('size', function ($sizeQuery) {
                                $sizeQuery->where('size', 'NOT LIKE', '100x%')
                                    ->whereRaw("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(size, 'x', 1), ' ', -1) AS UNSIGNED) < 100");
                            });
                    });
            })
            ->get();

        // 2️⃣ Split stocks by ending character in `length`
        $testedStocks = $stocks->filter(function ($stock) {
            return str_ends_with(strtoupper(trim($stock->length ?? '')), 'T');
        });

        $rejectedStocks = $stocks->filter(function ($stock) {
            return str_ends_with(strtoupper(trim($stock->length ?? '')), 'REJ');
        });

        $normalStocks = $stocks->reject(function ($stock) {
            $length = strtoupper(trim($stock->length ?? ''));
            return str_ends_with($length, 'T') || str_ends_with($length, 'REJ');
        });

        // dd([
        //     'testedStocks' => $testedStocks->pluck('length'),
        //     'rejectedStocks' => $rejectedStocks->pluck('length'),
        //     'normalStocks' => $normalStocks->pluck('length'),
        // ]);

        // 🧪 Calculate simple total for Tested and Rejected
        // $testedTotal = $testedStocks->sum('sunil_steel');
        // $rejectedTotal = $rejectedStocks->sum('sunil_steel');


        // 3️⃣ Group for display in PDF
        $groupedNormal = $normalStocks->groupBy(fn($s) => $s->itemName->name ?? 'Other');
        $groupedTested = $testedStocks->groupBy(fn($s) => $s->itemName->name ?? 'Other');
        $groupedRejected = $rejectedStocks->groupBy(fn($s) => $s->itemName->name ?? 'Other');

        // 4️⃣ Calculate totals
        $totals = [
            'round' => 0,
            'square' => 0,
            'flat' => 0,
            'channel' => 0,
            // 'Tested' => 0,
            // 'Rejcted' => 0,
        ];

        foreach ($stocks as $stock) {
            $category = strtoupper($stock->itemName->name ?? 'Other');
            $weight = $stock->sunil_steel ?? 0;

            if (str_contains($category, 'ROUND')) {
                $totals['round'] += $weight;
            } elseif (str_contains($category, 'SQUARE')) {
                $totals['square'] += $weight;
            } elseif (str_contains($category, 'FLAT')) {
                $totals['flat'] += $weight;
            } elseif (str_contains($category, 'CHANNEL')) {
                $totals['channel'] += $weight;
            }
        }

        // 🧪 Calculate simple total for Tested and Rejected
        // $totals['tested'] = $testedStocks->sum('sunil_steel');
        // $totals['rejected'] = $rejectedStocks->sum('sunil_steel');

        $totals['total'] = $totals['round'] + $totals['square'] + $totals['flat'] + $totals['channel'];

        // Format totals to 2 decimals
        foreach ($totals as $key => $value) {
            $totals[$key] = number_format($value, 2);
        }

        // 5️⃣ Generate PDF
        $pdf = Pdf::loadView('pdf.stocks_report', [
            'grouped' => $stocks->groupBy(fn($s) => $s->itemName->name ?? 'Other'),
            'groupedNormal' => $groupedNormal,
            'groupedTested' => $groupedTested,
            'groupedRejected' => $groupedRejected,
            'date' => now()->format('d.m.y'),
            'totals' => $totals
        ])->setPaper('a4', 'portrait');

        // 6️⃣ Download PDF
        return $pdf->download('SunillSteel_Stock_Report.pdf');
    }


    public function SunilSponge_downloadPDF()
    {
        $stocks = Stock::with(['itemName', 'size'])
            ->whereHas('itemName', function ($query) {
                $query->whereIn('name', [
                    'M.S.HEAVY CHANNEL',
                    'M.S.BEAM',
                    'M.S.LIGHT CHANNEL'
                ]);
            })
            ->where(function ($query) {
                $query->whereHas('itemName', function ($q) {
                    $q->whereIn('name', ['M.S.HEAVY CHANNEL', 'M.S.BEAM']);
                })
                    ->orWhere(function ($q) {
                        $q->whereHas('itemName', function ($itemQuery) {
                            $itemQuery->where('name', 'M.S.LIGHT CHANNEL');
                        })
                            ->whereHas('size', function ($sizeQuery) {
                                // 100x और उससे above का data
                                $sizeQuery->where('size', 'LIKE', '100x%')
                                    ->orWhereRaw("CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(size, 'x', 1), ' ', -1) AS UNSIGNED) >= 100");
                            });
                    });
            })
            ->get();

        // Calculate totals based on categories (case insensitive)
        $totals = [
            'heavy_channel' => 0,
            'beam' => 0,
            'light_channel' => 0
        ];

        foreach ($stocks as $stock) {
            $category = strtoupper($stock->itemName->name ?? 'Other');
            $weight = $stock->sunil_sponge ?? 0;

            if (str_contains($category, 'HEAVY CHANNEL')) {
                $totals['heavy_channel'] += $weight;
            } elseif (str_contains($category, 'BEAM')) {
                $totals['beam'] += $weight;
            } elseif (str_contains($category, 'LIGHT CHANNEL')) {
                $totals['light_channel'] += $weight;
            }
        }

        $grouped = $stocks->groupBy(function ($stock) {
            // set item_category pehle
            $stock->set_item_category = $stock->itemName->name ?? 'Unknown';

            // fir group key return karo
            return ($stock->itemName->name ?? 'Other') . ' ' . ($stock->size->size ?? '');
        });

        // ✅ Sort groups by numeric size and kg values
        $grouped = $grouped->sortKeysUsing(function ($a, $b) {
            // Extract numeric parts
            preg_match('/(\d+)\s*x\s*(\d+)/i', $a, $aMatches);
            preg_match('/(\d+)\s*x\s*(\d+)/i', $b, $bMatches);

            $aMain = (int)($aMatches[1] ?? 0);
            $bMain = (int)($bMatches[1] ?? 0);

            // Primary sort by main size (e.g., 100, 125, 150)
            if ($aMain !== $bMain) {
                return $aMain <=> $bMain;
            }

            // Secondary sort by kg value (if present)
            preg_match('/\(([\d.]+)\s*kg\)/i', $a, $aKg);
            preg_match('/\(([\d.]+)\s*kg\)/i', $b, $bKg);

            $aKgVal = (float)($aKg[1] ?? 0);
            $bKgVal = (float)($bKg[1] ?? 0);

            return $aKgVal <=> $bKgVal;
        });

        // dd( $grouped);

        $totals['total'] = $totals['heavy_channel'] + $totals['beam'] + $totals['light_channel'];
        $totals['total_channel'] = $totals['heavy_channel']  + $totals['light_channel'];
        $totals['total_beam'] =   $totals['beam'];

        // Format all totals to 2 decimal places
        foreach ($totals as $key => $value) {
            $totals[$key] = number_format($value, 2);
        }

        $pdf = Pdf::loadView('pdf.sponge_stocks_report', [
            'grouped' => $grouped,
            'date' => now()->format('d.m.y'),
            'totals' => $totals // Pass totals to view
        ])->setPaper('a4', 'portrait');

        return $pdf->download('SunilSponge_Stock_Report' . '.pdf');
    }


    public function get_size_list(Request $request)
    {
        $id = $request->item_id;

        $item_data = ItemName::where('id', $id)->first();

        $section_data = ItemSize::where('item_name_id', $id)
            ->get();

        $data = [
            'item_data' => $item_data,
            'size_data' => $section_data,
        ];
        // dd($data);

        return response($data);
    }
}
