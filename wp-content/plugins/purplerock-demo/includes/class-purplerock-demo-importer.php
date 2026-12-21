<?php
/**
 * Demo content importer.
 *
 * @package PurpleRockDemo
 */

defined( 'ABSPATH' ) || exit;

/**
 * Creates the homepage content in English and Arabic. Every imported item is
 * marked with a key, so running the import twice updates items instead of
 * duplicating them.
 */
class Purplerock_Demo_Importer {

	private const META_KEY  = '_purplerock_demo_key';
	private const LANGUAGES = array( 'en', 'ar' );

	/**
	 * ACF field group of each content type.
	 */
	private const FIELD_GROUPS = array(
		'pr_service'     => 'group_purplerock_service',
		'pr_team'        => 'group_purplerock_team',
		'pr_case_study'  => 'group_purplerock_case',
		'pr_testimonial' => 'group_purplerock_testimonial',
	);

	/**
	 * Content per language, from the data folder.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private array $content = array();

	/**
	 * Attachment IDs, keyed by file name.
	 *
	 * @var array<string, int>
	 */
	private array $images = array();

	/**
	 * Runs the full import.
	 */
	public function run(): void {
		if ( function_exists( 'set_time_limit' ) ) {
			set_time_limit( 300 ); // Creating image sizes can be slow on shared hosting.
		}

		foreach ( self::LANGUAGES as $language ) {
			$this->content[ $language ] = wp_json_file_decode( dirname( __DIR__ ) . "/data/{$language}.json", array( 'associative' => true ) );
		}

		$this->configure_polylang();
		$this->import_images();
		$this->import_items();
		$this->import_posts();
		$this->import_homepage();
		$this->import_menus();
		$this->update_settings();

		flush_rewrite_rules();
	}

	/**
	 * Uses clean addresses: English at "/" and Arabic at "/ar/".
	 */
	private function configure_polylang(): void {
		PLL()->options['hide_default'] = true;
		PLL()->options['redirect_lang'] = true;
		PLL()->model->clean_languages_cache();
	}

	/**
	 * Copies the images to the media library.
	 */
	private function import_images(): void {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		foreach ( glob( dirname( __DIR__ ) . '/media/*.*' ) ?: array() as $path ) {
			$file = basename( $path );
			$name = pathinfo( $path, PATHINFO_FILENAME );
			$id   = $this->find( 'attachment', "image:{$name}" );

			if ( ! $id ) {
				// The upload moves the file, so work on a copy.
				$copy = wp_tempnam( $name );
				copy( $path, $copy );

				$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $copy ), 0, ucfirst( str_replace( '-', ' ', $name ) ) );

				if ( is_wp_error( $id ) ) {
					wp_delete_file( $copy );
					continue;
				}

				update_post_meta( $id, self::META_KEY, "image:{$name}" );
				update_post_meta( $id, '_wp_attachment_image_alt', $this->content['en']['image_alt'][ $name ] ?? '' );
			}

