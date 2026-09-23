<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PredictionCategory;
use App\Models\TrainingDataset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TrainingDatasetController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingDataset::with('predictionCategory');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('source', 'ilike', "%{$search}%")
                  ->orWhereHas('predictionCategory', function ($q2) use ($search) {
                      $q2->where('name', 'ilike', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && in_array($request->status, ['draft', 'ready'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('prediction_category_id', $request->category);
        }

        $datasets = $query->orderByDesc('id')->paginate(15)->withQueryString();

        $stats = [
            'total' => TrainingDataset::count(),
            'ready' => TrainingDataset::where('status', 'ready')->count(),
            'draft' => TrainingDataset::where('status', 'draft')->count(),
        ];

        $categories = PredictionCategory::orderBy('id')->get();
        $categoryCounts = TrainingDataset::selectRaw('prediction_category_id, COUNT(*) as cnt')
            ->groupBy('prediction_category_id')
            ->pluck('cnt', 'prediction_category_id');

        return view('admin.training-datasets.index', compact('datasets', 'stats', 'categories', 'categoryCounts'));
    }

    public function create()
    {
        $categories = PredictionCategory::orderBy('id')->get();
        return view('admin.training-datasets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateRecord($request);
        $validated['status'] = $request->input('status', 'draft');
        $validated['source'] = $request->input('source', 'manual_entry');

        TrainingDataset::create($validated);

        return redirect()->route('admin.training-datasets.index')
            ->with('success', 'Dataset training berhasil ditambahkan.');
    }

    public function show(TrainingDataset $trainingDataset)
    {
        $trainingDataset->load('predictionCategory');
        return view('admin.training-datasets.show', compact('trainingDataset'));
    }

    public function edit(TrainingDataset $trainingDataset)
    {
        $categories = PredictionCategory::orderBy('id')->get();
        $trainingDataset->load('predictionCategory');
        return view('admin.training-datasets.edit', compact('trainingDataset', 'categories'));
    }

    public function update(Request $request, TrainingDataset $trainingDataset)
    {
        $validated = $this->validateRecord($request, $trainingDataset->id);
        $validated['status'] = $request->input('status', $trainingDataset->status);
        $validated['source'] = $request->input('source', $trainingDataset->source);

        $trainingDataset->update($validated);

        return redirect()->route('admin.training-datasets.index')
            ->with('success', 'Dataset training berhasil diperbarui.');
    }

    public function destroy(TrainingDataset $trainingDataset)
    {
        $trainingDataset->delete();

        return redirect()->route('admin.training-datasets.index')
            ->with('success', 'Dataset training berhasil dihapus.');
    }

    private function validateRecord(Request $request, ?int $exceptId = null): array
    {
        $gradeFields = [
            'bahasa_indonesia', 'bahasa_inggris', 'biologi', 'ekonomi',
            'fisika', 'geografi', 'kimia', 'matematika', 'pkn', 'sejarah', 'sosiologi',
        ];

        $rules = [
            'prediction_category_id' => ['nullable', 'exists:prediction_categories,id'],
            'interest_total' => ['required', 'numeric', 'between:1,75'],
            'interest_average' => ['required', 'numeric', 'between:1,5'],
            'talent_total' => ['required', 'numeric', 'between:1,75'],
            'talent_average' => ['required', 'numeric', 'between:1,5'],
            'source' => ['in:historical_school,external_dataset,manual_entry'],
            'status' => ['in:draft,validated,ready'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($gradeFields as $f) {
            $rules[$f] = ['nullable', 'numeric', 'between:0,100'];
        }

        $validated = $request->validate($rules);

        if ($request->input('status') === 'ready') {
            $readyRules = [
                'prediction_category_id' => ['required', 'exists:prediction_categories,id'],
            ];
            foreach ($gradeFields as $f) {
                $readyRules[$f] = ['required', 'numeric', 'between:0,100'];
            }
            $request->validate($readyRules);
        }

        return $validated;
    }
}
