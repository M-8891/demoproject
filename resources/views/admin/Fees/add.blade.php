  @extends('layouts.admin')
  @section('content')
  <div class="content-wrapper">
      <div class="page-header">
          <h3 class="page-title"> Create Batches </h3>
      </div>
      <div class="row">
          <div class="col-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body">
                      <h4 class="card-title">Create Batch</h4>
                      <form class="forms-sample" action="{{route('create-fees')}}" method="post" enctype="multipart/form-data">
                          @csrf
                          <div class="form-group">
                              <label>CourseName</label>
                              <input type="text" class="form-control" name="coursename" placeholder="CourseName" value="{{old('name')}}">
                              @if($errors->has('coursename'))
                              <div class="error">{{ $errors->first('coursename') }}</div>
                              @endif
                          </div>
                           <div class="form-group">
                              <label>Course Fee</label>
                              <input type="text" class="form-control" name="coursefee" placeholder="CourseFee" value="{{old('coursefee')}}">
                              @if($errors->has('coursefee'))
                              <div class="error">{{ $errors->first('coursefee') }}</div>
                              @endif
                          </div>





                          <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </div>






  @endsection('content')

  <style>
      .error {
          color: red;
      }
  </style>
