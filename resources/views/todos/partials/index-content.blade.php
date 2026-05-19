<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-100 transition duration-300 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-indigo-600">Pusat Aktivitas</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">ToDo List</h1>
            <p class="mt-2 text-sm text-gray-500">Kelola pekerjaan harian dengan tampilan yang ringkas dan nyaman dipakai.</p>
        </div>

        <a
            href="{{ route('todos.create') }}"
            class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-indigo-700"
        >
            + Tambah Data
        </a>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition duration-300 hover:-translate-y-0.5">
            <p class="text-sm font-medium text-gray-500">Total Data</p>
            <p class="mt-3 text-3xl font-semibold text-gray-900">{{ $summary['total'] }}</p>
        </div>
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition duration-300 hover:-translate-y-0.5">
            <p class="text-sm font-medium text-gray-500">Selesai</p>
            <p class="mt-3 text-3xl font-semibold text-emerald-600">{{ $summary['completed'] }}</p>
        </div>
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-gray-100 transition duration-300 hover:-translate-y-0.5">
            <p class="text-sm font-medium text-gray-500">Menunggu</p>
            <p class="mt-3 text-3xl font-semibold text-amber-500">{{ $summary['pending'] }}</p>
        </div>
    </section>

    <section class="rounded-3xl bg-white shadow-sm ring-1 ring-gray-100">
        <div class="border-b border-gray-100 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">Daftar Data</h2>
            <p class="mt-1 text-sm text-gray-500">Lihat, ubah status, perbarui, atau hapus data dengan cepat.</p>
        </div>

        @if ($todos->isEmpty())
            <div class="px-6 py-12 text-center">
                <h3 class="text-lg font-semibold text-gray-900">Belum ada data</h3>
                <p class="mt-2 text-sm text-gray-500">Mulai dengan menambahkan data pertama kamu.</p>
                <a
                    href="{{ route('todos.create') }}"
                    class="mt-5 inline-flex items-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition duration-300 hover:bg-indigo-700"
                >
                    Tambah Data
                </a>
            </div>
        @else
            <div class="hidden overflow-x-auto lg:block">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Judul</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Deskripsi</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($todos as $todo)
                            <tr class="transition duration-300 hover:bg-gray-50">
                                <td class="px-6 py-4 align-top">
                                    <p class="font-semibold text-gray-900">{{ $todo->title }}</p>
                                    <p class="mt-1 text-xs text-gray-400">Dibuat pada {{ $todo->created_at->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-6 py-4 align-top text-sm text-gray-600">
                                    {{ $todo->description ?: 'Tidak ada deskripsi.' }}
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $todo->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $todo->status === 'completed' ? 'Selesai' : 'Menunggu' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <details class="group relative inline-block">
                                        <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 transition duration-300 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 6a1.75 1.75 0 1 0 0-3.5A1.75 1.75 0 0 0 10 6Z" />
                                                <path d="M10 11.75A1.75 1.75 0 1 0 10 8.25a1.75 1.75 0 0 0 0 3.5Z" />
                                                <path d="M10 17.5a1.75 1.75 0 1 0 0-3.5 1.75 1.75 0 0 0 0 3.5Z" />
                                            </svg>
                                        </summary>

                                        <div class="absolute right-0 z-10 mt-2 w-44 overflow-hidden rounded-2xl border border-gray-100 bg-white py-2 shadow-xl ring-1 ring-black/5">
                                            <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="spa-form">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="flex w-full items-center px-4 py-2.5 text-left text-sm font-medium text-gray-700 transition duration-200 hover:bg-gray-50"
                                                >
                                                    {{ $todo->status === 'completed' ? 'Batalkan Selesai' : 'Tandai Selesai' }}
                                                </button>
                                            </form>

                                            <a
                                                href="{{ route('todos.edit', $todo) }}"
                                                class="flex items-center px-4 py-2.5 text-sm font-medium text-blue-700 transition duration-200 hover:bg-blue-50"
                                            >
                                                Ubah
                                            </a>

                                            <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="js-delete-form spa-form">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="flex w-full items-center px-4 py-2.5 text-left text-sm font-medium text-red-600 transition duration-200 hover:bg-red-50"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="grid gap-4 p-4 lg:hidden">
                @foreach ($todos as $todo)
                    <article class="rounded-2xl border border-gray-100 p-4 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $todo->title }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $todo->description ?: 'Tidak ada deskripsi.' }}</p>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $todo->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $todo->status === 'completed' ? 'Selesai' : 'Menunggu' }}
                            </span>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <details class="group relative inline-block">
                                <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 transition duration-300 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10 6a1.75 1.75 0 1 0 0-3.5A1.75 1.75 0 0 0 10 6Z" />
                                        <path d="M10 11.75A1.75 1.75 0 1 0 10 8.25a1.75 1.75 0 0 0 0 3.5Z" />
                                        <path d="M10 17.5a1.75 1.75 0 1 0 0-3.5 1.75 1.75 0 0 0 0 3.5Z" />
                                    </svg>
                                </summary>

                                <div class="absolute right-0 z-10 mt-2 w-44 overflow-hidden rounded-2xl border border-gray-100 bg-white py-2 shadow-xl ring-1 ring-black/5">
                                    <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="spa-form">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="flex w-full items-center px-4 py-2.5 text-left text-sm font-medium text-gray-700 transition duration-200 hover:bg-gray-50"
                                        >
                                            {{ $todo->status === 'completed' ? 'Batalkan Selesai' : 'Tandai Selesai' }}
                                        </button>
                                    </form>

                                    <a
                                        href="{{ route('todos.edit', $todo) }}"
                                        class="flex items-center px-4 py-2.5 text-sm font-medium text-blue-700 transition duration-200 hover:bg-blue-50"
                                    >
                                        Ubah
                                    </a>

                                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="js-delete-form spa-form">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="flex w-full items-center px-4 py-2.5 text-left text-sm font-medium text-red-600 transition duration-200 hover:bg-red-50"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </details>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="border-t border-gray-100 px-4 py-5 sm:px-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <p class="text-sm text-gray-500">
                        Menampilkan
                        <span class="font-semibold text-gray-700">{{ $todos->firstItem() }}</span>
                        sampai
                        <span class="font-semibold text-gray-700">{{ $todos->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-gray-700">{{ $todos->total() }}</span>
                        data
                    </p>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($todos->onFirstPage())
                            <span class="inline-flex items-center rounded-2xl border border-gray-200 bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-400">
                                Sebelumnya
                            </span>
                        @else
                            <a
                                href="{{ $todos->previousPageUrl() }}"
                                class="inline-flex items-center rounded-2xl border border-indigo-100 bg-white px-4 py-2 text-sm font-semibold text-indigo-600 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-indigo-50"
                            >
                                Sebelumnya
                            </a>
                        @endif

                        @foreach ($todos->getUrlRange(max(1, $todos->currentPage() - 2), min($todos->lastPage(), $todos->currentPage() + 2)) as $page => $url)
                            @if ($page === $todos->currentPage())
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-600 text-sm font-semibold text-white shadow-lg shadow-indigo-200">
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-gray-200 bg-white text-sm font-semibold text-gray-600 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-indigo-200 hover:text-indigo-600"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($todos->hasMorePages())
                            <a
                                href="{{ $todos->nextPageUrl() }}"
                                class="inline-flex items-center rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-indigo-700"
                            >
                                Berikutnya
                            </a>
                        @else
                            <span class="inline-flex items-center rounded-2xl border border-gray-200 bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-400">
                                Berikutnya
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </section>
</div>
