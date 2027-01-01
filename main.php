<?php

/**
 * Main file of the "prsnl10" template for DokuWiki
 *
 *
 * LICENSE: This file is open source software (OSS) and may be copied under
 *          certain conditions. See COPYING file for details or try to contact
 *          the author(s) of this file in doubt.
 *
 * @license GPLv2 (http://www.gnu.org/licenses/gpl2.html)
 * @author foundata <office@foundata.com>
 * @link https://www.dokuwiki.org/template:prsnl10
 * @link https://www.dokuwiki.org/devel:templates
 * @link https://www.dokuwiki.org/devel:coding_style
 * @link https://www.dokuwiki.org/devel:environment
 * @link https://www.dokuwiki.org/devel:action_modes
 * @link http://blog.andreas-haerter.com/2011/03/16/how-to-create-a-maintainable-dokuwiki-template
 */


use dokuwiki\Menu;
use dokuwiki\Menu\Item;

//check if we are running within the DokuWiki environment
if (!defined("DOKU_INC")){
    die();
}


/**
 * Stores the name the current client used to login
 *
 * @var string
 * @author foundata <office@foundata.com>
 */
$loginname = "";
if (!empty($conf["useacl"])){
    if (isset($_SERVER["REMOTE_USER"]) && //no empty() but isset(): "0" may be a valid username...
        $_SERVER["REMOTE_USER"] !== ""){
        $loginname = $_SERVER["REMOTE_USER"]; //$INFO["client"] would not work here (-> e.g. when
                                              //current IP differs from the one used to login)
    }
}


// Keep template keys in $lang for user overrides, following tpl_getLang()'s lookup order.
global $config_cascade;
foreach (array_unique(['en', $conf['lang']]) as $templateLocale) {
    $templateLangFile = tpl_incdir() . 'lang/' . $templateLocale . '/lang.php';
    if (is_file($templateLangFile)) {
        include $templateLangFile;
    }
    foreach ($config_cascade['lang']['template'] as $templateLangDir) {
        $templateLangFile = $templateLangDir . $conf['template'] . '/' . $templateLocale . '/lang.php';
        if (is_file($templateLangFile)) {
            include $templateLangFile;
        }
    }
}
unset($templateLocale, $templateLangDir, $templateLangFile);


// Keep the permission check, inclusion and placeholder on the same page.
$includePage = static function ($page, $paragraph = false) use ($lang) {
    if ($page === '' || auth_quickaclcheck($page) < AUTH_READ) return;

    $html = tpl_include_page($page, false);
    if ($html === '' || $html === false) {
        echo $paragraph ? '<p>[&#160;' : '[&#160;';
        tpl_pagelink(':' . $page, $lang['prsnl10_fillplaceholder'] . " ($page)");
        echo $paragraph ? '&#160;]</p>' : '&#160;]<br />';
    } else {
        echo $html;
    }
};

//detect revision
$rev = (int)$INFO["rev"]; //$INFO comes from the DokuWiki core
if ($rev < 1){
    $rev = (int)$INFO["lastmod"];
}

?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
  "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="<?php echo hsc($conf["lang"]); ?>" lang="<?php echo hsc($conf["lang"]); ?>" dir="<?php echo hsc($lang["direction"]); ?>">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title><?php tpl_pagetitle(); echo " - ".hsc($conf["title"]); ?></title>
<!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" /><![endif]-->
<?php
//show meta-tags
tpl_metaheaders();
echo "<meta name=\"viewport\" content=\"width=device-width,initial-scale=1\" />";

//include default or userdefined favicon
//
//note: since 2011-04-22 "Rincewind RC1", there is a core function named
//      "tpl_getFavicon()". But its functionality is not really fitting the
//      behaviour of this template, therefore I don't use it here exclusively.
if (file_exists(DOKU_TPLINC."user/favicon.ico")){
    //user defined - you might find http://tools.dynamicdrive.com/favicon/
    //useful to generate one
    echo "\n<link rel=\"shortcut icon\" href=\"".DOKU_TPL."user/favicon.ico\" />\n";
}elseif (file_exists(DOKU_TPLINC."user/favicon.png")){
    //note: I do NOT recommend PNG for favicons (cause it is not supported by
    //all browsers).
    echo "\n<link rel=\"shortcut icon\" href=\"".DOKU_TPL."user/favicon.png\" />\n";
}else{
    //default
    echo "\n<link rel=\"shortcut icon\" href=\"".(function_exists("tpl_getFavicon") ? tpl_getFavicon() : DOKU_TPL."images/favicon.ico")."\" />\n";
}

