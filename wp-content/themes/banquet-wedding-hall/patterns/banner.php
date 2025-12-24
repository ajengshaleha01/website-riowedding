<?php
/**
 * Banner Section
 * 
 * slug: banquet-wedding-hall/banner
 * title: Banner
 * categories: banquet-wedding-hall
 */

return array(
    'title'      =>__( 'Banner', 'banquet-wedding-hall' ),
    'categories' => array( 'banquet-wedding-hall' ),
    'content'    => '<!-- wp:group {"className":"banquet-wedding-hall-banner-section","style":{"spacing":{"padding":{"right":"0","left":"0","top":"0","bottom":"0"}},"dimensions":{"minHeight":""}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div id="banner" class="wp-block-group banquet-wedding-hall-banner-section" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"url":"'.esc_url(get_template_directory_uri()) .'/assets/images/banner.png","id":11,"isUserOverlayColor":true,"minHeight":680,"minHeightUnit":"px","gradient":"primary-gradient","contentPosition":"center center","sizeSlug":"full","className":"banner-section banner-main","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0","margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"100%","wideSize":""}} -->
<div class="wp-block-cover banner-section banner-main" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:680px"><img class="wp-block-cover__image-background wp-image-11 size-full" alt="" src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner.png" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient has-primary-gradient-gradient-background"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"className":"background-image-banner","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained","contentSize":"80%","wideSize":"100%"}} -->
<div class="wp-block-group background-image-banner" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:columns {"className":"main-banner","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"blockGap":{"top":"0","left":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns main-banner" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:column {"verticalAlignment":"center","width":"60%","className":"banner-left-col wow zoomInLeft","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column is-vertically-aligned-center banner-left-col wow zoomInLeft" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);flex-basis:60%"><!-- wp:heading {"style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"italic","fontWeight":"700","fontSize":"44px"}},"textColor":"background","fontFamily":"lato"} -->
<h2 class="wp-block-heading has-background-color has-text-color has-link-color has-lato-font-family" style="font-size:44px;font-style:italic;font-weight:700">'. esc_html__('Celebrate in Style at The Grand Éclat','banquet-wedding-hall').'</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"banner-text","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"italic","fontWeight":"700","fontSize":"24px","lineHeight":1.6},"spacing":{"padding":{"right":"var:preset|spacing|50"}}},"textColor":"background","fontFamily":"lato"} -->
<p class="banner-text has-background-color has-text-color has-link-color has-lato-font-family" style="padding-right:var(--wp--preset--spacing--50);font-size:24px;font-style:italic;font-weight:700;line-height:1.6">'. esc_html__('The perfect venue for your weddings, parties, and corporate events.','banquet-wedding-hall').'</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"banner-button-row","style":{"spacing":{"blockGap":"var:preset|spacing|50","margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group banner-button-row" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:buttons {"className":"banner-button-row01","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-buttons banner-button-row01" style="margin-top:0;margin-bottom:0"><!-- wp:button {"backgroundColor":"secaccent","className":"banner-button01","style":{"border":{"radius":{"topLeft":"25px","bottomRight":"25px","bottomLeft":"0px","topRight":"0px"},"width":"1px"},"spacing":{"padding":{"left":"var:preset|spacing|40","right":"var:preset|spacing|40","top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"typography":{"fontStyle":"italic","fontWeight":"700"}},"fontSize":"medium","fontFamily":"lato","borderColor":"background"} -->
<div class="wp-block-button banner-button01"><a class="wp-block-button__link has-secaccent-background-color has-background has-border-color has-background-border-color has-lato-font-family has-medium-font-size has-custom-font-size wp-element-button" style="border-width:1px;border-top-left-radius:25px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:25px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40);font-style:italic;font-weight:700">'. esc_html__('Plan Your Visit','banquet-wedding-hall').'</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:wpzoom-video-popup-block/block {"url":"https://youtu.be/kzuF30NbGrk?si=DWCfjluJu4D1yqoR","text":"Take Video Tour","icon":4,"className":"banner-button-row02","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"radius":{"topLeft":"23px","bottomRight":"23px"},"width":"1px","color":"#fff"},"typography":{"fontStyle":"italic","fontWeight":"700"}},"backgroundColor":"secaccent","fontSize":"medium","fontFamily":"lato"} -->
<a class="wp-block-wpzoom-video-popup-block-block wpzoom-video-popup-block banner-button-row02 has-border-color has-secaccent-background-color has-background has-lato-font-family has-medium-font-size" href="https://youtu.be/kzuF30NbGrk?si=DWCfjluJu4D1yqoR" style="border-color:#fff;border-width:1px;border-top-left-radius:23px;border-bottom-right-radius:23px;margin-top:var(--wp--preset--spacing--20);margin-bottom:var(--wp--preset--spacing--20);padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30);font-style:italic;font-weight:700" data-popup-width="900px"><span class="wpzoom-video-popup-block_icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" aria-hidden="true"><path d="m2 28.221v-24.522c0-2.8431 2.9657-4.6201 5.2336-3.1985l20.935 12.261c2.4424 1.4216 2.4424 5.1531 0 6.5747l-20.935 12.261c-2.2679 1.2439-5.2336-0.53308-5.2336-3.3762z" fill="currentColor"></path></svg></span>'. esc_html__('Take Video Tour','banquet-wedding-hall').'</a>
<!-- /wp:wpzoom-video-popup-block/block --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"40%","className":"banner-right-col wow zoomInRight","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"0","left":"0","right":"0"},"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-vertically-aligned-center banner-right-col wow zoomInRight" style="padding-top:var(--wp--preset--spacing--50);padding-right:0;padding-bottom:0;padding-left:0;flex-basis:40%"><!-- wp:columns {"verticalAlignment":"center","className":"banner-image-col01","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center banner-image-col01"><!-- wp:column {"verticalAlignment":"center","width":"200px","className":"banner-column01 banner-column"} -->
<div class="wp-block-column is-vertically-aligned-center banner-column01 banner-column" style="flex-basis:200px"><!-- wp:image {"id":38,"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"bottomRight":"0px","topRight":"50px","bottomLeft":"50px"},"width":"3px"}},"borderColor":"secaccent"} -->
<figure class="wp-block-image size-full has-custom-border"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner01.png" alt="" class="has-border-color has-secaccent-border-color wp-image-38" style="border-width:3px;border-top-right-radius:50px;border-bottom-left-radius:50px;border-bottom-right-radius:0px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"200px","className":"banner-column02 banner-column"} -->
<div class="wp-block-column is-vertically-aligned-center banner-column02 banner-column" style="flex-basis:200px"><!-- wp:image {"id":58,"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"50px","bottomRight":"50px"},"width":"3px"}},"borderColor":"secaccent"} -->
<figure class="wp-block-image size-full has-custom-border"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner02.png" alt="" class="has-border-color has-secaccent-border-color wp-image-58" style="border-width:3px;border-top-left-radius:50px;border-bottom-right-radius:50px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"banner-image-col02","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns banner-image-col02"><!-- wp:column {"width":"170px","className":"banner-column03","style":{"spacing":{"blockGap":"0","padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20","top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}},"border":{"radius":{"topLeft":"50px","bottomRight":"50px"},"width":"3px"}},"backgroundColor":"accent","borderColor":"secaccent"} -->
<div class="wp-block-column banner-column03 has-border-color has-secaccent-border-color has-accent-background-color has-background" style="border-width:3px;border-top-left-radius:50px;border-bottom-right-radius:50px;padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20);flex-basis:170px"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30","right":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"style":{"typography":{"fontStyle":"italic","fontWeight":"700"}},"fontSize":"medium","fontFamily":"lato"} -->
<h2 class="wp-block-heading has-lato-font-family has-medium-font-size" style="font-style:italic;font-weight:700">'. esc_html__('Reserve Your Date','banquet-wedding-hall').'</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","fontWeight":"500","lineHeight":1.6}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-style:italic;font-weight:500;line-height:1.6">'. esc_html__('Availability is limited —','banquet-wedding-hall').'<br>'. esc_html__('secure your special day today.','banquet-wedding-hall').'</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"200px","className":"banner-column04 banner-column"} -->
<div class="wp-block-column banner-column04 banner-column" style="flex-basis:200px"><!-- wp:image {"id":59,"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":{"topLeft":"0px","bottomRight":"0px","topRight":"50px","bottomLeft":"50px"},"width":"3px"}},"borderColor":"secaccent"} -->
<figure class="wp-block-image size-full has-custom-border"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner03.png" alt="" class="has-border-color has-secaccent-border-color wp-image-59" style="border-width:3px;border-top-left-radius:0px;border-top-right-radius:50px;border-bottom-left-radius:50px;border-bottom-right-radius:0px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->',
    );