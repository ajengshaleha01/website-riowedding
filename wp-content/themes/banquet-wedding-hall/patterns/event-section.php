<?php
/**
 * Event Section
 * 
 * slug: banquet-wedding-hall/event-section
 * title: Event Section
 * categories: banquet-wedding-hall
 */


    return array(
        'title'      =>__( 'Event Section', 'banquet-wedding-hall' ),
        'categories' => array( 'banquet-wedding-hall' ),
        'content'    => '<!-- wp:spacer {"height":"40px"} -->
<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"style":{"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20"}}},"layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group" style="padding-right:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--20)"><!-- wp:heading {"textAlign":"center","className":"heading-product","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontSize":"29px","fontStyle":"italic","fontWeight":"700"},"spacing":{"padding":{"right":"var:preset|spacing|50","bottom":"var:preset|spacing|30","top":"var:preset|spacing|20","left":"var:preset|spacing|50"}}},"textColor":"accent","fontFamily":"lato"} -->
<h2 class="wp-block-heading has-text-align-center heading-product has-accent-color has-text-color has-link-color has-lato-font-family" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50);font-size:29px;font-style:italic;font-weight:700">'. esc_html__('Perfect for Every Occasion','banquet-wedding-hall').'</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontStyle":"italic","fontWeight":"700","fontSize":"22px"},"spacing":{"padding":{"bottom":"var:preset|spacing|40","top":"0"},"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"textColor":"accent","fontFamily":"lato"} -->
<p class="has-text-align-center has-accent-color has-text-color has-link-color has-lato-font-family" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40);padding-top:0;padding-bottom:var(--wp--preset--spacing--40);font-size:22px;font-style:italic;font-weight:700">'. esc_html__('From weddings to conferences, we cater to all.','banquet-wedding-hall').'</p>
<!-- /wp:paragraph -->

<!-- wp:query {"queryId":60,"query":{"perPage":8,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"metadata":{"categories":["posts"],"patternName":"core/query-standard-posts","name":"Standard"},"className":"wow zoomIn"} -->
<div class="wp-block-query wow zoomIn"><!-- wp:post-template {"className":"owl-carousel blog-post-column","style":{"spacing":{"blockGap":"0"}}} -->
<!-- wp:group {"className":"blog-post-img","style":{"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"0"},"padding":{"right":"0","left":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group blog-post-img" style="margin-top:var(--wp--preset--spacing--30);margin-bottom:0;padding-right:0;padding-left:0"><!-- wp:post-featured-image {"isLink":true,"align":"wide"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"blog-content-text","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group blog-content-text" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-title {"textAlign":"center","isLink":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontStyle":"italic","fontWeight":"700","fontSize":"19px"}},"textColor":"accent","fontFamily":"lato"} /-->

<!-- wp:post-excerpt {"textAlign":"center","excerptLength":25,"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"typography":{"fontStyle":"italic","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontSize":"small","fontFamily":"lato"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"40px"} -->
<div style="height:40px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->',
    );
    