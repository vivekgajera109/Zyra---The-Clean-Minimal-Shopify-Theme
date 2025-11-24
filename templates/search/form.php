<form method="get" class="search-form" action="<?php echo esc_url( home_url( '/'  ) ); ?>">
    <?php
    $args = array(
        'show_option_all'    => esc_attr_x('All', 'front-view', 'la-zyra'),
        'name'               => 'cat',
        'hierarchical'       => true,
        'value_field'        => 'slug',
        'exclude_tree'       => array(21,31)
    );
    if( function_exists('WC') ) {
        $args['name'] = 'product_cat';
        $args['taxonomy'] = 'product_cat';
    }
    ?>
    <div class="sf-fields">
        <div class="sf-field sf-field-select"><?php wp_dropdown_categories($args); ?></div>
        <div class="sf-field sf-field-input">
            <input autocomplete="off" type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search here&hellip;', 'front-view', 'la-zyra' ); ?>" name="s" title="<?php echo esc_attr_x( 'Search for:', 'front-view', 'la-zyra' ); ?>" />
            <?php if(function_exists('WC')): ?>
                <input type="hidden" name="post_type" value="product"/>
            <?php endif; ?>
        </div>
        <button class="search-button" type="submit"><i class="dl-icon-search1"></i></button>
    </div>
</form>
<!-- .search-form -->