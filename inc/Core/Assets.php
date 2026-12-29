<?php
/**
 * Enqueue plugin assets: styles, scripts, and blocks.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Core;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\AssetLoader;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;
use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Shareable;

/**
 * Class - Assets
 */
final class Assets extends AssetLoader implements Registrable, Shareable {

	/**
	 * Asset handle prefix, read by AssetLoader::handle().
	 */
	public const HANDLE_PREFIX = 'project-name-features-';

	/**
	 * Static blocks to register, by directory name under assets/build/blocks/.
	 *
	 * Dynamic blocks register themselves through AbstractBlock subclasses.
	 */
	private const STATIC_BLOCKS = [
		// wp:example:blocks
		'example-block',
		'example-block-interactive',
		// wp:example:blocks:end
	];

	/**
	 * Constructor.
	 *
	 * @param string $env_file Path to the .env.local file read for HMR and BrowserSync settings.
	 */
	public function __construct( private readonly string $env_file = PROJECT_NAME_FEATURES_PATH . '.env.local' ) {
		parent::__construct(
			(string) PROJECT_NAME_FEATURES_PATH,
			(string) PROJECT_NAME_FEATURES_URL,
			'assets/build'
		);
	}

	/**
	 * Whether Tailwind CSS is enabled. Checked at enqueue time so themes and
	 * plugins that load later can still filter it.
	 */
	private function is_tailwind_enabled(): bool {
		return (bool) apply_filters( 'project_name_features_tailwind_enabled', PROJECT_NAME_FEATURES_ENABLE_TAILWIND );
	}

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'register_blocks' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'register_admin_assets' ] );
		add_action( 'enqueue_block_editor_assets', [ $this, 'register_editor_assets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_module_scripts' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_browser_sync' ] );
	}

	/**
	 * Enqueue the BrowserSync client script for local live reload.
	 *
	 * Runs only in the `local` environment, with HMR on and DISABLE_BS off.
	 * Define PROJECT_NAME_FEATURES_BROWSER_SYNC_URL to override the client URL
	 * (for remote or proxied setups).
	 */
	public function enqueue_browser_sync(): void {
		if ( 'local' !== wp_get_environment_type() || ! $this->is_hmr_enabled() || $this->is_browser_sync_disabled() ) {
			return;
		}

		if ( defined( 'PROJECT_NAME_FEATURES_BROWSER_SYNC_URL' ) ) {
			$bs_url = PROJECT_NAME_FEATURES_BROWSER_SYNC_URL;
		} else {
			$scheme = is_ssl() ? 'https' : 'http';
			$host   = wp_parse_url( home_url(), PHP_URL_HOST );
			$host   = $host ? $host : 'localhost';
			$port   = $this->get_browser_sync_port();
			$bs_url = "{$scheme}://{$host}:{$port}/browser-sync/browser-sync-client.js";
		}

		wp_enqueue_script( $this->handle( 'browser-sync' ), $bs_url, [], PROJECT_NAME_FEATURES_VERSION, true );
	}

	/**
	 * Read the BrowserSync port from BS_PORT in .env.local, which webpack also
	 * reads. Falls back to 3003 when it is missing or not a valid port.
	 *
	 * @return int BrowserSync port.
	 */
	private function get_browser_sync_port(): int {
		$default = 3003;
		$value   = $this->get_env_value( 'BS_PORT' );

		if ( null !== $value && preg_match( '/^\d+$/', $value ) ) {
			$port = (int) $value;

			if ( $port >= 1 && $port <= 65535 ) {
				return $port;
			}
		}

		return $default;
	}

	/**
	 * Whether HMR (BrowserSync live reload) is enabled via ENABLE_HMR in .env.local.
	 *
	 * Webpack reads the same switch. On when the key is absent; `0`, `false`,
	 * `no` and `off` turn it off.
	 *
	 * @return bool True when HMR is enabled.
	 */
	private function is_hmr_enabled(): bool {
		$value = $this->get_env_value( 'ENABLE_HMR' );

		if ( null === $value ) {
			return true;
		}

		return ! in_array( strtolower( $value ), [ '0', 'false', 'no', 'off' ], true );
	}

	/**
	 * Whether BrowserSync is disabled via DISABLE_BS in .env.local (`1`, `true`,
	 * `yes` or `on`).
	 *
	 * This only skips the client script; webpack still starts the server.
	 *
	 * @return bool True when BrowserSync should be disabled.
	 */
	private function is_browser_sync_disabled(): bool {
		$value = $this->get_env_value( 'DISABLE_BS' );

		if ( null === $value ) {
			return false;
		}

		return in_array( strtolower( $value ), [ '1', 'true', 'yes', 'on' ], true );
	}

	/**
	 * Read a key from .env.local, without surrounding quotes. Local development only.
	 *
	 * @param string $key Environment variable name to read.
	 *
	 * @return string|null The value, or null when not found.
	 */
	private function get_env_value( string $key ): ?string {
		if ( ! is_readable( $this->env_file ) ) {
			return null;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents, WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsUnknown -- Local dev only; reading a small project file, not remote.
		$contents = file_get_contents( $this->env_file );

		if ( false === $contents ) {
			return null;
		}

		if ( preg_match( '/^\s*' . preg_quote( $key, '/' ) . '\s*=\s*(.*)$/m', $contents, $matches ) ) {
			return trim( $matches[1], " \t\"'" );
		}

		return null;
	}

	/**
	 * Register static blocks.
	 */
	public function register_blocks(): void {
		$blocks_dir = $this->base_dir . 'assets/build/blocks/';

		foreach ( self::STATIC_BLOCKS as $block ) {
			$dir = $blocks_dir . $block;
			if ( is_dir( $dir ) ) {
				register_block_type( $dir );
			}
		}
	}

	/**
	 * Register assets for the frontend.
	 */
	public function register_assets(): void {
		$this->register_translated_script( $this->handle( 'frontend' ), 'js/main' );
		$this->register_style( $this->handle( 'frontend' ), 'css/main' );

		wp_enqueue_script( $this->handle( 'frontend' ) );
		wp_enqueue_style( $this->handle( 'frontend' ) );

		if ( $this->is_tailwind_enabled() ) {
			$this->register_style( $this->handle( 'tailwind' ), 'css/tailwind' );
			wp_enqueue_style( $this->handle( 'tailwind' ) );
		}
	}

	/**
	 * Register assets for the admin.
	 */
	public function register_admin_assets(): void {
		$this->register_translated_script( $this->handle( 'admin' ), 'js/admin' );
		$this->register_style( $this->handle( 'admin' ), 'css/admin' );
	}

	/**
	 * Register assets for the block editor.
	 *
	 * Webpack only builds the editor entry once `src/js/editor.js` or
	 * `src/css/editor.scss` exists, so register only what was built.
	 */
	public function register_editor_assets(): void {
		if ( $this->has_asset( 'js/editor', 'js' ) ) {
			$this->register_translated_script( $this->handle( 'editor' ), 'js/editor' );
		}

		if ( $this->has_asset( 'css/editor', 'css' ) ) {
			$this->register_style( $this->handle( 'editor' ), 'css/editor' );
		}
	}

	/**
	 * Register interactive block module scripts.
	 */
	public function register_module_scripts(): void {
		if ( $this->register_script_module( '@project-name-features/module', 'js/modules/module', [ '@wordpress/interactivity' ] ) ) {
			wp_enqueue_script_module( '@project-name-features/module' );
		}
	}

	/**
	 * Register a classic script and point it at the plugin's JS translations.
	 *
	 * Translations are only set when the script depends on wp-i18n, so a script
	 * without strings doesn't pull in wp-i18n. Block scripts don't need this:
	 * register_block_type() takes the textdomain from block.json, and WordPress
	 * 6.9+ finds the JSON files in the path load_plugin_textdomain() registers.
	 *
	 * @param non-empty-string $handle   Script handle.
	 * @param string           $filename Asset path relative to assets/build, without the extension.
	 *
	 * @return bool Whether the script was registered.
	 */
	private function register_translated_script( string $handle, string $filename ): bool {
		if ( ! $this->register_script( $handle, $filename ) ) {
			return false;
		}

		$script = wp_scripts()->query( $handle );

		if ( $script instanceof \_WP_Dependency && in_array( 'wp-i18n', $script->deps, true ) ) {
			wp_set_script_translations( $handle, 'project-name-features', $this->base_dir . 'languages' );
		}

		return true;
	}
}
