<?php
defined('SYSTEM_INIT') or die('Invalid Usage');

$pagination = '';

if ($pageCount < 1) {
    return $pagination;
}

/*Number of links to display*/
$linksToDisp = isset($linksToDisp) ? $linksToDisp : 2;

/* Current page number */
$pageNumber = $page;

/*arguments mixed(array/string(comma separated)) // function arguments*/
$arguments = (isset($arguments)) ? $arguments : null;

/*padArgListTo boolean(T/F) // where to pad argument list (left/right) */
$padArgToLeft = (isset($padArgToLeft)) ? $padArgToLeft : true;

/*On clicking page link which js function need to call*/
$callBackJsFunc = isset($callBackJsFunc) ? $callBackJsFunc : 'goToSearchPage';


if (null != $arguments) {
    if (is_array($arguments)) {
        $args = implode(', ', $arguments);
    } elseif (is_string($arguments)) {
        $args = $arguments;
    }
    if ($padArgToLeft) {
        $callBackJsFunc = $callBackJsFunc . '(' . $args . ', xxpagexx);';
    } else {
        $callBackJsFunc = $callBackJsFunc . '(xxpagexx, ' . $args . ');';
    }
} else {
    $callBackJsFunc = $callBackJsFunc . '(xxpagexx);';
}

$pagination .= FatUtility::getPageString(
    '<li class="pagination-item"><button class="pagination-link" type="button" onclick="' . $callBackJsFunc . '">xxpagexx</button></li>',
    $pageCount,
    $pageNumber,
    ' <li class="pagination-item selected"><button class="pagination-link" type="button" aria-label="Selected page">xxpagexx</button></li>',
    ' <li class="pagination-item dotted"><button class="pagination-link" type="button" aria-label="Dotted">...</button></li> ',
    $linksToDisp,
    ' <li class="pagination-item rewind"><button class="pagination-link" type="button" onclick="' . $callBackJsFunc . '" aria-label="Rewind"><svg class="svg" width="20" height="20">
    <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#double-arrow-left">
    </use>
</svg></button></li>',
    ' <li class="pagination-item forward"><button class="pagination-link" type="button" onclick="' . $callBackJsFunc . '" aria-label="Forward"><svg class="svg" width="20" height="20">
    <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#double-arrow-right">
    </use>
</svg></button></li>',
    ' <li class="pagination-item prev"><button class="pagination-link" type="button" onclick="' . $callBackJsFunc . '" aria-label="Previous page"><svg class="svg" width="20" height="20">
    <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#arrow-left">
    </use>
</svg></button></li>',
    ' <li class="pagination-item next"><button class="pagination-link" type="button" onclick="' . $callBackJsFunc . '" aria-label="Next page"><svg class="svg" width="20" height="20">
    <use xlink:href="' . CONF_WEBROOT_URL . 'images/retina/sprite-actions.svg' . AttachedFile::setTimeParam(RELEASE_DATE) . '#arrow-right">
    </use>
</svg></button></li>'
);

$ul = new HtmlElement(
    'ul',
    array(
        'class' => 'pagination',
    ),
    $pagination,
    true
);
echo ' ';
echo $ul->getHtml();
