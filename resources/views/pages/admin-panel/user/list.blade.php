@extends('master.admin-panel')
@section('main-content')
<div class="w-full mx-auto p-6">
	<div class="bg-white shadow-md rounded-lg overflow-hidden">
		<div class="flex items-center justify-between px-6 py-4 border-b">
			<h2 class="text-2xl font-semibold text-gray-800">User List</h2>
			<!-- <div class="flex items-center gap-3">
				<input type="search" placeholder="Search users..." class="px-3 py-2 border rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300" />
				<button class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">New User</button>
			</div> -->
		</div>

		<div class="p-4 sm:p-6">
			<div class="overflow-x-auto">
				<table class="w-full min-w-[700px] table-auto">
					<thead class="bg-gray-700 text-white">
						<tr class="text-left text-sm uppercase tracking-wide">
							<th class="px-4 py-3">Name</th>
							<th class="px-4 py-3">Email</th>
							<th class="px-4 py-3">Phone</th>
							<th class="px-4 py-3">Address</th>
							<th class="px-4 py-3">Role</th>
						</tr>
					</thead>
					<tbody class="divide-y">
                        @foreach($data as $user)
						<tr class="hover:bg-gray-50">
							<td class="px-4 py-4">
								<div class="font-medium text-gray-800">{{$user->name }}</div>
							</td>
							<td class="px-4 py-4 text-sm text-gray-600">{{$user->email }}</td>
							<td class="px-4 py-4 text-sm text-gray-600">{{$user->phone }}</td>
							<td class="px-4 py-4 text-sm text-gray-600">{{$user->address }}</td>
							<td class="px-4 py-4">
								<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">{{$user->role }}</span>
							</td>
						</tr>
                        @endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>

</div>
@endsection