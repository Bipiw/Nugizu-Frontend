<?php
$aiBtnLabel = $aiBtnLabel ?? Labels::getLabel('BTN_GENRERATE', $siteLangId);
$onClickAction = 'onClick="' . $onClickAction . '"' ?? ''
    ?>
<div class="d-flex justify-content-center">
    <button type="button" class="btn sparkle  mt-4" <?php echo $onClickAction; ?>>
        <svg class="sparkle-svg" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
            <path clip-rule="evenodd"
                d="M11.5 4a9.5 9.5 0 0 0 9.22 9.496l.28.004a9.5 9.5 0 0 0-9.496 9.22L11.5 23A9.5 9.5 0 0 0 2 13.5 9.5 9.5 0 0 0 11.5 4zM19 0a5 5 0 0 0 4.853 4.998L24 5a5 5 0 0 0-4.998 4.853L19 10a5 5 0 0 0-5-5 5 5 0 0 0 5-5zM4.5 3a3.5 3.5 0 0 0 3.397 3.499L8 6.5a3.5 3.5 0 0 0-3.499 3.397L4.5 10A3.5 3.5 0 0 0 1 6.5 3.5 3.5 0 0 0 4.5 3z"
                fill-rule="evenodd" />
        </svg>
        <span class="sparkle-txt"><?php echo $aiBtnLabel; ?></span>
    </button>
</div>