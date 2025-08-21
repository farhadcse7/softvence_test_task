<!-- Add Module and Content -->

<script>
let moduleCounter = 0;
let contentCounter = 0;

function uniqueKey(prefix) {
    return prefix + "_" + Date.now() + "_" + Math.floor(Math.random() * 1000);
}

$('#addModule').on('click', function() {
    const moduleKey = uniqueKey("module") + "_" + (moduleCounter++);
    const moduleHTML = `
    <div class="module-block card p-3 mb-3">
        <div class="d-flex justify-content-between">
            <h5>Module</h5>
            <button type="button" class="btn btn-danger btn-sm removeModule">X</button>
        </div>
        <input type="hidden" name="modules[${moduleKey}][id]" value="">
        <input type="text" name="modules[${moduleKey}][title]" class="form-control mb-2" placeholder="Module Title">
        <div class="contentsWrapper"></div>
        <button type="button" class="btn btn-success btn-sm addContent">+ Add Content</button>
    </div>`;
    $('#modulesWrapper').append(moduleHTML);
});

$(document).on('click', '.removeModule', function() {
    const $module = $(this).closest('.module-block');
    const idInput = $module.find('input[name*="[id]"]');

    if (idInput.val()) {
        // Existing → mark destroy
        const destroyName = idInput.attr('name').replace('[id]', '[_destroy]');
        $module.append(`<input type="hidden" name="${destroyName}" value="1">`);
        $module.hide();
    } else {
        // New → remove entirely
        $module.remove();
    }
});

$(document).on('click', '.addContent', function() {
    const $module = $(this).closest('.module-block');
    const moduleKey = $module.find('input[name*="[id]"]').attr('name').match(/modules\[(.*?)\]/)[1];
    const contentKey = uniqueKey("content") + "_" + (contentCounter++);

    const contentHTML = `
    <div class="content-block card p-2 mb-2">
        <div class="d-flex justify-content-between">
            <strong>Content</strong>
            <button type="button" class="btn btn-danger btn-sm removeContent">X</button>
        </div>
        <input type="hidden" name="modules[${moduleKey}][contents][${contentKey}][id]" value="">
        <input type="text" name="modules[${moduleKey}][contents][${contentKey}][title]" class="form-control mb-2" placeholder="Content Title">
        <textarea name="modules[${moduleKey}][contents][${contentKey}][description]" class="form-control mb-2" placeholder="Description"></textarea>
        <input type="text" name="modules[${moduleKey}][contents][${contentKey}][remarks]" class="form-control mb-2" placeholder="Remarks">
    </div>`;
    $module.find('.contentsWrapper').append(contentHTML);
});

$(document).on('click', '.removeContent', function() {
    const $content = $(this).closest('.content-block');
    const idInput = $content.find('input[name*="[id]"]');

    if (idInput.val()) {
        const destroyName = idInput.attr('name').replace('[id]', '[_destroy]');
        $content.append(`<input type="hidden" name="${destroyName}" value="1">`);
        $content.hide();
    } else {
        $content.remove();
    }
});
</script>
<!-- Add Module and Content -->

<!-- Add Module and Content another way -->
<script>
/**
 * -----------------------------
 *  Utility: Generate Unique Keys
 * -----------------------------
 * Each module/content gets a unique key so we don’t need to re-index after deletions.
 */
function generateKey(prefix) {
    return `${prefix}_${Date.now()}_${Math.floor(Math.random() * 1000)}`;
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

            <!-- Hidden ID (filled only for existing modules from DB) -->
            <input type="hidden" name="modules[${moduleKey}][id]" value="">

            <!-- Module Title -->
            <input type="text"
                   name="modules[${moduleKey}][title]"
                   class="form-control mb-3"
                   placeholder="Module Title">

            <!-- Contents -->
            <div class="contentsWrapper"></div>
            <div class="form-group">
            <button type="button" class="btn btn-secondary btn-sm addContent">+ Add Content</button>
            </div>
        </div>
    `;

    $('#modulesWrapper').append(moduleHTML);
}

/**
 * -----------------------------
 *  Remove a Module
 * -----------------------------
 * - If it’s from DB → mark as [_destroy]
 * - If it’s new     → remove completely
 */
function removeModule(button) {
    const $module = $(button).closest('.module-block');
    const $idInput = $module.find('input[name*="[id]"]');

    if ($idInput.val()) {
        // Existing → mark for deletion
        const destroyName = $idInput.attr('name').replace('[id]', '[_destroy]');
        $module.append(`<input type="hidden" name="${destroyName}" value="1">`);
        $module.hide();
    } else {
        // New → remove
        $module.remove();
    }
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

            <!-- Hidden ID (filled only for existing contents from DB) -->
            <input type="hidden" name="modules[${moduleKey}][contents][${contentKey}][id]" value="">

            <!-- Content Title -->
            <input type="text"
                   name="modules[${moduleKey}][contents][${contentKey}][title]"
                   class="form-control mb-2"
                   placeholder="Content Title">

            <!-- Description -->
            <textarea name="modules[${moduleKey}][contents][${contentKey}][description]"
                      class="form-control mb-2"
                      placeholder="Description"></textarea>

            <!-- Link -->
            <input type="text"
                   name="modules[${moduleKey}][contents][${contentKey}][link]"
                   class="form-control mb-2"
                   placeholder="Content Link">
        </div>
    `;

    $module.find('.contentsWrapper').append(contentHTML);
}

/**
 * -----------------------------
 *  Remove a Content
 * -----------------------------
 * - If it’s from DB → mark as [_destroy]
 * - If it’s new     → remove completely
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
