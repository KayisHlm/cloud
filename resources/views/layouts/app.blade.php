<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ToDo List')</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased">
    <div class="min-h-screen">
        <main id="spa-container" class="mx-auto max-w-7xl px-4 py-8 transition-opacity duration-200 sm:px-6 lg:px-8">
            <div id="spa-page">
                @yield('content')
            </div>
        </main>
    </div>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const showToast = (message, type) => {
            Toastify({
                text: message,
                duration: 3500,
                gravity: 'top',
                position: 'right',
                close: true,
                stopOnFocus: true,
                className: 'rounded-2xl text-sm font-medium',
                style: {
                    background: type === 'success'
                        ? 'linear-gradient(to right, #10b981, #059669)'
                        : 'linear-gradient(to right, #ef4444, #dc2626)',
                },
                offset: {
                    x: 16,
                    y: 16,
                },
            }).showToast();
        };

        @if (session('success'))
            showToast(@js(session('success')), 'success');
        @endif

        @if (session('error'))
            showToast(@js(session('error')), 'error');
        @endif

        const spaPage = document.getElementById('spa-page');
        const spaContainer = document.getElementById('spa-container');

        const setLoadingState = (isLoading) => {
            spaContainer.classList.toggle('opacity-60', isLoading);
            spaContainer.classList.toggle('pointer-events-none', isLoading);
        };

        const getSpaHeaders = () => ({
            'X-Requested-With': 'XMLHttpRequest',
            'X-SPA': 'true',
            'Accept': 'application/json',
        });

        const confirmDelete = async () => {
            const result = await Swal.fire({
                title: 'Hapus data?',
                text: 'Data yang dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'inline-flex rounded-2xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700',
                    cancelButton: 'mr-3 inline-flex rounded-2xl border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50',
                },
            });

            return result.isConfirmed;
        };

        const clearFormErrors = (form) => {
            form.querySelectorAll('[data-error-for]').forEach((element) => {
                element.textContent = '';
                element.classList.add('hidden');
            });

            form.querySelectorAll('input[name], textarea[name], select[name]').forEach((field) => {
                field.classList.remove('border-red-300', 'focus:border-red-500', 'focus:ring-red-100');
                if (!field.classList.contains('border-gray-200')) {
                    field.classList.add('border-gray-200');
                }
                field.classList.add('focus:border-indigo-500', 'focus:ring-indigo-100');
            });

            const errorBox = form.closest('[id="spa-page"]')?.querySelector('[data-form-errors]');
            if (errorBox) {
                errorBox.classList.add('hidden');
                const list = errorBox.querySelector('ul');
                if (list) {
                    list.innerHTML = '';
                }
            }
        };

        const applyFormErrors = (form, errors) => {
            const entries = Object.entries(errors);
            const errorBox = form.closest('[id="spa-page"]')?.querySelector('[data-form-errors]');

            if (errorBox) {
                errorBox.classList.remove('hidden');
                const list = errorBox.querySelector('ul');
                if (list) {
                    list.innerHTML = entries.flatMap(([, messages]) => messages.map((message) => `<li>${message}</li>`)).join('');
                }
            }

            entries.forEach(([fieldName, messages]) => {
                const field = form.querySelector(`[name="${fieldName}"]`);
                const messageTarget = form.querySelector(`[data-error-for="${fieldName}"]`);

                if (field) {
                    field.classList.remove('border-gray-200', 'focus:border-indigo-500', 'focus:ring-indigo-100');
                    field.classList.add('border-red-300', 'focus:border-red-500', 'focus:ring-red-100');
                }

                if (messageTarget) {
                    messageTarget.textContent = messages[0];
                    messageTarget.classList.remove('hidden');
                }
            });
        };

        const renderSpaPage = (payload, targetUrl, shouldPushState = true) => {
            if (payload.title) {
                document.title = payload.title;
            }

            if (payload.html) {
                spaPage.innerHTML = payload.html;
            }

            const url = payload.url ?? targetUrl;

            if (shouldPushState && url) {
                window.history.pushState({}, '', url);
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });

            if (payload.message) {
                showToast(payload.message, payload.type ?? 'success');
            }
        };

        const navigateSpa = async (url, shouldPushState = true) => {
            setLoadingState(true);

            try {
                const response = await fetch(url, {
                    headers: getSpaHeaders(),
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat halaman.');
                }

                const payload = await response.json();
                renderSpaPage(payload, url, shouldPushState);
            } catch (error) {
                showToast(error.message || 'Terjadi kesalahan saat memuat halaman.', 'error');
            } finally {
                setLoadingState(false);
            }
        };

        const submitSpaForm = async (form) => {
            clearFormErrors(form);
            setLoadingState(true);

            try {
                if (form.classList.contains('js-delete-form')) {
                    const isConfirmed = await confirmDelete();

                    if (!isConfirmed) {
                        return;
                    }
                }

                const formData = new FormData(form);
                const currentPage = new URL(window.location.href).searchParams.get('page');

                if (currentPage && !formData.has('page')) {
                    formData.append('page', currentPage);
                }

                const response = await fetch(form.action, {
                    method: (form.getAttribute('method') || 'POST').toUpperCase(),
                    headers: getSpaHeaders(),
                    body: formData,
                });

                if (response.status === 422) {
                    const payload = await response.json();
                    applyFormErrors(form, payload.errors || {});
                    showToast('Periksa kembali input yang diisi.', 'error');
                    return;
                }

                if (!response.ok) {
                    throw new Error('Permintaan tidak berhasil diproses.');
                }

                const payload = await response.json();
                renderSpaPage(payload, form.action, true);
            } catch (error) {
                showToast(error.message || 'Terjadi kesalahan saat memproses data.', 'error');
            } finally {
                setLoadingState(false);
            }
        };

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a');

            if (!link || !spaPage.contains(link)) {
                return;
            }

            if (link.target === '_blank' || link.hasAttribute('download')) {
                return;
            }

            const url = new URL(link.href, window.location.origin);

            if (url.origin !== window.location.origin) {
                return;
            }

            event.preventDefault();
            navigateSpa(url.toString(), true);
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (!(form instanceof HTMLFormElement) || !spaPage.contains(form)) {
                return;
            }

            if (!form.classList.contains('spa-form')) {
                return;
            }

            event.preventDefault();
            submitSpaForm(form);
        });

        window.addEventListener('popstate', () => {
            navigateSpa(window.location.href, false);
        });
    </script>
</body>
</html>
