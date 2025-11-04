<?php


namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return response()->json($posts);
    }

    // ✅ 2. إنشاء منشور جديد
    public function store(Request $request)
    {
        $post = Post::create($request->all());
        return response()->json($post, 201);
    }

    // ✅ 3. عرض منشور محدد
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return response()->json($post);
    }

    // ✅ 4. تعديل منشور موجود
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->all());
        return response()->json($post);
    }

    // ✅ 5. حذف منشور
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->json(['message' => 'Post supprimé avec succès']);
    }

}
