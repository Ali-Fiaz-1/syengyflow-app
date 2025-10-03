@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Update Employee Image</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('employee.image.update') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group row">
                            <div class="col-md-12 text-center mb-4">
                                <img src="{{ asset('storage/' . $employeeDetail->employee_image_path) }}" 
                                     alt="Current Employee Image" 
                                     class="img-thumbnail" 
                                     style="max-height: 200px;">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="employee_image" class="col-md-4 col-form-label text-md-right">New Image</label>
                            <div class="col-md-6">
                                <input id="employee_image" 
                                       type="file" 
                                       class="form-control-file @error('employee_image') is-invalid @enderror" 
                                       name="employee_image" required>
                                
                                @error('employee_image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Update Image
                                </button>
                                <a href="{{ route('employee.details.view') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection