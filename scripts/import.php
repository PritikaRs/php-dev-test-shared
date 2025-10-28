<?php
require_once __DIR__ . '/../vendor/autoload.php';

use silverorange\DevTest\Helper\ImportPostsHelper;

ImportPostsHelper::importFromDataFolder(__DIR__ . '/../data/');