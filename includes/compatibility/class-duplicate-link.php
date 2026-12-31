<?php
namespace SidcraftPageBuilder\Compatibility;

use SidcraftPageBuilder\Settings\GlobalSettings;
use SidcraftPageBuilder\Document\Documents;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A "Duplicate" link in the post list and on the edit screen (Settings > General > Duplicate link).
 *
 * The copy gets the content, the Sidcraft Page Builder design, the featured image, the terms and the other custom fields.
 * Which roles may use it, the status of the copy and a title suffix are settings.
 */
class DuplicateLink {
	const ACTION = 'sidsyn_duplicate';

	private static $booted = false;

	public static function init() {
		if ( self::$booted || ! is_admin() ) {
			return;
		}
		self::$booted = true;
		add_filter( 'post_row_actions', array( self::class, 'row_action' ), 10, 2 );
		add_filter( 'page_row_actions', array( self::class, 'row_action' ), 10, 2 );
		add_action( 'post_submitbox_misc_actions', array( self::class, 'classic_box' ) );
		add_action( 'enqueue_block_editor_assets', array( self::class, 'block_editor_link' ) );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
		add_action( 'admin_notices', array( self::class, 'notice' ) );
	}

	/** @return array<string,mixed> */
	private static function settings() {
		$g = class_exists( GlobalSettings::class ) ? GlobalSettings::get() : array();
		return array(
			'enabled' => ! isset( $g['duplicate_enabled'] ) || ! empty( $g['duplicate_enabled'] ),
			'roles'   => isset( $g['duplicate_roles'] ) && is_array( $g['duplicate_roles'] ) ? $g['duplicate_roles'] : array( 'administrator', 'editor' ),
			'status'  => isset( $g['duplicate_status'] ) ? (string) $g['duplicate_status'] : 'draft',
			'suffix'  => isset( $g['duplicate_suffix'] ) ? (string) $g['duplicate_suffix'] : '(Copy)',
		);
	}

	/** May the current user duplicate this post? */
	public static function can_duplicate( $post ) {
		$post = get_post( $post );
		if ( ! $post || in_array( $post->post_type, array( 'attachment', 'revision', 'nav_menu_item' ), true ) || ! is_user_logged_in() ) {
			return false;
		}
		$s = self::settings();
		if ( ! $s['enabled'] ) {
			return false;
		}
		$type = get_post_type_object( $post->post_type );
		if ( ! $type || empty( $type->show_ui ) ) {
			return false;
		}
		$user = wp_get_current_user();
		$ok   = current_user_can( 'manage_options' ) || (bool) array_intersect( (array) $user->roles, (array) $s['roles'] );
		return $ok && current_user_can( 'edit_post', $post->ID ) && current_user_can( $type->cap->create_posts );
	}

	public static function url( $post_id ) {
		return wp_nonce_url( admin_url( 'admin-post.php?action=' . self::ACTION . '&post=' . (int) $post_id ), self::ACTION . '_' . (int) $post_id );
	}

	public static function row_action( $actions, $post ) {
		if ( is_array( $actions ) && self::can_duplicate( $post ) ) {
			$actions['sidsyn_duplicate'] = '<a href="' . esc_url( self::url( $post->ID ) ) . '">' . esc_html__( 'Duplicate', 'sidcraft-page-builder' ) . '</a>';
		}
		return $actions;
	}

	/** Classic editor: a line in the Publish box. */
	public static function classic_box( $post = null ) {
		$post = $post ? $post : get_post();
		if ( $post && 'auto-draft' !== $post->post_status && self::can_duplicate( $post ) ) {
			echo '<div class="misc-pub-section"><a href="' . esc_url( self::url( $post->ID ) ) . '">' . esc_html__( 'Duplicate', 'sidcraft-page-builder' ) . '</a></div>';
		}
	}

	/** Block editor: a link in the status panel of the sidebar. */
	public static function block_editor_link() {
		$post = get_post();
		if ( ! $post || 'auto-draft' === $post->post_status || ! self::can_duplicate( $post ) ) {
			return;
		}
		wp_register_script( 'sidcraft-page-builder-duplicate', false, array( 'wp-plugins', 'wp-editor', 'wp-element', 'wp-i18n' ), defined( 'SIDCRAFT_PAGE_BUILDER_VERSION' ) ? SIDCRAFT_PAGE_BUILDER_VERSION : false, true );
		$cfg = wp_json_encode( array( 'url' => self::url( $post->ID ), 'label' => __( 'Duplicate', 'sidcraft-page-builder' ) ) );
		wp_add_inline_script(
			'sidcraft-page-builder-duplicate',
			'(function(p,e,c){var S=(p.editor&&p.editor.PluginPostStatusInfo)||(p.editPost&&p.editPost.PluginPostStatusInfo);if(!S||!wp.plugins)return;wp.plugins.registerPlugin("sidcraft-page-builder-duplicate",{render:function(){return e.createElement(S,null,e.createElement("a",{href:c.url,style:{textDecoration:"none"}},c.label))}})})(wp,wp.element,' . $cfg . ');'
		);
		wp_enqueue_script( 'sidcraft-page-builder-duplicate' );
	}

