@php

$isSuperAdmin =
    auth()->user()->hasRole('super_admin');

$isClinicProvider =
    auth()->user()->provider?->type === 'clinic';

@endphp

<table class="w-full">

    <thead
        class="border-b"
        style="background: #F9FAFB;">

        <tr>

            @if($isSuperAdmin)

                <th class="p-4 text-left">
                    Provider
                </th>

            @endif

            @if(
                $isSuperAdmin
                ||
                $isClinicProvider
            )

                <th class="p-4 text-left">
                    Department
                </th>

            @endif

            <th class="p-4 text-left">
                Service
            </th>

            <th class="p-4 text-left">
                Date & Time
            </th>

            <th class="p-4 text-left">
                Status
            </th>

            <th class="p-4 text-left">
                Actions
            </th>

        </tr>

    </thead>

    <tbody>

        @forelse($slots as $slot)

            <tr class="border-b hover:bg-gray-50">

                @if($isSuperAdmin)

                    <td class="p-4">

                        {{ $slot->provider?->name }}

                    </td>

                @endif

                @if(
                    $isSuperAdmin
                    ||
                    $isClinicProvider
                )

                    <td class="p-4">

                        {{ $slot->department?->name ?? '-' }}

                    </td>

                @endif

                <td class="p-4">

                    {{ $slot->service?->name }}

                </td>

                <td class="p-4">

                    {{ \Carbon\Carbon::parse($slot->date_time)->format('d M Y - H:i') }}

                </td>

                <td class="p-4">

                    @if($slot->slot_status == 'available')

                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">

                            Available

                        </span>

                    @elseif($slot->slot_status == 'booked')

                        <span class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-700">

                            Booked

                        </span>

                    @else

                        <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">

                            Blocked

                        </span>

                    @endif

                </td>

                <td class="p-4">

                    <div class="flex gap-2">

                        <a href="/slots/{{ $slot->id }}/edit"
                           class="px-4 py-2 rounded-lg text-white text-sm"
                           style="background: var(--primary);">

                            Edit

                        </a>

                        <form
                            method="POST"
                            action="/slots/{{ $slot->id }}"
                            onsubmit="return confirm('Delete this slot?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="px-4 py-2 rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm">

                                Delete

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6"
                    class="p-6 text-center text-gray-500">

                    No slots found

                </td>

            </tr>

        @endforelse

    </tbody>

</table>

<div
    id="paginationWrapper"
    class="p-4">

    {{ $slots->links() }}

</div>