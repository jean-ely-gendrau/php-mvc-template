<?php

use Core\BaseController;
use App\Models\ArticleModel;

class ArticleController extends BaseController
{

  public function index()
  {
    $article = new ArticleModel();

    $data = [
      "title" => "Mes articles",
      "articles" => $article->all()
    ];

    $this->render("article/index", $data);
  }
}
