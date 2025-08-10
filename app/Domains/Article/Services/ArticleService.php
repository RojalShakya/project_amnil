<?php
namespace App\Domains\Article\Services;

use App\Models\Article;

class ArticleService{
    public function index(){
       $article=Article::with('category')->get();
       return $article;

    }

}
