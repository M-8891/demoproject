<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use Illuminate\Http\Request;

class BatchController extends Controller
{

     public function index()
    {
        $batch = batch::all();
        return view('admin/batch/index', compact('batch'));
    }


    public function add(Request $request)
    {
        if ($request->input()) {

            $validated = $request->validate([
                'name' => 'required|string|max:255',

            ]);

            $batch = new Batch();
            $batch->name = $request->name;

            $batch->save();
            return redirect()->route('batches-view');
        }
        return view('admin/batch/add');
    }

    public function edit($id, Request $request)
    {
        $batch = Batch::find($id);
        $oldImage = $batch->image;
        if ($request->input()) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
 
            ]);
            $batch->name = $request->name;


            $batch->save();
            return redirect()->route('batches-view');
        }
        return view('admin/batch/edit', compact('batch'));
    }



    public function delete($id)
    {
        $batch = Batch::find($id);
        $batch->delete();
        return redirect()->route('batches-view');
    }
}
