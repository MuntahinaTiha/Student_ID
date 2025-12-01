<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Flasher\Toastr\Laravel\Facade\Toastr;

class StudentController extends Controller
{
    // VIEW PAGE
    public function index()
    {
        $students = Student::latest()->get();
        return view('students.index', compact('students'));
    }

    // STORE STUDENT
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'batch'       => 'required',
            'institution' => 'required',
            'photo'       => 'image|nullable',
        ]);

        $photoName = null;

        // Upload Photo
        if ($request->hasFile('photo')) {
            $photoName = time().'.'.$request->photo->extension();
            $request->photo->move(public_path('uploads/students'), $photoName);
        }

        Student::create([
            'name'        => $request->name,
            'batch'       => $request->batch,
            'institution' => $request->institution,
            'photo'       => $photoName,
        ]);

        Toastr::success('Student added successfully!');
        return back();
    }

    // UPDATE STUDENT
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $photoName = $student->photo;

        // If New Photo Uploaded
        if ($request->hasFile('photo')) {

            // Delete old photo
            if ($photoName && file_exists(public_path('uploads/students/'.$photoName))) {
                unlink(public_path('uploads/students/'.$photoName));
            }

            // Upload new photo
            $photoName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/students'), $photoName);
        }

        // Update database
        $student->update([
            'name'        => $request->name,
            'batch'       => $request->batch,
            'institution' => $request->institution,
            'photo'       => $photoName,
        ]);

        Toastr::info('Student updated successfully!');
        return back();
    }

    // DELETE STUDENT
    public function delete($id)
    {
        $student = Student::findOrFail($id);

        // Delete photo if exists
        if ($student->photo && file_exists(public_path('uploads/students/'.$student->photo))) {
            unlink(public_path('uploads/students/'.$student->photo));
        }

        // Delete database row
        $student->delete();

        Toastr::error('Student deleted successfully!');
        return back();
    }

}
