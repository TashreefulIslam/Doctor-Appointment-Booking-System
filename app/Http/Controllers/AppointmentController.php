<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;


class AppointmentController extends Controller
{
    public function createAppointment(Request $req){

        $data["name"] = $req->name;
        $data["email"] = $req->email;
        $data["date"] = $req->date;
        $data["time"] = $req->time;
        $data["department"] = $req->department;
        $data["doctor_id"] = $req->doctor;
        $data["user_id"] = Auth::user()->id;

        Appointment::create($data);

        Alert::success("Success", "Your appointment booking request submitted successfully");
        return redirect()->back();

    }

    public function appointmentList(){
        $appointments = Appointment::with(["user", "doctor"])->get();
        return view("pages.admin-panel.appointment.list", ["appointments"=>$appointments]);
    }


    public function my_appointment(){
       
        $appointments = Appointment::where('user_id', Auth::id())->get();
        
        return view('pages.my_appointment', compact('appointments'));
    }


    public function pendingAppointment($id){
        $data["status"] = "pending";

        Appointment::where(["id"=>$id])->update($data);
        Alert::success("Success", "Appointment status updated successfully");
        return redirect()->back();
    }
    public function rejectAppointment($id){
        $data["status"] = "rejected";

        Appointment::where(["id"=>$id])->update($data);
        Alert::success("Success", "Appointment status updated successfully");
        return redirect()->back();
    }
    public function approveAppointment($id){
        $data["status"] = "approved";

        Appointment::where(["id"=>$id])->update($data);
        Alert::success("Success", "Appointment status updated successfully");
        return redirect()->back();
    }
}
