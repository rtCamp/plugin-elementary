<?php
/**
 * Example Settings Page: Plugin Options.
 *
 * A declarative settings page on AbstractSettingsPage. Every option is defined
 * once in get_fields(), so adding a field means adding an entry there. Copy this
 * class as a starting point for a settings page.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules\Settings;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Abstracts\AbstractSettingsPage;

/**
 * Class ExampleSettingsPage
 */
final class ExampleSettingsPage extends AbstractSettingsPage {

	/**
	 * Option name prefix.
	 */
	private const PREFIX = 'project_name_features_';

	/**
	 * Settings section ID.
	 */
	private const SECTION = 'project_name_features_main_section';

	/**
	 * {@inheritDoc}
	 */
	public static function get_slug(): string {
		return 'project-name-features';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_page_title(): string {
		return __( 'Project Name Features', 'project-name-features' );
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_menu_title(): string {
		return __( 'Project Name Features', 'project-name-features' );
	}

	/**
	 * Every field on this page: register_setting() args plus the UI-only
	 * `label` and `description`.
	 *
	 * @return array<string, array{
	 *   label: string,
	 *   description?: string,
	 *   type: string,
	 *   default: mixed,
	 *   sanitize_callback?: callable|string,
	 *   show_in_rest?: bool|array<string, mixed>,
	 * }>
	 */
	protected function get_fields(): array {
		return [
			self::PREFIX . 'example_text' => [
				'label'             => __( 'Example Text', 'project-name-features' ),
				'description'       => __( 'A demo text field saved as a WordPress option.', 'project-name-features' ),
				'type'              => 'string',
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
				'show_in_rest'      => true,
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	protected function get_settings(): array {
		$settings = [];

		foreach ( $this->get_fields() as $name => $field ) {
			unset( $field['label'], $field['description'] );
			$settings[ $name ] = $field;
		}

		return $settings;
	}

	/**
	 * {@inheritDoc}
	 */
	public function register_settings(): void {
		parent::register_settings();

		if ( ! is_admin() ) {
			return;
		}

		add_settings_section(
			self::SECTION,
			__( 'Plugin Options', 'project-name-features' ),
			[ $this, 'render_section' ],
			self::get_slug()
		);

		foreach ( $this->get_fields() as $name => $field ) {
			add_settings_field(
				$name,
				$field['label'],
				[ $this, 'render_field' ],
				self::get_slug(),
				self::SECTION,
				[
					'name'        => $name,
					'default'     => $field['default'] ?? '',
					'description' => $field['description'] ?? '',
					'label_for'   => $name,
				]
			);
		}
	}

	/**
	 * Optional section blurb shown above the fields.
	 */
	public function render_section(): void {
		echo '<p>' . esc_html__( 'Plugin-wide options exposed to the editor and front-end.', 'project-name-features' ) . '</p>';
	}

	/**
	 * Render a single text input. For other input types (checkbox, select),
	 * branch on a `type` arg here.
	 *
	 * @param array<string, mixed> $args Field args passed via add_settings_field().
	 */
	public function render_field( array $args ): void {
		$name  = $args['name'];
		$value = get_option( $name, $args['default'] );

		printf(
			'<input type="text" id="%1$s" name="%1$s" value="%2$s" class="regular-text" />',
			esc_attr( $name ),
			esc_attr( (string) $value )
		);

		if ( '' !== $args['description'] ) {
			printf( ' <p class="description">%s</p>', esc_html( $args['description'] ) );
		}
	}

	/**
	 * {@inheritDoc}
	 */
	public function render(): void {
		?>
		<div class="wrap">
			<h1><?php echo esc_html( $this->get_page_title() ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( self::get_slug() );
				do_settings_sections( self::get_slug() );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
