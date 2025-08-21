@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Edit Course</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        <form action="{{ route('course.update', $course->id) }}" method="POST" enctype="multipart/form-data" id="courseForm">
                            @csrf
                            <div class="row">

                                <!-- Course Name -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Course Name <span style="color: red;">*</span></label>
                                        <input class="form-control" type="text" name="name" value="{{ old('name', $course->name) }}" required>
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Category <span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" name="category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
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
                                        <textarea name="description" class="form-control">{{ old('description', $course->description) }}</textarea>
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Price <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="price" value="{{ old('price', $course->price) }}" required>
                                    </div>
                                </div>

                                <!-- Image -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Course Image</label>
                                        <input class="form-control" type="file" name="image" accept="image/*">
                                        @if ($course->image)
                                            <img src="{{ asset($course->image) }}" alt="Course Image" width="100" class="mt-2">
                                        @endif
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Status <span style="color: red;">*</span></label>
                                        <select class="form-control" name="status" required>
                                            <option value="1" {{ old('status', $course->status) == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $course->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Module wrapper -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <button type="button" id="addModule" class="btn btn-primary mb-3">Add Module +</button>
                                    </div>

                                    <div id="modulesWrapper">
                                        @foreach ($course->modules as $moduleIndex => $module)
                                            <div class="card p-3 mb-4 border module-block">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <h5>Module {{ $moduleIndex + 1 }}</h5>
                                                    <button type="button" class="btn btn-danger btn-sm removeModule">X</button>
                                                </div>

                                                <input type="hidden" name="modules[{{ $moduleIndex + 1 }}][id]" value="{{ $module->id }}">

                                                <div class="mb-3">
                                                    <label>Module Title</label>
                                                    <input type="text" name="modules[{{ $moduleIndex + 1 }}][title]" value="{{ $module->title }}" class="form-control">
                                                </div>

                                                <div class="contentsWrapper">
                                                    @foreach ($module->contents as $contentIndex => $content)
                                                        <div class="card p-3 mb-3 content-block border">
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <strong>Content {{ $contentIndex + 1 }}</strong>
                                                                <button type="button" class="btn btn-danger btn-sm removeContent">X</button>
                                                            </div>

                                                            <input type="hidden" name="modules[{{ $moduleIndex + 1 }}][contents][{{ $contentIndex }}][id]" value="{{ $content->id }}">

                                                            <div class="mb-2">
                                                                <label>Content Title</label>
                                                                <input type="text" name="modules[{{ $moduleIndex + 1 }}][contents][{{ $contentIndex }}][title]" value="{{ $content->title }}"
                                                                    class="form-control">
                                                            </div>
                                                            <div class="mb-2">
                                                                <label>Description</label>
                                                                <textarea name="modules[{{ $moduleIndex + 1 }}][contents][{{ $contentIndex }}][description]" class="form-control">{{ $content->description }}</textarea>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label>Content Link</label>
                                                                <input type="text" name="modules[{{ $moduleIndex + 1 }}][contents][{{ $contentIndex }}][link]" value="{{ $content->link }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="form-group">
                                                    <button type="button" class="btn btn-primary btn-sm addContent">+ Add Content</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>

                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary mr-2" type="submit" id="submitBtn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Page content-->
@endsection
