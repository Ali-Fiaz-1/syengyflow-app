@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Edit Employee Details - {{ $employee->employee_name }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('employees.update', $employee->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Personal Information Column -->
                            <div class="col-md-6">
                                <h5 class="mb-3 border-bottom pb-2">Personal Information</h5>
                                
                                <div class="form-group">
                                    <label for="employee_name">Employee Name</label>
                                    <input id="employee_name" type="text" class="form-control" name="employee_name" value="{{ $employee->employee_name }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="department">Department</label>
                                    <input id="department" type="text" class="form-control" name="department" value="{{ $employee->department }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="cell_number">Cell Number</label>
                                    <input id="cell_number" type="text" class="form-control" name="cell_number" value="{{ $employee->cell_number }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Current Employee Image</label>
                                    <div>
                                        <img src="{{ asset('storage/' . $employee->employee_image_path) }}" alt="Employee Image" class="img-thumbnail" style="max-height: 150px;">
                                    </div>
                                    <input type="file" class="form-control-file mt-2" name="employee_image">
                                    <small class="form-text text-muted">Leave blank to keep current image</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>CNIC Front</label>
                                            <img src="{{ asset('storage/' . $employee->cnic_front_path) }}" alt="CNIC Front" class="img-thumbnail" style="max-height: 150px;">
                                            <input type="file" class="form-control-file mt-2" name="cnic_front">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>CNIC Back</label>
                                            <img src="{{ asset('storage/' . $employee->cnic_back_path) }}" alt="CNIC Back" class="img-thumbnail" style="max-height: 150px;">
                                            <input type="file" class="form-control-file mt-2" name="cnic_back">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Emergency Contact Column -->
                            <div class="col-md-6">
                                <h5 class="mb-3 border-bottom pb-2">Emergency Contact</h5>
                                
                                <div class="form-group">
                                    <label for="emergency_contact_name">Contact Name</label>
                                    <input id="emergency_contact_name" type="text" class="form-control" name="emergency_contact_name" value="{{ $employee->emergency_contact_name }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="emergency_relation">Relation</label>
                                    <input id="emergency_relation" type="text" class="form-control" name="emergency_relation" value="{{ $employee->emergency_relation }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="emergency_cell_number">Cell Number</label>
                                    <input id="emergency_cell_number" type="text" class="form-control" name="emergency_cell_number" value="{{ $employee->emergency_cell_number }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Emergency CNIC Front</label>
                                            <img src="{{ asset('storage/' . $employee->emergency_cnic_front_path) }}" alt="Emergency CNIC Front" class="img-thumbnail" style="max-height: 150px;">
                                            <input type="file" class="form-control-file mt-2" name="emergency_cnic_front">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Emergency CNIC Back</label>
                                            <img src="{{ asset('storage/' . $employee->emergency_cnic_back_path) }}" alt="Emergency CNIC Back" class="img-thumbnail" style="max-height: 150px;">
                                            <input type="file" class="form-control-file mt-2" name="emergency_cnic_back">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Information Section -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="mb-3 border-bottom pb-2">Bank Information</h5>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="bank_name">Bank Name</label>
                                            <input id="bank_name" type="text" class="form-control" name="bank_name" value="{{ $employee->bank_name }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="account_title">Account Title</label>
                                            <input id="account_title" type="text" class="form-control" name="account_title" value="{{ $employee->account_title }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="account_number">Account Number</label>
                                            <input id="account_number" type="text" class="form-control" name="account_number" value="{{ $employee->account_number }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="iban">IBAN</label>
                                            <input id="iban" type="text" class="form-control" name="iban" value="{{ $employee->iban }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0 mt-4">
                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Details
                                </button>
                                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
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