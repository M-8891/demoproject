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
                          <h4 class="card-title">Create Gallary</h4>
                          <form class="forms-sample" action="{{ route('create-gallary') }}" method="post"
                              enctype="multipart/form-data">
                              @csrf
                              <div class="form-group">
                                  <label>NAME</label>
                                  <input type="text" class="form-control" name="name" placeholder="Name"
                                      value="{{ old('name') }}">
                                  @if ($errors->has('name'))
                                      <div class="error">{{ $errors->first('name') }}</div>
                                  @endif
                              </div>

                              <div class="form-group">
                                  <label>File upload</label>
                                  <input type="file" name="image" id="file" class="file-upload-default"
                                      onchange="CheckImage()">
                                  <div class="input-group col-xs-12">
                                      <input type="text" name="image" id="file"
                                          class="form-control file-upload-info" disabled placeholder="Upload Image"
                                          onchange="CheckImage()">
                                      <span class="input-group-append">
                                          <button class="file-upload-browse btn btn-gradient-primary py-3"
                                              type="button">Upload</button>
                                      </span>
                                  </div>
                                  @if ($errors->has('image'))
                                      <div class="error">{{ $errors->first('image') }}</div>
                                  @endif
                              </div>



                              <div class="form-group">
                                  <input type="file" name="images[]" id="" multiple>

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

  <script>
      function CheckImage() {

          var fileInput = document.getElementById('file');
          var filePath = fileInput.value;
          var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;

          if (!allowedExtensions.exec(filePath)) {
              alert('Invalid file type');
              fileInput.value = '';
              return false;
          }
      }
  </script>
