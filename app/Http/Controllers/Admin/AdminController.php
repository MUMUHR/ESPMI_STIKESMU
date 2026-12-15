<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $users = User::with(['role', 'unit'])->orderBy('role_id')->orderBy('name')->get();
        $roles = Role::orderBy('id')->get();
        $units = Unit::orderBy('type')->orderBy('name')->get();
        $periods = AcademicPeriod::orderByDesc('is_active')->orderByDesc('start_date')->get();

        return view('admin.index', compact('users', 'roles', 'units', 'periods'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'nidn_nip' => ['nullable', 'string', 'max:50', 'unique:users,nidn_nip'],
            'role_id' => ['required', 'exists:roles,id'],
            'unit_id' => ['nullable', 'exists:units,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nidn_nip' => $validated['nidn_nip'] ?? null,
            'role_id' => $validated['role_id'],
            'unit_id' => $validated['unit_id'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        ActivityLogger::log('admin.user_created', $user);

        return back()->with('success', 'Akun pengguna '.$user->name.' berhasil dibuat.');
    }

    public function toggleUser(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        ActivityLogger::log('admin.user_toggled', $user, ['is_active' => $user->is_active]);

        return back()->with('success', 'Status akun '.$user->name.' berhasil diperbarui.');
    }

    public function storeUnit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:units,code'],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:prodi,unit,lembaga'],
            'level' => ['nullable', 'string', 'max:30'],
            'head_name' => ['nullable', 'string', 'max:150'],
        ]);

        $unit = Unit::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'level' => $validated['level'] ?? null,
            'head_name' => $validated['head_name'] ?? null,
            'is_active' => true,
        ]);

        ActivityLogger::log('admin.unit_created', $unit);

        return back()->with('success', 'Unit kerja '.$unit->name.' berhasil ditambahkan.');
    }

    public function storePeriod(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:academic_periods,code'],
            'name' => ['required', 'string', 'max:150'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'cycle_stage' => ['required', 'in:draft,pelaksanaan,evaluasi,pengendalian,selesai'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['is_active'])) {
            AcademicPeriod::where('is_active', true)->update(['is_active' => false]);
        }

        $period = AcademicPeriod::create([
            'code' => trim($validated['code']),
            'name' => $validated['name'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'cycle_stage' => $validated['cycle_stage'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        ActivityLogger::log('admin.period_created', $period);

        return back()->with('success', 'Periode akademik '.$period->code.' berhasil ditambahkan.');
    }

    public function updatePeriodStage(Request $request, AcademicPeriod $period): RedirectResponse
    {
        $validated = $request->validate([
            'cycle_stage' => ['required', 'in:draft,pelaksanaan,evaluasi,pengendalian,selesai'],
            'set_active' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['set_active'])) {
            AcademicPeriod::where('is_active', true)->update(['is_active' => false]);
            $period->is_active = true;
        }

        $period->cycle_stage = $validated['cycle_stage'];
        $period->save();

        ActivityLogger::log('admin.period_stage_updated', $period, ['cycle_stage' => $period->cycle_stage]);

        return back()->with('success', 'Tahap siklus periode '.$period->code.' diperbarui ke '.strtoupper($period->cycle_stage).'.');
    }
}
