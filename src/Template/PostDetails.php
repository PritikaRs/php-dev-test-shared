<?php

namespace silverorange\DevTest\Template;

use silverorange\DevTest\Context;

class PostDetails extends Layout
{
    protected function renderPage(Context $context): string
    {
        // print_r({$context}); dis;
        return <<<HTML
        <div class="post-details">
            <p><strong>Title:</strong> {$context->title}</p>
            <p><strong>Author:</strong> {$context->author}</p>
            <div>
                <strong>Body:</strong>
                <div>{$context->content}</div>
            </div>
        </div>
        HTML;
    }
}
