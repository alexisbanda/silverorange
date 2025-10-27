<?php

namespace silverorange\DevTest\Template;

use silverorange\DevTest\Context;

class PostDetails extends Layout
{
    protected function renderPage(Context $context): string
    {
        // @codingStandardsIgnoreStart
        return <<<HTML
            <div class="post">
                <h1>{$context->title}</h1>
                <p class="author">By {$context->author->full_name}</p>
                <div class="post-body">{$context->content}</div>
            </div>
        HTML;
        // @codingStandardsIgnoreEnd
    }
}
