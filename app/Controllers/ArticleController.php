<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleController extends BaseController
{
    public function createForm(): string
    {
        return view('article_form', ['article' => null, 'errors' => []]);
    }

    public function create()
    {
        $data = $this->articleData();
        if (isset($data['errors'])) {
            return view('article_form', ['article' => $data['values'], 'errors' => $data['errors']]);
        }

        $model = new ArticleModel();
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['created_at'] = date('Y-m-d H:i:s');
        $model->insert($data);
        session()->setFlashdata('message', 'Article added.');

        return redirect()->to(site_url('/'));
    }

    public function edit(int $id): string
    {
        $article = (new ArticleModel())->find($id);
        if (! $article) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('article_form', ['article' => $article, 'errors' => []]);
    }

    public function update(int $id)
    {
        $model = new ArticleModel();
        $article = $model->find($id);
        if (! $article) {
            throw PageNotFoundException::forPageNotFound();
        }

        $data = $this->articleData();
        if (isset($data['errors'])) {
            return view('article_form', ['article' => array_merge($article, $data['values']), 'errors' => $data['errors']]);
        }

        $data['slug'] = $this->uniqueSlug($data['title'], $id);
        $model->update($id, $data);
        session()->setFlashdata('message', 'Article updated.');

        return redirect()->to(site_url('article/' . $data['slug']));
    }

    public function delete(int $id)
    {
        $model = new ArticleModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->delete($id);
        session()->setFlashdata('message', 'Article deleted.');

        return redirect()->to(site_url('/'));
    }

    private function articleData(): array
    {
        $values = [
            'title' => trim((string) $this->request->getPost('title')),
            'summary' => trim((string) $this->request->getPost('summary')),
            'body' => trim((string) $this->request->getPost('body')),
        ];
        $validation = service('validation');
        $validation->setRules([
            'title' => 'required|max_length[180]',
            'summary' => 'required|max_length[2000]',
            'body' => 'required|max_length[10000]',
        ]);

        if (! $validation->run($values)) {
            return ['values' => $values, 'errors' => $validation->getErrors()];
        }

        return $values;
    }

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $baseSlug = url_title($title, '-', true);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'article';
        $slug = $baseSlug;
        $suffix = 2;

        while (true) {
            $query = (new ArticleModel())->where('slug', $slug);
            if ($exceptId !== null) {
                $query->where('id !=', $exceptId);
            }
            if (! $query->first()) {
                return $slug;
            }
            $slug = $baseSlug . '-' . $suffix++;
        }
    }
}
