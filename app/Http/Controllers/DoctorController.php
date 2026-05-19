<?php

namespace App\Http\Controllers;
use App\Models\Doctor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class DoctorController extends Controller
{
    public function viewCreateDoctorForm(){
        return view("pages.admin-panel.doctor.create");
    }

    public function createDoctor(Request $req){
        // dd($req->all());

        $data["image"] = $req->image_url;
        $data["name"] = $req->name;
        $data["designation"] = $req->designation;
        $data["short_bio"] = $req->short_bio;
        $data["twitter_link"] = $req->twitter_link;
        $data["facebook_link"] = $req->facebook_link;
        $data["linkedin_link"] = $req->linkedin_link;

        Doctor::create($data);
        Alert::success('Success', 'Doctor create Successfull');

        return redirect()->back();
        
    }

    public function viewDoctorList(){
        
        $doctors = Doctor::get();
        return view('pages.admin-panel.doctor.doctor_list', ['data' => $doctors]);
    }

    public function viewDoctorEditForm($id){
        $doctor = Doctor::where(["id"=>$id])->first();
        return view("pages.admin-panel.doctor.edit", ["doctor"=>$doctor]);
    }

    public function editDoctor(Request $req){
        $data["image"] = $req->image_url;
        $data["name"] = $req->name;
        $data["designation"] = $req->designation;
        $data["short_bio"] = $req->short_bio;
        $data["twitter_link"] = $req->twitter_link;
        $data["facebook_link"] = $req->facebook_link;
        $data["linkedin_link"] = $req->linkedin_link;
        $data["isActive"] = $req->isActive == "on" ? 1 : 0;

        Doctor::where(["id"=>$req->id])->update($data);
        Alert::success('Success', 'Doctor Edited Successfully');
        
        return redirect()->route("viewDoctorList");
    }

   public function deleteDoctor($id){
    Doctor::where(["id"=>$id])->delete();
    Alert::success('Success', 'Doctor Deleted Successfully');
    return redirect()->back();
   }




    public function toggleDoctorStatus($id)
    {
    $doctor = Doctor::findOrFail($id);

    // Toggle status reverse the current status like a NOT operator
    $doctor->isActive = !$doctor->isActive;

    $doctor->save();

    return redirect()->back();
    }
}
