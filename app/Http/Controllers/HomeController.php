<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\RollingProgramItem;
use App\Models\Sauda;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**  
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {



        // dd($suerveyors_month, $suerveyors_years);

        // dd($supervisor_leads);

        $enquiry = Customer::count();
        $sales = Sauda::count();
        $app_users = User::where('user_type', 'app')->count();
        $dispatch = Dispatch::count();

        // ✅ Fetch only those rolling items where parent rolling is approved
        $rolling_items = RollingProgramItem::with(['rolling.user', 'item', 'size'])
            ->whereHas('rolling', function ($q) {
                $q->where('status', 'Approved');
            })
            ->where('created_at', '>=', Carbon::now()->subWeek()) // last 7 din
            ->get();
        // dd($rolling_items);
        return view('index', compact(
            'enquiry',
            'sales',
            'app_users',
            'dispatch',
            'rolling_items',
        ));
    }

    public function get_city_list(Request $request)
    {
        $state_id = $request->state_id;
        $where = [
            'state' => $state_id
        ];
        $data = DB::table('city_state')->where($where)->get();
        // $data = City::where($where)->get();
        return json_encode($data);
    }
}
