<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Lesson;
use App\Models\Chapter;

use DB;
use Exception;
use Log;
use Session;
use Storage;

class LessonController extends Controller
{
    //
    public function index()
    {
    	$data = Lesson::paginate(10);

    	return view('admin.exam.lesson.index', [
    		'data' => $data
    	]);
    }

    public function create(Request $request)
    {
    	$id = null;
    	$data = null;

    	$chapter = Chapter::get()->pluck('title', 'id')->toArray();
    	$labelChapter = ["" => "Pilih Chapter"];
    	$chapter = $labelChapter + $chapter;

        if ($request->id) {
            $id = $request->id;
            $data = Lesson::find($id);
        }

        $types = [
            'text' => 'Text',
            'video' => 'Video',
            'audio' => 'Audio',
            'pdf' => 'PDF'
        ];

    	return view('admin.exam.lesson.create', [
            'id' => $id,
            'data' => $data,
            'chapter' => $chapter,
            'types' => $types
    	]);
    }

    public function store(Request $request)
    {
		try {
	        DB::beginTransaction();

			if ($request->id) {
				$data = Lesson::find($request->id);
			} else {
				$data = new Lesson;
			}

	        $data->chapter_id = $request->chapter_id;
            $data->title = $request->title;
            $data->type = $request->type;
            $data->direction = $request->direction;
            
            // Handle different content types
            $type = $request->type;
            
            if ($type === 'text') {
                $data->content = $request->content_text;
            } elseif ($type === 'video') {
                $data->content = $request->content_video;
            } elseif ($type === 'audio') {
                if ($request->hasFile('content_audio')) {
                    $file = $request->file('content_audio');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('lessons/audio', $filename, 'public');
                    $data->content = $path;
                }
            } elseif ($type === 'pdf') {
                if ($request->hasFile('content_pdf')) {
                    $file = $request->file('content_pdf');
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('lessons/pdf', $filename, 'public');
                    $data->content = $path;
                }
            }

	        $data->save();

	        DB::commit();
	        Session::flash('success', 'Data berhasil disimpan');

	        return redirect()->route('admin.exam.lesson.index');
		} catch(Exception $e) {
			Log::error(__METHOD__." Failed Create Lesson : ". $e->getMessage());

	        DB::rollback();
	        Session::flash('error', 'Data gagal disimpan');

	        return redirect()->route('admin.exam.lesson.index');
		}
    }

    public function delete($id)
    {
    	try {
            DB::beginTransaction();

            $data = Lesson::find($id);
            $data->delete();

            DB::commit();
            Session::flash('success', 'Data berhasil dihapus');

            return redirect()->route('admin.exam.lesson.index');
        } catch(Exception $e) {
            Log::error(__METHOD__." Failed Delete Lesson : ". $e->getMessage());

            DB::rollback();
            Session::flash('error', 'Data gagal dihapus');
            return redirect()->route('admin.exam.lesson.index');
        }
    }
}
