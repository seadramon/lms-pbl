<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Chapter;

class ChapterController extends Controller
{
    //
    public function index(Request $request)
    {
    	$data = Chapter::paginate(10);

    	return view('admin.exam.chapter.index', [
    		'data' => $data
    	]);
    }

    public function create(Request $request)
    {
        $id = null;
        $data = null;

        if ($request->id) {
            $id = $request->id;
            $data = Chapter::find($id);
        }

        return view('admin.exam.chapter.create', [
            'id' => $id,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'urutan' => 'required|integer',
            'duration' => 'required|integer',
        ]);

        if ($request->id) {
            $chapter = Chapter::find($request->id);
            $chapter->update($validated);
            return redirect()->route('admin.exam.chapter.index')->with('success', 'Chapter updated successfully');
        } else {
            Chapter::create($validated);
            return redirect()->route('admin.exam.chapter.index')->with('success', 'Chapter created successfully');
        }
    }

    public function delete($id)
    {
        $chapter = Chapter::find($id);
        if ($chapter) {
            $chapter->delete();
            return redirect()->route('admin.exam.chapter.index')->with('success', 'Chapter deleted successfully');
        }
        return redirect()->route('admin.exam.chapter.index')->with('error', 'Chapter not found');
    }
}
