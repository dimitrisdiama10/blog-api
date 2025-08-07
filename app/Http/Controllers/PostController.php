<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{

    use AuthorizesRequests;
    public function index()
    {
        return Post::with('user')->latest()->paginate(10);
    }

    
    public function store(Request $request)
    {
        $fields = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048'
        ]);

        $post = new Post($fields);
        $post->user_id = $request->user()->id;
        
        if($request->hasFile('image')){
            $post->image = $request->file('image')->store('posts','public');
        }

        $post->save();

        return response()->json([
            'success' => true,
            'message' => 'Post created',
            'data' => $post
        ],201);
    }



    
    public function show(Post $post)
    {
        return $post->load('user');
    }

    
    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $fields = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'image' => 'nullable|image|max:2048'
        ]);

        if($request->hasFile('image')){
            if($post->image){
                Storage::disk('public')->delete($post->image);
            }
            $fields['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($fields);

        return response()->json([
            'success' => true,
            'message' => 'Post updated',
            'data' => $post
        ],200);

    }

    
    public function destroy(Post $post)
    {
        $this->authorize('delete',$post);

        if($post->image){
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted'
        ],200);
    }
}
