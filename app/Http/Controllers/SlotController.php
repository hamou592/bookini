<?php

namespace App\Http\Controllers;

use App\Models\Slot;
use App\Models\Provider;
use App\Models\Service;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SlotController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Slot::with([
            'provider',
            'service',
            'department'
        ]);

        // NON SUPER ADMIN
        if (!$user->hasRole('super_admin')) {

            $query->where(
                'provider_id',
                $user->provider_id
            );
        }

        // SEARCH
        if ($request->search) {

            // SUPER ADMIN
            if ($user->hasRole('super_admin')) {

                $query->where(function ($q) use ($request) {

                    $q->whereHas('provider', function ($providerQuery) use ($request) {

                        $providerQuery->where(
                            'name',
                            'like',
                            '%' . $request->search . '%'
                        );

                    })->orWhereHas('service', function ($serviceQuery) use ($request) {

                        $serviceQuery->where(
                            'name',
                            'like',
                            '%' . $request->search . '%'
                        );

                    })->orWhereHas('department', function ($departmentQuery) use ($request) {

                        $departmentQuery->where(
                            'name',
                            'like',
                            '%' . $request->search . '%'
                        );

                    })->orWhere(
                        'date_time',
                        'like',
                        '%' . $request->search . '%'
                    );
                });

            }

            // CLINIC
            elseif ($user->provider?->type === 'clinic') {

                $query->where(function ($q) use ($request) {

                    $q->whereHas('service', function ($serviceQuery) use ($request) {

                        $serviceQuery->where(
                            'name',
                            'like',
                            '%' . $request->search . '%'
                        );

                    })->orWhereHas('department', function ($departmentQuery) use ($request) {

                        $departmentQuery->where(
                            'name',
                            'like',
                            '%' . $request->search . '%'
                        );

                    })->orWhere(
                        'date_time',
                        'like',
                        '%' . $request->search . '%'
                    );
                });

            }

            // DOCTOR
            else {

                $query->where(function ($q) use ($request) {

                    $q->whereHas('service', function ($serviceQuery) use ($request) {

                        $serviceQuery->where(
                            'name',
                            'like',
                            '%' . $request->search . '%'
                        );

                    })->orWhere(
                        'date_time',
                        'like',
                        '%' . $request->search . '%'
                    );
                });
            }
        }

        // STATUS FILTER
        if ($request->status) {

            $query->where(
                'slot_status',
                $request->status
            );
        }

        $slots = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // AJAX
        if ($request->ajax()) {

            $isSuperAdmin =
                $user->hasRole('super_admin');

            $isClinicProvider =
                $user->provider?->type === 'clinic';

            return view(
                'slots.partials.table',
                compact(
                    'slots',
                    'isSuperAdmin',
                    'isClinicProvider'
                )
            )->render();
        }

        return view(
            'slots.index',
            compact('slots')
        );
    }

public function create()
{
    $user = Auth::user();

    if ($user->hasRole('super_admin')) {

        $providers = Provider::all();
        $departments = Department::all();
        $services = Service::all();

    } else {

        $providers = Provider::where('id', $user->provider_id)->get();

        $departments = Department::all(); // IMPORTANT FIX
        $services = Service::all();       // IMPORTANT FIX
    }

    return view('slots.create', compact(
        'providers',
        'departments',
        'services'
    ));
}
    public function store(Request $request)
    {
        $user = Auth::user();

        $provider = Provider::findOrFail(
            $request->provider_id
        );

        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'service_id' => 'required|exists:services,id',
            'department_id' => 'nullable|exists:departments,id',
            'date_time' => 'required|date',
            'slot_status' => 'required|in:available,booked,blocked',
        ]);

        // SECURITY
        if (!$user->hasRole('super_admin')) {

            if ($request->provider_id != $user->provider_id) {
                abort(403);
            }
        }

        // DOCTOR => NULL department
        $departmentId = null;

        if ($provider->type == 'clinic') {

            $departmentId = $request->department_id;
        }

        Slot::create([
            'provider_id' => $request->provider_id,
            'service_id' => $request->service_id,
            'department_id' => $departmentId,
            'date_time' => $request->date_time,
            'slot_status' => $request->slot_status,
        ]);

        return redirect('/slots')
            ->with('success', 'Slot created successfully');
    }

    public function edit($id)
    {
        $slot = Slot::findOrFail($id);

        $user = Auth::user();

        // SECURITY
        if (
            !$user->hasRole('super_admin')
            && $slot->provider_id != $user->provider_id
        ) {
            abort(403);
        }

        if ($user->hasRole('super_admin')) {

            $providers = Provider::all();

            $departments = Department::where(
                'provider_id',
                $slot->provider_id
            )->get();

            $services = Service::where(
                'provider_id',
                $slot->provider_id
            )->get();

        } else {

            $providers = Provider::where(
                'id',
                $user->provider_id
            )->get();

            $departments = Department::where(
                'provider_id',
                $user->provider_id
            )->get();

            $services = Service::where(
                'provider_id',
                $user->provider_id
            )->get();
        }

        return view(
            'slots.edit',
            compact(
                'slot',
                'providers',
                'departments',
                'services'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $slot = Slot::findOrFail($id);

        $user = Auth::user();

        // SECURITY
        if (
            !$user->hasRole('super_admin')
            && $slot->provider_id != $user->provider_id
        ) {
            abort(403);
        }

        $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'service_id' => 'required|exists:services,id',
            'department_id' => 'nullable|exists:departments,id',
            'date_time' => 'required|date',
            'slot_status' => 'required|in:available,booked,blocked',
        ]);

        $provider = Provider::findOrFail(
            $request->provider_id
        );

        $departmentId = null;

        if ($provider->type == 'clinic') {

            $departmentId = $request->department_id;
        }

        $slot->update([
            'provider_id' => $request->provider_id,
            'service_id' => $request->service_id,
            'department_id' => $departmentId,
            'date_time' => $request->date_time,
            'slot_status' => $request->slot_status,
        ]);

        return redirect('/slots')
            ->with('success', 'Slot updated successfully');
    }

    public function destroy($id)
    {
        $slot = Slot::findOrFail($id);

        $user = Auth::user();

        // SECURITY
        if (
            !$user->hasRole('super_admin')
            && $slot->provider_id != $user->provider_id
        ) {
            abort(403);
        }

        $slot->delete();

        return redirect('/slots')
            ->with('success', 'Slot deleted successfully');
    }
}