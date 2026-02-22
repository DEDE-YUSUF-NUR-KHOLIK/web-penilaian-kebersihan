<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $search = $request->search;

        $users = \App\Models\User::when($search, function ($q) use ($search) {
            $q->where("name", "like", "%$search%")->orWhere(
                "email",
                "like",
                "%$search%",
            );
        })
            ->orderBy("id", "desc")
            ->get();

        return view("admin.users.index", compact("users", "search"));
    }

    /*
    |--------------------------------------------------------------------------
    | INPUT (TAMBAH)
    |--------------------------------------------------------------------------
    */
    public function input()
    {
        return view("admin.users.input"); // file form tambah
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:5",
            "role" => "required",
        ]);

        User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => bcrypt($request->password),
            "role" => $request->role,
        ]);

        return redirect()
            ->route("admin.users.index")
            ->with("success", "User berhasil ditambahkan");
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view("admin.users.edit", compact("user"));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            "name" => "required",
            "email" => "required|email",
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;

        // kalau password diisi → update
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()
            ->route("admin.users.index")
            ->with("success", "User berhasil diupdate");
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()
            ->route("admin.users.index")
            ->with("success", "User berhasil dihapus");
    }
}
