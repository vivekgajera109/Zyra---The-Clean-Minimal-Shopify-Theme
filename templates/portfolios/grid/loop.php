<?php
global $la_zyra_loop;

$loop_index     = isset($la_zyra_loop['loop_index']) ? absint($la_zyra_loop['loop_index']) : 0;
$loop_index++;
$la_zyra_loop['loop_index'] = $loop_index;

$loop_id        = isset($la_zyra_loop['loop_id']) ? $la_zyra_loop['loop_id'] : uniqid('la_pf_');

$image_size     = isset($la_zyra_loop['image_size']) && !empty($la_zyra_loop['image_size']) ? $la_zyra_loop['image_size'] : 'full';
$title_tag      = isset($la_zyra_loop['title_tag']) && !empty($la_zyra_loop['title_tag']) ? $la_zyra_loop['title_tag'] : 'h3';
$post_class     = array('loop-item','grid-item','portfolio-item');

$item_sizes     = !empty($la_zyra_loop['item_sizes']) ? $la_zyra_loop['item_sizes']: array();
$item_w         = 1;
$item_h         = 1;
if(!empty($item_sizes[$loop_index-1]['w']) && ( $_tmp_size = $item_sizes[$loop_index-1]['w'] )){
    $item_w = $_tmp_size;
}
if(!empty($item_sizes[$loop_index-1]['h']) && ( $_tmp_size = $item_sizes[$loop_index-1]['h'] )){
    $item_h = $_tmp_size;
}
if(!empty($item_sizes[$loop_index-1]['s'])){
    $thumbnail_size = $item_sizes[$loop_index-1]['s'];
}else{
    $thumbnail_size = $image_size;
}

$thumbnail_size = apply_filters('la_zyra/filter/portfolio/post_thumbnail', $thumbnail_size, $la_zyra_loop);

$thumbnail_url = LA_Zyra()->images->get_post_thumbnail_url( get_the_ID(), $thumbnail_size);
?>
<div <?php post_class($post_class); ?> data-width="<?php echo esc_attr($item_w);?>" data-height="<?php echo esc_attr($item_h);?>">
    <div class="item-inner">
        <div class="item-thumb-cover">
            <div class="cover-img" style="background-image: url(<?php echo esc_url($thumbnail_url) ?>)">
                <a href="<?php the_permalink()?>" data-id="<?php the_ID()?>">
                    <img src="<?php echo esc_url($thumbnail_url) ?>" alt="<?php the_title_attribute()?>"/>
                </a>
            </div>
        </div>
        <div class="item--info">
            <div class="item--info-inner item--holder">
                <div class="entry-header">
                    <?php the_title( sprintf( '<%s class="entry-title"><a href="%s">',$title_tag, esc_url( get_the_permalink() ) ), sprintf('</a></%s>', $title_tag) ); ?>
                </div>
                <div class="entry-tax-list">
                    <?php echo get_the_term_list(get_the_ID(), 'la_portfolio_skill', '', ', ');?>
                </div>
            </div>
        </div>
        <?php the_title( sprintf( '<a href="%s" class="item--link-overlay"><span class="icon-plus"></span><span class="hidden">', esc_url( get_the_permalink() ) ), '</span></a>' ); ?>
    </div>
</div>