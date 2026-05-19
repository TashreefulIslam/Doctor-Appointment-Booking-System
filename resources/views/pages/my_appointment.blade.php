@extends('master.site')
@section('content')

<!-- Page Header Start -->
<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container py-2">
        <div class="row">
            <div class="col-lg-8">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5"
                    style="border-color: rgba(256, 256, 256, .3) !important;">My Appointments</h5>
                <h1 class="display-5 text-white mb-0">Appointment History</h1>
                <p class="text-white-50 mb-0">View all your appointment details and status</p>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Appointments Table Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="bg-white rounded shadow-sm p-4">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" style="min-width: 850px;">
                    <thead class="table-dark">
                        <tr class="text-uppercase" style="letter-spacing: .04em; font-size: .85rem;">
                            <th style="width: 80px;">SL</th>
                            <th>Patient</th>
                            <th style="width: 190px;">Date &amp; Time</th>
                            <th>Doctor Info</th>
                            <th style="width: 160px;">Department</th>
                            <th style="width: 140px;" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $appointment)
                        <tr>
                            <td class="fw-bold text-primary">#{{$loop->iteration}}</td>
                            <td>
                                <div class="fw-bold text-dark">{{$appointment->name}}</div>
                            </td>
                            <td class="text-nowrap">
                                <div class="fw-bold text-dark">{{$appointment->date}}</div>
                                <div class="small text-muted">{{$appointment->time}}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{$appointment->doctor->name}}</div>
                                <div class="small text-muted">{{$appointment->doctor->designation}}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary rounded-pill px-3 py-2">{{$appointment->department}}</span>
                            </td>
                            <td class="text-center">
                                @if($appointment->status == "approved")
                                <span class="badge bg-success rounded-pill px-3 py-2 text-capitalize">{{$appointment->status}}</span>
                                @elseif($appointment->status == "rejected")
                                <span class="badge bg-danger rounded-pill px-3 py-2 text-capitalize">{{$appointment->status}}</span>
                                @else
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 text-capitalize">{{$appointment->status}}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">No appointments found.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Appointments Table End -->

@endsection