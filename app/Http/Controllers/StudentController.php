<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Support\Number;

class StudentController extends Controller
{
    //
    function getStudents(){
        //$data = new Student();
        //echo $data->testFunc();

        $students = Student::paginate(2);
        return view('students', ['data'=>$students]);
    }

    function addStudent(Request $request){
        $student = new Student();
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->save();

        if($student){
            $request->session()->flash('status', 'Student Added Successfully!');
        }
        else{
            $request->session()->flash('status', 'Student Addition Failed!');
        }

        return redirect('students');
    }

    function delete($id){
        //
        $isDeleted = Student::destroy($id);

        if($isDeleted){
            session()->flash('status', 'Student Deleted Successfully!');
        }
        else{
            session()->flash('status', 'Student Deletion Failed!');
        }
        return redirect('students');
    }

    function editStudent($id){
        $student = Student::find($id);
        return view('edit-student', ['student'=>$student]);
    }

    function updateStudent(Request $request){
        $student = Student::find($request->id);
        $student->name = Str::upper($request->name);
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->save();

        if($student){
            $request->session()->flash('status', 'Student Updated Successfully!');
        }
        else{
            $request->session()->flash('status', 'Student Update Failed!');
        }

        return redirect('students');
    }

    function searchStudent(Request $request){
        $searchTerm = $request->input('search');

        $students = Student::where('name', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                            ->get();

        return view('students', ['data' => $students, 'searchTerm' => $searchTerm]);
    }

    function deleteMultiStudents(Request $request){
        //print_r($request->ids); 
        Student::destroy([]);
        return $request->student_ids;

        $studentIds = $request->input('student_ids', []);

        if (!empty($studentIds)) {
            $deletedCount = Student::whereIn('id', $studentIds)->delete();

            if ($deletedCount > 0) {
                $request->session()->flash('status', 'Selected Students Deleted Successfully!');
            } else {
                $request->session()->flash('status', 'No Students Deleted!');
            }
        } else {
            $request->session()->flash('status', 'No Students Selected for Deletion!');
        }

        return redirect('students');
    }

    
}