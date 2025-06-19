<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Import the User model
use App\Models\SuratPermohonan; // Import the SuratPermohonan model
use App\Models\PermohonanProjek; // Import the PermohonanProjek model
use App\Models\Milestone; // Import the Milestone model
use Illuminate\Support\Facades\Storage; // Import Storage facade

class KelulusanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     // Fetch records where status is not equal to 1
    //     $suratPermohonan = SuratPermohonan::where('status', '=', 1)
    //         ->get()
    //         ->map(function ($item) {
    //             $item->type = 'Surat Permohonan'; // Add type for identification
    //             return $item;
    //         });
    
    //     $permohonanProjek = PermohonanProjek::where('status', '=', 1)
    //         ->get()
    //         ->map(function ($item) {
    //             $item->type = 'Permohonan Projek'; // Add type for identification
    //             return $item;
    //         });
    
    //     // Combine both collections
    //     $records = $suratPermohonan->merge($permohonanProjek);
    
    //     // Pass the combined records to the view
    //     return view('kelulusan.index', compact('records'));
    // }

    public function index(Request $request)
{
    $filterType = $request->query('type'); // Get ?type=surat or projek

    $records = collect();

    if ($filterType === 'surat' || $filterType === null) {
        $suratPermohonan = SuratPermohonan::where('status', 1)
            ->get()
            ->map(function ($item) {
                $item->type = 'Surat Permohonan';
                return $item;
            });
        $records = $records->merge($suratPermohonan);
    }

    if ($filterType === 'projek' || $filterType === null) {
        $permohonanProjek = PermohonanProjek::where('status', 1)
            ->get()
            ->map(function ($item) {
                $item->type = 'Permohonan Projek';
                return $item;
            });
        $records = $records->merge($permohonanProjek);
    }

    return view('kelulusan.index', compact('records', 'filterType'));
}


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Find the record in SuratPermohonan or PermohonanProjek
        $record = SuratPermohonan::find($id) ?? PermohonanProjek::find($id);
        $users = User::all(); // or filter by role if needed

        if ($record) {
            return view('kelulusan.show', compact('record', 'users'));
        }

        return redirect()->route('kelulusan.index')->with('error', 'Rekod tidak dijumpai.');    
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'assign_to' => 'required|exists:users,id',
            'status' => 'required|in:2,3', // Ensure status is either 2 or 3
            'ulasan' => 'required|string|max:1000', // Validate ulasan
        ]);

        // Find the record in SuratPermohonan or PermohonanProjek
        $record = \App\Models\SuratPermohonan::find($id) ?? \App\Models\PermohonanProjek::find($id);

        if ($record) {
            $record->update([
                'assign_to' => $request->assign_to,
                'status' => $request->status,
                'ulasan' => $request->ulasan, // Assuming 'ulasan' column exists in the database
            ]);

            return redirect()->route('kelulusan.index')->with('success', 'Status berjaya dikemaskini.');
        }

        return redirect()->route('kelulusan.index')->with('error', 'Rekod tidak dijumpai.');
    }

}
