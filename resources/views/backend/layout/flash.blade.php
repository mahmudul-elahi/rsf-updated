@php
    $flashMessages = array_values(array_filter([
        session('success') ? ['type' => 'success', 'message' => session('success')] : null,
        session('error') ? ['type' => 'error', 'message' => session('error')] : null,
        $errors->any() ? ['type' => 'error', 'message' => $errors->count() === 1 ? $errors->first() : 'Please fix the '.$errors->count().' highlighted fields.'] : null,
    ]));
@endphp

@if ($flashMessages !== [])
    <div class="admin-flash" data-messages="{{ json_encode($flashMessages) }}" hidden></div>
@endif

<script>
    (function () {
        var flash = document.querySelector('.admin-flash');

        if (flash && window.Notyf) {
            var notyf = new Notyf({ duration: 5000, dismissible: true, position: { x: 'right', y: 'bottom' } });

            JSON.parse(flash.dataset.messages).forEach(function (item) {
                notyf.open({ type: item.type, message: item.message });
            });
        }

        document.querySelectorAll('input[type="text"]:not([dir]), input:not([type]):not([dir]), textarea:not([dir])').forEach(function (field) {
            field.setAttribute('dir', 'auto');
        });

        document.addEventListener('click', function (event) {
            var trigger = event.target.closest('[data-confirm]');

            if (!trigger || !window.Swal) {
                return;
            }

            event.preventDefault();

            Swal.fire({
                title: trigger.dataset.confirm,
                text: 'This cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#e11d48',
                reverseButtons: true,
                focusCancel: true,
            }).then(function (result) {
                if (!result.isConfirmed) {
                    return;
                }

                var form = trigger.form || document.getElementById(trigger.dataset.confirmForm);

                if (form) {
                    form.submit();
                }
            });
        });
    })();
</script>
