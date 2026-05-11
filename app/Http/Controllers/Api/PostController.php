<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePostRequest;
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use App\Http\Requests\EditPostRequest; 


class PostController extends Controller
{
    public function index()
    {
        return 'Listes des articles';
    }
 
    public function store( CreatePostRequest $request)
    {
        try{
            
        $post = new Post();

        $post ->titre = $request->titre;
        $post ->description = $request->description;

        $post ->save();

        return response()->json([
            'status_code' => 200,
            'status_message' => 'Le post a été ajouté',
            'data' => $post
        ]);

        }
         catch(Exception $e){
            return response()->json($e); 
        }
        
    }

    public function update(EditPostRequest $request , Post $post)
    {
        try{
            $post ->titre = $request->titre;
            $post ->description = $request->description;

            $post ->save();

            return response()->json([
                'status_code' => 200,
                'status_message' => 'Le post a été modifié',
                'data' => $post
            ]);
        }
        catch(Exception $e){
            return response()->json($e); 
        }

    }
}
