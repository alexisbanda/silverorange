<?php

namespace silverorange\DevTest\Template;

use silverorange\DevTest\Context;

class PostIndex extends Layout
{
    protected function renderPage(Context $context): string
    {
        // @codingStandardsIgnoreStart
        $output = <<<HTML
            <h1>Posts</h1>
            <div class="posts-list">
        HTML;

        foreach ($context->posts as $post) {
            $output .= <<<HTML
                <div class="post-summary">
                    <h2><a href="/posts/{$post->id}">{$post->title}</a></h2>
                    <p class="author">By {$post->author->full_name}</p>
                </div>
            HTML;
        }

        $output .= <<<HTML
            </div>
        HTML;

        return $output;
        // @codingStandardsIgnoreEnd
    }
}
