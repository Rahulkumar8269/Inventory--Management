<?php

namespace App\Http\Controllers;

use App\Models\RollingProgram;
use App\Models\RollingProgramItem;
use Illuminate\Http\Request;
use App\Models\ItemName;
use App\Models\ItemSize;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RollingProgramController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:RollingProgram-Index', ['only' => ['index']]);
        $this->middleware('permission:RollingProgram-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:RollingProgram-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:RollingProgram-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:RollingProgram-View', ['only' => ['show']]);
        $this->middleware('permission:RollingProgram-Approve', ['only' => ['approve']]);
        $this->middleware('permission:RollingProgram-Approve-All', ['only' => ['approve_all_rolling_program']]);
    }

    // public function index()
    // {
    //     $rollingPrograms = RollingProgram::with(['items.item', 'items.size'])->latest()->get();
    //     // dd($rollingPrograms);
    //     return view('rolling_programs.index', compact('rollingPrograms'));
    // }

    public function index()
    {
        $rollingPrograms = RollingProgram::with([
            'items' => function ($query) {
                $query->with(['item' => function ($q) {
                    $q->withTrashed();
                }, 'size' => function ($q) {
                    $q->withTrashed();
                }]);
            }
        ])->latest()->get();

        return view('rolling_programs.index', compact('rollingPrograms'));
    }

    public function create()
    {
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();
        $users = User::where('user_type', 'web')->get();
        return view('rolling_programs.create', compact(
            'itemNames',
            'users',
            'itemNames',
            'itemSizes',
        ));
    }


    public function store(Request $request)
    {
        // dd($request);
        try {
            // ✅ Generate program number
            $year = date('Y');
            $month = date('m');
            $fy_start = $month >= 4 ? $year : $year - 1;
            $fy_end = $month >= 4 ? $year + 1 : $year;
            $fy_short_start = substr($fy_start, -2);
            $fy_short_end = substr($fy_end, -2);

            $last = RollingProgram::whereBetween('created_at', [
                "$fy_start-04-01 00:00:00",
                "$fy_end-03-31 23:59:59"
            ])->latest('id')->first();

            $next_serial = $last ? str_pad(((int) substr($last->program_number, -4)) + 1, 4, '0', STR_PAD_LEFT) : '0001';
            $programNumber = 'RPR' . $fy_short_start . $fy_short_end . '_' . $next_serial;

            // 💾 Save main program
            $program = new RollingProgram();
            $program->program_number = $programNumber;
            $program->date = $request->date;
            $program->created_by = $request->created_by;
            $program->remark = $request->remark;
            $program->status = 'Pending';
            $program->quantity = array_sum($request->quantity);
            $program->save();

            // 🧾 Save program items
            foreach ($request->item_id as $index => $name) {
                RollingProgramItem::create([
                    'rolling_id' => $program->id,
                    'item_id' => $request->item_id[$index],
                    'size_id' => $request->size_id[$index],
                    'length' => $request->length[$index],
                    'quantity' => $request->quantity[$index],
                    'remark_item' => $request->remark_item[$index],
                ]);
            }

            return redirect()->route('rolling_programs.index')->with('success', 'Program created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create program: ' . $e->getMessage());
        }
    }



    public function show($id)
    {
        // dd($id);
        $program = RollingProgram::with(['user' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);
        // ItemSize::where('id',)



        $selected_items = RollingProgramItem::with([
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])->where('rolling_id', $id)->get();

        // dd($selected_images);
        return view('rolling_programs.show', compact('program', 'selected_items'));
    }



    // in RollingProgramController.php

    public function approve($id)
    {
        $program = RollingProgram::findOrFail($id);
        $program->status = 'Approved';
        $program->save();

        $items = RollingProgramItem::where('rolling_id', $id)->get();

        foreach ($items as $item) {
            $item->status = 'Approved';
            $item->save();
        }

        return redirect()->route('rolling_programs.index')
            ->with('success', 'Program approved successfully.');
    }

    public function approve_all_rolling_program()
    {
        try {

            $programs = RollingProgram::where('status', 'Pending')->get();

            if ($programs->isEmpty()) {
                return redirect()
                    ->route('rolling_programs.index')
                    ->with('info', 'No Pending Rolling Programs To Approve.');
            }

            foreach ($programs as $program) {

                $program->status = 'Approved';
                $program->save();

                $items = RollingProgramItem::where('rolling_id', $program->id)->get();

                foreach ($items as $item) {
                    $item->status = 'Approved';
                    $item->save();
                }
            }


            return redirect()->route('rolling_programs.index')
                ->with('success', 'Rolling Programs approved successfully.');
        } catch (\Exception $e) {

            Log::error('Error approving rolling programs', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with('error', 'Something went wrong while approving rolling programs.');
        }
    }


    public function reject($id)
    {
        $program = RollingProgram::findOrFail($id);
        $program->status = 'Rejected';
        $program->save();

        return redirect()->route('rolling_programs.index')->with('success', 'Program rejected successfully.');
    }

    public function edit($id)
    {
        $program = RollingProgram::with(['user' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);
        // ItemSize::where('id',)



        $selected_items = RollingProgramItem::with([
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])->where('rolling_id', $id)->get();
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();
        $users = User::where('user_type', 'web')->get();

        return view('rolling_programs.edit', compact(
            'program',
            'selected_items',
            'itemNames',
            'itemSizes',
            'users'
        ));
    }

    public function update(Request $request, $id)
    {
        try {
            // 🔍 Find the existing rolling program
            $program = RollingProgram::findOrFail($id);

            // 📝 Update the program header
            $program->update([
                'created_by' => $request->created_by,
                'date' => \Carbon\Carbon::parse($request->date)->format('Y-m-d H:i:s'),
                'quantity' => array_sum($request->quantity),
                'remark' => $request->remark,
            ]);

            // 🗑️ Delete old items
            RollingProgramItem::where('rolling_id', $program->id)->delete();

            // 🧾 Re-insert updated items
            foreach ($request->size_id as $index => $size_id) {
                RollingProgramItem::create([
                    'rolling_id' => $program->id,
                    'item_id' => $request->item_id[$index],
                    'size_id' => $size_id,
                    'length' => $request->length[$index],
                    'quantity' => $request->quantity[$index],
                    'remark_item' => $request->remark_item[$index],
                ]);
            }

            return redirect()->route('rolling_programs.index')->with('success', 'Program updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Error updating program: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $program = RollingProgram::findOrFail($id);

            // Delete main program
            $program->delete();
            $itms = RollingProgramItem::findOrFail('rolling_id', $id);
            $itms->delete();
            return redirect()
                ->route('rolling_programs.index')
                ->with('success', 'Program deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->route('rolling_programs.index')
                ->with('error', 'Error deleting program: ' . $e->getMessage());
        }
    }

    public function create_approve()
    {
        $rollingPrograms = RollingProgram::with([
            'items' => function ($query) {
                $query->with(['item' => function ($q) {
                    $q->withTrashed();
                }, 'size' => function ($q) {
                    $q->withTrashed();
                }]);
            }
        ])
            ->where('status', 'Pending')
            ->latest('updated_at')
            ->get();

        if ($rollingPrograms->isEmpty()) {
            return redirect()
                ->route('rolling_programs.index')
                ->with('info', 'No Pending Rolling Program To Approve.');
        }

        return view('rolling_programs.approve_individual_rolling_program', compact('rollingPrograms'));
    }

    public function store_approve_rolling_programs(Request $request)
    {
        try {
            // Step 1 : Check if IDs selected
            if (!$request->has('selected_ids') || count($request->selected_ids) == 0) {
                return back()->with('error', 'Please select at least one Rolling Program.');
            }

            $ids = $request->selected_ids;

            // Step 2 : Fetch only selected programs
            $programs = RollingProgram::whereIn('id', $ids)->get();

            if ($programs->isEmpty()) {
                return back()->with('info', 'No matching Rolling Programs found.');
            }

            // Step 3 : Approve Programs + Their Items
            foreach ($programs as $program) {
                $program->status = 'Approved';
                $program->save();

                foreach ($program->items as $item) {
                    $item->status = 'Approved';
                    $item->save();
                }
            }

            return redirect()->route('rolling_programs.index')
                ->with('success', 'Selected Rolling Programs Approved Successfully.');
        } catch (\Exception $e) {

            Log::error('Error approving rolling programs', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with('error', 'Something went wrong while approving.');
        }
    }
}
