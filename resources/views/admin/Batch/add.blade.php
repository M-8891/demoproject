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
                      <form class="forms-sample" action="{{route('create-batches')}}" method="post" enctype="multipart/form-data">
                          @csrf
                          <div class="form-group">
                              <label>Name</label>
                              <input type="text" class="form-control" name="name" placeholder="Name" value="{{old('name')}}">
                              @if($errors->has('name'))
                              <div class="error">{{ $errors->first('name') }}</div>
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
