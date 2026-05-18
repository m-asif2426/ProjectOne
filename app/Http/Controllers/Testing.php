<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class Testing extends Controller
{


    function query(Request $request){
        // $data = User::all()->where('name','Asif');

        // return view('w_testing', ['users' => $data]);

            // $user = new User();

            //  $user->name='Amir';
            //  $user->email='amir24@gmail.com';
            //  $user->password=Hash::make('123456');

            //  $user->save();

            //  return "Add Data";

            // $result = User::where('name','Amir')->update(['name'=>'AliHaider']);

            // return "Update data";

             $result = User::where('name','AliHaider')->delete(['name'=>'AliHaider']);

             return "Delete Data";


    }


    function user(){
              $data = User::all();
              return response()->json([
                  'success'=>true,
                  'data'=>$data,
              ]);
    }
    function show(){
        return 'sHOW DATA PAGE';
    }
    function add(){
        return 'Add Data page';
    }
//    public function adduser(Request $request){
//              $request->validate([
//                 "Username"=>'required | min:3 | max:10',
//                  "City"=>'required | max:10',
//                  "email"=>'required | email',
//                  "skills"=>'required',
//              ],[
//                 "Username.required"=>'Apna Name ko Lazmii likhain',
//                 "City.required"=>'Apna City likho jha pr tu pada hova tha ',
//                 "email.required"=>'Email likh tk tara sa rabta kr saka',
//                 "skills.required"=>'Apni Skills ko select kr ',
//              ]);

//              return $request;
//    }
    // public function adduser(Request $request){
    //     echo $request->Username ;
    //     echo "<br>";
    //     echo $request->email;
    //     echo "<br>";
    //     echo $request->City;

    // }
    // public function adduser(Request  $request){

    //     print_r($request->skills);
    //     echo '<br>';
    //     echo $request->gender;
    //     echo '<br>';
    //     echo $request->City;

    // }
    public function testing(){
        // $name = 'Amir';
        // $user=['Asif','Amir','Ali'];
        
        // $loop=[
        //     [
        //         "name"=>"Asif",
        //         "Phone:"=>"442636373",
        //         "email"=>"asif@gmail.com",
        //     ],
        //     [
        //         "name"=>"Asif",
        //         "Phone:"=>"442636373",
        //         "email"=>"asif@gmail.com",
        //     ],
        //     [
        //         "name"=>"Asif",
        //         "Phone:"=>"442636373",
        //         "email"=>"asif@gmail.com",
        //     ],
        // ];
        // return view('w_testing',["user"=>$name,"loop"=>$loop]);
        return view('w_testing');
    }
}
