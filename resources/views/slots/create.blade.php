@extends('admin.layout')

@section('content')

@php
    $authUser = Auth::user();

    $isSuperAdmin =
        $authUser->hasRole('super_admin');

    $userProvider = null;

    if (!$isSuperAdmin && $authUser->provider_id) {

        $userProvider =
            \App\Models\Provider::find(
                $authUser->provider_id
            );
    }
@endphp

<h2 class="text-3xl font-bold mb-6"
    style="color: var(--text-main);">

    Create Slot

</h2>

@if ($errors->any())

    <div class="mb-6 p-4 rounded-xl bg-red-100 text-red-700">

        <ul class="list-disc ml-5">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<form
    method="POST"
    action="/slots"
    class="space-y-6">

    @csrf

    <!-- =========================
         PROVIDER
    ========================== -->

    @if($isSuperAdmin)

        <!-- SUPER ADMIN CAN SELECT -->

        <div id="providerWrapper">

            <label class="block mb-2 font-medium">
                Provider
            </label>

            <select
                name="provider_id"
                id="providerSelect"
                class="w-full p-3 border rounded-xl"
                required>

                <option value="">
                    Select Provider
                </option>

                @foreach($providers as $provider)

                    <option
                        value="{{ $provider->id }}"
                        data-type="{{ $provider->type }}">

                        {{ $provider->name }}

                    </option>

                @endforeach

            </select>

        </div>

    @else

        <!-- NON SUPER ADMIN -->
        <!-- HIDDEN FIELD ONLY -->

        <input
            type="hidden"
            name="provider_id"
            id="providerSelect"
            value="{{ $userProvider?->id }}">

    @endif

    <!-- =========================
         DEPARTMENT
    ========================== -->

    <div id="departmentWrapper">

        <label class="block mb-2 font-medium">
            Department
        </label>

        <select
            name="department_id"
            id="departmentSelect"
            class="w-full p-3 border rounded-xl">

            <option value="">
                Select Department
            </option>

        </select>

    </div>

    <!-- =========================
         SERVICE
    ========================== -->

    <div>

        <label class="block mb-2 font-medium">
            Service
        </label>

        <select
            name="service_id"
            id="serviceSelect"
            class="w-full p-3 border rounded-xl"
            required>

            <option value="">
                Select Service
            </option>

        </select>

    </div>

    <!-- =========================
         DATETIME
    ========================== -->

    <div>

        <label class="block mb-2 font-medium">
            Date & Time
        </label>

        <input
            type="datetime-local"
            name="date_time"
            class="w-full p-3 border rounded-xl"
            required>

    </div>

    <!-- =========================
         STATUS
    ========================== -->

    <div>

        <label class="block mb-2 font-medium">
            Status
        </label>

        <select
            name="slot_status"
            class="w-full p-3 border rounded-xl">

            <option value="available">
                Available
            </option>

            <option value="booked">
                Booked
            </option>

            <option value="blocked">
                Blocked
            </option>

        </select>

    </div>

    <button
        type="submit"
        class="px-6 py-3 rounded-xl text-white font-medium"
        style="background: var(--primary);">

        Create Slot

    </button>

</form>

<script>

const providerSelect =
    document.getElementById('providerSelect');

const departmentWrapper =
    document.getElementById('departmentWrapper');

const departmentSelect =
    document.getElementById('departmentSelect');

const serviceSelect =
    document.getElementById('serviceSelect');

const allProviders =
    @json(\App\Models\Provider::all());

const allDepartments =
    @json($departments);

const allServices =
    @json($services);

// =====================
// GET PROVIDER
// =====================
function getProvider(id)
{
    return allProviders.find(
        p => p.id == id
    );
}

// =====================
// TOGGLE DEPARTMENT
// =====================
function toggleDepartment(provider)
{
    if (provider?.type === 'doctor') {

        departmentWrapper.style.display =
            'none';

        departmentSelect.value = '';

    } else {

        departmentWrapper.style.display =
            'block';
    }
}

// =====================
// LOAD DEPARTMENTS
// =====================
function loadDepartments(providerId)
{
    departmentSelect.innerHTML =
        `<option value="">Select Department</option>`;

    const filtered =
        allDepartments.filter(
            d => d.provider_id == providerId
        );

    filtered.forEach(d => {

        departmentSelect.innerHTML += `
            <option value="${d.id}">
                ${d.name}
            </option>
        `;
    });
}

// =====================
// LOAD SERVICES
// =====================
function loadServices(
    providerId,
    departmentId = null,
    isDoctor = false
)
{
    serviceSelect.innerHTML =
        `<option value="">Select Service</option>`;

    let filtered = [];

    if (isDoctor) {

        filtered =
            allServices.filter(
                s => s.provider_id == providerId
            );

    } else {

        filtered =
            allServices.filter(
                s => s.department_id == departmentId
            );
    }

    filtered.forEach(s => {

        serviceSelect.innerHTML += `
            <option value="${s.id}">
                ${s.name}
            </option>
        `;
    });
}

// =====================
// MAIN UPDATE
// =====================
function updateUI()
{
    const providerId =
        providerSelect.value;

    if (!providerId) return;

    const provider =
        getProvider(providerId);

    toggleDepartment(provider);

    serviceSelect.innerHTML =
        `<option value="">Select Service</option>`;

    // =====================
    // DOCTOR
    // =====================
    if (provider?.type === 'doctor') {

        loadServices(
            providerId,
            null,
            true
        );

        return;
    }

    // =====================
    // CLINIC
    // =====================
    loadDepartments(providerId);
}

// =====================
// PROVIDER CHANGE
// =====================
if (providerSelect.tagName === 'SELECT') {

    providerSelect.addEventListener(
        'change',
        updateUI
    );
}

// =====================
// DEPARTMENT CHANGE
// =====================
departmentSelect.addEventListener(
    'change',
    function () {

        const providerId =
            providerSelect.value;

        if (!this.value) return;

        loadServices(
            providerId,
            this.value,
            false
        );
    }
);

// =====================
// INIT
// =====================
window.addEventListener(
    'DOMContentLoaded',
    () => {

        updateUI();
    }
);

</script>

@endsection