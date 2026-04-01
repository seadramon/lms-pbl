<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Jadwal;
use App\Models\Part;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        $participantsCount = User::where('role', 'peserta')->count();
        $instansiCount = 0;

        $jadwalCountActive = Jadwal::whereDate('start', '<=', now())
            ->whereDate('end', '>=', now())
            ->count();
        $jadwalCountPast = Jadwal::whereDate('end', '<=', now())->count();
        
        return view('admin.dashboard', compact(
            'participantsCount',
            'instansiCount',
            'jadwalCountActive',
            'jadwalCountPast'
        ));
    }
}
