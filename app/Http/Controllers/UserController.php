<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    //
    public function showAllUser(){
        // $users = DB::table('users')->sum('age');       
        // return $users;

        //.1
        //  $users = DB::table('users')->get();
        // return $users;

//.2
        //  $users = DB::table('users')->get();
        // dd($users);

        // or
        
        //  $users = DB::table('users')->get();
        // dump($users); 

        //or

        // $users = DB::table('users');
        // dd($users);

        //.3
        //  $users = DB::table('users')->get();
        // foreach($users as $user){
        //     echo $user->name. "<br>";
        // }

        //.4
        //to see data through view file
        //  $users = DB::table('users')->get();
        //    return view('allUsers',['data'=>$users]);

        //.5
        // $users = DB::table('users')->where('id',2)->get();
        // return view('allUsers',['data'=>$users]);

        //.6
        // $users = DB::table('users')->where('id',2)->get();
        // return ($users);


        //******* **//
        // PAGINATION simplePaginate()
        // *******//
        //.1
        // $users = DB::table('users')->simplePaginate(4);
        //    return view('allUsers',['data'=>$users]);

        //.2
        // $users = DB::table('users')
        // ->where('city','karachi')
        // ->orderBy('name')
        // ->simplePaginate(4);
        //    return view('allUsers',['data'=>$users]);
        


        //******* **//
        // PAGINATION Paginate()
        // *******//
        $users = DB::table('users')
        ->orderBy('id')
        ->cursorPaginate(4);
           return view('allUsers',['data'=>$users]);
        }

    public function showSingleUser(string $id){
        $user =DB::table('users')->where('id',$id)->get();
        return view('singleUser',['data'=>$user]);
    } 
    
    public function addUser(Request $req){
       //return $req;
        $user = DB::table('users')
        ->insertGetId(
            [
            'name' => $req->username,
            'email' => $req->useremail,
            'city' => $req->usercity,
            'age' => $req->userage,
            ]
            );
            if($user){
                return redirect()->route('home');
               }else{
                echo "<h1>Data not added</h1>";
               }    
           }

    public function updatePage(string $id){
        // this will return data in json form
        // $user = DB::table('users')->where('id',$id)->get();
        // return $user;

        // or

        // this will return data in array form
        $user = DB::table('users')->find($id);
        return view('updateUser',['data'=>$user]);
    }       
    public function updateUser(Request $req, $id){
        $user =DB::table('users')
        ->where('id',$id)
            ->update([
                   'name' => $req->username,
                   'email' => $req->useremail,
                   'city' => $req->usercity,
                   'age' => $req->userage, 
                ]);           
           if($user){
            return redirect()->route('home');
           }else{
            echo "<h1>Data not updated</h1>";
           }     
        }

        public function deleteUser(string $id){
            $user =DB::table('users')
            ->delete();

            if($user){
                return redirect()->route('home');
            }
        }
        }
    
