<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePriorityRequest;
use App\Http\Requests\UpdatePriorityRequest;
use App\Models\Priority;
use Illuminate\Http\Request;

class PriorityController extends Controller
{
    public function index(Request $request)
    {
        $priorities = Priority::when($request->search, fn($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->ordered()
            ->paginate(15);

        return view('priorities.index', compact('priorities'));
    }

    public function create()
    {
        return view('priorities.create');
    }

    public function store(StorePriorityRequest $request)
    {
        Priority::create($request->validated());

        return redirect()->route('priorities.index')
            ->with('success', 'Prioritas berhasil dibuat.');
    }

    public function edit(Priority $priority)
    {
        return view('priorities.edit', compact('priority'));
    }

    public function update(UpdatePriorityRequest $request, Priority $priority)
    {
        $priority->update($request->validated());

        return redirect()->route('priorities.index')
            ->with('success', 'Prioritas berhasil diperbarui.');
    }

    public function destroy(Priority $priority)
    {
        $priority->delete();

        return redirect()->route('priorities.index')
            ->with('success', 'Prioritas berhasil dihapus.');
    }
}