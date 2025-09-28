<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function sendComment(Request $request) {
        $validated = $request->validate([
            'text'=>'required|string',
            'article_id'=> 'required|exists:articles,id',
            'user_id'=>'required|exists:users,id'
        ]);

        $comment = Comment::create([
            'text'=> $validated['text'],
            'article_id'=>$validated['article_id'],
            'user_id'=>$validated['user_id'],
        ]);

        return response()->json([
            'message'=> 'Comment soccessfully',
            'comment'=> $comment,
        ]);
    }

    public function getCommentsByArticleId($id){
        $comments = Comment::where('article_id', $id)->get();

        return response()->json(
            $comments
        );
    }
}
