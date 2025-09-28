  @extends('layouts.admin')
  @section('content')
  <div class="content-wrapper">
      <div class="page-header">
          <h3 class="page-title"> Update Fee </h3>
      </div>
      <div class="row">
          <div class="col-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body">
                      <h4 class="card-title">Update Fees</h4>
                      <form class="forms-sample" action="{{ route('update-fees-post', ['id' => $batch->id]) }}" method="post" enctype="multipart/form-data">
                          @csrf
                          <div class="form-group">
                              <label>CourseName</label>
                              <input type="text" class="form-control" name="coursename" placeholder="CourseName" value="{{$fee->coursename}}">
                              @if($errors->has('coursename'))
                              <div class="error">{{ $errors->first('coursename') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Coursefee</label>
                              <input type="text" class="form-control" name="coursefee" placeholder="CourseFee" value="{{$fee->coursefee}}">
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
