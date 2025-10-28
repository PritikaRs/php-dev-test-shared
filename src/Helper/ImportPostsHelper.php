<?php
namespace silverorange\DevTest\Helper;

use silverorange\DevTest\Model\Post;

class ImportPostsHelper
{
    public static function importFromDataFolder(string $dir): void
    {
        $files = glob($dir . '*');
        foreach ($files as $file) {
            $json = file_get_contents($file);
            $data = json_decode($json, true);
            if (!$data) {
                echo "Failed to parse $file\n";
                continue;
            }
            $post = new Post($data);
            $post->save();
            echo "Imported post: ".$post->title."\n";
        }
        echo "All posts imported!\n";
    }
}