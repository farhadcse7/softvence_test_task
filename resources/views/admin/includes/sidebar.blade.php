<!-- BEGIN: Sidebar-->
<div class="page-sidebar custom-scroll" id="sidebar">
    <div class="sidebar-header"><a class="sidebar-brand" href="{{ URL::to('dashboard') }}">Admin Panel</a><a class="sidebar-brand-mini" href="index.html">Rd</a><span class="sidebar-points"><span
                class="badge badge-success badge-point mr-2"></span><span class="badge badge-danger badge-point mr-2"></span><span class="badge badge-warning badge-point"></span></span></div>
    <ul class="sidebar-menu metismenu">
        <li class="heading"><span>DASHBOARDS</span></li>
        <li class="{{ request()->routeIs('dashboard') ? 'mm-active' : '' }}">
            <a href="{{ route('dashboard') }}">
                <i class="sidebar-item-icon ft-home"></i>
                <span class="nav-label">Dashboards</span>
            </a>
        </li>

        {{-- <li><a href="javascript:;"><i class="sidebar-item-icon ft-anchor"></i><span class="nav-label">Form</span><i class="arrow la la-angle-right"></i></a>
            <ul class="nav-2-level">
                <li><a href="{{ URL::to('newform') }}">New Form</a></li>
                <li><a href="{{ URL::to('datatables') }}">Datatable</a></li>
            </ul>
        </li> --}}

        <li class="{{ request()->routeIs('category.*') ? 'mm-active' : '' }}">
            <a href="javascript:;">
                <i class="sidebar-item-icon ft-layers"></i>
                <span class="nav-label">Categories</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level" style="{{ request()->routeIs('category.*') ? 'display:block;' : '' }}">
                <li>
                    <a href="{{ route('category.create') }}" class="{{ request()->routeIs('category.create') ? 'mm-active' : '' }}">
                        Add Category
                    </a>
                </li>
                <li>
                    <a href="{{ route('category.index') }}" class="{{ request()->routeIs('category.index') ? 'mm-active' : '' }}">
                        Manage Categories
                    </a>
                </li>
            </ul>
        </li>

        <li class="{{ request()->routeIs('course.*') ? 'mm-active' : '' }}">
            <a href="javascript:;">
                <i class="sidebar-item-icon ft-layers"></i>
                <span class="nav-label">Courses</span>
                <i class="arrow la la-angle-right"></i>
            </a>
            <ul class="nav-2-level" style="{{ request()->routeIs('course.*') ? 'display:block;' : '' }}">
                <li>
                    <a href="{{ route('course.create') }}" class="{{ request()->routeIs('course.create') ? 'mm-active' : '' }}">
                        Add Course
                    </a>
                </li>
                <li>
                    <a href="{{ route('course.index') }}" class="{{ request()->routeIs('course.index') ? 'mm-active' : '' }}">
                        Manage Courses
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</div><!-- END: Sidebar-->
