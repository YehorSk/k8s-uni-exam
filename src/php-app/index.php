<?php
$content = file_get_contents(getenv('INPUT_DIR') . '/data.txt');
file_put_contents(getenv('OUTPUT_DIR') . '/result.txt', $content . "\nThanks for your attention!");
echo "Done.";