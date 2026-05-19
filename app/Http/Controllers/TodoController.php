<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        ['todos' => $todos, 'summary' => $summary] = $this->getIndexData($request);

        if ($this->isSpaRequest($request)) {
            return $this->spaResponse(
                title: 'ToDo List',
                html: view('todos.partials.index-content', compact('todos', 'summary'))->render(),
                url: route('todos.index', array_filter([
                    'page' => $todos->currentPage() > 1 ? $todos->currentPage() : null,
                ])),
            );
        }

        return view('todos.index', compact('todos', 'summary'));
    }

    public function create(Request $request): View|JsonResponse
    {
        if ($this->isSpaRequest($request)) {
            return $this->spaResponse(
                title: 'Tambah Data',
                html: view('todos.partials.form-content', [
                    'eyebrow' => 'Form Tambah',
                    'heading' => 'Tambah Data Baru',
                    'submitLabel' => 'Simpan',
                    'action' => route('todos.store'),
                ])->render(),
                url: route('todos.create'),
            );
        }

        return view('todos.create');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Todo::create($validated);

        if ($this->isSpaRequest($request)) {
            return $this->spaIndexResponse($request, 'Data berhasil ditambahkan.');
        }

        return redirect()
            ->route('todos.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(Request $request, Todo $todo): View|JsonResponse
    {
        if ($this->isSpaRequest($request)) {
            return $this->spaResponse(
                title: 'Ubah Data',
                html: view('todos.partials.form-content', [
                    'todo' => $todo,
                    'eyebrow' => 'Form Ubah',
                    'heading' => 'Perbarui Data',
                    'submitLabel' => 'Perbarui',
                    'action' => route('todos.update', $todo),
                ])->render(),
                url: route('todos.edit', $todo),
            );
        }

        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $todo->update($validated);

        if ($this->isSpaRequest($request)) {
            return $this->spaIndexResponse($request, 'Data berhasil diperbarui.');
        }

        return redirect()
            ->route('todos.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Request $request, Todo $todo): RedirectResponse|JsonResponse
    {
        $todo->delete();

        if ($this->isSpaRequest($request)) {
            return $this->spaIndexResponse($request, 'Data berhasil dihapus.');
        }

        return redirect()
            ->route('todos.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function toggleStatus(Request $request, Todo $todo): RedirectResponse|JsonResponse
    {
        $todo->update([
            'status' => $todo->status === 'completed' ? 'pending' : 'completed',
        ]);

        if ($this->isSpaRequest($request)) {
            return $this->spaIndexResponse($request, 'Status berhasil diperbarui.');
        }

        return redirect()
            ->route('todos.index')
            ->with('success', 'Status berhasil diperbarui.');
    }

    private function getIndexData(Request $request): array
    {
        $currentPage = max(1, (int) $request->input('page', 1));

        return [
            'todos' => Todo::latest()->paginate(8, ['*'], 'page', $currentPage),
            'summary' => [
                'total' => Todo::count(),
                'completed' => Todo::where('status', 'completed')->count(),
                'pending' => Todo::where('status', 'pending')->count(),
            ],
        ];
    }

    private function isSpaRequest(Request $request): bool
    {
        return $request->expectsJson() || $request->header('X-SPA') === 'true';
    }

    private function spaIndexResponse(Request $request, string $message): JsonResponse
    {
        ['todos' => $todos, 'summary' => $summary] = $this->getIndexData($request);

        return $this->spaResponse(
            title: 'ToDo List',
            html: view('todos.partials.index-content', compact('todos', 'summary'))->render(),
            message: $message,
            type: 'success',
            url: route('todos.index', array_filter([
                'page' => $todos->currentPage() > 1 ? $todos->currentPage() : null,
            ])),
        );
    }

    private function spaResponse(
        string $title,
        string $html,
        ?string $message = null,
        string $type = 'success',
        ?string $url = null,
    ): JsonResponse {
        return response()->json([
            'title' => $title,
            'html' => $html,
            'message' => $message,
            'type' => $type,
            'url' => $url,
        ]);
    }
}
