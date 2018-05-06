<?php // Register Settings

if (!defined('ABSPATH')) exit;

function disable_gutenberg_get_options() {
	
	global $DisableGutenberg;
	
	$default = $DisableGutenberg->options();
	
	return get_option('disable_gutenberg_options', $default);
	
}

function disable_gutenberg_register_settings() {
	
	// register_setting( $option_group, $option_name, $sanitize_callback );
	register_setting('disable_gutenberg_options', 'disable_gutenberg_options', 'disable_gutenberg_validate_options');
	
	// add_settings_section( $id, $title, $callback, $page ); 
	add_settings_section('settings_1', 'Complete Disable',       'disable_gutenberg_settings_section_1', 'disable_gutenberg_options');
	add_settings_section('settings_2', 'Disable for User Roles', 'disable_gutenberg_settings_section_2', 'disable_gutenberg_options');
	add_settings_section('settings_3', 'Disable for Post Types', 'disable_gutenberg_settings_section_3', 'disable_gutenberg_options');
	add_settings_section('settings_4', 'More Tools',             'disable_gutenberg_settings_section_4', 'disable_gutenberg_options');
	
	// add_settings_field( $id, $title, $callback, $page, $section, $args );
	add_settings_field('disable-all', __('Complete Disable', 'disable-gutenberg'), 'disable_gutenberg_callback_checkbox', 'disable_gutenberg_options', 'settings_1', array('id' => 'disable-all', 'label' => esc_html__('Disable Gutenberg everywhere', 'disable-gutenberg')));
	
	foreach(disable_gutenberg_get_user_roles() as $type) {
		
		extract($type); // name label
		
		add_settings_field('user-role_'. $name, esc_html__('Disable for', 'disable-gutenberg') .' '. $label, 'disable_gutenberg_callback_checkbox', 'disable_gutenberg_options', 'settings_2', array('id' => 'user-role_'. $name, 'label' => esc_html__('User Role =', 'disable-gutenberg') .' '. $name));
		
	}
	
	foreach(disable_gutenberg_get_post_types() as $type) {
		
		extract($type); // name label
		
		add_settings_field('post-type_'. $name, esc_html__('Disable for', 'disable-gutenberg') .' '. $label, 'disable_gutenberg_callback_checkbox', 'disable_gutenberg_options', 'settings_3', array('id' => 'post-type_'. $name, 'label' => esc_html__('Post Type =', 'disable-gutenberg') .' '. $name));
		
	}
	
	add_settings_field('disable-nag',   __('Disable Nag',    'disable-gutenberg'), 'disable_gutenberg_callback_checkbox', 'disable_gutenberg_options', 'settings_4', array('id' => 'disable-nag',   'label' => esc_html__('Disable "Try Gutenberg" nag',        'disable-gutenberg')));
	add_settings_field('hide-menu',     __('Hide Menu Item', 'disable-gutenberg'), 'disable_gutenberg_callback_checkbox', 'disable_gutenberg_options', 'settings_4', array('id' => 'hide-menu',     'label' => esc_html__('Hide this plugin&rsquo;s menu item', 'disable-gutenberg')));
	add_settings_field('reset_options', __('Reset Options',  'disable-gutenberg'), 'disable_gutenberg_callback_reset',    'disable_gutenberg_options', 'settings_4', array('id' => 'reset_options', 'label' => esc_html__('Restore default plugin options',     'disable-gutenberg')));
	
}

function disable_gutenberg_validate_options($input) {
	
	$types = disable_gutenberg_get_post_types();
	
	foreach ($types as $type) {
		
		extract($type); // name label
		
		if (is_array($input) && in_array($name, $input)) {
			
			if (!isset($input['post-type_'. $name])) $input['post-type_'. $name] = null;
			$input['post-type_'. $name] = ($input['post-type_'. $name] == 1 ? 1 : 0);
			
		}
		
	}
	
	$roles = disable_gutenberg_get_user_roles();
	
	foreach ($roles as $type) {
		
		extract($type); // name label
		
		if (is_array($input) && in_array($name, $input)) {
			
			if (!isset($input['user-role_'. $name])) $input['user-role_'. $name] = null;
			$input['user-role_'. $name] = ($input['user-role_'. $name] == 1 ? 1 : 0);
			
		}
		
	}
	
	if (!isset($input['disable-all'])) $input['disable-all'] = null;
	$input['disable-all'] = ($input['disable-all'] == 1 ? 1 : 0);
	
	if (!isset($input['disable-nag'])) $input['disable-nag'] = null;
	$input['disable-nag'] = ($input['disable-nag'] == 1 ? 1 : 0);
	
	if (!isset($input['hide-menu'])) $input['hide-menu'] = null;
	$input['hide-menu'] = ($input['hide-menu'] == 1 ? 1 : 0);
	
	return $input;
	
}

