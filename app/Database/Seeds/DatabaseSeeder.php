<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = new UserModel();
        if (! $users->where('email', 'demo@example.com')->first()) {
            $users->insert([
                'full_name' => 'Demo User',
                'email' => 'demo@example.com',
                'password_hash' => password_hash('Demo@123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $stories = [
            [
                'title' => 'Elvis sighted',
                'slug' => 'elvis-sighted',
                'summary' => 'Elvis was sighted at the Podunk internet cafe. It looked like he was writing a CodeIgniter app.',
                'body' => 'A local café visitor reported spotting Elvis at the Podunk internet cafe. Witnesses say he seemed to be working on a CodeIgniter application. The report remains unconfirmed.',
            ],
            [
                'title' => 'Scientists',
                'slug' => 'scientists',
                'summary' => 'Scientists conclude that some programmers have a sense of humor.',
                'body' => 'After reviewing a collection of carefully selected examples, scientists concluded that some programmers do have a sense of humor. Further research is planned.',
            ],
            [
                'title' => 'Caffeination Yes',
                'slug' => 'caffeination-yes',
                'summary' => 'Worlds largest coffee shop opens a nested coffee shop for staff only.',
                'body' => 'The world’s largest coffee shop has opened a smaller coffee shop inside its staff area. Employees say the new counter makes it easier to get coffee while preparing coffee for customers.',
            ],
            [
                'title' => 'Welcome to My News App',
                'slug' => 'welcome-to-my-news-app',
                'summary' => 'This is my first news article created using CodeIgniter 4.',
                'body' => 'This is the first article in the archive. Articles are stored in the database and displayed by the CodeIgniter application.',
            ],
            [
                'title' => 'Technology News',
                'slug' => 'technology-news',
                'summary' => 'Technology is changing the world with new innovations and developments.',
                'body' => 'New ideas and developments continue to change how people communicate, work, and learn. This article is a sample entry for the news archive.',
            ],
        ];

        $articles = $this->db->table('articles');
        foreach ($stories as $story) {
            if (! $articles->where('slug', $story['slug'])->countAllResults()) {
                $story['created_at'] = date('Y-m-d H:i:s');
                $articles->insert($story);
            }
        }
    }
}
