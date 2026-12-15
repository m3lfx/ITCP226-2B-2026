<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use Auth;
use App\Models\User;
use App\Models\Listener;

class UserController extends Controller
{
    public function register(Request $request)
    {

        $rules = [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'lname' => 'required|alpha',
            'img_path' => 'required|mimes:jpg,png'
        ];
        $messages = [
            'required' => 'The :attribute ay may content',
            'email' => 'ang :attribute format ay mali ka',
            'password' => 'dapat anim o mahigit na characters',
            'email.required' => 'ilagay mo email mo'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'email' => trim($request->email),
            'password' => bcrypt($request->password),
            'name' => $request->fname . " " . $request->lname
        ]);

        // dd($request->file('img_path'));

        $path = $request->file('img_path')->storeAs(
            'images',
            $request->file('img_path')->hashName(),
            'public'
        );
        // dd($path);
        $listener = Listener::create([
            'fname' => trim($request->fname),
            'lname' => trim($request->lname),
            'address' => $request->address,
            'img_path' => $path,
            'user_id' => $user->id

        ]);

        // dd($listener);
        Auth::login($user);
        // return redirect()->route('user.profile');
    }
}
