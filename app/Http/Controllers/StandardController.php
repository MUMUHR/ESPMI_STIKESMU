<?php

namespace App\Http\Controllers;

use App\Models\Indicator;
use App\Models\Standard;
use App\Models\StandardCategory;
use App\Models\Unit;
use App\Services\ActivityLogger;
use App\Services\PeriodContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StandardController extends Controller
{
    public function index(Request $request): View
    {
        $period = PeriodContext::current();
        $categories = StandardCategory::orderBy('sort_order')->get();

        $standards = collect();
        if ($period) {
            $query = Standard::with(['category'])
                ->withCount('indicators')
                ->where('academic_period_id', $period->id)
                ->orderBy('category_id')
                ->orderBy('code');

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->integer('category_id'));
            }
            if ($request->filled('q')) {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('code', 'like', $term));
            }

            $standards = $query->get();
        }

        return view('p1_penetapan.standards.index', compact('period', 'categories', 'standards'));
    }

    public function store(Request $request): RedirectResponse
    {
        $period = PeriodContext::current();
        if (! $period) {
            return back()->with('error', 'Belum ada periode akademik aktif.');
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:standard_categories,id'],
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('standards', 'code')->where('academic_period_id', $period->id),
            ],
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
        ]);

        $standard = Standard::create([
            'academic_period_id' => $period->id,
            'category_id' => $validated['category_id'],
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        ActivityLogger::log('standard.created', $standard);

        return back()->with('success', 'Standar mutu berhasil ditambahkan.');
    }

    public function show(Standard $standard): View
    {
        $standard->load(['category', 'academicPeriod', 'indicators.units']);
        $units = Unit::where('is_active', true)->orderBy('type')->orderBy('name')->get();

        return view('p1_penetapan.standards.show', compact('standard', 'units'));
    }

    public function destroy(Standard $standard): RedirectResponse
    {
        ActivityLogger::log('standard.deleted', $standard, ['code' => $standard->code]);
        $standard->delete();

        return redirect()->route('standards.index')->with('success', 'Standar mutu berhasil dihapus.');
    }

    public function storeIndicator(Request $request, Standard $standard): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30'],
            'statement' => ['required', 'string'],
            'indicator_text' => ['required', 'string'],
            'target_value' => ['required', 'string', 'max:100'],
            'unit_measure' => ['nullable', 'string', 'max:50'],
            'measurement_type' => ['required', 'in:kuantitatif,kualitatif'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'unit_scope' => ['required', 'in:all,prodi_only,specific'],
            'unit_ids' => ['required_if:unit_scope,specific', 'array'],
            'unit_ids.*' => ['exists:units,id'],
        ]);

        $indicator = $standard->indicators()->create([
            'code' => strtoupper(trim($validated['code'])),
            'statement' => $validated['statement'],
            'indicator_text' => $validated['indicator_text'],
            'target_value' => $validated['target_value'],
            'unit_measure' => $validated['unit_measure'] ?? null,
            'measurement_type' => $validated['measurement_type'],
            'weight' => $validated['weight'] ?? 1.00,
            'unit_scope' => $validated['unit_scope'],
        ]);

        if ($validated['unit_scope'] === 'specific') {
            $indicator->units()->sync($validated['unit_ids'] ?? []);
        }

        ActivityLogger::log('indicator.created', $indicator);

        return back()->with('success', 'Butir indikator mutu berhasil ditambahkan.');
    }

    public function updateIndicator(Request $request, Indicator $indicator): RedirectResponse
    {
        $validated = $request->validate([
            'target_value' => ['required', 'string', 'max:100'],
            'statement' => ['required', 'string'],
            'indicator_text' => ['required', 'string'],
            'unit_scope' => ['required', 'in:all,prodi_only,specific'],
            'unit_ids' => ['array'],
            'unit_ids.*' => ['exists:units,id'],
        ]);

        $indicator->update([
            'target_value' => $validated['target_value'],
            'statement' => $validated['statement'],
            'indicator_text' => $validated['indicator_text'],
            'unit_scope' => $validated['unit_scope'],
        ]);

        $indicator->units()->sync($validated['unit_scope'] === 'specific' ? ($validated['unit_ids'] ?? []) : []);
        ActivityLogger::log('indicator.updated', $indicator);

        return back()->with('success', 'Target dan butir indikator berhasil diperbarui.');
    }

    public function destroyIndicator(Indicator $indicator): RedirectResponse
    {
        ActivityLogger::log('indicator.deleted', $indicator, ['code' => $indicator->code]);
        $indicator->delete();

        return back()->with('success', 'Indikator mutu berhasil dihapus.');
    }
}
