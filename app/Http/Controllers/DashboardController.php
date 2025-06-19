<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SuratPermohonan;
use App\Models\PermohonanProjek;
use App\Models\Progress;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Get the current database connection from the session
        $connectionName = session('db_conn', 'mysql'); // Default to 'mysql' if not set
        $totalSurat = SuratPermohonan::count();
        $surat = SuratPermohonan::where('status', 1)->count();
        $totalProjek = PermohonanProjek::count();
        $projek = PermohonanProjek::where('status', 1)->count();



        // Pass the data to the view
        return view('dashboard', [
            'totalSurat' => $totalSurat,
            'totalProjek' => $totalProjek,
            'surat' => $surat,
            'projek' => $projek,
        ]);
    }
}