			$this->images[ $name ] = $id;
		}
	}

	/**
	 * Imports services, team, case studies, testimonials and clients.
	 */
	private function import_items(): void {
		foreach ( array_keys( $this->content['en']['items'] ) as $post_type ) {
			foreach ( array_keys( $this->content['en']['items'][ $post_type ] ) as $index ) {
				$ids = array();

				foreach ( self::LANGUAGES as $language ) {
					$item = $this->content[ $language ]['items'][ $post_type ][ $index ];
					$id   = $this->save_post(
						"{$language}:{$post_type}:{$index}",
						$language,
						array( 'post_type' => $post_type, 'post_title' => $item['title'], 'menu_order' => $index + 1 )
					);

					set_post_thumbnail( $id, $this->images[ $item['image'] ] ?? 0 );

					if ( isset( self::FIELD_GROUPS[ $post_type ] ) ) {
						$this->save_fields( self::FIELD_GROUPS[ $post_type ], $item, $id );
					}

					$ids[ $language ] = $id;
				}

				pll_save_post_translations( $ids );
			}
		}
	}

	/**
	 * Imports the news posts and their category.
	 */
	private function import_posts(): void {
		$categories = array();

		foreach ( self::LANGUAGES as $language ) {
			$slug = 'en' === $language ? 'insights' : 'insights-' . $language;
			$term = get_term_by( 'slug', $slug, 'category' );

			if ( ! $term ) {
				$created = wp_insert_term( $this->content[ $language ]['category'], 'category', array( 'slug' => $slug ) );
				$term    = is_wp_error( $created ) ? null : get_term( $created['term_id'] );
			}

			if ( $term instanceof WP_Term ) {
				pll_set_term_language( $term->term_id, $language );
				$categories[ $language ] = $term->term_id;
			}
		}

		pll_save_term_translations( $categories );

		foreach ( array_keys( $this->content['en']['posts'] ) as $index ) {
			$ids = array();

			foreach ( self::LANGUAGES as $language ) {
				$post = $this->content[ $language ]['posts'][ $index ];
				$date = gmdate( 'Y-m-d H:i:s', time() - ( $index + 1 ) * DAY_IN_SECONDS );
				$id   = $this->save_post(
					"{$language}:post:{$index}",
					$language,
					array(
						'post_type'     => 'post',
						'post_title'    => $post['title'],
						'post_name'     => sanitize_title( $this->content['en']['posts'][ $index ]['title'] ) . ( 'en' === $language ? '' : "-{$language}" ),
						'post_excerpt'  => $post['excerpt'],
						'post_content'  => $this->content[ $language ]['post_content'],
						'post_date_gmt' => $date,
						'post_date'     => get_date_from_gmt( $date ),
					)
				);

				if ( isset( $categories[ $language ] ) ) {
					wp_set_post_categories( $id, array( $categories[ $language ] ) );
				}

				$ids[ $language ] = $id;
			}

			pll_save_post_translations( $ids );
		}
	}

	/**
	 * Creates the homepage in both languages and makes it the front page.
	 */
	private function import_homepage(): void {
		$ids = array();

		foreach ( self::LANGUAGES as $language ) {
			$id = $this->save_post(
				"{$language}:page:home",
				$language,
				array(
					'post_type'  => 'page',
					'post_title' => $this->content[ $language ]['home_title'],
					'post_name'  => 'en' === $language ? 'home' : "home-{$language}",
				)
			);

			update_post_meta( $id, '_wp_page_template', 'page-templates/home.php' );
			$ids[ $language ] = $id;
		}

		pll_save_post_translations( $ids );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['en'] );
		PLL()->model->clean_languages_cache(); // Polylang stores each language's homepage address.

		foreach ( $ids as $language => $id ) {
			$sections = $this->content[ $language ]['sections'];

			// The header button is on every page, so it needs a full address.
			$sections['header']['link']['url'] = $this->page_url( $sections['header']['link']['url'], $language );

			$this->save_fields( 'group_purplerock_home', $sections, $id );
			$this->save_seo( $this->content[ $language ]['seo'], $id );
		}
	}

	/**
	 * Saves the title, description and share image in Yoast SEO's fields.
	 *
	 * @param array{title: string, metadesc: string, image: string} $seo     SEO content.
	 * @param int                                                   $post_id Post ID.
	 */
	private function save_seo( array $seo, int $post_id ): void {
		$image_id = (int) $this->resolve_images( $seo['image'] );

		update_post_meta( $post_id, '_yoast_wpseo_title', $seo['title'] );
		update_post_meta( $post_id, '_yoast_wpseo_metadesc', $seo['metadesc'] );
		update_post_meta( $post_id, '_yoast_wpseo_opengraph-image-id', $image_id );
		update_post_meta( $post_id, '_yoast_wpseo_opengraph-image', (string) wp_get_attachment_url( $image_id ) );
	}

	/**
	 * Creates the menus and assigns them to the theme locations.
	 */
	private function import_menus(): void {
		$locations = array();

		foreach ( self::LANGUAGES as $language ) {
			foreach ( $this->content[ $language ]['menus'] as $location => $items ) {
				$name = sprintf( 'Purple Rock %s (%s)', $location, strtoupper( $language ) );
				$menu = wp_get_nav_menu_object( $name );

				if ( $menu ) {
					wp_delete_nav_menu( $menu );
				}

				$menu_id = wp_create_nav_menu( $name );

				if ( is_wp_error( $menu_id ) ) {
					continue;
				}

				$this->add_menu_items( $menu_id, $items, $language );

				$locations[ $location ][ $language ] = $menu_id;
			}
		}

		set_theme_mod( 'nav_menu_locations', array_map( static fn( array $menus ): int => $menus['en'], $locations ) );

		// Polylang keeps the menu of each language in its own settings.
		$all_menus                     = (array) PLL()->options['nav_menus'];
		$all_menus[ get_stylesheet() ] = $locations;
		PLL()->options['nav_menus']    = $all_menus;
	}

	/**
	 * Adds items to a menu, including one level of children.
	 *
	 * @param int                              $menu_id   Menu ID.
	 * @param array<int, array<string, mixed>> $items     Items to add.
	 * @param string                           $language  Language code.
	 * @param int                              $parent_id Parent item ID.
	 */
	private function add_menu_items( int $menu_id, array $items, string $language, int $parent_id = 0 ): void {
		foreach ( $items as $item ) {
			$item_id = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $item['title'],
					'menu-item-url'       => $this->page_url( $item['url'], $language ),
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $parent_id,
				)
			);

			if ( ! is_wp_error( $item_id ) && ! empty( $item['children'] ) ) {
				$this->add_menu_items( $menu_id, $item['children'], $language, $item_id );
			}
		}
	}

	/**
	 * Updates the site title and tagline, with the Arabic tagline in Polylang.
	 */
	private function update_settings(): void {
		update_option( 'blogname', 'Purple Rock' );
		update_option( 'blogdescription', $this->content['en']['tagline'] );

		$language = PLL()->model->get_language( 'ar' );

		if ( $language && class_exists( 'PLL_MO' ) ) {
			$strings = new PLL_MO();
			$strings->import_from_db( $language );
			$strings->add_entry( $strings->make_entry( $this->content['en']['tagline'], $this->content['ar']['tagline'] ) );
			$strings->export_to_db( $language );
		}
	}

	/**
	 * Creates or updates a post and sets its language.
	 *
	 * @param string               $key      Import key.
	 * @param string               $language Language code.
	 * @param array<string, mixed> $data     Post data.
	 */
	private function save_post( string $key, string $language, array $data ): int {
		$id = wp_insert_post(
			wp_slash(
				$data + array(
					'ID'          => $this->find( $data['post_type'], $key ),
					'post_status' => 'publish',
					'meta_input'  => array( self::META_KEY => $key ),
				)
			)
		);

		pll_set_post_language( $id, $language );

		return $id;
	}

	/**
	 * Saves ACF values by field name.
	 *
	 * @param string               $group_key ACF field group key.
	 * @param array<string, mixed> $values    Values keyed by field name.
	 * @param int                  $post_id   Post ID.
	 */
	private function save_fields( string $group_key, array $values, int $post_id ): void {
		foreach ( acf_get_fields( $group_key ) as $field ) {
			if ( isset( $values[ $field['name'] ] ) ) {
				update_field( $field['key'], $this->resolve_images( $values[ $field['name'] ] ), $post_id );
			}
		}
	}

	/**
	 * Replaces "@image-name" with the ID of the imported image.
	 *
	 * @param mixed $value Field value.
	 * @return mixed
	 */
	private function resolve_images( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( $this, 'resolve_images' ), $value );
		}

		return is_string( $value ) && str_starts_with( $value, '@' ) ? ( $this->images[ substr( $value, 1 ) ] ?? '' ) : $value;
	}

	/**
	 * Turns "#section" into a link to that section of the homepage.
	 *
	 * @param string $url      Address from the data file.
	 * @param string $language Language code.
	 */
	private function page_url( string $url, string $language ): string {
		return preg_match( '/^#.+/', $url ) ? pll_home_url( $language ) . $url : $url;
	}

	/**
	 * Finds an item from an earlier import.
	 *
	 * @param string $post_type Post type.
	 * @param string $key       Import key.
	 */
	private function find( string $post_type, string $key ): int {
		$ids = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'lang'           => '',
				'meta_key'       => self::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One-off import.
				'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- One-off import.
			)
		);

		return (int) ( $ids[0] ?? 0 );
	}
}
