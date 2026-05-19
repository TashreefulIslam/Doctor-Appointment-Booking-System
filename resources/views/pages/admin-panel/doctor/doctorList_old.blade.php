@extends('master.admin-panel')
@section('main-content')

<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">Doctor List</h2>
            <p class="mt-1 text-sm text-gray-600">A directory of doctors currently registered in the system.</p>
        </div>

        <div class="text-sm text-gray-600">
            Total: <span class="font-semibold text-gray-900">{{ $doctors->count() }}</span>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        @if($doctors->isEmpty())
            <div class="p-10 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                    <svg class="h-6 w-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.657 0 3-1.567 3-3.5S13.657 4 12 4 9 5.567 9 7.5 10.343 11 12 11zM6 20v-1a4 4 0 014-4h4a4 4 0 014 4v1" />
                    </svg>
                </div>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">No doctors found</h3>
                <p class="mt-1 text-sm text-gray-600">Create a doctor profile to see it listed here.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Doctor</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Designation</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Short Bio</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Social</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($doctors as $doctor)
                            @php
                                $imageValue = (string) ($doctor->image ?? '');
                                $imageUrl = \Illuminate\Support\Str::startsWith($imageValue, ['http://', 'https://'])
                                    ? $imageValue
                                    : asset($imageValue);
                                $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr((string) $doctor->name, 0, 1));
                            @endphp

                            <tr class="hover:bg-gray-50/60">
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="relative h-10 w-10 shrink-0">
                                            <img
                                                src="{{ $imageUrl }}"
                                                alt="{{ $doctor->name }}"
                                                class="h-10 w-10 rounded-full object-cover border border-gray-200"
                                                loading="lazy"
                                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                            />
                                            <div class="hidden h-10 w-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-sm font-semibold text-gray-700">
                                                {{ $initial }}
                                            </div>
                                        </div>

                                        <div class="min-w-0">
                                            <div class="truncate font-semibold text-gray-900">{{ $doctor->name }}</div>
                                            <div class="text-xs text-gray-500">ID #{{ $doctor->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-sm font-medium text-gray-800">
                                    {{ $doctor->designation }}
                                </td>

                                <td class="px-4 py-4 text-sm text-gray-600">
                                    <div class="max-w-xl whitespace-normal break-words">
                                        {{ \Illuminate\Support\Str::limit($doctor->short_bio, 140) }}
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-sm">
                                    <div class="flex flex-wrap gap-2">
                                        @if(filled($doctor->twitter_link))
                                            <a
                                                href="{{ $doctor->twitter_link }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200"
                                            >
                                                Twitter
                                            </a>
                                        @endif
                                        @if(filled($doctor->facebook_link))
                                            <a
                                                href="{{ $doctor->facebook_link }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200"
                                            >
                                                Facebook
                                            </a>
                                        @endif
                                        @if(filled($doctor->linkedin_link))
                                            <a
                                                href="{{ $doctor->linkedin_link }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200"
                                            >
                                                LinkedIn
                                            </a>
                                        @endif

                                        @if(!filled($doctor->twitter_link) && !filled($doctor->facebook_link) && !filled($doctor->linkedin_link))
                                            <span class="text-xs text-gray-400">No links</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-sm">
                                    @if($doctor->isActive)
                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-100">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-600"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-100">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            Inactive
                                        </span>
                                    @endif

    <div class="mt-2">

    <form action="{{ route('doctor.toggle.status', $doctor->id) }}" method="POST">

        @csrf

        @if($doctor->isActive)

            <button
                type="submit"
                class="rounded-lg bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700">
                Make Inactive
            </button>

        @else

            <button
                type="submit"
                class="rounded-lg bg-green-600 px-3 py-1 text-xs font-semibold text-white hover:bg-green-700">
                Make Active
            </button>

        @endif

    </form>

    </div>
                                </td>

    
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection