@extends('admin.layout')

@section('content')

<h2 class="text-3xl font-bold mb-6"
    style="color: var(--text-main);">

    Edit Slot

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
    action="/slots/{{ $slot->id }}"
    class="space-y-6">

    @csrf
    @method('PUT')

    <!-- PROVIDER -->
    <div>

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
                    data-type="{{ $provider->type }}"
                    {{ $slot->provider_id == $provider->id ? 'selected' : '' }}>

                    {{ $provider->name }}

                </option>

            @endforeach

        </select>

    </div>

    <!-- DEPARTMENT -->
    <div id="departmentWrapper">

        <label class="block mb-2 font-medium">
            Department
        </label>

        <select
            name="department_id"
            class="w-full p-3 border rounded-xl">

            <option value="">
                Select Department
            </option>

            @foreach($departments as $department)

                <option
                    value="{{ $department->id }}"
                    {{ $slot->department_id == $department->id ? 'selected' : '' }}>

                    {{ $department->name }}

                </option>

            @endforeach

        </select>

    </div>

    <!-- SERVICE -->
    <div>

        <label class="block mb-2 font-medium">
            Service
        </label>

        <select
            name="service_id"
            class="w-full p-3 border rounded-xl"
            required>

            <option value="">
                Select Service
            </option>

            @foreach($services as $service)

                <option
                    value="{{ $service->id }}"
                    {{ $slot->service_id == $service->id ? 'selected' : '' }}>

                    {{ $service->name }}

                </option>

            @endforeach

        </select>

    </div>

    <!-- DATETIME -->
    <div>

        <label class="block mb-2 font-medium">
            Date & Time
        </label>

        <input
            type="datetime-local"
            name="date_time"
            value="{{ \Carbon\Carbon::parse($slot->date_time)->format('Y-m-d\TH:i') }}"
            class="w-full p-3 border rounded-xl"
            required>

    </div>

    <!-- STATUS -->
    <div>

        <label class="block mb-2 font-medium">
            Status
        </label>

        <select
            name="slot_status"
            class="w-full p-3 border rounded-xl">

            <option
                value="available"
                {{ $slot->slot_status == 'available' ? 'selected' : '' }}>

                Available

            </option>

            <option
                value="booked"
                {{ $slot->slot_status == 'booked' ? 'selected' : '' }}>

                Booked

            </option>

            <option
                value="blocked"
                {{ $slot->slot_status == 'blocked' ? 'selected' : '' }}>

                Blocked

            </option>

        </select>

    </div>

    <button
        type="submit"
        class="px-6 py-3 rounded-xl text-white font-medium"
        style="background: var(--primary);">

        Update Slot

    </button>

</form>

<script>

const providerSelect =
    document.getElementById('providerSelect');

const departmentWrapper =
    document.getElementById('departmentWrapper');

function toggleDepartment()
{
    const selected =
        providerSelect.options[
            providerSelect.selectedIndex
        ];

    const type =
        selected.dataset.type;

    if (type === 'doctor') {

        departmentWrapper.style.display = 'none';

    } else {

        departmentWrapper.style.display = 'block';
    }
}

providerSelect.addEventListener(
    'change',
    toggleDepartment
);

toggleDepartment();

</script>

@endsection