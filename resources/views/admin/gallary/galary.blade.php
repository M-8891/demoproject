 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">
         <div class="row">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Gallary</h4>

                                 @foreach ($images as $image)

                                            <img src="{{ url('gallary_images/' . $image->other_image) }}" alt="gallary" height="50px;" width="50px;"></td>

                                            <a href="{{route('otherImage-delete',['id' => $image->id])}}" onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>



                                 @endforeach

                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- content-wrapper ends -->
 @endsection('content')






 {{-- @extends('layouts.admin')
@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Gallery: {{ $gallery->name }}</h4>

                    <div class="row">
                        @forelse ($images as $image)
                            <div class="col-md-3 mb-3 text-center">
                                <img src="{{ asset('gallary_images/' . $image->other_image) }}"
                                     alt="gallery image"
                                     class="img-thumbnail" width="150">

                                <div class="mt-2">
                                    <a href="{{ route('otherImage-delete', ['id' => $image->id]) }}"
                                       onclick="return confirm('Are you sure?')"
                                       class="btn btn-sm btn-danger">
                                       <i class="fa fa-trash-o"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p>No other images found for this gallery.</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
 --}}
