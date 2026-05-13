<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePostRequest;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterUser;

class UserController extends Controller
{
    public function register(RegisterUser $request)
    {
      $user = new User();

      $user->name = $request->name;
      $user->email = $request->email;
      $user->password = $request->password;

      $user->save();
    }
}
