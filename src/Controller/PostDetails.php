<?php

namespace silverorange\DevTest\Controller;

use silverorange\DevTest\Context;
use silverorange\DevTest\Template;
use silverorange\DevTest\Model;

class PostDetails extends Controller
{
    private ?Model\Post $post = null;
    private ?Model\Author $author = null;

    public function getContext(): Context
    {
        $context = new Context();

        if ($this->post === null) {
            $context->title = 'Not Found';
            $context->content = "A post with id {$this->params[0]} was not found.";
        } else {
            $context->title = $this->post->title;
            $parsedown = new \Parsedown();
            $context->content = $parsedown->text($this->post->body);
            $context->author = $this->author;
        }

        return $context;
    }

    public function getTemplate(): Template\Template
    {
        if ($this->post === null) {
            return new Template\NotFound();
        }

        $template = new Template\PostDetails();
        $template->post = $this->post;
        $template->author = $this->author;
        return $template;
    }

    public function getStatus(): string
    {
        if ($this->post === null) {
            return $this->getProtocol() . ' 404 Not Found';
        }

        return $this->getProtocol() . ' 200 OK';
    }

    protected function loadData(): void
    {
        $stmt = $this->db->prepare(
            'SELECT Posts.*, Authors.full_name FROM Posts
            LEFT JOIN Authors ON Posts.author = Authors.id
            WHERE Posts.id = :id AND Posts.published_at IS NOT NULL'
        );
        $stmt->execute(['id' => $this->params[0]]);
        $data = $stmt->fetch();

        if ($data) {
            $this->post = new Model\Post();
            $this->post->id = $data['id'];
            $this->post->title = $data['title'];
            $this->post->body = $data['body'];
            $this->post->created_at = new \DateTime($data['created_at']);
            $this->post->modified_at = new \DateTime($data['modified_at']);
            if ($data['published_at'] !== null) {
                $this->post->published_at = new \DateTime($data['published_at']);
            }

            $this->author = new Model\Author();
            $this->author->id = $data['author'];
            $this->author->full_name = $data['full_name'];
        }
    }
}
