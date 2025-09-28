 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">
         <div class="row">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Gallary</h4>
                         <a href="{{ route('create-gallary') }}" class="btn btn-gradient-primary me-2">Create</a>
                         <table class=" table">
                             <thead>
                                 <tr>
                                     <th>Name</th>
                                     <th>Images</th>

                                     <th>Action</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @foreach ($gallary as $gallary)
                                     <tr>
                                         <td>{{ $gallary->name }}</td>


                                         <td><img src="{{ url('gallary_images/' . $gallary->Image) }}" alt="gallary"></td>
                                         <td>

                                             <a href="{{ route('gallaries-view', ['id' => $gallary->id]) }}"><i
                                                     class="fa fa-eye" aria-hidden="true"></i></a>

                                             <a href="{{ route('update-gallary', ['id' => $gallary->id]) }}"><i
                                                     class="fa fa-edit"></i></a>




                                             <a href="{{ route('delete-gallary', ['id' => $gallary->id]) }}"
                                                 onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>









                                             @if ($gallary->status == 'Y')
                                                 <a
                                                     href="{{ route('update-status', ['id' => $gallary->id, 'status' => 'N']) }}">
                                                     <i class="fa fa-toggle-on"></i>
                                                 </a>
                                             @else
                                                 <a
                                                     href="{{ route('update-status', ['id' => $gallary->id, 'status' => 'Y']) }}">
                                                     <i class="fa fa-toggle-off"></i>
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
