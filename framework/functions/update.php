<?php

/**
 * This function allow get property of `woocommerce_loop` inside the loop
 * @since 1.0.4
 * @param string $prop Prop to get.
 * @param string $default Default if the prop does not exist.
 * @return mixed
 */

if(!function_exists('la_zyra_get_wc_loop_prop')){
    function la_zyra_get_wc_loop_prop( $prop, $default = ''){
        return isset( $GLOBALS['woocommerce_loop'], $GLOBALS['woocommerce_loop'][ $prop ] ) ? $GLOBALS['woocommerce_loop'][ $prop ] : $default;
    }
}

/**
 * This function allow set property of `woocommerce_loop`
 * @since 1.0.4
 * @param string $prop Prop to set.
 * @param string $value Value to set.
 */

if(!function_exists('la_zyra_set_wc_loop_prop')){
    function la_zyra_set_wc_loop_prop( $prop, $value = ''){
        if(isset($GLOBALS['woocommerce_loop'])){
            $GLOBALS['woocommerce_loop'][ $prop ] = $value;
        }
    }
}

/**
 * This function allow get property of `la_zyra_loop` inside the loop
 * @since 1.0.4
 * @param string $prop Prop to get.
 * @param string $default Default if the prop does not exist.
 * @return mixed
 */

if(!function_exists('la_zyra_get_theme_loop_prop')){
    function la_zyra_get_theme_loop_prop( $prop, $default = ''){
        return isset( $GLOBALS['la_zyra_loop'], $GLOBALS['la_zyra_loop'][ $prop ] ) ? $GLOBALS['la_zyra_loop'][ $prop ] : $default;
    }
}

/**
 * This function allow set property of `la_zyra_loop`
 * @since 1.0.4
 * @param string $prop Prop to set.
 * @param string $value Value to set.
 */

if(!function_exists('la_zyra_set_theme_loop_prop')){
    function la_zyra_set_theme_loop_prop( $prop, $value = ''){
        if(!isset($GLOBALS['la_zyra_loop'])){
            $GLOBALS['la_zyra_loop'] = array();
        }
        $GLOBALS['la_zyra_loop'][ $prop ] = $value;
    }
}


remove_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories' );