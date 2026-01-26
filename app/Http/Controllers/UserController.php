<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $user =User::with('company')->with("phoneNumber")->get();
     return $user;

        // return $user->roles;
    //    $users = User::all();
    //    return view('user',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("adduser");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $user =new User;
        // $user->name =$request->username;
        // $user->email =$request->useremail;
        // $user->age=$request->userage;
        // $user->city =$request->usercity;
        // $user->save();
        User::create([
            'name'   => $request->username,
            'email'=>$request->useremail,
            'age'=> $request->userage,
            'city'=> $request->usercity,
        ]);
        return redirect()->route('user.index')->with('status','New USer Added Successfuly');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $users = User::findOrFail($id);

       return view("viewuser", compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $users = User::find($user->id);
     return view("updateuser", compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    //    $user = User::find($id);
    //    $user->name =$request->username;
    //    $user->email =$request->useremail;
    //    $user->age =$request->userage;
    //    $user->city =$request->usercity;
    //    $user->save();
    $user =User::where('id',$id)
                 ->update([
                    'name'=>$request->username,
                    'email'=>$request->useremail,
                    'age'=>$request->userage,
                    'city'=>$request->usercity,
                 ]);
       return redirect()->route('user.index')->with('status','User Data Updated Successfuly');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $users = User::find($id);
       $users->delete();
       return redirect()->route('user.index')->with('status','User Data Deleted Successfuly');
    }
}