//include default or userdefined Apple Touch Icon (see <http://j.mp/sx3NMT> for
//details)
if (file_exists(DOKU_TPLINC."user/apple-touch-icon.png")){
    echo "<link rel=\"apple-touch-icon\" href=\"".DOKU_TPL."user/apple-touch-icon.png\" />\n";
}else{
    //default
    echo "<link rel=\"apple-touch-icon\" href=\"".(function_exists("tpl_getFavicon") ? tpl_getFavicon(false, "apple-touch-icon.png") : DOKU_TPL."images/apple-touch-icon.png")."\" />\n";
}

if ($lang['direction'] === 'rtl' && is_file(tpl_incdir() . 'user/rtl.css')) {
    echo '<link rel="stylesheet" media="screen" href="' . hsc(tpl_basedir() . 'user/rtl.css') . '" />';
}

//load userdefined js?
if (tpl_getConf("prsnl10_loaduserjs") && file_exists(tpl_incdir()."user/user.js")){
    echo "<script type=\"text/javascript\" charset=\"utf-8\" defer=\"defer\" src=\"".tpl_basedir()."user/user.js\"></script>\n";
}
?>
<!--[if lte IE 8]><link rel="stylesheet" media="all" type="text/css" href="<?php echo DOKU_TPL; ?>css/prsnl10_screen_iehacks.css" /><![endif]-->
<!--[if lt IE 7]><style type="text/css">img { behavior: url(<?php echo DOKU_TPL; ?>js/iepngfix/iepngfix.htc); }</style><![endif]-->
</head>

