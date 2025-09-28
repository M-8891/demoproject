 @extends('layouts.admin')
 @section('content')

 <!-- partial -->
 <div class="content-wrapper">
     <div class="row">
         <div class="col-lg-12 grid-margin stretch-card">
             <div class="card">
                 <div class="card-body">
                     <h4 class="card-title">Batches</h4>
                     <a href="{{route('create-fees')}}" class="btn btn-gradient-primary me-2">Create</a>
                     <table class=" table">
                         <thead>
                             <tr>
                                 <th>Course Name</th>
                                    <th> Course Fee</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($fees as $fee)
                             <tr>
                                 <td>{{$fee->course_name}}</td>
                                 <td>{{$fee->fee}}</td>

                                 <td>
                                     <a href="{{route('update-fees',['id' => $fee->id])}}"><i class="fa fa-edit"></i></a>
                                     <a href="{{route('delete-fees',['id' => $fee->id])}}" onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>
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
