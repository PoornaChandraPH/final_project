<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', [
            'articles' => (new ArticleModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function search(): string
    {
        $query = trim((string) $this->request->getGet('q'));
        $model = new ArticleModel();

        if ($query !== '') {
            $model->groupStart()
                ->like('title', $query)
                ->orLike('summary', $query)
                ->groupEnd();
        }

        return view('search', [
            'articles' => $model->orderBy('id', 'DESC')->findAll(),
            'query' => $query,
        ]);
    }

    public function about(): string
    {
        return view('about');
    }

    public function article(string $slug): string
    {
        $article = (new ArticleModel())->where('slug', $slug)->first();
        if (! $article) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('article', ['article' => $article]);
    }
}
