<?php
global $la_zyra_loop;
$thumbnail_size = (isset($la_zyra_loop['image_size']) && !empty($la_zyra_loop['image_size']) ? $la_zyra_loop['image_size'] : 'thumbnail');
$title_tag      = (isset($la_zyra_loop['title_tag']) && !empty($la_zyra_loop['title_tag']) ? $la_zyra_loop['title_tag'] : 'div');
$role           = LA_Zyra()->settings->get_post_meta(get_the_ID(), 'role');
$post_class     = array('loop-item','grid-item','la-member');
?>
<article <?php post_class($post_class)?>>
    <div class="la-member__inner item-inner">
        <div class="la-member__image">
            <a href="javascript:;"><?php
                LA_Zyra()->images->the_post_thumbnail(get_the_ID(), $thumbnail_size);
            ?><div class="item--overlay"></div></a>
        </div>
        <div class="la-member__info">
            <div class="la-member__info-inner">
                <div class="la-member__info_top">
                    <?php
                    printf(
                        '<%1$s class="%4$s"><a href="%2$s">%3$s</a></%1$s>',
                        esc_attr($title_tag),
                        'javascript:;',
                        get_the_title(),
                        'la-member__info-title'
                    );
                    ?>
                </div>
                <div class="la-member__info_bottom">
                    <?php
                    if(!empty($role)){
                        printf(
                            '<p class="la-member__info-role">%s</p>',
                            esc_html($role)
                        );
                    }
                    ?>
                    <?php LA_Zyra()->template->member_social_template(get_the_ID()); ?>
                </div>
            </div>
        </div>
    </div>
</article>