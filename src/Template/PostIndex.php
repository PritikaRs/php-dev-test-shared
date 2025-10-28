<?php

namespace silverorange\DevTest\Template;

use silverorange\DevTest\Context;

class PostIndex extends Layout
{
    protected function renderPage(Context $context): string
    {
        $html = "<h1>{$context->title}</h1><ul>";
        if($context->content > 0)
        {
            foreach ($context->posts as $post) {
                $id = $post['id'];
                $title = htmlspecialchars($post['title']);
                $author = htmlspecialchars($post['author_name']);
    
                $html .= "<li>
                            <a href=\"/posts/{$id}\">{$title}</a> by {$author}
                          </li>";
            }
    
            $html .= "</ul>";
        }
        else
        {
            $html .= "<p>No posts have been added yet.</p>";
        }
        
        return $html;
    }
}
