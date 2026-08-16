<?php

function e($text)
{
    // text od uzivatele pred vypisem escapuju
    return htmlspecialchars(
        $text ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirect($page)
{
        header('Location: ' . $page);
    exit;
}