<body>
<div id="pagewrap"<?php
    if ($ACT !== "show" && //speed up: check most common action first
        ($ACT === "admin" ||
         $ACT === "conflict" ||
         $ACT === "diff" ||
         $ACT === "draft" ||
         $ACT === "edit" ||
         $ACT === "media" ||
         $ACT === "preview" ||
         $ACT === "save")){
        echo " class=\"admin\"";
    } ?>>

    <!-- start header -->
    <div id="tmpl_header">
        <div id="tmpl_header_left">
            <?php
            //include userdefined logo or show text-headline
            $siteTitle = hsc(trim($conf['title']) !== '' ? $conf['title'] : $conf['start']);
            $logo = tpl_getMediaFile(['user/logo.png', 'user/logo.gif', 'user/logo.jpg'], false, $logoInfo, false);
            echo '<div id="tmpl_header_logo">' . "\n";
            echo '<a href="' . hsc(DOKU_BASE) . '" name="dokuwiki__top" id="dokuwiki__top" accesskey="h"';
            if ($logo) {
                echo '><img src="' . hsc($logo) . '" id="tmpl_header_logo_img" alt="' . $siteTitle . '" /></a>';
            } else {
                echo ' class="tmpl_header_logo_txt">' . $siteTitle . '</a>';
            }
            echo "\n            </div>\n";
            ?>
        </div>

        <div id="tmpl_header_right">
            <?php
            //show header navigation?
            if (tpl_getConf("prsnl10_headernav")){
                echo "<div id=\"tmpl_header_nav\">\n                ";
                $configuredHeader = cleanID(tpl_getConf('prsnl10_headernav_location'));
                $headerPage = page_findnearest($configuredHeader) ?: $configuredHeader;
                $includePage($headerPage);
                echo "\n            </div>\n";
            }
            ?>
            <?php if (tpl_getConf('prsnl10_searchform') && actionOK('search')): ?>
                <div id="tmpl_searchform">
                    <label class="a11y" for="qsearch__in"><?php echo hsc($lang['btn_search']); ?></label>
                    <?php tpl_searchform(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- end header -->


    <!-- start main content area -->
    <div class="<?php echo hsc(tpl_classes()); ?>">
        <?php html_msgarea(); ?>

        <!--[if lt IE 7]>
        <noscript>Your browser has JavaScript disabled, the page layout will be broken.
        Please enable it and reload this page or <a href="http://browser-update.org/en/update.html">update
        your browser</a>.</noscript>
        <![endif]-->

        <!-- start main content -->
        <div id="content"<?php echo (($ACT === "media") ? " class=\"mediamanagerfix\"" : ""); ?>>
            <main id="dokuwiki__content">
            <div class="page">
            <?php
            $toc = tpl_toc(true);
            if ($toc){
                echo $toc;
             } ?>

<!-- start rendered page content -->
<?php
//send already created content to get a faster page rendering on the client
tpl_flush();
//show page content
tpl_content(false);
?>
<!-- end rendered page content -->
<div class="clearer"></div>


            </div>
            </main>
        </div>
        <!-- end main content -->
        <div class="clearer"></div>
        <?php
        //send already created content to get a faster page rendering on the client
        tpl_flush();
        ?>

        <div id="tmpl_footer">
            <?php
            $showTools = $loginname !== '' || !tpl_getConf('prsnl10_hideadminlinksfromanon');
            // Keep the template's compact action set while letting plugins extend each menu.
            $hidden = [
                Item\Backlink::class => true,
                Item\Recent::class => true,
                Item\Register::class => true,
                Item\Revert::class => true,
                Item\Edit::class => empty($INFO['writable']),
                Item\Revisions::class => empty($INFO['exists']),
                Item\Subscribe::class => $ACT !== 'show',
                Item\Media::class => empty($INFO['writable']) && empty($INFO['ismanager']) && empty($INFO['isadmin']),
            ];
            $navigation = [];
            $tools = [];
            $pageItems = require DOKU_TPLINC . 'inc_pagemenu.php';
            foreach ([$pageItems, (new Menu\SiteMenu())->getItems(), (new Menu\UserMenu())->getItems()] as $items) {
                foreach ($items as $item) {
                    if ($item instanceof Item\Top || $item instanceof Item\Index) {
                        $navigation[] = $item->asHtmlLink('action ', false);
                    } elseif ($showTools && empty($hidden[get_class($item)])) {
                        // Omit the separator too when Bookcreator hides its action.
                        if ($item->getType() === 'plugin_bookcreator__addtobook'
                            && ($JSINFO['bookcreator']['areToolsVisible'] ?? true) === false) {
                            continue;
                        }
                        // Keep the type on the wrapper so plugins can update the link text.
                        $tools[] = '<span class="action ' . hsc($item->getType()) . '">'
                            . $item->asHtmlLink(false, false) . '</span>';
                    }
                }
            }
            ?>
            <div id="tmpl_footer_actlinksleft">
                <?php if ($navigation) echo '[&#160;' . implode('&#160;|&#160;', $navigation) . '&#160;]'; ?>
            </div>
            <div id="tmpl_footer_actlinksright">
                <?php if ($tools) echo '[&#160;' . implode('&#160;|&#160;', $tools) . '&#160;]'; ?>
            </div>
            <div class="clearer"></div>
            <div id="tmpl_footer_metainfo">
                <!-- Please do NOT remove the following prsnl10 and/or DokuWiki link/notice. Thank you. :-) -->
                <a href="https://www.dokuwiki.org/template:prsnl10" target="_blank"<?php echo ((cleanID(getID()) === "start") ? "" : " rel=\"nofollow\"") ?>>prsnl10 on DW</a> under the hood
                <?php
                if(!empty($INFO["exists"]) &&
                   tpl_getConf("prsnl10_showpageinfo")) {
                    echo " &#160;|&#160; ";
                    tpl_pageinfo();
                }
                if (!empty($loginname)){
                    echo " &#160;|&#160; ";
                    tpl_userinfo();
                }
                //additional footer content?
                if (tpl_getConf("prsnl10_footer")){
                    $includePage(cleanID(tpl_getConf('prsnl10_footer_location')), true);
                }
                ?>

            </div><?php
            //copyright notice
            if (tpl_getConf("prsnl10_copyright")){
                echo "\n            <div id=\"licenseinfo\">\n                ";
                if (tpl_getConf("prsnl10_copyright_default")){
                    tpl_license(false);
                }else{
                    $includePage(cleanID(tpl_getConf('prsnl10_copyright_location')));
                }
                echo "\n            </div>";
            }
            ?>

        </div>
    </div>
    <!-- end main content area -->
    <div class="clearer"></div>
    <?php
    //provide DokuWiki housekeeping, required in all templates
    tpl_indexerWebBug();
    //include web analytics software
    if (file_exists(DOKU_TPLINC."/user/tracker.php")){
        include DOKU_TPLINC."/user/tracker.php";
    }
    ?>

</div>
</body>
</html>
