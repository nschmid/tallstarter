@php($flashAlert = session(\App\Livewire\Concerns\Alerts::FLASH_KEY))
@if (is_array($flashAlert))
    <script>
        (() => {
            const fire = () => window.Swal?.fire({
                icon: @js($flashAlert['type']),
                title: @js($flashAlert['message']),
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false,
            });

            document.readyState === 'loading'
                ? document.addEventListener('DOMContentLoaded', fire, { once: true })
                : fire();
        })();
    </script>
@endif