function disable_gutenberg_settings_section_1() {
	
	echo '<p class="g7g-display">'. esc_html__('Enable this setting to completely disable Gutenberg on all post types (and use Classic Editor instead). Or, disable this setting to display more options.', 'disable-gutenberg') .'</p>';
	
}

function disable_gutenberg_settings_section_2() {
	
	echo '<p>'. esc_html__('Select the user roles for which Gutenberg should be disabled. Note that the "Complete Disable" setting must be disabled for these options to work.', 'disable-gutenberg') .'</p>';
	
}

function disable_gutenberg_settings_section_3() {
	
	echo '<p>'. esc_html__('Select the post types for which Gutenberg should be disabled. Note that the "Complete Disable" setting must be disabled for these options to work.', 'disable-gutenberg') .'</p>';
	
}

function disable_gutenberg_settings_section_4() {
	
	echo '<p class="g7g-display">'. esc_html__('Additional tools and options for handling Gutenberg.', 'disable-gutenberg') .'</p>';
	
}

function disable_gutenberg_callback_text($args) {
	
	$options = disable_gutenberg_get_options();
	
	$id    = isset($args['id'])    ? $args['id']    : '';
	$label = isset($args['label']) ? $args['label'] : '';
	$value = isset($options[$id])  ? $options[$id]  : '';
	
	$name = 'disable_gutenberg_options['. $id .']';
	
	echo '<input id="'. esc_attr($name) .'" name="'. esc_attr($name) .'" type="text" size="40" class="regular-text" value="'. esc_attr($value) .'">';
	echo '<label for="'. esc_attr($name) .'">'. esc_html($label) .'</label>';
	
}

function disable_gutenberg_callback_textarea($args) {
	
	$options = disable_gutenberg_get_options();
	
	$allowed_tags = wp_kses_allowed_html('post');
	
	$id    = isset($args['id'])    ? $args['id']    : '';
	$label = isset($args['label']) ? $args['label'] : '';
	$value = isset($options[$id])  ? $options[$id]  : '';
	
	$name = 'disable_gutenberg_options['. $id .']';
	
	echo '<textarea id="'. esc_attr($name) .'" name="'. esc_attr($name) .'" rows="3" cols="50" class="large-text code">'. wp_kses(stripslashes_deep($value), $allowed_tags) .'</textarea>';
	echo '<label for="'. esc_attr($name) .'">'. esc_html($label) .'</label>';
	
}

function disable_gutenberg_callback_checkbox($args) {
	
	$options = disable_gutenberg_get_options();
	
	$id    = isset($args['id'])    ? $args['id']    : '';
	$label = isset($args['label']) ? $args['label'] : '';
	$value = isset($options[$id])  ? $options[$id]  : '';
	
	$name = 'disable_gutenberg_options['. $id .']';
	
	echo '<input id="'. esc_attr($name) .'" name="'. esc_attr($name) .'" type="checkbox" '. checked($value, 1, false) .' value="1"> ';
	echo '<label for="'. esc_attr($name) .'" class="inline-block">'. esc_html($label) .'</label>';
	
}

function disable_gutenberg_callback_reset($args) {
	
	$nonce = wp_create_nonce('disable_gutenberg_reset_options');
	
	$href  = add_query_arg(array('reset-options-verify' => $nonce), admin_url('options-general.php?page=disable-gutenberg'));
	
	$label = isset($args['label']) ? $args['label'] : esc_html__('Restore default plugin options', 'disable-gutenberg');
	
	echo '<a class="disable-gutenberg-reset-options" href="'. esc_url($href) .'">'. esc_html($label) .'</a>';
	
}
