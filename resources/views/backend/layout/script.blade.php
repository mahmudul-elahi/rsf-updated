<script src="{{ asset('backend/vendor/jquery/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('backend/vendor/@popperjs/core/dist/umd/popper.min.js') }}"></script>
<script src="{{ asset('backend/vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('backend/vendor/sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('backend/vendor/notyf/notyf.min.js') }}"></script>
<script src="{{ asset('backend/vendor/simplebar/dist/simplebar.min.js') }}"></script>
<script src="{{ asset('backend/vendor/dropify/dist/js/dropify.min.js') }}"></script>
<script src="{{ asset('backend/vendor/ckeditor5/ckeditor5.umd.js') }}"></script>
<script src="{{ asset('backend/js/volt.js') }}"></script>
<script src="{{ asset('backend/js/keyword-field.js').'?v='.filemtime(public_path('backend/js/keyword-field.js')) }}"></script>
<script>
    // Uploaded photos are saved as WebP, which Dropify does not preview unless told it is an image
    $('.dropify').dropify({ imgFileExtensions: ['png', 'jpg', 'jpeg', 'gif', 'bmp', 'webp', 'svg'] });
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
    (() => {
        // CKEditor 5, served from the admin vendor folder under its GPL licence. The toolbar matches the classic build used before.
        const {
            ClassicEditor, Essentials, Autoformat, BlockQuote, Bold, Heading, Indent, Italic, Link, List,
            Paragraph, PasteFromOffice, Table, TableToolbar, TextTransformation,
        } = CKEDITOR;

        document.querySelectorAll('.editor').forEach((el) => {
            ClassicEditor
                .create(el, {
                    licenseKey: 'GPL',
                    plugins: [
                        Essentials, Autoformat, BlockQuote, Bold, Heading, Indent, Italic, Link, List,
                        Paragraph, PasteFromOffice, Table, TableToolbar, TextTransformation,
                    ],
                    toolbar: [
                        'undo', 'redo', '|', 'heading', '|', 'bold', 'italic', 'link', '|',
                        'bulletedList', 'numberedList', 'outdent', 'indent', '|', 'blockQuote', 'insertTable',
                    ],
                    // The site is in Hebrew, so text is typed right to left; the editor's own buttons stay in English
                    language: { ui: 'en', content: 'he' },
                    link: { defaultProtocol: 'https://' },
                    table: { contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'] },
                })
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
    })();
</script>
