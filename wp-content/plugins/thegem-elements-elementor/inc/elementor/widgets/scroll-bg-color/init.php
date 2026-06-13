<?php

use Elementor\Controls_Manager;

class TheGem_Scroll_BG_Color {

	private static $instance = null;


	public static function instance() {
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;

	}

	public function __construct() {

		if (!defined('THEGEM_ELEMENTOR_SCROLL_BG_COLOR_DIR')) {
			define('THEGEM_ELEMENTOR_SCROLL_BG_COLOR_DIR', rtrim(__DIR__, ' /\\'));
		}

		if (!defined('THEGEM_ELEMENTOR_SCROLL_BG_COLOR_URL')) {
			define('THEGEM_ELEMENTOR_SCROLL_BG_COLOR_URL', rtrim(plugin_dir_url(__FILE__), ' /\\'));
		}

		add_action('elementor/element/container/thegem_background_options/before_section_end', array($this, 'after_section_end'), 10, 2);
		add_action('elementor/element/section/thegem_background_options/before_section_end', array($this, 'after_section_end'), 10, 2);
		add_action('wp_enqueue_scripts', array($this, 'register_scripts'), 6);
		add_action('elementor/frontend/before_enqueue_scripts', array($this, 'enqueue_scripts'), 9);
		add_filter('elementor/element/is_dynamic_content', array($this, 'is_dynamic_content'), 10, 3);
		add_action( 'elementor/frontend/container/before_render', array( $this, 'section_before_render' ) );
		add_action( 'elementor/frontend/section/before_render', array( $this, 'section_before_render' ) );
	}

	public function after_section_end($obj, $args) {

		$obj->add_control(
			'thegem_scroll_bg_heading',
			[
				'label' => __('Scroll Color Transition', 'thegem'),
				'type' => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_active',
			[
				'label' => __('Scroll Color Transition', 'thegem'),
				'type' => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'label_on' => __('On', 'thegem'),
				'label_off' => __('Off', 'thegem'),
				'default' => '',
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_color',
			[
				'label' => esc_html__('Enter Viewport Color', 'thegem'),
				'type' => Controls_Manager::COLOR,
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
				],
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_text',
			[
				'label' => esc_html__('Enter Text Color', 'thegem'),
				'type' => Controls_Manager::COLOR,
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
				],
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_hero',
			[
				'label' => __('Is Hero Container', 'thegem'),
				'type' => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'label_on' => __('On', 'thegem'),
				'label_off' => __('Off', 'thegem'),
				'default' => '',
				'selectors' => [
					'.block-content:not(.thegem-scroll-bg-activated)' => 'background-color: {{thegem_scroll_bg_color.VALUE}}; color: {{thegem_scroll_bg_text.VALUE}}; --thegem-scroll-bg-text-color: {{thegem_scroll_bg_text.VALUE}};',
				],
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
				],
				'description' => __('Use if this is the hero for smooth transition to the next container', 'thegem'),
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_effect',
			[
				'label' => esc_html__('Transition Effect', 'thegem'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'fade' => esc_html__('Fade', 'thegem'),
					'wipe' => esc_html__('Wipe', 'thegem'),
				],
				'default' => 'fade',
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
				],
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_wipe_dir',
			[
				'label' => esc_html__('Wipe Direction', 'thegem'),
				'type' => Controls_Manager::SELECT,
				'options' => [
					'left' => esc_html__('Left → Right', 'thegem'),
					'right' => esc_html__('Right → Left', 'thegem'),
				],
				'default' => 'left',
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
					'thegem_scroll_bg_effect' => 'wipe',
				],
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_duration',
			[
				'label' => esc_html__('Transition Duration', 'thegem'),
				'type' => Controls_Manager::NUMBER,
				'default' => 500,
				'min' => 0,
				'step' => 50,
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
				],
				'frontend_available' => true,
			]
		);

		$obj->add_control(
			'thegem_scroll_bg_function',
			[
				'label' => __('Transition Timing Function', 'thegem'),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'thegem_scroll_bg_active' => 'yes',
				],
				'description' => sprintf(__('(Please refer to this %s)', 'thegem'), '<a href="https://www.w3schools.com/cssref/css3_pr_animation-timing-function.asp" target="_blank">article</a>'),
				'frontend_available' => true,
			]
		);

	}

	public function register_scripts() {
		wp_register_style('thegem-container-scroll-bg-color', THEGEM_ELEMENTOR_SCROLL_BG_COLOR_URL . '/assets/css/scroll-bg-color.css');
		wp_register_script('thegem-container-scroll-bg-color', THEGEM_ELEMENTOR_SCROLL_BG_COLOR_URL . '/assets/js/scroll-bg-color.js', array('jquery'), null, true);
	}

	public function enqueue_scripts() {
		wp_register_style('thegem-container-scroll-bg-color', THEGEM_ELEMENTOR_SCROLL_BG_COLOR_URL . '/assets/css/scroll-bg-color.css');
		wp_register_script('thegem-container-scroll-bg-color', THEGEM_ELEMENTOR_SCROLL_BG_COLOR_URL . '/assets/js/scroll-bg-color.js', array('jquery'), null, true);
		if (\Elementor\Plugin::$instance->preview->is_preview_mode()) {
			wp_enqueue_style('thegem-container-scroll-bg-color');
			wp_enqueue_script('thegem-container-scroll-bg-color');
		}
	}

	public function is_dynamic_content($status, $raw_data, $obj) {
		$data = $obj->get_data();
		$type = isset($data['elType']) ? $data['elType'] : 'section';
		$settings = $raw_data['settings'];
		if ('section' === $type || 'container' === $type) {
			if (isset($settings['thegem_scroll_bg_active']) && $settings['thegem_scroll_bg_active'] == 'yes') {
				$status = true;
			}
		}
		return $status;
	}

	public function section_before_render( $element ) {

		if ( 'section' === $element->get_name() || 'container' === $element->get_name() ) {

			$settings = $element->get_settings_for_display();
			if (!empty($settings['thegem_scroll_bg_active']) && $settings['thegem_scroll_bg_active'] == 'yes') {
				wp_enqueue_style('thegem-container-scroll-bg-color');
				wp_enqueue_script('thegem-container-scroll-bg-color');
				$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg', 1);

				if (!empty($settings['thegem_scroll_bg_color'])) {
					$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg-color', $settings['thegem_scroll_bg_color']);
				}

				if (!empty($settings['thegem_scroll_bg_text'])) {
					$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg-text', $settings['thegem_scroll_bg_text']);
				}

				if (!empty($settings['thegem_scroll_bg_effect'])) {
					$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg-effect', $settings['thegem_scroll_bg_effect']);
					if (!empty($settings['thegem_scroll_bg_wipe_dir'])) {
						$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg-wipe-dir', $settings['thegem_scroll_bg_wipe_dir']);
					}
				}

				if (!empty($settings['thegem_scroll_bg_duration'])) {
					$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg-duration', $settings['thegem_scroll_bg_duration']);
				}

				if (!empty($settings['thegem_scroll_bg_function'])) {
					$element->add_render_attribute( '_wrapper', 'data-thegem-scroll-bg-function', $settings['thegem_scroll_bg_function']);
				}

				if (!empty($settings['thegem_scroll_bg_hero'])) {
					$element->add_render_attribute( '_wrapper', 'class', 'thegem-scroll-bg-hero');
				}

			}

		}
	}

}

TheGem_Scroll_BG_Color::instance();