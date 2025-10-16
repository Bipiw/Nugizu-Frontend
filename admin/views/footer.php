<?php if ($isAdminLogged) {
    $this->includeTemplate('_partial/footer/loggeduser-footer.php', $this->variables, false);
} /* else {
$this->includeTemplate('_partial/footer/non-loggeduser-footer.php', $this->variables, false);
} */
echo $this->getJsCssIncludeHtml(!CONF_DEVELOPMENT_MODE, false, true, false, false); ?>
</div>
<?php if (CommonHelper::demoUrl()) { ?>
    <div class="no-print">
        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
            var Tawk_API = Tawk_API || {},
                Tawk_LoadStart = new Date();
            (function () {
                var s1 = document.createElement("script"),
                    s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = 'https://embed.tawk.to/5fe08aa9df060f156a8ef9fd/1eq2hracf';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
            })();
        </script>
        <!--End of Tawk.to Script-->
    </div>
<?php } ?>
</div>

<?php $mapApiKey = FatApp::getConfig('CONF_GOOGLEMAP_API_KEY', FatUtility::VAR_STRING, '');
if (!empty($mapApiKey)) { ?>
    <script async src="https://maps.google.com/maps/api/js?key=<?php echo $mapApiKey; ?>&libraries=places&callback=loadMap">
    </script>
<?php }

$msgStrJs = '';
foreach (Message::getData() as $type => $errors) {
    if (count($errors)) {
        switch ($type) {
            case 'errs':
                $msgStrJs .= 'fcom.displayErrorMessage("' . current($errors) . '");';
                break;
            case 'msgs':
                $msgStrJs .= 'fcom.displaySuccessMessage("' . current($errors) . '");';
                break;
            case 'info':
                $msgStrJs .= '$.ykmsg.info("' . current($errors) . '");';
                break;
            case 'dialog':
                $msgStrJs .= '$.ykmsg.info("' . current($errors) . '");';
                break;
        }
    }
}
?>
<script>
    $(document).ready(function () {
        <?php echo $msgStrJs; ?>
    });
</script>

<div class="theme-switch">
    <input type="checkbox" class="checkbox" id="checkbox" />
    <label for="checkbox" class="label">
        <svg class="moon" width="24" height="24" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M3 11.5066C3 16.7497 7.25034 21 12.4934 21C16.2209 21 19.4466 18.8518 21 15.7259C12.4934 15.7259 8.27411 11.5066 8.27411 3C5.14821 4.55344 3 7.77915 3 11.5066Z"
                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <svg class="sun" width="24" height="24" stroke-width="1.5" viewBox="0 0 24 24" fill="none"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M12 18C15.3137 18 18 15.3137 18 12C18 8.68629 15.3137 6 12 6C8.68629 6 6 8.68629 6 12C6 15.3137 8.68629 18 12 18Z"
                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M22 12L23 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M12 2V1" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M12 23V22" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M20 20L19 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M20 4L19 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M4 20L5 19" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M4 4L5 5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M1 12L2 12" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        <div class="ball"></div>
    </label>
</div>



</body>

</html>