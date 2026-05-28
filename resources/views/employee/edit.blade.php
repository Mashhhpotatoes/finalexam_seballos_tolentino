@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">{{ __('Employee Update') }}</h1> 
                    @if (session('status'))
                      <div class="alert alert-success">{{session('status')}}</div>
                  @endif
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-6 m-auto">
            <div class="card card-secondary">
              <div class="card-header">
                <h3 class="card-title">Edit Employee Information</h3>
              </div>
              <form action="{{ route('employee/update/'.$employees->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row card-body col-12">
                  <div class="form-group col-12">
                    <label
                        for="exampleInputEmail1">First Name
                    </label>
                        <input type="text" class="form-control g-2" id="fname" name="fname" placeholder="Enter your Firstname" require value="{{ $employees->fname}}" require>
                  </div>                  
                <div class="form-group col-12">
                  <label for="exampleInputPassword1">Last Name</label>
                  <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter your Last Name" 
                  value="{{ $employees->lname}}" require>
                </div>
                <div class="form-group col-12">
                    <label for="exampleInputFile">Middle Name</label>
                  <input type="text" class="form-control" id="midname" name="midname" placeholder="Enter your Middle Name"
                  value="{{ $employees->midname}}" require>
                </div>
                <div class="form-group col-12">
                  <label for="exampleInputEmail1">Address</label>
                  <input type="text" class="form-control" id="address" name="address" placeholder="Enter Address" value="{{ $employees->address}}"require>
                </div>
                <div class="form-group col-6">
                  <label for="exampleInputPassword1">Date of Birth</label>
                  <input type="date" class="form-control" id="dob" name="dob" placeholder="" value="{{ $employees->dob}}" require>
                </div>
                <div class="form-group col-6">
                  <label for="exampleInputPassword1">Contact Number</label>
                  <input type="number" class="form-control" id="num" name="num" placeholder="" value="{{ $employees->contact}}" require>
                </div>
                <div class="form-group col-6">
                  <button type="submit" class="btn btn-success col-12">Update Student Record</button>
                </div>
              </form>
      
@endsection