<?php
/**
 * Example daily WP-Cron job.
 *
 * Shows implementing Registrable directly when no specialised abstract fits
 * and you just need to wire a few hooks from one class.
 *
 * @package Project_Name\Features
 */

declare( strict_types = 1 );

namespace Project_Name\Features\Modules\Cron;

use Project_Name\Features\Vendor\rtCamp\WPPrimitives\Contracts\Interfaces\Registrable;

/**
 * Class - ExampleCronJob
 *
 * Schedules {@see HOOK} on `init` and runs cleanup work on each tick. Call
 * {@see self::unschedule()} from the deactivation hook.
 */
final class ExampleCronJob implements Registrable {

	/**
	 * Hook name fired by WP-Cron on each tick.
	 */
	public const HOOK = 'project_name_features_daily_cleanup';

	/**
	 * Recurrence: a registered WP-Cron schedule such as 'hourly', 'twicedaily',
	 * 'daily' or 'weekly'.
	 */
	public const RECURRENCE = 'daily';

	/**
	 * {@inheritDoc}
	 */
	public function register_hooks(): void {
		add_action( 'init', [ $this, 'maybe_schedule' ] );
		add_action( self::HOOK, [ $this, 'run' ] );
	}

	/**
	 * Schedule the recurring event if it isn't already.
	 */
	public function maybe_schedule(): void {
		if ( wp_next_scheduled( self::HOOK ) ) {
			return;
		}

		wp_schedule_event( time(), self::RECURRENCE, self::HOOK );
	}

	/**
	 * Cron job body. Replace with the project's own cleanup, sync or reporting work.
	 */
	public function run(): void {
		delete_transient( 'project_name_features_daily_cache' );
	}

	/**
	 * Unschedule the event.
	 *
	 * Called on deactivation so no cron entry is left pointing at a missing callback.
	 */
	public static function unschedule(): void {
		wp_clear_scheduled_hook( self::HOOK );
	}
}
