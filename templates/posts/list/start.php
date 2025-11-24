<?php
global $la_zyra_loop;

$layout = isset($la_zyra_loop['loop_layout']) ? $la_zyra_loop['loop_layout'] : 'list';
$style = isset($la_zyra_loop['loop_style']) ? $la_zyra_loop['loop_style'] : 1;


$loopCssClass = array('la-loop','showposts-loop');
$loopCssClass[] = "$layout-$style";
$loopCssClass[] = 'showposts-' . $layout;

printf(
    '<div class="%1$s"%2$s>',
    esc_attr(implode(' ', $loopCssClass)),
    ''
);