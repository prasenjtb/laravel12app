<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\User;

class UserController extends Controller
{
    function checkLogin(Request $request)
    {        
        $request->session()->put('user', $request->input('user'));
        $request->session()->put('allData', $request->input());
                
        return redirect('profile');
    }

    function logout()
    {  
        session()->pull('user');
        //$request->session()->forget('user');
        return redirect('login');
    }

    function queries(){
        //$result = DB::table('users')->get();
        //$result = DB::table('users')->where('city', 'Delhi')->get();
        //return $result;

        // $data = DB::table('users')->insert([
        //     'name' => 'Ramesh',
        //     'email' => 'ramesh@gmail.com',
        //     'password' => 'Delhi1234'
        // ]);
        // if($data){
        //     return "Data Inserted";
        // }
        // else{
        //     return "Insertion Failed";
        // }

        //update
        // $data = DB::table('users')->where('name', 'Ramesh')
        // ->update(['email' => 'ram2@gmail.com']);

        // if($data){
        //     return "Data Updated";
        // }
        // else{
        //     return "Update Failed";
        // }

        //$response = User::all();
        //$response = User::get();
        //$response = User::where('email', 'anil@gmail.com')->get();
        //$response = [User::find(1)];
        //return $response;
        //return view('user', ['users' => $response]);

        //insert
        // $response = User::insert([
        //     'name' => 'Kiran',
        //     'email' => 'kiran@gmail.com',
        //     'password' => 'Kiran1234',
        // ]);

        //update
        //$response = User::where('name', 'Kiran')->update(['email' => 'xy@yahoo.com']);

        $response = User::where('name', 'Kiran')->delete();

        if($response){
            return "Data deleted";
        }
        else{
            return "Deletion Failed";
        }
    
    }

    public function users(){
        //return DB::table('users')->get();
        return DB::select('SELECT * FROM users');
    }

    function addUser(Request $request){
        //echo "Add User Function called ";

        $request->validate([
            'username' => 'required | min:4 | max:15',
            'email' => 'required | email | min:6',
            'city' => 'required | min:2 | uppercase'
        ],[
            'username.required' => 'Username cannot be empty',
            'email.required' => 'Email cannot be empty',
            //'email.min' => 'Email must be min length of 7 characters',
            'city.required' => 'City cannot be empty'
        ]);
        return $request;
    }
    //
    function getUser(){
        $response = Http::get('https://jsonplaceholder.typicode.com/users/1');
        
        //return $response;
        $responses = $response->body();
        //return $response->headers();
        return view('users', ['data' => json_decode($responses, true)]);
    }

    function getUserName($name){
        //return "Hello get User: ".$name;
        return view('getuser', ['name' => $name]);
    }
    
    // function adminLogin($name){
    //     return view('admin.login', ['name' => $name]);
    // }

    function userHome(){
        $name = "Anil";
        $users = ['Anil', 'Sunil', 'Kiran', 'Suresh'];
        return view('home', ['name'=>$name,'users'=>$users]);
    }

    function userAbout($name){
        return view('about', ['user'=>$name]);
    }

    function adminLogin(){
        if(View::exists('admin.login ')){
            return view('admin.login');
        }
        else{
            return "View not found";
        }
    }

}
