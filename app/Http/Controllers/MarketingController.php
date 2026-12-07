<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marketing;
use Illuminate\Support\Facades\Storage;

class MarketingController extends Controller
{
    public function index()
    {
        $marketings = Marketing::latest()->get();

        return view('marketing.index', compact('marketings'));
    }

    public function create()
    {
         $items = Marketing::latest()->get();

        return view('marketing.create', compact('items'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'], // 20 MB max
        ]);

        $path = $request->file('pdf')->store('marketing', 'local');

        Marketing::create([

            'title' => $validated['title'],
            'file_path' => $path,
        ]);

        return redirect()->route('marketing.index')->with('status', 'Marketing PDF uploaded.');
    }

    public function show(Marketing $marketing)
    {
        return Storage::disk('local')->response(
            $marketing->file_path,
            $marketing->title . '.pdf',
            ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline']
        );
    }

    public function destroy(Marketing $marketing)
    {
        if (Storage::disk('local')->exists($marketing->file_path)) {
            Storage::disk('local')->delete($marketing->file_path);
        }

        $marketing->delete();

        return redirect()->route('marketing.index')->with('status', 'Marketing PDF deleted.');
    }


    public function download(Marketing $marketing)
    {
        return Storage::disk('local')->download(
            $marketing->file_path,
            $marketing->title . '.pdf'
        );
    }




}
