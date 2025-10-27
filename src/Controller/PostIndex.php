<?php

namespace silverorange\DevTest\Controller;

use silverorange\DevTest\Context;
use silverorange\DevTest\Model\Post;
use silverorange\DevTest\Template;

class PostIndex extends Controller
{
    /**
     * @var array<Post>
     */
    private array $posts = [];

    public function getContext(): Context
    {
        $context = new Context();
        $context->title = 'Posts';
        $context->posts = $this->posts;
        return $context;
    }

    public function getTemplate(): Template\Template
    {
        $template = new Template\PostIndex();
        $template->posts = $this->posts;
        return $template;
    }

    protected function loadData(): void
    {
        $stmt = $this->db->query(
            'SELECT Posts.*, Authors.full_name FROM Posts
            LEFT JOIN Authors ON Posts.author = Authors.id
            WHERE Posts.published_at IS NOT NULL
            ORDER BY Posts.created_at DESC'
        );
        $posts_data = $stmt->fetchAll();

        foreach ($posts_data as $post_data) {
            $post = new Post();
            $post->id = $post_data['id'];
            $post->title = $post_data['title'];
            $post->body = $post_data['body'];
            $post->created_at = new \DateTime($post_data['created_at']);
            $post->modified_at = new \DateTime($post_data['modified_at']);
            if ($post_data['published_at'] !== null) {
                $post->published_at = new \DateTime($post_data['published_at']);
            }

            $author = new \silverorange\DevTest\Model\Author();
            $author->id = $post_data['author'];
            $author->full_name = $post_data['full_name'];

            $post->author = $author;

            $this->posts[] = $post;
        }
    }
}
