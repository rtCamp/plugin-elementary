<?php
/**
 * Example shortcode.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules\Shortcodes;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Abstracts\AbstractShortcode;

/**
 * Class - ExampleShortcode
 *
 * Usage: [project_name_example title="Hello" count="5"]
 */
final class ExampleShortcode extends AbstractShortcode {

	/**
	 * {@inheritDoc}
	 */
	public static function get_tag(): string {
		return 'project_name_example';
	}

	/**
	 * {@inheritDoc}
	 */
	protected function default_atts(): array {
		return [
			'title' => '',
			'count' => 5,
		];
	}

	/**
	 * {@inheritDoc}
	 *
	 * @param array<string, mixed> $atts    Shortcode attributes.
	 * @param string|null          $content Shortcode inner content.
	 *
	 * @return string Rendered shortcode output.
	 */
	protected function render( array $atts, ?string $content ): string {
		$title = isset( $atts['title'] ) && is_string( $atts['title'] ) ? sanitize_text_field( $atts['title'] ) : '';
		$count = isset( $atts['count'] ) ? absint( $atts['count'] ) : 0;

		ob_start();
		?>
		<div class="project-name-example-shortcode">
			<?php if ( '' !== $title ) : ?>
				<h2><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<p>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %d: number of items */
						_n( 'Showing %d example item.', 'Showing %d example items.', $count, 'project-name-features' ),
						$count
					)
				);
				?>
			</p>
			<?php if ( null !== $content && '' !== $content ) : ?>
				<div class="project-name-example-shortcode__content">
					<?php echo wp_kses_post( $content ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return (string) ob_get_clean();
	}
}
