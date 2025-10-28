<?php
class Dmpc_Dynamic_Menu_Product_Categories
{
    private $options;
    private $cache_group = 'dmpc_cache';
    private $cache_expiration = 3600; // 1 hour

    public function __construct()
    {
        $this->options = get_option('dmpc_option_name');
        wp_cache_add_non_persistent_groups($this->cache_group);
    }


    public function run()
    {
        add_action('admin_menu', array($this, 'dmpc_add_plugin_page'));
        add_action('admin_init', array($this, 'dmpc_page_init'));
        add_action('init', array($this, 'dmpc_register_hooks'));
        add_action('admin_init', array($this, 'dmpc_handle_import_categories'));
    }

    /**
     * Handle the import of all existing categories
     */
    public function dmpc_handle_import_categories()
    {
        if (!isset($_POST['dmpc_import_categories']) || 
            !isset($_POST['dmpc_import_nonce']) || 
            !wp_verify_nonce($_POST['dmpc_import_nonce'], 'dmpc_import_categories')) {
            return;
        }

        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have sufficient permissions to perform this action.', 'dynamic-menu-product-categories'));
        }

        if (!isset($this->options['menu_name']) || empty($this->options['menu_name'])) {
            add_settings_error(
                'dmpc_messages',
                'dmpc_no_menu',
                esc_html__('Please select at least one menu first.', 'dynamic-menu-product-categories'),
                'error'
            );
            return;
        }

