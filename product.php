<?php
/**
 * HIB Countdown settings and behavior.
 *
 * @package HIB_Essentials
 */

namespace HIB\Essentials\HibCountdown;

defined( 'ABSPATH' ) || exit;

/**
 * Order timer units from largest to smallest.
 *
 * @return array Duration in seconds and singular and plural labels for each unit.
 */
function units(): array {
	return array(
		'weeks'   => array( 604800, __( 'Week', 'hib-countdown' ), __( 'Weeks', 'hib-countdown' ) ),
		'days'    => array( 86400, __( 'Day', 'hib-countdown' ), __( 'Days', 'hib-countdown' ) ),
		'hours'   => array( 3600, __( 'Hour', 'hib-countdown' ), __( 'Hours', 'hib-countdown' ) ),
		'minutes' => array( 60, __( 'Minute', 'hib-countdown' ), __( 'Minutes', 'hib-countdown' ) ),
		'seconds' => array( 1, __( 'Second', 'hib-countdown' ), __( 'Seconds', 'hib-countdown' ) ),
	);
}

/**
 * Describe settings, validation rules, and translated defaults.
 *
 * @return array Field definitions keyed by setting name.
 */
function fields(): array {
	$event   = __( 'Event', 'hib-countdown' );
	$display = __( 'Time units', 'hib-countdown' );
	$labels  = __( 'Custom labels', 'hib-countdown' );
	$look    = __( 'Design', 'hib-countdown' );
	$end     = __( 'At the deadline', 'hib-countdown' );
	$fields  = array(
		'target'       => array(
			'type'    => 'datetime-local',
			'label'   => __( 'End date and time', 'hib-countdown' ),
			'default' => '',
			'group'   => $event,
			'help'    => __( 'Uses the WordPress time zone. The deadline is the same for every visitor.', 'hib-countdown' ) . ' (' . wp_timezone_string() . ')',
		),
		'heading'      => array(
			'type'    => 'text',
			'label'   => __( 'Heading', 'hib-countdown' ),
			'default' => '',
			'group'   => $event,
		),
		'description'  => array(
			'type'    => 'textarea',
			'label'   => __( 'Description', 'hib-countdown' ),
			'default' => '',
			'group'   => $event,
		),
		'button'       => array(
			'type'    => 'text',
			'label'   => __( 'Button text before the deadline', 'hib-countdown' ),
			'default' => '',
			'group'   => $event,
		),
		'url'          => array(
			'type'    => 'url',
			'label'   => __( 'Button URL', 'hib-countdown' ),
			'default' => '',
			'group'   => $event,
		),
		'design'       => array(
			'type'    => 'select',
			'label'   => $look,
			'group'   => $look,
			'default' => 'flip',
			'options' => array(
				'minimal'  => __( 'Minimal', 'hib-countdown' ),
				'classic'  => __( 'Classic', 'hib-countdown' ),
				'flip'     => __( 'Retro Flip Clock', 'hib-countdown' ),
				'circular' => __( 'Circular', 'hib-countdown' ),
				'digital'  => __( 'Digital', 'hib-countdown' ),
				'bold'     => __( 'Bold', 'hib-countdown' ),
				'event'    => __( 'Event', 'hib-countdown' ),
				'elegant'  => __( 'Elegant', 'hib-countdown' ),
			),
		),
		'font'         => array(
			'type'    => 'select',
			'label'   => __( 'Typeface', 'hib-countdown' ),
			'default' => 'sans',
			'group'   => $look,
			'options' => array(
				'inherit' => __( 'Theme', 'hib-countdown' ),
				'sans'    => __( 'Sans serif', 'hib-countdown' ),
				'serif'   => __( 'Serif', 'hib-countdown' ),
				'mono'    => __( 'Monospace', 'hib-countdown' ),
			),
		),
		'size'         => array(
			'type'    => 'number',
			'label'   => __( 'Maximum digit size (px)', 'hib-countdown' ),
			'default' => 46,
			'min'     => 16,
			'max'     => 120,
			'group'   => $look,
		),
		'digits'       => array(
			'type'    => 'color',
			'label'   => __( 'Digit color', 'hib-countdown' ),
			'default' => '#fff8e7',
			'group'   => $look,
		),
		'tile'         => array(
			'type'    => 'color',
			'label'   => __( 'Tile color', 'hib-countdown' ),
			'default' => '#264653',
			'group'   => $look,
		),
		'color'        => array(
			'type'    => 'color',
			'label'   => __( 'Text color', 'hib-countdown' ),
			'default' => '#264653',
			'group'   => $look,
		),
		'background'   => array(
			'type'    => 'select',
			'label'   => __( 'Background', 'hib-countdown' ),
			'default' => 'solid',
			'options' => array(
				'none'     => __( 'Transparent', 'hib-countdown' ),
				'solid'    => __( 'Solid', 'hib-countdown' ),
				'gradient' => __( 'Gradient', 'hib-countdown' ),
			),
			'group'   => $look,
		),
		'base'         => array(
			'type'    => 'color',
			'label'   => __( 'Background color', 'hib-countdown' ),
			'default' => '#f8edda',
			'group'   => $look,
		),
		'gradient'     => array(
			'type'    => 'color',
			'label'   => __( 'Second gradient color', 'hib-countdown' ),
			'default' => '#e9c46a',
			'group'   => $look,
		),
		'border'       => array(
			'type'    => 'number',
			'label'   => __( 'Border width (px)', 'hib-countdown' ),
			'default' => 0,
			'min'     => 0,
			'max'     => 12,
			'group'   => $look,
		),
		'border_color' => array(
			'type'    => 'color',
			'label'   => __( 'Border color', 'hib-countdown' ),
			'default' => '#264653',
			'group'   => $look,
		),
		'radius'       => array(
			'type'    => 'number',
			'label'   => __( 'Corner radius (px)', 'hib-countdown' ),
			'default' => 16,
			'min'     => 0,
			'max'     => 72,
			'group'   => $look,
		),
		'gap'          => array(
			'type'    => 'number',
			'label'   => __( 'Space between tiles (px)', 'hib-countdown' ),
			'default' => 12,
			'min'     => 0,
			'max'     => 60,
			'group'   => $look,
		),
	);
	foreach ( units() as $key => [ , $one, $many ] ) {
		$fields[ $key ]            = array(
			'type'    => 'checkbox',
			'label'   => $many,
			'default' => 'weeks' !== $key,
			'group'   => $display,
		);
		$fields[ $key . '_label' ] = array(
			'type'    => 'text',
			'label'   => $many,
			'default' => '',
			'group'   => $labels,
			'help'    => __( 'One label or two separated by a vertical bar, for example', 'hib-countdown' ) . ' ' . $one . '|' . $many,
		);
	}
	$fields['expiry']      = array(
		'type'    => 'select',
		'label'   => __( 'When time runs out', 'hib-countdown' ),
		'default' => 'message',
		'group'   => $end,
		'options' => array(
			'hide'    => __( 'Hide the entire countdown', 'hib-countdown' ),
			'zero'    => __( 'Show zero', 'hib-countdown' ),
			'message' => __( 'Show a message', 'hib-countdown' ),
			'button'  => __( 'Show a button', 'hib-countdown' ),
			'content' => __( 'Replace with other content', 'hib-countdown' ),
		),
	);
	$fields['message']     = array(
		'type'    => 'text',
		'label'   => __( 'End message', 'hib-countdown' ),
		'default' => __( 'The countdown has ended.', 'hib-countdown' ),
		'group'   => $end,
	);
	$fields['end_button']  = array(
		'type'    => 'text',
		'label'   => __( 'End button text', 'hib-countdown' ),
		'default' => __( 'Learn more', 'hib-countdown' ),
		'group'   => $end,
	);
	$fields['end_url']     = array(
		'type'    => 'url',
		'label'   => __( 'End button URL', 'hib-countdown' ),
		'default' => '',
		'group'   => $end,
	);
	$fields['alternative'] = array(
		'type'    => 'textarea',
		'label'   => __( 'Replacement content', 'hib-countdown' ),
		'default' => '',
		'group'   => $end,
		'help'    => __( 'Write a text with line breaks. It replaces the heading, timer and button.', 'hib-countdown' ),
	);
	return $fields;
}

