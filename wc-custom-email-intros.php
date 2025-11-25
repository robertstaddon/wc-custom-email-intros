// Add custom field to the Processing Order email settings
add_filter('woocommerce_settings_api_form_fields_customer_processing_order', function ( $settings ) {
    $new_settings = array();
    
    foreach ($settings as $key => $setting) {
        $new_settings[$key] = $setting;
        
        // Insert our custom field after the heading field
        if ($key === 'heading') {
            $new_settings['before_order_table'] = array(
                'title'       => __('Before order table', 'woocommerce'),
                'type'        => 'textarea',
                'description' => __('HTML content to display before the order table. Supports HTML.', 'woocommerce'),
                'placeholder' => '',
                'default'     => '',
                'desc_tip'    => true,
				'css'         => 'width: 400px;'
            );
        }
    }
    
    return $new_settings;
});

// Display the custom content in the email
add_action('woocommerce_email_before_order_table', function ($order, $sent_to_admin, $plain_text, $email) {
    // Only display for the Customer Processing Order email
    if (!is_a($email, 'WC_Email_Customer_Processing_Order')) {
        return;
    }
    
    // Get the saved content
    $before_order_content = $email->get_option('before_order_table');
    
    // Display the content if it exists
    if (!empty($before_order_content)) {
        echo wp_kses_post(wpautop($before_order_content));
    }
}, 10, 4);