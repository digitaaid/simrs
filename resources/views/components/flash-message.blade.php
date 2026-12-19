@if (flash()->message)
    <div class="col-md-12">
        <x-adminlte-alert theme="{{ flash()->class }}" title="{{ flash()->class }} !" dismissable>
            {{ flash()->message }}
        </x-adminlte-alert>
    </div>
@endif

@once
    <script>
        (function () {
            function registerAppNotify() {
                if (window.__appNotifyRegistered || typeof Livewire === 'undefined') {
                    return;
                }
                window.__appNotifyRegistered = true;

                Livewire.on('app-notify', (payload) => {
                    const data = Array.isArray(payload) ? (payload[0] || {}) : (payload || {});
                    const type = data.type || 'info';
                    const title = data.title || '';
                    const message = data.message || '';

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: type,
                            title: title,
                            text: message,
                            showConfirmButton: false,
                            timer: 4500,
                            timerProgressBar: true,
                        });
                    } else {
                        const existing = document.getElementById('app-floating-alert');
                        if (existing) existing.remove();

                        const alertClass = type === 'success'
                            ? 'alert-success'
                            : (type === 'warning' ? 'alert-warning' : (type === 'info' ? 'alert-info' : 'alert-danger'));
                        const iconClass = type === 'success'
                            ? 'fa-check-circle'
                            : (type === 'warning' ? 'fa-exclamation-circle' : (type === 'info' ? 'fa-info-circle' : 'fa-exclamation-triangle'));

                        const el = document.createElement('div');
                        el.id = 'app-floating-alert';
                        el.className = `alert ${alertClass} alert-dismissible fade show shadow-lg`;
                        el.style.cssText = 'position: fixed; top: 1rem; right: 1rem; z-index: 9999; min-width: 300px; max-width: 460px;';

                        const icon = document.createElement('i');
                        icon.className = `fas ${iconClass} mr-2`;

                        const strong = document.createElement('strong');
                        strong.textContent = title ? `${title}: ` : '';

                        const text = document.createTextNode(message);

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'close';
                        btn.setAttribute('aria-label', 'Close');
                        btn.innerHTML = '<span aria-hidden="true">&times;</span>';
                        btn.onclick = () => el.remove();

                        el.appendChild(icon);
                        el.appendChild(strong);
                        el.appendChild(text);
                        el.appendChild(btn);
                        document.body.appendChild(el);

                        setTimeout(() => {
                            if (el.parentNode) el.remove();
                        }, 4500);
                    }

                    if (type === 'error') {
                        setTimeout(() => {
                            const invalidEl = document.querySelector('.modal.show .is-invalid') || document.querySelector('.is-invalid');
                            if (invalidEl) {
                                invalidEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                invalidEl.focus();
                            }
                        }, 120);
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', registerAppNotify);
            } else {
                registerAppNotify();
            }
            document.addEventListener('livewire:init', registerAppNotify);
        })();
    </script>
@endonce
