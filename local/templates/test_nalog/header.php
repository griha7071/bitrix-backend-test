<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;

global $APPLICATION;
global $USER;

if (!$USER->IsAuthorized() && $APPLICATION->GetCurPage(false) !== '/auth/') {
    LocalRedirect('/auth/');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><? $APPLICATION->ShowTitle(); ?></title>
    <?
    $APPLICATION->ShowHead();
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/css/bootstrap.min.css');
    ?>
</head>
<body>
<? $APPLICATION->ShowPanel(); ?>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Бонусная Система</a>
        <? if ($USER->IsAuthorized()): ?>
            <span class="navbar-text text-white">
                    Привет, <strong><?=htmlspecialcharsbx($USER->GetFullName() ?: $USER->GetLogin())?></strong> |
                    <a href="?logout=yes&<?=bitrix_sessid_get()?>" class="btn btn-sm btn-outline-light ms-2">Выйти</a>
                </span>
        <? endif; ?>
    </div>
</nav>
