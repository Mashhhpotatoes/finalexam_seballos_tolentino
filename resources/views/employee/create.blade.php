@extends('layouts.app')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ __('Employee Management') }}</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          @if (session('status'))
              <div class="alert alert-success">{{session('status')}}</div>
          @endif
            <div class="col-6 m-auto">
              <div class="card card-secondary">
                <div class="card-header">
                  <h3 class="card-title">Add new employee</h3>
                </div>
                <form  action="{{ route('employee.store') }}" method="POST">
                  @csrf
                    <div class="row card-body col-12">
                        <div class="form-group col-6">
                          <label for="exampleInputPassword1">FirstName</label>
                          <input type="text" class="form-control g-2" id="first_name" name="first_name" placeholder="Enter your First Name" required>
                          @error('first_name') <span class="text-danger">{{$message}}</span>@enderror
                        </div>
                        <div class="form-group col-6">
                          <label for="exampleInputPassword1">Middlename</label>
                          <input type="text" class="form-control g-2" id="middle_name" name="middle_name" placeholder="Enter your Middlename" required>
                        @error('middle_name') <span class="text-danger">{{$message}}</span> @enderror  
                        </div>
                        <div class="form-group col-12">
                          <label for="exampleInputPassword1">LastName</label>
                          <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter your Last Name">
                        </div>
                          @error('last_name') <span class="text-danger">{{$message}}</span> @enderror
                        <div class="form-group col-12">
                          <label for="exampleInputPassword1">Address</label>
                          <input type="text" class="form-control" id="address" name="address" placeholder="House No. Street Name, Brgy, City">
                        </div>
                          @error('address') <div class="text-danger">{{ $message }}</div> @enderror
                        <div class="form-group col-6">
                          <label for="exampleInputPassword1">Date of Birth</label>
                          <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" placeholder="YYYY-MM-DD"> <br>
                          @error('date_of_birth') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group col-6">
                          <label for="exampleInputPassword1">Contact No</label>
                          <input type="text" class="form-control" id="contact_no" name="contact_no" placeholder="Enter your Contact No">
                        </div>
                        <button type="submit" class="btn btn-success col-6 m-auto">Submit Student Record</button>
                      </div>
                    </div>
                </form>
                <!-- /.card-body -->
              </div>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </div>
    </div>
  </div>
    <!-- /.content -->
@endsection