@php
    $isEdit = isset($todo);
@endphp

<div class="mx-auto max-w-3xl">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-indigo-600">{{ $eyebrow }}</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $heading }}</h1>
        </div>

        <a
            href="{{ route('todos.index') }}"
            class="rounded-2xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition duration-300 hover:border-gray-300 hover:bg-gray-50"
        >
            Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-gray-100 sm:p-8">
        <div
            data-form-errors
            class="@if (! $errors->any()) hidden @endif mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
        >
            <p class="font-semibold">Terjadi kesalahan pada input.</p>
            <ul class="mt-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <form action="{{ $action }}" method="POST" class="spa-form space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">Judul</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $todo->title ?? '') }}"
                    required
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm text-gray-800 shadow-sm outline-none transition duration-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                    placeholder="Masukkan judul"
                >
                <p data-error-for="title" class="@error('title') mt-2 @else hidden @enderror text-sm text-red-600">
                    @error('title'){{ $message }}@enderror
                </p>
            </div>

            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm text-gray-800 shadow-sm outline-none transition duration-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                    placeholder="Tambahkan deskripsi jika diperlukan"
                >{{ old('description', $todo->description ?? '') }}</textarea>
                <p data-error-for="description" class="@error('description') mt-2 @else hidden @enderror text-sm text-red-600">
                    @error('description'){{ $message }}@enderror
                </p>
            </div>

            <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('todos.index') }}"
                    class="inline-flex items-center justify-center rounded-2xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition duration-300 hover:border-gray-300 hover:bg-gray-50"
                >
                    Kembali
                </a>
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-indigo-700"
                >
                    {{ $submitLabel }}
                </button>
            </div>
        </form>
    </div>
</div>
