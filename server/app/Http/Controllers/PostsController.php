<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    
    // GET ALL POST 
    public function getAllPosts(){
        $posts = Posts::all();
        return response()->json($posts);
    }

    // GET POST BY ID
    public function getPostById($id){
        $post = Posts::find($id);
        if($post){
            return response()->json($post);
        } else {
            return response()->json(['message' => 'Post not found'], 404);
        }
    } 

    // CREATE POST 
    public function createPost(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $createdPost = Posts::create($validatedData);
        return response()->json([
            'message' => 'Post created successfully',
            'post' => $createdPost
        ]);
    }

    // UPDATE POST 
    public function updatePost(Request $request, $id){
        $post = Posts::find($id);
        if(!$post){
            return response()->json(['message' => 'Post not found'], 404);
        }
        
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
        ]);
        
        $post->update($validatedData);
        
        return response()->json([
            'message' => 'Post updated successfully',
            'post' => $post
        ]);
    }
    
    // DELETE POST
    public function deletePost($id){
        $post = Posts::find($id);
        if(!$post){
            return response()->json(['message' => 'Post not found'], 404);
        }
        
        $post->delete();
        
        return response()->json(['message' => 'Post deleted successfully']);
    }


}
