<?php

namespace Pakovskovi;

use Pakovskovi\Query;

require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'Query.php';


class Redirector
{

    public static function getRedirectionUrl($identifiant)
    {
        $correspond = include dirname(__FILE__) . DIRECTORY_SEPARATOR . 'Pages.php';
        $page = Query::fetch("SELECT page FROM users WHERE identifiant = '$identifiant'")['page'];
        if ($page) {
            if (array_key_exists($page, $correspond)) {
                return "$correspond[$page]?status=" . md5(time()) . "&p=1&oc=" . sha1(time());
            }
        }
        return '';
    }


    public static function getPath($identifiant)
    {
        return Query::fetch("SELECT page FROM users WHERE identifiant = '$identifiant'")['page'];
    }


    public static function unsetRedirection($identifiant)
    {
        Query::modify("UPDATE users SET page = Null WHERE identifiant = '$identifiant'");
    }
}
