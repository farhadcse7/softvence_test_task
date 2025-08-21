<!-- GLOBAL VENDORS-->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" media="all">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/feather-icons/feather.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/themify-icons/themify-icons.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/line-awesome/css/line-awesome.min.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" /><!-- PAGE LEVEL VENDORS-->
<link href="{{ URL::to('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/smalot-bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css') }}" rel="stylesheet" /><!-- THEME STYLES-->
<link href="{{ URL::to('admin/assets/vendors/animate.css/animate.min.css') }}" rel="stylesheet" /><!-- THEME STYLES-->
<link href="{{ URL::to('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/vendors/multiselect/css/multi-select.css') }}" rel="stylesheet" /><!-- THEME STYLES-->
<link href="{{ URL::to('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet" />
<link href="{{ URL::to('admin/assets/css/app.min.css') }}" rel="stylesheet" /><!-- PAGE LEVEL STYLES-->
{{-- font-awesome cdn --}}
<link rel="stylesheet" href="{{ URL::to('//stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css') }}">
<link href="{{ URL::to('//cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.min.css') }}" rel="stylesheet">

<style>
    .tasks-list>li {
        padding-right: 0;
        padding-left: 0;
        padding: .8rem 1.5rem;
    }

    .task-actions {
        display: none;
        position: absolute;
        right: 20px;
        top: 50%;
        margin-top: -15px;
    }

    .task-actions>a.dropdown-toggle {
        color: #aaa;
        height: 30px;
        width: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .task-info {
        padding-left: 34px;
    }

    .tasks-list>li .checkbox input:checked~span {
        text-decoration: line-through;
    }

    .tasks-list>li:hover .task-actions {
        display: block
    }

    .data-widget-icon {
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 40px;
        color: #6a89d7;
    }

    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
