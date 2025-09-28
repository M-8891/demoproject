 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">
         <div class="row">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Customer Gallery</h4>

                                 @foreach ( $images as $img)

                                            <img src="{{ url('customers_images/' . $img->other_image) }}" alt="customer_img" height="50px;" width="50px;"></td>


                                            <a href="{{route('other-Image-delete',['id' => $img->id])}}" onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>



                                 @endforeach
                                 <a href="{{ route('update-customers-post', ['id' => $customer->id]) }}" class="btn btn-primary">Add Image</a>

                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- content-wrapper ends -->
 @endsection('content')









