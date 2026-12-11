<?php

namespace App\Controllers\Api;

use App\Models\ArticleModel;
use CodeIgniter\RESTful\ResourceController;

class ArticleController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $articles = (new ArticleModel())
            ->select('id, title, slug, summary, body, created_at')
            ->orderBy('id', 'DESC')
            ->findAll();

        return $this->respond(['articles' => $articles]);
    }

    public function show($id = null)
    {
        $id = (int) $id;
        $article = (new ArticleModel())
            ->select('id, title, slug, summary, body, created_at')
            ->find($id);

        if (! $article) {
            return $this->failNotFound('Article not found.');
        }

        return $this->respond(['article' => $article]);
    }
}
