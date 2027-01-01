<?php

/**
 * Korean language for the "prsnl10" DokuWiki template
 *
 * If your language is not/only partially translated or you found an error/typo,
 * have a look at the following files:
 * - /lib/tpl/prsnl10/lang/<your lang>/lang.php
 * - /lib/tpl/prsnl10/lang/<your lang>/settings.php
 * If they are not existing, copy and translate the English ones.
 *
 * Submit translations on GitHub or email office@foundata.com.
 *
 *
 * LICENSE: This file is open source software (OSS) and may be copied under
 *          certain conditions. See COPYING file for details or try to contact
 *          the author(s) of this file in doubt.
 *
 * @license GPLv2 (http://www.gnu.org/licenses/gpl2.html)
 * @author Myeongjin <aranet100@gmail.com>
 * @link https://www.dokuwiki.org/template:prsnl10
 * @link https://www.dokuwiki.org/config:lang
 * @link https://www.dokuwiki.org/devel:configuration
 */


//check if we are running within the DokuWiki environment
if (!defined("DOKU_INC")){
    die();
}

//links
$lang["prsnl10_lnk_permrev"] = "고유 링크";
$lang["prsnl10_lnk_whatlinkshere"] = "여기를 가리키는 문서";

//other
$lang["prsnl10_accessdenied"] = "접근 거부됨";
$lang["prsnl10_fillplaceholder"] = "이 자리를 채우거나 비활성화하세요";
$lang["prsnl10_donate"] = "기부";
$lang["prsnl10_templatefordw"] = "도쿠위키를 위한 prsnl10 템플릿";
$lang["prsnl10_recentchanges"] = "최근 바뀜";

// Template styling
$lang["__pagewrap_width__"] = "안쪽 여백을 제외한 페이지 너비";
$lang["__content_min_height__"] = "본문 최소 높이";
$lang["__header_left_width__"] = "제목 열 너비";
$lang["__header_right_width__"] = "탐색 열 너비";
$lang["__header_font_size__"] = "사이트 제목 글꼴 크기";
