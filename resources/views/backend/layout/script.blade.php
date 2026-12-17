<script src="{{ asset('backend/vendor/jquery/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('backend/vendor/@popperjs/core/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('backend/vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('backend/vendor/onscreen/dist/on-screen.umd.min.js') }}"></script>
<script src="{{ asset('backend/vendor/nouislider/dist/nouislider.min.js') }}"></script>
<script src="{{ asset('backend/vendor/vanillajs-datepicker/dist/js/datepicker.min.js') }}"></script>
<script src="{{ asset('backend/vendor/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.27.0/moment.min.js"></script>
<script src="{{ asset('backend/vendor/notyf/notyf.min.js') }}"></script>
<script src="{{ asset('backend/vendor/simplebar/dist/simplebar.min.js') }}"></script>
<script src="{{ asset('backend/vendor/dropify/dist/js/dropify.min.js') }}"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script src="{{ asset('backend/js/volt.js') }}"></script>
<script>
    $('.dropify').dropify();
</script>

<script>
    // Row action menus open with fixed positioning, so a table that scrolls sideways never cuts them off.
    document.querySelectorAll('.row-actions [data-bs-toggle="dropdown"]').forEach((toggle) => {
        bootstrap.Dropdown.getOrCreateInstance(toggle, {
            popperConfig: (config) => ({ ...config, strategy: 'fixed' }),
        });
        toggle.addEventListener('show.bs.dropdown', () => toggle.parentElement.classList.add('is-open'));
        toggle.addEventListener('hidden.bs.dropdown', () => toggle.parentElement.classList.remove('is-open'));
    });
</script>

<script>
    document.querySelectorAll('.editor').forEach((el) => {
        ClassicEditor
            .create(el)
            .then(editor => {
                editor.editing.view.change(writer => {
                    writer.setStyle(
                        'min-height',
                        '200px',
                        editor.editing.view.document.getRoot()
                    );
                });
            })
            .catch(error => {
                console.error(error);
            });
    });
</script>
