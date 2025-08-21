@extends('admin.master')

@section('title')
    <title>Fee Setup Edit | State University of Bangladesh</title>
@endsection
@section('content')

    <div class="page-content">
        <div class="container-fluid">
            <div class="checkout-tabs">
                <div class="row">
                    <div class="col-xl-10 col-sm-9 mx-auto">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-pane fade show active" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
                                        <div>
                                            <h2 class="card-title pb-3" style="font-size: 20px">Fee Setup Edit</h4>

                                                <form method="POST" action="{{ route('fee-setups.update', $fee->id) }}" enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                
                                                    <!-- Student ID -->
                                                    <div class="form-group row mb-4">
                                                        <label for="student_id" class="col-md-2 col-form-label">Student ID</label>
                                                        <div class="col-md-10">
                                                            <select name="student_id" id="student_id" class="form-control" required>
                                                                <option value="" disabled>Select student</option>
                                                                @foreach ($students as $student)
                                                                    <option value="{{ $student->id }}" 
                                                                        {{ $fee->student_id == $student->id ? 'selected' : '' }}>
                                                                        {{ $student->student_id }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            @error('student_id')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Semester & Year -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label for="semester" class="form-label">Semester</label>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <select name="semester" id="semester" class="form-select" required>
                                                                        <option value="">--Select Semester--</option>
                                                                        <option value="Spring" {{ $fee->semester == 'Spring' ? 'selected' : '' }}>Spring</option>
                                                                        <option value="Summer" {{ $fee->semester == 'Summer' ? 'selected' : '' }}>Summer</option>
                                                                        <option value="Fall" {{ $fee->semester == 'Fall' ? 'selected' : '' }}>Fall</option>
                                                                    </select>
                                                                    @error('semester')
                                                                        <small class="text-danger">{{ $message }}</small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label for="year" class="form-label">Year</label>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <select name="year" id="year" class="form-select" required>
                                                                        <option value="">--Select Year--</option>
                                                                        @for ($year = 2020; $year <= now()->year; $year++)
                                                                            <option value="{{ $year }}" {{ $fee->year == $year ? 'selected' : '' }}>{{ $year }}</option>
                                                                        @endfor
                                                                    </select>
                                                                    @error('year')
                                                                        <small class="text-danger">{{ $message }}</small>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Total Credit -->
                                                    <div class="form-group row mb-3">
                                                        <label for="total_credit" class="col-md-2 col-form-label">Total Credit</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="total_credit" name="total_credit" 
                                                                class="form-control" placeholder="Enter Total Credit" 
                                                                value="{{ old('total_credit', $fee->total_credit) }}" required />
                                                            @error('total_credit')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Per Credit -->
                                                    <div class="form-group row mb-3">
                                                        <label for="per_credit" class="col-md-2 col-form-label">Per Credit</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="per_credit" name="per_credit" 
                                                                class="form-control" placeholder="Enter Per Credit" 
                                                                value="{{ old('per_credit', $fee->per_credit) }}" required />
                                                            @error('per_credit')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Enrollment Fee -->
                                                    <div class="form-group row mb-3">
                                                        <label for="enrollment_fee" class="col-md-2 col-form-label">Enrollment Fee</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="enrollment_fee" name="enrollment_fee" 
                                                                class="form-control" placeholder="Enrollment Fee" 
                                                                value="{{ old('enrollment_fee', $fee->enrollment_fee) }}" required />
                                                            @error('enrollment_fee')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Waiver -->
                                                    <div class="form-group row mb-3">
                                                        <label for="waiver" class="col-md-2 col-form-label">Waiver</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="waiver" name="waiver" 
                                                                class="form-control" placeholder="Enter Waiver" 
                                                                value="{{ old('waiver', $fee->waiver) }}" required />
                                                            @error('waiver')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Total Amount -->
                                                    <div class="form-group row mb-3">
                                                        <label for="total_amount" class="col-md-2 col-form-label">Total Amount</label>
                                                        <div class="col-md-10">
                                                            <input type="number" step="0.001" id="total_amount" name="total_amount" 
                                                                class="form-control" placeholder="Enter Total Amount" 
                                                                value="{{ old('total_amount', $fee->total_amount) }}" required />
                                                            @error('total_amount')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Comment -->
                                                    <div class="form-group row mb-3">
                                                        <label for="comment" class="col-md-2 col-form-label">Comment</label>
                                                        <div class="col-md-10">
                                                            <textarea id="comment" name="comment" class="form-control" 
                                                                    placeholder="Enter comment">{{ old('comment', $fee->comment) }}</textarea>
                                                            @error('comment')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                                                                  
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <div class="row my-4">
                                <div class="col-sm-6"></div>
                                <div class="col-sm-6">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-success">
                                             Update Fee Setup
                                        </button>
                                    </div>
                                </div>
                                <!-- end col -->
                            </div> 
                        </form>

                        <hr style="border: 1px solid black;">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h4 class="mb-3">Import Payment from Excel</h4>
                                <form method="POST" action="{{ route('payments.import') }}" enctype="multipart/form-data">
                                    @csrf

                                    <div class="row g-3 align-items-center">
                                        <!-- File Input -->
                                        <div class="col-md-10">
                                            <input type="file" name="excel_file" id="excel_file" class="form-control" accept=".xls,.xlsx" required>
                                            @error('excel_file')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="bi bi-upload"></i> Import
                                            </button>
                                        </div>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
@endsection

