<?php
namespace App\Http\Controllers;

use App\Models\SuratPermohonan;
use App\Models\Progress; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SuratPermohonanController extends Controller
{
    public function index()
    {
        $model = SuratPermohonan::all();
        return view('surat-permohonan.index', compact('model'));
    }

    public function create()
    {
        return view('surat-permohonan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'tajuk' => 'required|string|max:255',
    //         'penerangan' => 'required|string',
    //         'pemohon' => 'required|string|max:255',
    //         'syarikat' => 'required|string|max:255',
    //         'tarikh_permohonan' => 'required|date',
    //         'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
    //     ]);

    //     // Handle file upload if exists
    //     if ($request->hasFile('attachment')) {
    //         $file = $request->file('attachment');
    //         $filename = $file->getClientOriginalName(); // Get the original file name
    //         $validated['attachment'] = $file->storeAs('surat-permohonan', $filename, 'public');
    //     }        

    //     SuratPermohonan::create($validated); // Save the record
    //     return redirect()->route('suratPermohonan.index')->with('success', 'Projek berjaya didaftarkan.');
    // }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tajuk' => 'required|string|max:255',
            'penerangan' => 'required|string',
            'pemohon' => 'required|string|max:255',
            'syarikat' => 'required|string|max:255',
            'tarikh_permohonan' => 'required|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        // First, create the record without the attachment
        $surat = SuratPermohonan::create(array_merge($validated, ['attachment' => null]));

        // Define a unique folder for this surat inside surat-permohonan/
        $folderName = 'surat-permohonan/surat-' . $surat->id;
        // You can also use something like:
        // $folderName = 'surat-permohonan/' . Str::slug($surat->tajuk) . '-' . $surat->id;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = $file->getClientOriginalName();

            // Store in subfolder
            $path = $file->storeAs($folderName, $filename, 'public');

            // Update the attachment path in the record
            $surat->update(['attachment' => $path]);
        }

        return redirect()->route('suratPermohonan.index')->with('Berjaya', 'Projek berjaya didaftarkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratPermohonan $suratPermohonan)
    {
        return view('surat-permohonan.show', compact('suratPermohonan')); // Return to show view
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratPermohonan $suratPermohonan)
    {
        return view('surat-permohonan.create', compact('suratPermohonan')); // Return to edit view
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, SuratPermohonan $suratPermohonan)
    // {
    //     $validated = $request->validate([
    //         'tajuk' => 'required|string|max:255',
    //         'penerangan' => 'required|string',
    //         'pemohon' => 'required|string|max:255',
    //         'syarikat' => 'required|string|max:255',
    //         'tarikh_permohonan' => 'required|date',
    //         'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
    //     ]);

    //     // Handle file upload if exists
    //     if ($request->hasFile('attachment')) {
    //         $file = $request->file('attachment');
    //         $filename = time() . '_' . $file->getClientOriginalName(); // Add timestamp to avoid overwrites
    
    //         // Optionally delete the old file if it exists
    //         if ($suratPermohonan->attachment && \Storage::disk('public')->exists($suratPermohonan->attachment)) {
    //             \Storage::disk('public')->delete($suratPermohonan->attachment);
    //         }
    
    //         // Store the file with the original filename
    //         $validated['attachment'] = $file->storeAs('surat-permohonan', $filename, 'public');
    //     }

    //     $suratPermohonan->update($validated); // Update the record
    //     return redirect()->route('suratPermohonan.index')->with('success', 'Projek berjaya dikemaskini.');
    // }
    public function update(Request $request, SuratPermohonan $suratPermohonan)
    {
        $validated = $request->validate([
            'tajuk' => 'required|string|max:255',
            'penerangan' => 'required|string',
            'pemohon' => 'required|string|max:255',
            'syarikat' => 'required|string|max:255',
            'tarikh_permohonan' => 'required|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Define the subfolder path
            $folderName = 'surat-permohonan/surat-' . $suratPermohonan->id;

            // Ensure the directory exists (optional, Laravel usually does this automatically)
            Storage::disk('public')->makeDirectory($folderName);

            // Delete old attachment if it exists
            if ($suratPermohonan->attachment && Storage::disk('public')->exists($suratPermohonan->attachment)) {
                Storage::disk('public')->delete($suratPermohonan->attachment);
            }

            // Store the new attachment in the folder
            $validated['attachment'] = $file->storeAs($folderName, $filename, 'public');
        }

        $suratPermohonan->update($validated);

        return redirect()->route('suratPermohonan.index')->with('Berjaya', 'Projek berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratPermohonan $suratPermohonan)
    {
        $suratPermohonan->delete(); // Delete the record
        return redirect()->route('suratPermohonan.index')->with('Berjaya', 'Projek berjaya dipadam.');
    }

    public function storeProgress(Request $request, $id)
    {
        $validated = $request->validate([
            'progress_note' => 'required|string',
            'progress_attachment' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        // Get the surat permohonan record
        $suratPermohonan = SuratPermohonan::findOrFail($id);

        if ($request->hasFile('progress_attachment')) {
            $file = $request->file('progress_attachment');
            // $filename = time() . '_' . $file->getClientOriginalName();
            $filename = now()->format('Ymd_His') . '_' . $file->getClientOriginalName();

            // Define folder based on surat id (same logic as store method)
            $folder = 'surat-permohonan/surat-' . $suratPermohonan->id . '/progress';

            // Store the file in the specific surat folder
            $path = $file->storeAs($folder, $filename, 'public');
            $validated['progress_attachment'] = $path;
        }

        $validated['surat_permohonan_id'] = $suratPermohonan->id;

        Progress::create($validated);

        return redirect()->route('suratPermohonan.show', $suratPermohonan->id)
            ->with('Berjaya', 'Status surat berjaya ditambah.');
    }

}