        // Get all product categories
        $args = array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'orderby'    => 'name',
            'parent'     => 0
        );

        $top_level_categories = get_terms($args);

        if (is_wp_error($top_level_categories)) {
            add_settings_error(
                'dmpc_messages',
                'dmpc_error',
                esc_html__('Error fetching categories. Please try again.', 'dynamic-menu-product-categories'),
                'error'
            );
            return;
        }

        $success = true;
        foreach ($this->options['menu_name'] as $menu_slug) {
            $menu = wp_get_nav_menu_object($menu_slug);
            if (!$menu) continue;

            foreach ($top_level_categories as $category) {
                $this->dmpc_add_category_to_menu($category, $menu->term_id, 0);
                
                // Add child categories
                $this->dmpc_add_child_categories($category->term_id, $menu->term_id);
            }
        }

        if ($success) {
            add_settings_error(
                'dmpc_messages',
                'dmpc_success',
                esc_html__('All categories have been successfully imported to the selected menus.', 'dynamic-menu-product-categories'),
                'success'
            );
        }
    }

    /**
     * Recursively add child categories
     */
    private function dmpc_add_child_categories($parent_id, $menu_id)
    {
        $args = array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'parent'     => $parent_id
        );

        $child_categories = get_terms($args);

        if (is_wp_error($child_categories) || empty($child_categories)) {
            return;
        }

        foreach ($child_categories as $child) {
            // Find parent menu item
            $parent_menu_item = $this->dmpc_find_menu_item_by_category_id($menu_id, $parent_id);
            
            if ($parent_menu_item) {
                $this->dmpc_add_category_to_menu($child, $menu_id, $parent_menu_item->ID);
                
                // Recursively add children
                $this->dmpc_add_child_categories($child->term_id, $menu_id);
            }
        }
    }

    /**
     * Add a single category to menu
     */
    private function dmpc_add_category_to_menu($category, $menu_id, $parent_menu_item_id = 0)
    {
        // Check if category already exists in menu
        if ($this->dmpc_find_menu_item_by_category_id($menu_id, $category->term_id)) {
            return;
        }

        $menu_item_data = array(
            'menu-item-title'     => esc_html($category->name),
            'menu-item-object-id' => intval($category->term_id),
            'menu-item-object'    => 'product_cat',
            'menu-item-type'      => 'taxonomy',
            'menu-item-status'    => 'publish',
            'menu-item-parent-id' => intval($parent_menu_item_id)
        );

        return wp_update_nav_menu_item($menu_id, 0, $menu_item_data);
    }

    /**
     * Find a menu item by category ID
     */
    private function dmpc_find_menu_item_by_category_id($menu_id, $category_id)
    {
        $menu_items = wp_get_nav_menu_items($menu_id);
        if (!$menu_items) return false;

        foreach ($menu_items as $item) {
            if ($item->object === 'product_cat' && intval($item->object_id) === intval($category_id)) {
                return $item;
            }
        }

        return false;
    }

    public function dmpc_add_plugin_page()
    {
        add_options_page(
            esc_html__('Dynamic Menu Product Categories Settings', 'dynamic-menu-product-categories'),
            esc_html__('Dynamic Menu Categories', 'dynamic-menu-product-categories'),
            'manage_options',
            'dynamic-menu-product-categories-admin',
            array($this, 'dmpc_create_admin_page')
        );
    }


    public function dmpc_create_admin_page()
    {
?>
        <div class="wrap">
            <h2><?php esc_html_e('Select the menus to display categories', 'dynamic-menu-product-categories'); ?></h2>
            <form method="post" action="options.php">
                <?php
                settings_fields('dmpc_option_group');
                do_settings_sections('dynamic-menu-product-categories-admin');
                wp_nonce_field('dmpc_save_settings', 'dmpc_nonce');
                submit_button();
                ?>
            </form>
            <hr />
            <h3><?php esc_html_e('Import All Categories', 'dynamic-menu-product-categories'); ?></h3>
            <p><?php esc_html_e('Click the button below to import all existing product categories to the selected menus. This will maintain the category hierarchy.', 'dynamic-menu-product-categories'); ?></p>
            <form method="post" action="">
                <?php wp_nonce_field('dmpc_import_categories', 'dmpc_import_nonce'); ?>
                <input type="submit" name="dmpc_import_categories" class="button button-primary" value="<?php esc_attr_e('Import All Categories', 'dynamic-menu-product-categories'); ?>" />
            </form>
        </div>
<?php
    }

    public function dmpc_page_init()
    {
        register_setting('dmpc_option_group', 'dmpc_option_name', array($this, 'dmpc_sanitize'));

        add_settings_section(
            'dmpc_setting_section',
            esc_html__('Settings', 'dynamic-menu-product-categories'),
            array($this, 'dmpc_print_section_info'),
            'dynamic-menu-product-categories-admin'
        );

        add_settings_field(
            'menu_name',
            esc_html__('Menu Name', 'dynamic-menu-product-categories'),
            array($this, 'dmpc_menu_name_callback'),
            'dynamic-menu-product-categories-admin',
            'dmpc_setting_section'
        );
    }

    public function dmpc_sanitize($input)
    {
        $new_input = array();
        if (isset($input['menu_name']) && is_array($input['menu_name'])) {
            $new_input['menu_name'] = array_map('sanitize_text_field', $input['menu_name']);
        }
        return $new_input;
    }


    public function dmpc_print_section_info()
    {
        echo esc_html__('Select the menus to update WooCommerce product categories automatically:', 'dynamic-menu-product-categories');
    }


    public function dmpc_menu_name_callback()
    {
        $menus = wp_get_nav_menus();
        $selected_menus = isset($this->options['menu_name']) ? $this->options['menu_name'] : array();

        echo '<select id="menu_name" name="dmpc_option_name[menu_name][]" multiple="multiple" style="height: auto; width: 50%;">';
        foreach ($menus as $menu) {
            $selected = in_array($menu->slug, $selected_menus) ? 'selected="selected"' : '';
            echo '<option value="' . esc_attr($menu->slug) . '" ' . esc_attr($selected) . '>' . esc_html($menu->name) . '</option>';
        }
        echo '</select>';
    }


    public function dmpc_register_hooks()
    {
        add_action('create_product_cat', array($this, 'dmpc_update_menu_on_term_change'), 10, 2);
        add_action('edited_product_cat', array($this, 'dmpc_update_menu_on_term_change'), 10, 2);
        add_action('delete_product_cat', array($this, 'dmpc_update_menu_on_term_change'), 10, 2);
    }


    public function dmpc_update_menu_on_term_change($term_id, $tt_id)
    {
        if (!isset($this->options['menu_name']) || empty($this->options['menu_name'])) return;
        
        // Clear cache for this term
        $cache_key = 'dmpc_term_' . $term_id;
        wp_cache_delete($cache_key, $this->cache_group);

        // Add rate limiting to prevent DoS
        $transient_key = 'dmpc_update_lock_' . $term_id;
        if (get_transient($transient_key)) {
            return;
        }
        set_transient($transient_key, true, 5); // 5 seconds lockout

        foreach ($this->options['menu_name'] as $menu_slug) {
            $menu = wp_get_nav_menu_object($menu_slug);
            if (!$menu) continue;

            $menu_items = wp_get_nav_menu_items($menu->term_id);
            $category = get_term($term_id, 'product_cat');
            if (is_wp_error($category)) continue;

            $parent_menu_item_id = 0;
            if ($category->parent > 0) {
                $parent_category = get_term($category->parent, 'product_cat');
                if (is_wp_error($parent_category)) continue;

                foreach ($menu_items as $item) {
                    if ($item->object_id == $parent_category->term_id && $item->type == 'taxonomy' && $item->object == 'product_cat') {
                        $parent_menu_item_id = intval($item->ID);
                        break;
                    }
                }
            }

            $existing_item_id = 0;
            foreach ($menu_items as $item) {
                if ($item->object_id == $category->term_id && $item->type == 'taxonomy' && $item->object == 'product_cat') {
                    $existing_item_id = intval($item->ID);
                    break;
                }
            }

            if ('delete_product_cat' === current_action()) {
                if ($existing_item_id) {
                    wp_delete_post($existing_item_id, true);
                }
            } else {
                $menu_item_data = array(
                    'menu-item-title'     => esc_html($category->name),
                    'menu-item-object-id' => intval($category->term_id),
                    'menu-item-object'    => 'product_cat',
                    'menu-item-type'      => 'taxonomy',
                    'menu-item-status'    => 'publish',
                    'menu-item-parent-id' => intval($parent_menu_item_id)
                );

                if ($existing_item_id) {
                    wp_update_nav_menu_item($menu->term_id, $existing_item_id, $menu_item_data);
                } else {
                    wp_update_nav_menu_item($menu->term_id, 0, $menu_item_data);
                }
            }
        }
    }
}
