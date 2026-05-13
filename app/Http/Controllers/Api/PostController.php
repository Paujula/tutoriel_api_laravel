<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePostRequest;
use App\Http\Requests\EditPostRequest; 
use App\Models\Post;
use Exception;
use Illuminate\Http\Request;


class PostController extends Controller
{
    public function index(request $request)
    {

      //  [

        //    {
           //     titre:'1'
         //   },
           // {
               // titre:'2'
           // },
          
       // ]

 

        try{

        $query = Post::query();
        $perPage = 2;
        $page = $request->input('page', 1);
        $search = $request->input('search');
       
        if ($search) {
            $query->where('titre', 'LIKE', '%' . $search . '%');
        }

         $total = $query->count(); 

         $results = $query->offset(($page - 1) * $perPage)->limit($perPage)
         ->get();
          
            return response()->json([
                'status_code' => 200,
                'status_message' => 'Les postes ont été récupérés avec succès',
                 'current_page' => $page,
                 'last_page' => ceil($total / $perPage),
                 'items' => $results
            ]);
        }
        catch(Exception $e){
            return response()->json($e); 
        }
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

    public function delete(Post $post)
    {
        try{
          
            $post->delete();
            return response()->json([
                'status_code' => 200,
                'status_message' => 'Le post a été supprimé',
                'data' => $post
            ]);

     }
         catch(Exception $e){
            return response()->json($e); 
        } 
    }
}
