@extends('master.admin-panel')
@section('main-content')

<div class="w-full mx-auto p-6">
	<div class="bg-white shadow-md rounded-lg overflow-hidden">
		<div class="flex items-center justify-between px-6 py-4 border-b">
			<h2 class="text-2xl font-semibold text-gray-800">Doctor List</h2>

			<div class="flex items-center gap-3">
				<a href="/admin-panel/create-doctor" class="bg-indigo-600 text-white px-4 py-2 rounded-3xl text-sm hover:bg-indigo-700">Add Doctor</a>
			</div>

		</div>

		<div class="p-4 sm:p-6">
			<div class="overflow-x-auto">
				<table class="w-full min-w-[700px] table-auto">
					<thead class="bg-gray-700 text-white">
						<tr class="text-left text-sm uppercase tracking-wide">
							<th class="px-4 py-3">Image</th>
							<th class="px-4 py-3">Name</th>
							<th class="px-4 py-3">Designation</th>
							<th class="px-4 py-3">Short bio</th>
							<th class="px-4 py-3">Social links</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Actions</th>
						</tr>
					</thead>
					<tbody class="divide-y">
                        @foreach($data as $doctor)
						<tr class="hover:bg-gray-50">
							<td class="px-4 py-4">
								<img src="{{$doctor->image}}" alt="doctor image" width="84px">
							</td>
							<td class="px-4 py-4 text-sm text-gray-600">{{$doctor->name }}</td>
							<td class="px-4 py-4 text-sm text-gray-600">{{$doctor->designation }}</td>
							<td class="px-4 py-4 text-sm text-gray-600">{{$doctor->short_bio }}</td>
							<td class="px-4 py-4 text-sm text-gray-600">
								<ul>
                                    <li class = "text-nowrap"><b>Facebook:</b> {{$doctor->facebook_link}}</li>
                                    <li class = "text-nowrap"><b>X:</b> {{$doctor->twitter_link}}</li>
                                    <li class = "text-nowrap"><b>LinkedIn:</b> {{$doctor->linkedin_link}}</li>
                                    
                                </ul>
							</td>
                            <td class="px-4 py-4">
                                @if($doctor->isActive == 1)
                                    <span class="bg-green-600 text-white px-3 py-2 rounded-3xl">Active</span>
                                @else
                                    <span class="bg-red-500 text-white px-3 py-2 rounded-3xl">Inactive</span>

                                @endif
                            </td>

							<td class="px-4 py-4">
								<div class="flex gap-2">
							    <a href="{{route('viewDoctorEditForm', $doctor->id)}}"
							    class="text-white bg-blue-500 px-3 py-2 rounded-3xl">Edit</a>

							    <a href="{{route('deleteDoctor', $doctor->id)}}"
                                class="text-white bg-red-500 px-3 py-2 rounded-3xl">Delete</a>
								</div>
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