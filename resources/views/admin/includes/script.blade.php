<!-- CORE PLUGINS-->
<script src="{{ URL::to('admin/assets/vendors/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/DataTables/datatables.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/metismenu/dist/metisMenu.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/perfect-scrollbar/dist/perfect-scrollbar.min.js') }}"></script><!-- PAGE LEVEL PLUGINS-->
<script src="{{ URL::to('admin/assets/vendors/moment/min/moment.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/smalot-bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/chart.js/dist/Chart.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/apexcharts/dist/apexcharts.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script><!-- CORE SCRIPTS-->
<script src="{{ URL::to('admin/assets/vendors/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/vendors/multiselect/js/jquery.multi-select.js') }}"></script><!-- CORE SCRIPTS-->
<script src="{{ URL::to('//cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/js/app.min.js') }}"></script>
<script src="{{ URL::to('admin/assets/js/scripts/sweetalert-demo.js') }}"></script>
<script src="{{ URL::to('//code.jquery.com/ui/1.12.1/jquery-ui.min.js') }}"></script>

{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js" integrity="sha384-qlmct0AOBiA2VPZkMY3+2WqkHtIQ9lSdAsAn5RUJD/3vA5MKDgSGcdmIv4ycVxyn" crossorigin="anonymous">
    </script> --}}
<script>
    $(function() {
        $(".select2_demo").select2({
            //placeholder: "Select an option",
        });
        $("#select2_placeholder").select2({
            placeholder: "Select a state",
            allowClear: !0
        });
        $("#select2_limit").select2({
            placeholder: "Select a state",
            maximumSelectionLength: 2
        });
        $("#select2_hide_search").select2({
            placeholder: "Select an option",
            minimumResultsForSearch: Infinity
        });
    });
</script>
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },

        });
    });

    $('#dt-responsive').DataTable({
        responsive: true,
    });

    formSuccess = function(responseText, statusText, xhr, $form) {
        // swal({
        //  title: "Success",
        //  text: responseText.message,
        //  icon: "success"
        // });
        // removeLoadingButton($form.find("button[type=submit]"));

        swal("Congratulations!", responseText.message, "success");
    };

    formError = function(xhr, status, error, $form) {

        var obj = JSON.parse(xhr.responseText);
        //swal({
        //  title: "Errors!",
        // text: obj.message,
        // icon: "error"
        //});

        swal("Errors!", obj.message, "error");

        // removeLoadingButton($form.find("button[type=submit]"));

        $.each(obj.errors, function(key, error) {
            if (document.getElementById(key)) {
                if ($form.find(":input[id=" + key + "]")) {
                    displayErrorMessage($form.find(":input[id=" + key + "]"), error[0]);
                } else if ($form.find(":select[id=" + key + "]")) {
                    displayErrorMessage($form.find(":select[id=" + key + "]"), error[0]);
                } else if ($form.find(":textarea[id=" + key + "]")) {
                    displayErrorMessage($form.find(":textarea[id=" + key + "]"), error[0]);
                }
            } else {
                if ($form.find(":input[name=" + key + "]")) {
                    displayErrorMessage($form.find(":input[name=" + key + "]"), error[0]);
                } else if ($form.find(":select[name=" + key + "]")) {
                    displayErrorMessage($form.find(":select[name=" + key + "]"), error[0]);
                } else if ($form.find(":textarea[name=" + key + "]")) {
                    displayErrorMessage($form.find(":textarea[name=" + key + "]"), error[
                        0]);
                }
            }
        });
    };

    displayErrorMessage = function(element, message) {
        element.addClass('form-control-danger').removeClass('form-control-success');
        if (typeof message !== "undefined") {
            element.after(
                $("<div class='form-control-feedback'>" + message + "</div>")
            );
        }
    };
</script>
<script>
    $(function() {
        $(".datetimepicker_5").datetimepicker({
            todayHighlight: !0,
            autoclose: !0,
            startView: 2,
            minView: 2,
            format: "dd-mm-yyyy",
        });
    });

    $("#datetimepicker_1, #datetimepicker_2").datetimepicker({
        todayHighlight: !0,
        autoclose: !0,
        startView: 2,
        minView: 1,
        format: "dd-mm-yyyy hh:ii",
    });
</script>

<!-- Auto generated slug for add and edit Category -->
<script>
    document.getElementById('name').addEventListener('keyup', function() {
        let name = this.value;

        // Convert to slug
        let slug = name
            .toLowerCase()
            .trim()
            .replace(/ /g, '-') // replace spaces with -
            .replace(/[^\w-]+/g, ''); // remove all non-word chars

        document.getElementById('slug').value = slug;
    });
