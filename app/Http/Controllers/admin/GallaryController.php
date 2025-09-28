<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Gallary;
use App\Models\Gallariesimage;
use Illuminate\Http\Request;


class GallaryController extends Controller
{
    public function index()
    {

        $gallary = Gallary::all();
        return view('admin/gallary/index', compact('gallary'));
    }


    public function view($id)
    {

        $gallery = Gallary::findOrFail($id); // parent gallery
        $images = Gallariesimage::where('gallary_id', $id)->get();

        return view('admin/gallary/galary', compact('gallery', 'images'));
    }


    public function add(Request $request)
    {

        if ($request->input()) {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $gallary_data = new Gallary();
            $gallary_data->name = $request->name;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = rand(100000, 99999999) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('gallary_images'), $imageName);
                $gallary_data->image = $imageName;
            }
            $gallary_data->save();
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img_data) {

                    $gallary_datas = new Gallariesimage();
                    $imageName = rand(10000, 9999999) . '.' . $img_data->getClientOriginalExtension();
                    $img_data->move(public_path('gallary_images'), $imageName);
                    $gallary_datas->other_image = $imageName;
                    $gallary_datas->gallary_id = $gallary_data->id;
                    $gallary_datas->save();
                }
            }
            return redirect()->route('gallary-view');
        }
        return view('admin/gallary/add');
    }          


    public function edit($id, Request $request)
    {
        $gallary = Gallary::find($id);
        $oldImg = $gallary->image;

        if ($request->input()) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $gallary->name = $request->name;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = rand(100000, 99999999) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('gallary_images'), $imageName);
                $gallary->image = $imageName;
            }
            if (!empty($oldImage)) {
                $ImagePath = public_path('gallary/' . $oldImage);
                unlink($ImagePath);
            }

            $gallary->save();
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img_data) {

                    $gallary_datas = new Gallariesimage();
                    $imageName = time() . '.' . $img_data->getClientOriginalExtension();
                    $img_data->move(public_path('gallary_images'), $imageName);
                    $gallary_datas->other_image = $imageName;
                    $gallary_datas->gallary_id = $gallary->id;
                    $gallary_datas->save();
                }
            }

            return redirect()->route('gallary-view');
        }
        return view('admin.gallary.edit', compact('gallary'));
    }





    public function delete($id)
    {
        $gallary = gallary::find($id);
        $gallary->delete();
        return redirect()->route('gallary-view');
    }



    public function updatestatus($id, $status)
    {
        $check_status = Gallary::find($id);
        if ($check_status->status == 'N') {
            $check_status->status = $status;
        } else {
            $check_status->status = $status;
        }
        $check_status->save();
        return redirect()->route('gallary-view');
    }





    public function otherimagedelete($id)
    {
        $otherImgDelete = Gallariesimage::find($id);
        if (!empty($otherImgDelete->other_image)) {
            $ImagePath = public_path('gallary_images/' . $otherImgDelete->other_image);
            unlink($ImagePath);
        }
        $otherImgDelete->delete();
        return redirect()->route('gallaries-view', $otherImgDelete->gallary_id);
    }
}
