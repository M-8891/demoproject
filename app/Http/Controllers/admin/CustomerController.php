<?php


namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerGalary;
use Illuminate\Http\Request;

class CustomerController extends Controller
{


    public function index()
    {
        $customers = Customer::all();
        return view('admin/customers/index', compact('customers'));
    }


    public function view($id)
    {
        $customer = Customer::findOrFail($id); // parent gallery
        $images = CustomerGalary::where('customer_id', $id)->get();

        return view('admin/customers/customergallary', compact('customer', 'images'));
    }



    public function add(Request $request)
    {
        if ($request->input()) {

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:customers,email',
                'mobile' => 'required',
                'gender' => 'required|in:Male,Female',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);

            $customer = new Customer();
            $customer->name = $request->name;
            $customer->email = $request->email;
            $customer->mobile = $request->mobile;
            $customer->gender = $request->gender;


            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = rand(0, 999999) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('customers_images'), $imageName);
                $customer->image = $imageName;
            }
            $customer->save();


            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img_data) {
                    $customergallary = new CustomerGalary();
                    $imageName = time() . '.' . $img_data->getClientOriginalExtension();
                    $img_data->move(public_path('customers_images'), $imageName);
                    $customergallary->other_image = $imageName;
                    $customergallary->customer_id = $customer->id;
                    $customergallary->save();
                }
            }
            return redirect()->route('customers-view');
        }
        return view('admin/customers/add');
    }


    public function otherimagedelete($id)
    {
        $otherImgDelete = CustomerGalary::find($id);
        if (!empty($otherImgDelete->other_image)) {
            $ImagePath = public_path('customers_images/' . $otherImgDelete->other_image);
            unlink($ImagePath);
        }
        $otherImgDelete->delete();
        return redirect()->route('customergalary-view', $otherImgDelete->customer_id);
    }

    public function changestatus($id, $status)
    {
        $check_status = Customer::find($id);
        if ($check_status->status == 'N') {
            $check_status->status = $status;
        } else {
            $check_status->status = $status;
        }
        $check_status->save();
        return redirect()->route('customers-view');
    }



    public function edit($id, Request $request)
    {
        $customer = Customer::find($id);
        $oldImage = $customer->image;
        if ($request->input()) {
            // dd($request);
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'mobile' => 'required',
                'gender' => 'required|in:Male,Female',

                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            $customer->name = $request->name;
            $customer->email = $request->email;
            $customer->mobile = $request->mobile;
            $customer->gender = $request->gender;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('customers_images'), $imageName);
                $customer->image = $imageName;

                if (!empty($oldImage)) {
                    $ImagePath = public_path('customers_images/' . $oldImage);
                    if (file_exists($ImagePath)) {
                        unlink($ImagePath);
                    }
                }
            }
            $customer->save();


            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img_data) {
                    $imageName = rand(1000, 99999999) . '.' . $img_data->getClientOriginalExtension();
                    $img_data->move(public_path('customers_images'), $imageName);
                    $customergallary->other_image = $imageName;
                    $customergallary->customer_id = $customer->id;
                    $customergallary->save();
                }
            }
            return redirect()->route('customers-view');

        return view('admin/customers/edit', compact('customer'));
    }
    }

    public function delete($id)
    {
        $customer = Customer::find($id);
        $customer->delete();
        return redirect()->route('customers-view');
    }
}
