<?php defined('SYSTEM_INIT') or die('Invalid Usage.');

$height = $height ?? '';
$width = $width ?? '';
$poster = $poster ?? '';
$src = $src ?? '';
$type = $type ?? ('webm' == pathinfo($src, PATHINFO_EXTENSION) ? 'video/webm' : 'video/mp4');
$id = $id ?? time();
$class = $class ?? '';
$controls = isset($controls) && $controls ? 'controls' : '';
$autoplay = isset($autoplay) && false == $autoplay ? '' : 'autoplay';
$loop = isset($loop) && false == $loop ? '' : 'loop';
$playsinline = isset($playsinline) && false == $playsinline ? '' : 'playsinline';
$muted = isset($muted) && false == $muted ? '' : 'muted';
$preload = $preload ?? 'auto';


if (!empty($src)) { ?>
    <video id="<?php echo $id;?>" class="<?php echo $class; ?>" width="<?php echo $width; ?>" height="<?php echo $height; ?>" poster="<?php echo $poster; ?>" <?php echo $controls; ?> <?php echo $autoplay; ?> <?php echo $loop; ?> preload="<?php echo $preload; ?>" <?php echo $playsinline; ?> <?php echo $muted; ?>>
        <source src="<?php echo $src; ?>" type="<?php echo $type; ?>">
    </video>
<?php } ?>