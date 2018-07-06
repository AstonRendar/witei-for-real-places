<?php

/**
 * Created by PhpStorm.
 * User: enriquel
 * Date: 22/11/2017
 * Time: 15:27
 */

include '/var/www/clients/client4/web7/web/wp-config.php';
//include '../../../wp-includes/functions.php';
//include '../../../wp-includes/post.php';
//   https://witei.com/pro/interconnection/web/312e63cb307e4371/

ini_set('max_execution_time', 1200);

//$xml = simplexml_load_file('https://witei.com/pro/interconnection/web/312e63cb307e4371/');
$xml = simplexml_load_file('https://witei.com/pro/interconnection/xml/312e63cb307e4371/');

if (count($xml) > 0) {
    $my_posts = get_posts(array('post_type' => 'property', 'numberposts' => 100000));
    foreach ($my_posts as $my_post) {

        $my_post->post_status = 'pending';
        wp_update_post($my_post);
    }
}

/* For each <character> node, we echo a separate <name>. */
foreach ($xml->property as $property) {


    $rd_args = array(
        'post_type' => 'property',
        'post_status' => 'pending',
        'meta_query' => array(
            array(
                'key' => 'REAL_HOMES_property_id',
                'value' => (string)$property->id
            )
        )
    );

    $rd_query = new WP_Query($rd_args);

    //echo '<br/>' . $property->title . '<br/>';
    $postarr = array(
        'ID' => ($rd_query->post->ID > 0) ? $rd_query->post->ID : '0',
        'post_author' => '1',
        'post_date' => (string)$property->date,
        'post_date_gmt' => (string)$property->date,
        'post_content' => (string)$property->desc->es,
        //'post_content_filtered' => '',
        'post_title' => (string)$property->title,
        //'post_excerpt' => '',
        'post_status' => 'publish',
        'post_type' => 'property',
        'comment_status' => 'closed',
        'ping_status' => 'closed',
        //'post_password' => '',
        //'post_name'  => '0',
        //'to_ping' => '',
        //'pinged' => '',
        'post_modified' => (string)$property->date,
        'post_modified_gmt' => (string)$property->date,
        'post_parent' => '0',
        'menu_order' => '0',
        //'post_mime_type' => '',
        //'guid' => '',
        //'post_category' => array(),
        //'tags_input' => array(),
        //'tax_input' => array(),
        'meta_input' => array(
            //'_vc_post_settings' => '',
            //'_edit_last' => '',
            //'_edit_lock' => '',
            'slide_template' => 'default',
            'REAL_HOMES_property_price' => (string)$property->price,
            'REAL_HOMES_property_bedrooms' => (string)$property->beds,
            'REAL_HOMES_property_bathrooms' => (string)$property->baths,
            //'REAL_HOMES_property_garage' => '',
            'REAL_HOMES_property_location' => (string)$property->location->latitude . ',' . (string)$property->location->longitude . ',15',
            //'inspiry_floor_plans' => '',
            'REAL_HOMES_agent_display_option' => 'agent_info',
            'REAL_HOMES_agents' => '84',
            'REAL_HOMES_featured' => '1',
            //'REAL_HOMES_add_in_slider' => 'yes',
            //'_thumbnail_id' => '',
            'REAL_HOMES_property_address' => (string)$property->location_detail . ' ' . (string)$property->town . ', ' . (string)$property->province,
            'REAL_HOMES_property_size' => (string)$property->surface_area->built,
            'REAL_HOMES_property_size_postfix' => 'm2',
            'REAL_HOMES_additional_details' => maybe_serialize(array(
                'Superficie total' => (string)$property->surface_area->plot,
                'Certificado Emisiones' => (string)$property->energy_rating->emissions
            )),
            'REAL_HOMES_property_id' => (string)$property->id,
            'REAL_HOMES_property_price_postfix' => (string)$property->price_freq == 'sale' ? '' : getTransPriceFreq((string)$property->price_freq),
            //'REAL_HOMES_property_images' => '',
            //'REAL_HOMES_property_images' => '',
            //'REAL_HOMES_property_images' => '',
            //'REAL_HOMES_property_images' => '',
            //'REAL_HOMES_property_images' => '',
            //'REAL_HOMES_slider_image' => '',
            //'REAL_HOMES_page_banner_image' => '',
        )
    );

    $post_id = wp_insert_post($postarr, false);

    $terms = array((string)$property->type);
    wp_set_object_terms($post_id, $terms, 'property-type');

    if ((string)$property->price_freq == 'sale') {
        $terms = array('Venta');
    } else {
        $terms = array('Alquiler');
    }

    wp_set_object_terms($post_id, $terms, 'property-status');

    wp_set_object_terms($post_id, (array)$property->features->feature, 'property-feature');

    $terms = array((string)$property->town);
    wp_set_object_terms($post_id, $terms, 'property-city');


    /*
     * * imagenes* */

    $key = 0;

    foreach ($property->images->image as $image) {

        // $filename should be the path to a file in the upload directory.
        $filename = '/var/www/clients/client4/web7/web/wp-content/uploads/witei/' . basename($image->url);

        //echo $key . ' => ' . $image->url . ' <b>Existe:</b> ' . file_exists($filename) . '<br/>';
        if (!file_exists($filename)) {

            //echo $key . ' => ' . $image->url . '<br/>';

            file_put_contents($filename, fopen($image->url, 'r'));

            // Check the type of file. We'll use this as the 'post_mime_type'.
            $filetype = wp_check_filetype(basename($filename), null);

            // Get the path to the upload directory.
            $wp_upload_dir = wp_upload_dir();

            $attachment = array(
                'guid' => $wp_upload_dir['url'] . '/' . basename($filename),
                'post_mime_type' => $filetype['type'],
                'post_title' => preg_replace('/\.[^.]+$/', '', basename($filename)),
                'post_content' => '',
                'post_status' => 'inherit'
            );

            $attach_id = wp_insert_attachment($attachment, $filename, $post_id);
            add_post_meta($post_id, 'REAL_HOMES_property_images', $attach_id);

            if ($key == 0) {
                add_post_meta($post_id, 'REAL_HOMES_slider_image', $attach_id);
                add_post_meta($post_id, 'REAL_HOMES_page_banner_image', $attach_id);
            }

            // Make sure that this file is included, as wp_generate_attachment_metadata() depends on it.
            require_once(ABSPATH . 'wp-admin/includes/image.php');

            // Generate the metadata for the attachment, and update the database record.
            $attach_data = wp_generate_attachment_metadata($attach_id, $filename);
            wp_update_attachment_metadata($attach_id, $attach_data);

            if ($key == 0) {
                set_post_thumbnail($post_id, $attach_id);
            }
        }
        $key++;
    }
}


function getTransPriceFreq($price_freq)
{
    $string = '';
    if ($price_freq == 'month') {
        $string = 'mensual';
    }
    return $string;
}

echo count($xml->property);
echo '<br/>Hecho';
