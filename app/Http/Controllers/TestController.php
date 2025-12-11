<?php

namespace App\Http\Controllers;

use App\Models\TestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestController extends Controller
{
 public function store(Request $request)
{
    $request->validate([
        'long_text' => 'nullable|string',
        'uploaded_files.*' => 'nullable|file', 
    ]);

    $uploadedFiles = [];
    if ($request->hasFile('uploaded_files')) {
        foreach ($request->file('uploaded_files') as $file) {
            
            $filename = time() . '_' . $file->getClientOriginalName();
            
          
            $filePath = $file->storeAs('uploads', $filename, 'public');
            
           
            $uploadedFiles[] = 'storage/' . $filePath;
        }
    }

    TestModel::create([
        'long_text' => $request->input('long_text'),
        'uploaded_files' => $uploadedFiles,
    ]);

    return redirect()->back()->with('message', 'Data stored successfully.');
}



   
    public function index()
    {
        $data = TestModel::all();
        return view('upload', compact('data'));
    }

    public function download($filepath)
{
    
    $file = 'uploads/' . $filepath;

    
    if (Storage::disk('public')->exists($file)) {
       
        return Storage::disk('public')->download($file);
    }

    return redirect()->back()->with('error', 'File not found.');
}
}
