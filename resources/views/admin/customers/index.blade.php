
 @extends('layouts.admin')
 @section('content')

 <!-- partial -->
 <div class="content-wrapper">
     <div class="row">
         <div class="col-lg-12 grid-margin stretch-card">
             <div class="card">
                 <div class="card-body">
                     <h4 class="card-title">customers</h4>

                     <a href="{{ route('create-customers') }}" class="btn btn-gradient-primary me-2">Create</a>
                     <table class=" table">
                         <thead>

                             <tr>
                                 <th>Name</th>
                                 <th>Email</th>
                                 <th>Mobile</th>
                                 <th>Gender</th>
                                 <th>Image</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($customers as $customer)
                             <tr>
                                 <td>{{$customer->name}}</td>
                                 <td>{{$customer->email}}</td>
                                 <td>{{$customer->mobile}}</td>
                                 <td>{{$customer->gender}}</td>
                                 <td>
                                  @if (!empty($customer->image))

                            <img src="{{url('customers_images/'.$customer->image)}}" alt="customer">
                          @else

                            <img src="{{url('customers_images/download.png')}}" alt="customer">
                         @endif
                             </td>
                                 <td>
                                     <a href="{{ route('customergalary-view', ['id' => $customer->id]) }}"><i
                                                     class="fa fa-eye" aria-hidden="true"></i></a>

                                     <a href="{{route('update-customers',['id' => $customer->id])}}"><i class="fa fa-edit"></i></a>
                                     <a href="{{route('delete-customers',['id' => $customer->id])}}" onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>


                                     @if ($customer->status == 'Y')
                                                 <a href="{{ route('update-customers-status', ['id' => $customer->id, 'status' => 'N']) }}">
                                                     <i class="fa fa-toggle-on "></i>
                                                 </a>
                                             @else
                                                 <a href="{{ route('update-customers-status', ['id' => $customer->id, 'status' => 'Y']) }}">
                                                     <i class="fa fa-toggle-off "></i>
                                                 </a>
                                             @endif


                                    </td>
                             </tr>
                        @endforeach
                         </tbody>
                     </table>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <!-- content-wrapper ends -->
 @endsection('content')

