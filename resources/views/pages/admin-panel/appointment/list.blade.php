@extends('master.admin-panel')
@section('main-content')


<div class="w-full mx-auto p-6">
	<div class="bg-white shadow-md rounded-lg overflow-hidden">
		<div class="flex items-center justify-between px-6 py-4 border-b">
			<h2 class="text-2xl font-semibold text-gray-800">Appointment List</h2>
			
		</div>

		<div class="p-4 sm:p-6">
			<div class="overflow-x-auto">
				<table class="w-full min-w-[700px] table-auto">
					<thead class="bg-gray-700 text-white">
						<tr class="text-left text-sm uppercase tracking-wide">
							<th class="px-4 py-3">Name</th>
							<th class="px-4 py-3">Email</th>
							<th class="px-4 py-3">Date & Time</th>
							<th class="px-4 py-3">Doctor</th>
							<th class="px-4 py-3">User Info</th>
							<th class="px-4 py-3">Status</th>
							<th class="px-4 py-3">Actions</th>
						</tr>
					</thead>
					<tbody class="divide-y">
                        @foreach($appointments as $appointment)
						<tr class="hover:bg-gray-50">
							<td class="px-4 py-4">
                                {{$appointment->name}}
							</td>
							<td class="px-4 py-4">
                                {{$appointment->email}}
							</td>
							<td class="px-4 py-4">
                                <ul>
                                    <li>Date: {{$appointment->date}}</li>
                                    <li>Time: {{$appointment->time}}</li>
                                </ul>
							</td>
							<td class="px-4 py-4">
                                <ul>
                                    <li>Name: {{$appointment->doctor->name}}</li>
                                    <li>Designation: {{$appointment->doctor->designation}}</li>
                                </ul>
							</td>
							<td class="px-4 py-4">
								
                                <ul>
                                    <li>Name: {{$appointment->user->name}}</li>
                                    <li>Address: {{$appointment->user->address}}</li>
                                </ul>
							
                                
							</td>
							<td class="px-4 py-4">
                                @if($appointment->status == "approved")
                                <span class="px-3 py-1.5 bg-green-500 rounded-3xl capitalize text-white">{{$appointment->status}}</span>
                                @elseif($appointment->status == "rejected")
                                <span class="px-3 py-1.5 bg-red-500 rounded-3xl capitalize text-white">{{$appointment->status}}</span>
                                @else
                                <span class="px-3 py-1.5 bg-orange-500 rounded-3xl capitalize text-white">{{$appointment->status}}</span>
                                @endif
							</td>

							<td class="px-4 py-4">
								@if($appointment->status == "approved")
									<a href="{{route("pendingAppointment", $appointment->id)}}" class="px-3 py-1.5 bg-orange-500 rounded-md capitalize text-white cursor-pointer">Pending</a>
									<a href="{{route("rejectAppointment", $appointment->id)}}" class="px-3 py-1.5 bg-red-500 rounded-md capitalize text-white cursor-pointer">Reject</a>
								@elseif($appointment->status == "rejected")
									<a href="{{route("pendingAppointment", $appointment->id)}}" class="px-3 py-1.5 bg-orange-500 rounded-md capitalize text-white cursor-pointer">Pending</a>
                                	<a href="{{route("approveAppointment", $appointment->id)}}" class="px-3 py-1.5 bg-green-500 rounded-md capitalize text-white cursor-pointer">Approve</a>

								@else
									<a href="{{route("approveAppointment", $appointment->id)}}" class="px-3 py-1.5 bg-green-500 rounded-md capitalize text-white cursor-pointer">Approve</a>
                                	<a href="{{route("rejectAppointment", $appointment->id)}}" class="px-3 py-1.5 bg-red-500 rounded-md capitalize text-white cursor-pointer">Reject</a>

								@endif                                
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
