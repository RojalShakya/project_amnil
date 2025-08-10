<?php
namespace App\Domains\Article\Http\Controller;

use App\Domains\Article\Services\ArticleService;
use App\Http\Controllers\Controller;
use App\Models\Category;

class ArticleController extends Controller{
    protected $articleService;
    public function __construct(ArticleService $articleService)
    {
        $this->articleService=$articleService;
    }

    public function index(){
      try{
          $articles=$this->articleService->index();

          return view('article.index',compact('articles'));
      }catch (\Exception $e){
          throw $e;
      }
    }
}
