 @extends('layouts.admin')
 @section('content')

 <!-- partial -->
 <div class="content-wrapper">
     <div class="row">
         <div class="col-lg-12 grid-margin stretch-card">
             <div class="card">
                 <div class="card-body">
                     <h4 class="card-title">Batches</h4>
                     <a href="{{route('create-batches')}}" class="btn btn-gradient-primary me-2">Create</a>
                     <table class=" table">
                         <thead>
                             <tr>
                                 <th>Name</th>

                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($batch as $batch)
                             <tr>
                                 <td>{{$batch->name}}</td>
                                 <td>
                                     <a href="{{route('update-batches',['id' => $batch->id])}}"><i class="fa fa-edit"></i></a>
                                     <a href="{{route('delete-batches',['id' => $batch->id])}}" onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>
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
