<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use Illuminate\Http\Request;

class FeeController extends Controller
{

     public function index()
    {
        $fees= Fee::all();
        return view('admin/fees/index', compact('fees'));
    }


    public function add(Request $request)
    {
        if ($request->input()) {

            $validated = $request->validate([
                'coursename' => 'required|string|max:255',
                'coursefee'=>'required|string|max:255',

            ]);

            $fee = new Fee();
            $fee->course_name = $request->coursename;
            $fee->fee = $request->coursefee;
            $fee->save();
            return redirect()->route('fees-view');
        }
        return view('admin/fees/add');
    }

    public function edit($id, Request $request)
    {
        $fee = Fee::find($id);
        if ($request->input()) {
            $validated = $request->validate([
                'coursename' => 'required|string|max:255',
                'coursefee'=>'required|string|max:255',
            ]);
            $fee->name = $request->name;


            $fee->save();
            return redirect()->route('fees-view');
        }
        return view('admin/fees/edit', compact('fee'));
    }



    public function delete($id)
    {
        $fee = Fee::find($id);
        $fee->delete();
        return redirect()->route('fees-view');
    }
}
