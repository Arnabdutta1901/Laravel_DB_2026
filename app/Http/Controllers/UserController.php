<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    
    function users()
    {
        // $users=DB::select("select * from users");
        // return view('users',['users'=>$users]);

        // Using QueryBuilder
        // To get All the data
          $users=DB::table('users')->get();
        // =====To get the specefic data=====//
        //  $users=DB::table('users')->where('phone', 'like', '%1234%')->get();
        //    dd($users);

        // ================To insert the data======//
        // $users=DB::table('users')->insert([
        //     'name'=>'Tony',
        //     'email'=>'Tony@gmail.com',
        //     'phone'=>012345     

        // ]);
        // if($users){
        //     return 'Data inserted';
        // }else
        // {
        //     return 'Data not inserted';
        // }

        // ===================Update SQL=========//
        // $users=DB::table('users')->where('name','tony')->update([
        //     'phone'=>55555
        // ]);
        // if($users)
        // {
        //     return 'Data Updated Successfully';
        // }else{
        //     return 'Data not updated';
        // }
        // ================Delete SQL==============//
        // $users=DB::table('users')->where('name','tony')->delete();
        // if($users)
        // {
        //     return 'Data deleted';
        // }else{
        //     return 'Data not deleted';
        // }

         return view('users',['users'=>$users]);
      
    }

    // function getUsers()
    // {
    //     $users=Http::get('https://jsonplaceholder.typicode.com/users');
    //     //  return $users;
    //     $users=$users->body();
    //     return view('users',['data'=>JSON_decode($users)]);
    // }
}
