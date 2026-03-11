<?php
function autoload($class_name)
{
    $parts = explode('\\', $class_name);
    $class = end($parts);

    $paths = [
        "Entity/$class.class.php",
        "Interface/$class.interface.php",
        "exceptions/$class.exc.php"
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
}

spl_autoload_register('autoload');
?>