/**
 * Group design values by preset without replacing user content.
 *
 * @return array Setting overrides keyed by design.
 */
function presets(): array {
	$base = array(
		'font'         => 'sans',
		'size'         => 46,
		'digits'       => '#fff8e7',
		'tile'         => '#264653',
		'color'        => '#264653',
		'background'   => 'solid',
		'base'         => '#f8edda',
		'gradient'     => '#e9c46a',
		'radius'       => 16,
		'border'       => 0,
		'border_color' => '#264653',
		'gap'          => 12,
	);
	return array(
		'flip'     => $base,
		'classic'  => array(
			'base'   => '#ffffff',
			'border' => 1,
			'radius' => 8,
			'size'   => 40,
		) + $base,
		'minimal'  => array(
			'background' => 'none',
			'font'       => 'inherit',
			'digits'     => '#264653',
			'size'       => 38,
			'gap'        => 8,
			'radius'     => 0,
		) + $base,
		'circular' => array(
			'tile' => '#165d55',
			'base' => '#edf8f6',
			'size' => 35,
		) + $base,
		'digital'  => array(
			'font'   => 'mono',
			'tile'   => '#11272e',
			'base'   => '#11272e',
			'digits' => '#79eed7',
			'color'  => '#fff8e7',
			'gap'    => 4,
		) + $base,
		'bold'     => array(
			'base'   => '#ffb37d',
			'digits' => '#ffd08a',
			'radius' => 0,
			'size'   => 64,
			'gap'    => 6,
		) + $base,
		'event'    => array(
			'background' => 'gradient',
			'base'       => '#264653',
			'gradient'   => '#12655c',
			'color'      => '#ffffff',
			'tile'       => '#e9c46a',
			'digits'     => '#192d36',
			'size'       => 48,
			'radius'     => 24,
		) + $base,
		'elegant'  => array(
			'font'         => 'serif',
			'digits'       => '#264653',
			'tile'         => '#fffaf2',
			'base'         => '#fffaf2',
			'border'       => 1,
			'border_color' => '#9e8057',
			'radius'       => 0,
			'size'         => 52,
			'gap'          => 16,
		) + $base,
	);
}

