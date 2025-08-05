<?php
/**
 * Plugin Name:       GL Ele Post Excerpt Tag
 * Plugin URI:        https://greenlifeit.com/
 * Description:       A Elementor Tag to Show excerpt for posts.
 * Version:           1.0.0
 * Author:            Asiqur Rahman
 * Author URI:        https://asique.net/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gl-ele-post-excerpt-tag
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'elementor/dynamic_tags/register_tags', function ( $dynamic_tags ) {
	class GL_Post_Excerpt extends \Elementor\Core\DynamicTags\Tag {
		public function get_name() {
			return 'gl-post-excerpt';
		}
		
		public function get_title() {
			return __( 'GL Post Excerpt', 'elementor-pro' );
		}
		
		public function get_group() {
			return [ 'post' ];
		}
		
		public function get_categories() {
			return [ 'text' ];
		}
		
		protected function _register_controls() {
			$this->add_control(
				'excerpt_length',
				[
					'label' => __( 'Length', 'elementor' ),
					'type'  => \Elementor\Controls_Manager::NUMBER,
				]
			);
		}
		
		public function render() {
			$length = $this->get_settings( 'excerpt_length' );
			
			if ( empty( $length ) ) {
				$length = 30;
			}
			
			$excerpt = get_the_excerpt();
			
			echo wp_trim_words( $excerpt, $length );
		}
	}
	
	// Finally register the tag
	$dynamic_tags->register_tag( 'GL_Post_Excerpt' );
} );