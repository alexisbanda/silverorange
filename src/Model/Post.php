<?php

namespace silverorange\DevTest\Model;

class Post
{
    public string $id;
    public string $title;
    public string $body;
    public \DateTime $created_at;
    public \DateTime $modified_at;
    public ?\DateTime $published_at = null;
    public Author $author;
}