	/** admin-post.php?action=sidsyn_duplicate&post=ID */
	public static function handle() {
		$id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- checked on the next line.
		check_admin_referer( self::ACTION . '_' . $id );
		if ( ! $id || ! self::can_duplicate( $id ) ) {
			wp_die( esc_html__( 'You are not allowed to duplicate this item.', 'sidcraft-page-builder' ), '', array( 'response' => 403 ) );
		}
		$new = self::duplicate( $id );
		if ( is_wp_error( $new ) ) {
			wp_die( esc_html( $new->get_error_message() ), '', array( 'response' => 500 ) );
		}
		$type = get_post_type( $id );
		$list = 'post' === $type ? admin_url( 'edit.php' ) : add_query_arg( 'post_type', $type, admin_url( 'edit.php' ) );
		wp_safe_redirect( add_query_arg( 'sidsyn_duplicated', (int) $new, $list ) );
		exit;
	}

	/**
	 * Create the copy.
	 *
	 * @param int $id Original post ID.
	 * @return int|\WP_Error New post ID.
	 */
	public static function duplicate( $id ) {
		$orig = get_post( absint( $id ) );
		if ( ! $orig ) {
			return new \WP_Error( 'sidsyn_dup_missing', __( 'The original item was not found.', 'sidcraft-page-builder' ) );
		}
		$s      = self::settings();
		$type   = get_post_type_object( $orig->post_type );
		$status = 'same' === $s['status'] ? $orig->post_status : $s['status'];
		if ( ! in_array( $status, array( 'draft', 'pending', 'private', 'publish', 'future' ), true ) ) {
			$status = 'draft';
		}
		if ( in_array( $status, array( 'publish', 'future' ), true ) && $type && ! current_user_can( $type->cap->publish_posts ) ) {
			$status = 'draft';
		}
		if ( 'private' === $status && $type && ! current_user_can( $type->cap->publish_posts ) ) {
			$status = 'draft';
		}
		$title  = $orig->post_title;
		$suffix = trim( (string) $s['suffix'] );
		if ( '' !== $suffix ) {
			$title = trim( $title . ' ' . $suffix );
		}
		$args = array(
			'post_type'      => $orig->post_type,
			'post_title'     => $title,
			'post_content'   => $orig->post_content,
			'post_excerpt'   => $orig->post_excerpt,
			'post_status'    => $status,
			'post_author'    => get_current_user_id(),
			'post_parent'    => $orig->post_parent,
			'menu_order'     => $orig->menu_order,
			'comment_status' => $orig->comment_status,
			'ping_status'    => $orig->ping_status,
			'post_password'  => $orig->post_password,
		);
		if ( 'future' === $status ) {
			$args['post_date']     = $orig->post_date;
			$args['post_date_gmt'] = $orig->post_date_gmt;
		}
		$new = wp_insert_post( wp_slash( $args ), true );
		if ( is_wp_error( $new ) || ! $new ) {
			return is_wp_error( $new ) ? $new : new \WP_Error( 'sidsyn_dup_failed', __( 'The copy could not be created.', 'sidcraft-page-builder' ) );
		}

		foreach ( get_object_taxonomies( $orig->post_type ) as $tax ) {
			$ids = wp_get_object_terms( $orig->ID, $tax, array( 'fields' => 'ids' ) );
			if ( ! is_wp_error( $ids ) ) {
				wp_set_object_terms( $new, $ids, $tax );
			}
		}

		$skip = array( '_edit_lock', '_edit_last', '_wp_old_slug', '_wp_trash_meta_status', '_wp_trash_meta_time', '_wp_desired_post_slug', '_pingme', '_encloseme' );
		foreach ( get_post_custom( $orig->ID ) as $key => $values ) {
			if ( in_array( $key, $skip, true ) || 0 === strpos( (string) $key, '_sidsyn_' ) || ( class_exists( Meta::class ) && ( Meta::is_ours( $key ) || Meta::is_ephemeral( $key ) ) ) ) {
				continue; // the Sidcraft Page Builder keys are copied by Duplicate::copy() below.
			}
			foreach ( (array) $values as $value ) {
				add_post_meta( $new, wp_slash( $key ), wp_slash( maybe_unserialize( $value ) ) );
			}
		}
		if ( class_exists( Duplicate::class ) ) {
			Duplicate::copy( $orig->ID, $new );
		}

		/**
		 * Fires after the Duplicate link made a copy.
		 *
		 * @param int      $new  New post ID.
		 * @param \WP_Post $orig The original post.
		 */
		do_action( 'sidcraft_page_builder_post_duplicated', $new, $orig );
		return (int) $new;
	}

	public static function notice() {
		if ( empty( $_GET['sidsyn_duplicated'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
			return;
		}
		$id = absint( wp_unslash( $_GET['sidsyn_duplicated'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $id || ! current_user_can( 'edit_post', $id ) ) {
			return;
		}
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Duplicated.', 'sidcraft-page-builder' ) . ' <a href="' . esc_url( get_edit_post_link( $id, 'raw' ) ) . '">' . esc_html__( 'Edit the copy', 'sidcraft-page-builder' ) . '</a></p></div>';
	}
}
