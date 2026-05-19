@extends('master.admin-panel')
@section('main-content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="p-5 bg-white rounded-xl shadow flex items-center gap-4">
            <div class="p-3 bg-indigo-50 rounded-lg">
                <svg class="h-6 w-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500">Total Users</div>
                <div class="text-2xl font-bold">0</div>
            </div>
        </div>

        <div class="p-5 bg-white rounded-xl shadow flex items-center gap-4">
            <div class="p-3 bg-green-50 rounded-lg">
                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.567 3-3.5S13.657 1 12 1 9 2.567 9 4.5 10.343 8 12 8zM6 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500">Total Doctors</div>
                <div class="text-2xl font-bold">0</div>
            </div>
        </div>

        <div class="p-5 bg-white rounded-xl shadow flex items-center gap-4">
            <div class="p-3 bg-yellow-50 rounded-lg">
                <svg class="h-6 w-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V8H3v11a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <div class="text-sm text-gray-500">Upcoming Appointments</div>
                <div class="text-2xl font-bold">0</div>
            </div>
        </div>
    </div>

    <section>
        <div class="bg-white p-6 rounded-xl shadow">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold">Recent Appointments</h2>
                <a href="#" class="text-sm text-indigo-600">View all</a>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-sm text-gray-500 border-b">
                        <th class="py-2">Patient</th>
                        <th class="py-2">Doctor</th>
                        <th class="py-2">Date</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="border-b">
                        <td class="py-3">—</td>
                        <td class="py-3">—</td>
                        <td class="py-3">—</td>
                        <td class="py-3"><span class="px-2 py-1 text-xs bg-gray-100 rounded">No data</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection