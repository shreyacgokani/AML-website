<?php
/**
 * Ananta Motors — Vehicle Specifications (Meta Box)
 * Fields match the product-page specs list. Make / Fuel / Transmission /
 * Body type use the existing taxonomies as dropdowns.
 */

defined('ABSPATH') || exit;

add_filter('rwmb_meta_boxes', function ($meta_boxes) {

    $meta_boxes[] = [
        'id'         => 'ananta_vehicle_specs',
        'title'      => 'Vehicle Specifications',
        'post_types' => ['product'],
        'context'    => 'normal',
        'priority'   => 'high',
        'fields'     => [

            [
                'type' => 'heading',
                'name' => 'Identity',
            ],
            [
                'id'         => '_ananta_make_tax',
                'name'       => 'Make',
                'type'       => 'taxonomy',
                'taxonomy'   => 'car_make',
                'field_type' => 'select_advanced',
                'placeholder'=> 'Select make…',
                'multiple'   => false,
                'columns'    => 6,
            ],
            [
                'id'          => '_ananta_model',
                'name'        => 'Model',
                'type'        => 'text',
                'placeholder' => 'e.g. A-Class, 3 Series, Golf',
                'columns'     => 6,
            ],
            [
                'id'          => '_ananta_reg_year',
                'name'        => 'Year',
                'type'        => 'number',
                'placeholder' => 'e.g. 2021',
                'min'         => 1990,
                'max'         => 2035,
                'step'        => 1,
                'columns'     => 4,
            ],
            [
                'id'          => '_ananta_plate_id',
                'name'        => 'Reg',
                'type'        => 'text',
                'placeholder' => 'e.g. 73 Plate or AB12 CDE',
                'columns'     => 4,
            ],
            [
                'id'          => '_ananta_mileage',
                'name'        => 'Mileage (miles)',
                'type'        => 'number',
                'placeholder' => 'e.g. 25000',
                'min'         => 0,
                'step'        => 1,
                'columns'     => 4,
            ],

            [
                'type' => 'heading',
                'name' => 'Vehicle details',
            ],
            [
                'id'         => '_ananta_fuel_tax',
                'name'       => 'Fuel',
                'type'       => 'taxonomy',
                'taxonomy'   => 'fuel_type',
                'field_type' => 'select',
                'placeholder'=> 'Select…',
                'multiple'   => false,
                'columns'    => 4,
            ],
            [
                'id'         => '_ananta_transmission_tax',
                'name'       => 'Transmission',
                'type'       => 'taxonomy',
                'taxonomy'   => 'transmission_type',
                'field_type' => 'select',
                'placeholder'=> 'Select…',
                'multiple'   => false,
                'columns'    => 4,
            ],
            [
                'id'         => '_ananta_body_tax',
                'name'       => 'Body type',
                'type'       => 'taxonomy',
                'taxonomy'   => 'body_type',
                'field_type' => 'select',
                'placeholder'=> 'Select…',
                'multiple'   => false,
                'columns'    => 4,
            ],
            [
                'id'          => '_ananta_engine_size',
                'name'        => 'Engine size',
                'type'        => 'text',
                'placeholder' => 'e.g. 2.0L',
                'columns'     => 4,
            ],
            [
                'id'          => '_ananta_colour',
                'name'        => 'Colour',
                'type'        => 'text',
                'placeholder' => 'e.g. Obsidian Black Metallic',
                'columns'     => 4,
            ],
            [
                'id'          => '_ananta_prev_keepers',
                'name'        => 'Number of keepers',
                'type'        => 'number',
                'placeholder' => 'e.g. 1',
                'min'         => 0,
                'step'        => 1,
                'columns'     => 4,
            ],

            [
                'type' => 'heading',
                'name' => 'History & compliance (UK)',
            ],
            [
                'id'      => '_ananta_ulez',
                'name'    => 'ULEZ',
                'type'    => 'select',
                'options' => [
                    ''  => 'Select…',
                    '1' => 'Yes',
                    '0' => 'No',
                ],
                'columns' => 4,
            ],
            [
                'id'         => '_ananta_mot_expiry',
                'name'       => 'MOT expiry',
                'type'       => 'date',
                'js_options' => [
                    'dateFormat' => 'dd/mm/yy',
                ],
                'columns'    => 4,
            ],
            [
                'id'      => '_ananta_service_history',
                'name'    => 'Service History',
                'type'    => 'select',
                'options' => [
                    ''        => 'Select…',
                    'Full'    => 'Full',
                    'Partial' => 'Partial',
                    'None'    => 'None',
                ],
                'columns' => 4,
            ],
            [
                'id'      => '_ananta_hpi_clear',
                'name'    => 'HPI',
                'type'    => 'select',
                'options' => [
                    ''  => 'Select…',
                    '1' => 'Clear',
                    '0' => 'Not clear',
                ],
                'columns' => 4,
            ],
            [
                'id'      => '_ananta_v5c_present',
                'name'    => 'V5C',
                'type'    => 'select',
                'options' => [
                    ''  => 'Select…',
                    '1' => 'Present',
                    '0' => 'Not present',
                ],
                'columns' => 4,
            ],

            [
                'type' => 'heading',
                'name' => 'Highlight badges (optional)',
                'desc' => 'Shown on car cards. Leave blank if not needed.',
            ],
            [
                'id'          => '_ananta_highlights',
                'name'        => 'Highlights',
                'type'        => 'text',
                'placeholder' => 'e.g. 1 Keeper, Full Service History',
                'clone'       => true,
                'sort_clone'  => true,
                'add_button'  => '+ Add highlight',
                'max_clone'   => 5,
            ],
        ],
    ];

    $meta_boxes[] = [
        'id'         => 'ananta_360_view',
        'title'      => '360° View Images',
        'post_types' => ['product'],
        'context'    => 'normal',
        'priority'   => 'high',
        'fields'     => [
            [
                'type' => 'custom_html',
                'std'  => '<p style="color:#666;font-size:13px;">Optional. Upload 24–36 evenly spaced photos around the vehicle. Order = display order.</p>',
            ],
            [
                'id'               => '_ananta_360_images',
                'name'             => '360° image sequence',
                'type'             => 'image_advanced',
                'max_file_uploads' => 36,
                'force_delete'     => false,
                'max_status'       => true,
                'image_size'       => 'medium',
            ],
        ],
    ];

    return $meta_boxes;
});