/**
 * Build a call to action only when both the destination and label are usable.
 *
 * @param string $url  Visitor destination.
 * @param string $text Visible link text.
 *
 * @return string Link markup or an empty string.
 */
function action_link( string $url, string $text ): string {
	$url = esc_url( $url, array( 'http', 'https' ) );
	return $text && $url ? '<a class="hibe-count-link" href="' . $url . '">' . esc_html( $text ) . '</a>' : '';
}

/**
 * Prepare the deadline, selected units, and replacement shown at expiry.
 *
 * @param array $s       Normalized settings.
 * @param bool  $preview Whether this is an editor or settings preview.
 *
 * @return string HTML for the current context.
 */
function render( array $s, bool $preview = false ): string {
	$zone   = wp_timezone();
	$notice = '';
	if ( $preview && '' === $s['target'] ) {
		$new_year    = ( new \DateTimeImmutable( 'now', $zone ) )->modify( 'first day of January next year' )->setTime( 0, 0 );
		$s['target'] = $new_year->format( 'Y-m-d\TH:i' );
		$notice      = '<p>' . esc_html( __( 'New Year preview only. Set a date and time to publish your countdown.', 'hib-countdown' ) ) . '</p>';
	}
	$time = \DateTimeImmutable::createFromFormat( '!Y-m-d\TH:i', $s['target'], $zone );
	if ( ! $time || $time->format( 'Y-m-d\TH:i' ) !== $s['target'] ) {
		return $preview ? '<p>' . esc_html( __( 'Choose a valid date and time to start the preview. Check for a skipped hour when daylight saving time begins.', 'hib-countdown' ) ) . '</p>' : '';
	}
	$background = match ( $s['background'] ) {
		'gradient' => 'linear-gradient(120deg,' . $s['base'] . ',' . $s['gradient'] . ')',
		'solid' => $s['base'],
		default => 'transparent',
	};
	$style   = '--count-digits:' . $s['digits'] . ';--count-tile:' . $s['tile'] . ';--count-text:' . $s['color'] . ';--count-bg:' . $background . ';--count-size:' . $s['size'] . 'px;--count-gap:' . $s['gap'] . 'px;--count-border:' . $s['border'] . 'px solid ' . $s['border_color'] . ';--count-radius:' . $s['radius'] . 'px';
	$classes = 'hibe-count hibe-count-' . $s['design'] . ' hibe-count-font-' . $s['font'];
	$out     = '<div class="' . esc_attr( $classes ) . '" style="' . esc_attr( $style ) . '" data-target="' . $time->getTimestamp() . '" data-expiry="' . esc_attr( $s['expiry'] ) . '">';
	$out    .= '<div class="hibe-count-running">';
	if ( $s['heading'] ) {
		$out .= '<strong class="hibe-count-heading">' . esc_html( $s['heading'] ) . '</strong>';
	}
	if ( $s['description'] ) {
		$out .= '<div>' . nl2br( esc_html( $s['description'] ) ) . '</div>';
	}
	$out  .= '<time datetime="' . esc_attr( $time->format( 'c' ) ) . '">' . esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) . ' T', $time->getTimestamp(), $zone ) ) . '</time>';
	$out  .= '<div role="timer" aria-label="' . esc_attr( __( 'Time remaining', 'hib-countdown' ) ) . '" class="hibe-count-units" hidden>';
	$units = units();
	if ( ! array_filter( array_intersect_key( $s, $units ) ) ) {
		$s['seconds'] = true;
	}
	foreach ( $units as $key => [ $value, $one, $many ] ) {
		if ( ! $s[ $key ] ) {
			continue;
		}
		$custom = trim( $s[ $key . '_label' ] );
		if ( $custom ) {
			$labels = array_map( 'trim', explode( '|', $custom, 2 ) );
			$plural = $labels[1] ?? $labels[0];
			$one    = '' !== $labels[0] ? $labels[0] : $one;
			$many   = '' !== $plural ? $plural : $many;
		}
		$out .= '<div class="hibe-count-unit" data-unit="' . $value . '" data-one="' . esc_attr( $one ) . '" data-many="' . esc_attr( $many ) . '"><span class="hibe-count-tile"><span class="hibe-count-value"></span></span><span class="hibe-count-name"></span></div>';
	}
	$out        .= '</div><button hidden class="hibe-count-toggle" type="button" data-clock="' . esc_attr( __( 'Show countdown', 'hib-countdown' ) ) . '" data-date="' . esc_attr( __( 'Show end date', 'hib-countdown' ) ) . '"></button>';
	$out        .= action_link( $s['url'], $s['button'] ) . '</div>';
	$message     = esc_html( '' !== $s['message'] ? $s['message'] : __( 'The countdown has ended.', 'hib-countdown' ) );
	$replacement = match ( $s['expiry'] ) {
		'button' => action_link( $s['end_url'], $s['end_button'] ),
		'content' => nl2br( esc_html( $s['alternative'] ) ),
		default => '',
	};
	if ( '' === $replacement ) {
		$replacement = $message;
	}
	return $notice . $out . '<div role="status" hidden class="hibe-count-ended">' . $replacement . '</div></div>';
}
