@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Create Course</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data" id="courseForm">
                            @csrf
                            <div class="row">

                                <!-- Course Name -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Course Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Category <span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-12">
                                    <div class="form-group mb-4">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Price <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="price" value="{{ old('price') }}" required>
                                    </div>
                                </div>

                                <!-- Image -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Course Image</label>
                                        <input class="form-control" type="file" name="image" accept="image/*">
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

                                <!-- Module wrapper -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <button type="button" id="addModule" class="btn btn-primary mb-3">Add Module +</button>
                                    </div>

                                    <div id="modulesWrapper">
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
