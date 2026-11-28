<?php

namespace App\Http\Controllers;

use App\Models\Sprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class SprintController extends Controller
{
    public function reports(Request $request): View
    {
        $selectedMonth = $request->input('month');

        if (! is_string($selectedMonth) || ! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        $month = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();

        $monthlySprints = Sprint::query()
            ->whereYear('starts_on', $month->year)
            ->whereMonth('starts_on', $month->month)
            ->latest('starts_on')
            ->get();

        $stats = [
            'total' => $monthlySprints->count(),
            'planned' => $monthlySprints->where('status', 'planned')->count(),
            'active' => $monthlySprints->where('status', 'active')->count(),
            'completed' => $monthlySprints->where('status', 'completed')->count(),
        ];

        return view('reports.index', [
            'selectedMonth' => $selectedMonth,
            'monthLabel' => $month->format('F Y'),
            'stats' => $stats,
            'monthlySprints' => $monthlySprints,
        ]);
    }

    public function dashboard(): View
    {
        $stats = [
            'total' => Sprint::count(),
            'planned' => Sprint::where('status', 'planned')->count(),
            'active' => Sprint::where('status', 'active')->count(),
            'completed' => Sprint::where('status', 'completed')->count(),
        ];

        return view('dashboard', [
            'stats' => $stats,
            'recentSprints' => Sprint::query()->latest('updated_at')->limit(4)->get(),
        ]);
    }

    public function index(Request $request): View
    {
        $query = Sprint::query();

        if ($request->filled('search')) {
            $search = trim($request->string('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('goal', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $query->where('status', $request->input('status'));
        }

        $sprints = $query
            ->latest('starts_on')
            ->paginate(10)
            ->appends($request->only(['search', 'status']));

        return view('sprints.index', compact('sprints'));
    }

    public function create(): View
    {
        return view('sprints.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $sprint = Sprint::create($this->validatedData($request));

        return redirect()
            ->route('sprints.show', $sprint)
            ->with('success', 'Sprint created successfully.');
    }

    public function show(Sprint $sprint): View
    {
        return view('sprints.show', compact('sprint'));
    }

    public function edit(Sprint $sprint): View
    {
        return view('sprints.edit', compact('sprint'));
    }

    public function update(Request $request, Sprint $sprint): RedirectResponse
    {
        $sprint->update($this->validatedData($request));

        return redirect()
            ->route('sprints.show', $sprint)
            ->with('success', 'Sprint updated successfully.');
    }

    public function destroy(Sprint $sprint): RedirectResponse
    {
        $sprint->delete();

        return redirect()
            ->route('sprints.index')
            ->with('success', 'Sprint deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string', 'max:5000'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'status' => ['required', 'in:planned,active,completed'],
        ]);
    }
}
