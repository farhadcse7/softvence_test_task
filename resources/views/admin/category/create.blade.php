@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Create Category</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        <form action="{{ route('category.store') }}" method="POST" id="categoryForm">
                            @csrf
                            <div class="row">

                                <!-- Category Name -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Category Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" id="name" name="name" value="{{ old('name') }}" required>
                                        {{-- @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror --}}
                                    </div>
                                </div>

                                <!-- Slug (auto generated from name, but keep readonly to show) -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Slug <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" id="slug" name="slug" value="{{ old('slug') }}" readonly>
                                        {{-- @error('slug')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror --}}
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                    <div class="form-group mb-4">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Status <span style="color: red;">*</span></label>
                                        <select class="form-control" name="status" required>
                                            <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary mr-2" type="submit" id="submitBtn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Page content-->
@endsection
