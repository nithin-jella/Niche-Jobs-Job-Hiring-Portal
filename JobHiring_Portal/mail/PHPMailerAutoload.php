<?php
/**
 * PHPMailer SPL autoloader.
 * PHP Version 5+
 * @package PHPMailer
 * @link https://github.com/PHPMailer/PHPMailer/
 * @author Marcus Bointon (Synchro/coolbru)
 * @author Jim Jagielski (jimjag)
 * @author Andy Prevost (codeworxtech)
 * @author Brent R. Matzelle
 * @copyright 2012 - 2014 Marcus Bointon
 * @copyright 2010 - 2012 Jim Jagielski
 * @copyright 2004 - 2009 Andy Prevost
 * @license http://www.gnu.org/copyleft/lesser.html GNU LGPL
 */

/**
 * PHPMailer SPL autoloader.
 */
spl_autoload_register(function ($classname) {
    $filename = dirname(__FILE__) . DIRECTORY_SEPARATOR . 'class.' . strtolower($classname) . '.php';
    if (is_readable($filename)) {
        require $filename;
    }
});