</script>
<!-- Auto generated slug for add and edit Category -->

<script>
/**
 * -----------------------------
 *  Utility: Generate Unique Keys
 * -----------------------------
 */
function generateKey(prefix) {
    return `${prefix}_${Date.now()}_${Math.floor(Math.random() * 1000)}`;
}

/**
 * -----------------------------
 *  Re-label Modules & Contents
 * -----------------------------
 */
function updateLabels() {
    $('#modulesWrapper .module-block').each(function(mIndex) {
        // Module label
        $(this).find('h5').text(`Module ${mIndex + 1}`);

        // Update content labels inside this module
        $(this).find('.content-block').each(function(cIndex) {
            $(this).find('strong').text(`Content ${cIndex + 1}`);
        });
    });
}

/**
 * -----------------------------
 *  Add a New Module
 * -----------------------------
 */
function addModule() {
    const moduleKey = generateKey("module");

    const moduleHTML = `
        <div class="module-block card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5>Module</h5>
                <button type="button" class="btn btn-danger btn-sm removeModule">X</button>
            </div>

            <input type="hidden" name="modules[${moduleKey}][id]" value="">
            <input type="text" name="modules[${moduleKey}][title]" class="form-control mb-3" placeholder="Module Title">

            <div class="contentsWrapper"></div>
            <div class="form-group">
                <button type="button" class="btn btn-secondary btn-sm addContent">+ Add Content</button>
            </div>
        </div>
    `;

    $('#modulesWrapper').append(moduleHTML);
    updateLabels();
}

/**
 * -----------------------------
 *  Remove a Module
 * -----------------------------
 */
function removeModule(button) {
    const $module = $(button).closest('.module-block');
    const $idInput = $module.find('input[name*="[id]"]');

    if ($idInput.val()) {
        const destroyName = $idInput.attr('name').replace('[id]', '[_destroy]');
        $module.append(`<input type="hidden" name="${destroyName}" value="1">`);
        $module.hide();
    } else {
        $module.remove();
    }
    updateLabels();
}

/**
 * -----------------------------
 *  Add a New Content (inside a Module)
 * -----------------------------
 */
function addContent(button) {
    const $module = $(button).closest('.module-block');
    const moduleKey = $module.find('input[name*="[id]"]').attr('name').match(/modules\[(.*?)\]/)[1];
    const contentKey = generateKey("content");

    const contentHTML = `
        <div class="content-block card p-2 mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <strong>Content</strong>
                <button type="button" class="btn btn-danger btn-sm removeContent">X</button>
            </div>

            <input type="hidden" name="modules[${moduleKey}][contents][${contentKey}][id]" value="">
            <div class="mb-2">
                <label>Content Title</label>
                <input type="text" name="modules[${moduleKey}][contents][${contentKey}][title]" class="form-control mb-2" placeholder="Content Title">
            </div>
            <div class="mb-2">
                <label>Content Description</label>
                <textarea name="modules[${moduleKey}][contents][${contentKey}][description]" class="form-control mb-2" placeholder="Description"></textarea>
            </div>
            <div class="mb-2">
                <label>Content Link</label>
                <input type="text" name="modules[${moduleKey}][contents][${contentKey}][link]" class="form-control mb-2" placeholder="Content Link">
            </div>
    `;

    $module.find('.contentsWrapper').append(contentHTML);
    updateLabels();
}

/**
 * -----------------------------
 *  Remove a Content
 * -----------------------------
 */
function removeContent(button) {
    const $content = $(button).closest('.content-block');
    const $idInput = $content.find('input[name*="[id]"]');

    if ($idInput.val()) {
        const destroyName = $idInput.attr('name').replace('[id]', '[_destroy]');
        $content.append(`<input type="hidden" name="${destroyName}" value="1">`);
        $content.hide();
    } else {
        $content.remove();
    }
    updateLabels();
}

/**
 * -----------------------------
 *  Event Bindings
 * -----------------------------
 */
$(document).on('click', '#addModule', () => addModule());
$(document).on('click', '.removeModule', function() { removeModule(this); });
$(document).on('click', '.addContent', function() { addContent(this); });
$(document).on('click', '.removeContent', function() { removeContent(this); });
</script>





<!-- Add Module and Content -->

<!-- Add Module and Content -->
