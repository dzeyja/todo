<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function getArticles(Request $request) {
        $query = Article::query();

        $sortQuery = $request->query('order');
        if ($sortQuery) {
            $direction = in_array(strtolower($sortQuery), ['asc', 'desc']) 
                ? $sortQuery 
                : 'asc';
            $query->orderBy('title', $direction);
        } else {
            $query->orderBy('created_at', 'desc'); // По умолчанию
        }

        $searchQuery = $request->query('search');
        if ($searchQuery) {
            $query->where('title', 'LIKE', '%'.$searchQuery.'%');
        };

        $articles = $query->get();

        return response()->json(
            $articles
        );
    }

    public function getArticleById($id) {
        $article = Article::where('id', $id)->get();

        return response()->json(
            $article
        );
    }
}
