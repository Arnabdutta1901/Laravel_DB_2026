<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    //
    // function users()
    // {
    //     $users=DB::select("select * from users");
    //     return view('users',['users'=>$users]);
    // }

    function getUsers()
    {
        $users=Http::get('https://jsonplaceholder.typicode.com/users');
        //  return $users;
        $users=$users->body();
        return view('users',['data'=>JSON_decode($users)]);
    }
}
