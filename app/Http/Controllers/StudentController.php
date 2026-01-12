<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class StudentController extends Controller
{
    //
    function list(){
        DB::enableQueryLog();

        $students = Student::all();

        dd(DB::getQueryLog());

        return $students;
    }

    function getStudents(){
        //$data = new Student();
        //echo $data->testFunc();
        $total = null;
        DB::enableQueryLog();

        $students = Student::paginate(2);
        //$students = Student::simplePaginate(2);
        $total = $students->total();
        //dd(DB::getQueryLog());
        //dd($students);

        Cache::put('total', $total);
        $count = Cache::get('total');

        return view('students', ['data'=>$students, 'count' => $count]);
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

    function addStudentData(Request $request){

        $rules = array(
            'name' => 'required | min:2 | max:10',
            'email' => 'email | required',
            'phone' => 'required',
        );

        $validation = Validator::make($request->all(), $rules);

        if($validation->fails()){
            return $validation->errors();
        }
        else{        
            $student = new Student();
            $student->name = $request->name;
            $student->email = $request->email;
            $student->phone = $request->phone;
            $studentRow = $student->save();
            //$studentRow = true;

            if($studentRow){
                return ["result" => "student added"];
            }
            else{
                return ["result" => "student update failed"];
            }
        }
        //return redirect('students');
    }

    function updateStudentData(Request $request){
        \Log::debug($request->id);
        $student = Student::find($request->id);
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $studentRow = $student->save();
        //$studentRow = true;

        if($studentRow){
            return ["result" => "student updated"];
        }
        else{
            return ["result" => "student update failed"];
        }

        //return redirect('students');
    }

    function deleteStudentData($id){
        //
        $isDeleted = Student::destroy($id);

        if($isDeleted){
            return ["result" => 'Student Deleted Successfully!'];
        }
        else{
            return ["result" => 'Student Deletion Failed!'];
        }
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
        $count = null;
        $count = Cache::get('total');

        $student = Student::find($id);
        return view('edit-student', ['student'=>$student, 'count' => $count]);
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
        $count = null;
        
        $searchTerm = $request->input('search');

        $students = Student::where('name', 'LIKE', "%{$searchTerm}%")
                            ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                            ->paginate(2);
                            //->withQueryString();
                            //->get();

        $total = $students->total();

        Cache::put('total', $total);
        $count = Cache::get('total');

        return view('students', ['data' => $students, 'searchTerm' => $searchTerm, 'count' => $count]);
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