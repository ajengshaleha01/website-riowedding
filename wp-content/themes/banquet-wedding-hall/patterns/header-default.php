<?php
/**
 * Header Default
 * 
 * slug: banquet-wedding-hall/header-default
 * title: Header Default
 * categories: banquet-wedding-hall
 */

return array(
    'title'      =>__( 'Header Default', 'banquet-wedding-hall' ),
    'categories' => array( 'banquet-wedding-hall' ),
    'content'    => '<!-- wp:group {"className":"header-box-upper","style":{"spacing":{"padding":{"bottom":"0","top":"0","right":"0","left":"0"},"blockGap":"0","margin":{"top":"0","bottom":"0"}}},"backgroundColor":"background","layout":{"type":"constrained","contentSize":"100%"}} -->
<div class="wp-block-group header-box-upper has-background-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"className":"header-box-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"backgroundColor":"thirdaccent","layout":{"type":"constrained","contentSize":"80%"}} -->
    <div class="wp-block-group header-box-top has-thirdaccent-background-color has-background" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:group {"className":"header-content-main","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group header-content-main"><!-- wp:paragraph {"className":"header-content","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}}},"textColor":"tertiary","fontSize":"small"} -->
    <p class="header-content has-tertiary-color has-text-color has-link-color has-small-font-size"><a href="tel:1234567890"><i class="fa-solid fa-phone"></i> '. esc_html__(' +1234567890','banquet-wedding-hall').'</a></p>
    <!-- /wp:paragraph -->
    
    <!-- wp:paragraph {"className":"header-content","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}}},"textColor":"tertiary","fontSize":"small"} -->
    <p class="header-content has-tertiary-color has-text-color has-link-color has-small-font-size"><a href="mailto:banquet@example.com"><i class="fa-solid fa-envelope"></i> '. esc_html__('banquetwedding@example.com','banquet-wedding-hall').'</a></p>
    <!-- /wp:paragraph -->
    
    <!-- wp:paragraph {"className":"header-content","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}}},"textColor":"tertiary","fontSize":"small"} -->
    <p class="header-content has-tertiary-color has-text-color has-link-color has-small-font-size"><i class="fa-solid fa-bullhorn"></i>  '. esc_html__('“New Premium Decor Themes Just Launched .”','banquet-wedding-hall').'</p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->
    
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"0","right":"0"}}},"backgroundColor":"tertiary","layout":{"type":"constrained","contentSize":"80%"}} -->
    <div class="wp-block-group has-tertiary-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:0;padding-bottom:var(--wp--preset--spacing--40);padding-left:0"><!-- wp:group {"className":"header-box-middle","style":{"spacing":{"padding":{"right":"0","left":"0","top":"0","bottom":"0"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"},"border":{"radius":{"topLeft":"25px","topRight":"0px","bottomLeft":"0px","bottomRight":"28px"}}},"backgroundColor":"thirdaccent","layout":{"type":"constrained","contentSize":"100%"}} -->
    <div class="wp-block-group header-box-middle has-thirdaccent-background-color has-background" style="border-top-left-radius:25px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:28px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:columns {"className":"menu-group","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0"},"blockGap":{"left":"0"}},"border":{"radius":{"topLeft":"0px","bottomLeft":"0px","topRight":"0px","bottomRight":"0px"}}}} -->
    <div class="wp-block-columns menu-group" style="border-top-left-radius:0px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:column {"verticalAlignment":"center","width":"25%","className":"header-logo","style":{"spacing":{"padding":{"left":"0","right":"0","top":"0px","bottom":"0px"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"border":{"radius":{"topRight":"0px","bottomLeft":"0px","bottomRight":"25px","topLeft":"25px"},"width":"2px","color":"#C5A059"}},"backgroundColor":"accent","textColor":"background"} -->
    <div class="wp-block-column is-vertically-aligned-center header-logo has-border-color has-background-color has-accent-background-color has-text-color has-background has-link-color" style="border-color:#C5A059;border-width:2px;border-top-left-radius:25px;border-top-right-radius:0px;border-bottom-left-radius:0px;border-bottom-right-radius:25px;padding-top:0px;padding-right:0;padding-bottom:0px;padding-left:0;flex-basis:25%"><!-- wp:site-title {"textAlign":"center","style":{"typography":{"textTransform":"capitalize","fontSize":"24px","lineHeight":"1.3","fontStyle":"italic","fontWeight":"700"},"spacing":{"padding":{"right":"var:preset|spacing|20","left":"var:preset|spacing|20","top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"lato"} /--></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"verticalAlignment":"center","width":"%","className":"header-inner-menu","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|50","right":"0"}}}} -->
    <div class="wp-block-column is-vertically-aligned-center header-inner-menu" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:var(--wp--preset--spacing--50)"><!-- wp:navigation {"customTextColor":"#333333","metadata":{"ignoredHookedBlocks":["woocommerce/customer-account","woocommerce/mini-cart"]},"className":"is-head-menu","style":{"typography":{"fontStyle":"italic","fontWeight":"400","textTransform":"capitalize"},"spacing":{"blockGap":"var:preset|spacing|20"}},"fontSize":"medium","fontFamily":"lato","layout":{"type":"flex","justifyContent":"left"}} -->
    <!-- wp:navigation-link {"label":"Home","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->
    
    <!-- wp:navigation-link {"label":"About Us","type":"","url":"#aboutus","kind":"custom","isTopLevelLink":true} /-->
    
    <!-- wp:navigation-link {"label":"Services","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->
    
    <!-- wp:navigation-link {"label":"Our Spaces","type":"","url":"#","kind":"custom","isTopLevelLink":true} /-->
    
    <!-- wp:navigation-link {"label":"Gallery","type":"","url":"#blog","kind":"custom","isTopLevelLink":true} /-->

    <!-- wp:navigation-link {"label":"Get Pro","type":"","url":"https://www.wpradiant.net/products/banquet-hall-wordpress-theme","kind":"custom","isTopLevelLink":true,"className":"getpro"} /-->
    <!-- /wp:navigation --></div>
    <!-- /wp:column -->
    
    <!-- wp:column {"verticalAlignment":"center","width":"170px","className":"header-button","style":{"spacing":{"padding":{"top":"0","bottom":"0","right":"var:preset|spacing|20"}}}} -->
    <div class="wp-block-column is-vertically-aligned-center header-button" style="padding-top:0;padding-right:var(--wp--preset--spacing--20);padding-bottom:0;flex-basis:170px"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
    <div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"secaccent","textColor":"accent","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontStyle":"italic","fontWeight":"600"},"border":{"radius":{"topLeft":"28px","bottomRight":"27px"},"width":"1px","color":"#4A1C40"},"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50","top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"fontSize":"small"} -->
    <div class="wp-block-button"><a class="wp-block-button__link has-accent-color has-secaccent-background-color has-text-color has-background has-link-color has-border-color has-small-font-size has-custom-font-size wp-element-button" style="border-color:#4A1C40;border-width:1px;border-top-left-radius:28px;border-bottom-right-radius:27px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50);font-style:italic;font-weight:600"> '. esc_html__('Contact Us','banquet-wedding-hall').'</a></div>
    <!-- /wp:button --></div>
    <!-- /wp:buttons --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group --></div>
    <!-- /wp:group -->',
    );