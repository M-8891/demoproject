 @extends('layouts.admin')
 @section('content')

 <!-- partial -->
 <div class="content-wrapper">
     <div class="row">
         <div class="col-lg-12 grid-margin stretch-card">
             <div class="card">
                 <div class="card-body">
                     <h4 class="card-title">Students</h4>
                     <a href="{{route('create-students')}}" class="btn btn-gradient-primary me-2">Create</a>
                     <table class=" table">
                         <thead>

                             <tr>
                                 <th>Name</th>
                                 <th>Email</th>
                                 <th>Mobile</th>
                                 <th>Gender</th>
                                 <th>Image</th>
                                 <th>Hobbies</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>
                             @foreach($students as $student)
                             <tr>
                                 <td>{{$student->name}}</td>
                                 <td>{{$student->email}}</td>
                                 <td>{{$student->mobile}}</td>
                                 <td>{{$student->gender}}</td>
                                 <td>
                                  @if (!empty($student->image))

                            <img src="{{url('students_images/'.$student->image)}}" alt="student">
                          @else

                            <img src="{{url('students_images/download.png')}}" alt="student">
                         @endif
                             </td>
                                 <td>{{$student->hobbies}}</td>
                                 <td>
                                     <a href="{{route('update-students',['id' => $student->id])}}"><i class="fa fa-edit"></i></a>
                                     <a href="{{route('delete-students',['id' => $student->id])}}" onclick="return confirm('Are you sure')"><i class="fa fa-trash-o"></i></a>


                                     @if ($student->status == 'Y')
                                                 <a href="{{ route('update-students-status', ['id' => $student->id, 'status' => 'N']) }}">
                                                     <i class="fa fa-toggle-on "></i>
                                                 </a>
                                             @else
                                                 <a href="{{ route('update-students-status', ['id' => $student->id, 'status' => 'Y']) }}">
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
