<?php
/**
 * Enlightenment Framework Customize Control classes
 *
 * @package Enlightenment_Framework
 * @subpackage Customize
 * @since 1.2.0
 */

/**
* Customize Plain Text Control class.
*
* @see WP_Customize_Control
*/
class Enlightenment_Customize_Plain_Text_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'plain-text';

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		if ( ! empty( $this->label ) ) : ?>
			<div class="customize-control-title"><?php echo esc_html( $this->label ); ?></div>
		<?php endif;
		if ( ! empty( $this->description ) ) : ?>
			<div class="description customize-control-description"><?php echo $this->description ; ?></div>
		<?php endif;
	}

}

/**
 * Customize Multiple Checkboxes Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Multiple_Checkboxes_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'checkboxes';

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-checkbox customize-control-' . $this->type;

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}

	/**
	 * Get the data link attribute for a setting.
	 *
	 * @since 3.4.0
	 *
	 * @param string $setting_key
	 * @return string Data link parameter, if $setting_key is a valid setting, empty string otherwise.
	 */
	public function get_link( $setting_key = 'default' ) {
		if ( ! isset( $this->settings[ $setting_key ] ) )
			return '';

		return 'data-customize-setting-link="' . esc_attr( $this->settings[ $setting_key ]->id ) . '[]"';
	}

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		if ( empty( $this->choices ) ) {
			return;
		}

		$name = '_customize-checkboxes-' . $this->id;

		if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif;
		if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description ; ?></span>
		<?php endif;

		foreach ( $this->choices as $value => $label ) :
			?>
			<label>
				<input type="checkbox" value="<?php echo esc_attr( $value ); ?>" name="<?php echo esc_attr( $name ); ?>[]" <?php $this->link(); checked( in_array( $value, $this->value() ) ); ?> />
				<?php echo esc_html( $label ); ?><br/>
			</label>
			<?php
		endforeach;
	}
}

/**
 * Customize Image Radio Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Image_Radio_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'radio';

	/**
	 * Enqueue control related scripts/styles.
	 *
	 * @since 3.4.0
	 */
	public function enqueue() {
		wp_enqueue_style( 'enlightenment-customize-controls', enlightenment_styles_directory_uri() . '/customize-controls.css', false, null );
		wp_enqueue_script( 'enlightenment-customize-controls' );
	}

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-image-radio customize-control-' . $this->type;

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		if ( empty( $this->choices ) ) {
			return;
		}

		$name = '_customize-radio-' . $this->id;

		if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif;

		if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description ; ?></span>
		<?php endif; ?>

		<fieldset>
			<?php foreach( $this->choices as $value => $img ) :
				if( is_array( $img ) && isset( $img['src'] ) && ! empty( $img['src'] ) ) {
					$class = 'customize-control-image-radio-item';
				} else {
					$class = 'customize-control-text-radio-item';
				} ?>
				<label class="<?php echo esc_attr( strip_tags( $class ) ); ?>">
					<input type="radio" value="<?php echo esc_attr( $value ); ?>" name="<?php echo esc_attr( $name ); ?>" <?php $this->link(); checked( $this->value(), $value ); ?> />

					<?php if( 'customize-control-image-radio-item' == $class ) : ?>
						<img src="<?php echo esc_url( $img['src'] ); ?>" alt="<?php echo esc_attr( strip_tags( $img['alt'] ) ); ?>" /><br/>
					<?php else : ?>
						<?php echo esc_html( $img['alt'] ); ?>
					<?php endif; ?>
				</label>
			<?php endforeach; ?>
		</fieldset>
		<?php
	}
}

/**
 * Customize Font Family Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Font_Family_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'font-family';

	/**
	 * @access public
	 * @var string
	 */
	public $selector = '';

	/**
	 * Enqueue control related scripts/styles.
	 *
	 * @since 3.4.0
	 */
	public function enqueue() {
		wp_enqueue_style( 'enlightenment-customize-controls', enlightenment_styles_directory_uri() . '/customize-controls.css', false, null );
		wp_enqueue_script( 'enlightenment-customize-controls', enlightenment_scripts_directory_uri() . '/customize-controls.js', array( 'customize-controls' ), null, true );
	}

	/**
	 * Refresh the parameters passed to the JavaScript via JSON.
	 *
	 * @since 3.4.0
	 */
	public function to_json() {
		parent::to_json();
		$this->json['selector'] = $this->selector;
		$this->json['choices'] = $this->choices;
	}

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-select customize-control-' . $this->type;

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		if ( empty( $this->choices ) ) {
			return;
		}

		?>
		<label>
			<?php if ( ! empty( $this->label ) ) : ?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php endif;
			if ( ! empty( $this->description ) ) : ?>
				<span class="description customize-control-description"><?php echo $this->description; ?></span>
			<?php endif; ?>

			<select <?php $this->link(); ?>>
				<?php
				foreach ( $this->choices as $value => $label )
					echo '<option value="' . esc_attr( $value ) . '"' . selected( $this->value(), $value, false ) . '>' . $label . '</option>';
				?>
			</select>
		</label>
		<?php
	}
}

/**
 * Customize Slider Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Slider_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'slider';

	/**
	 * Enqueue control related scripts/styles.
	 *
	 * @since 3.4.0
	 */
	public function enqueue() {
		wp_enqueue_style( 'enlightenment-customize-controls', enlightenment_styles_directory_uri() . '/customize-controls.css', false, null );
		wp_enqueue_script( 'enlightenment-customize-controls', enlightenment_scripts_directory_uri() . '/customize-controls.js', array( 'jquery', 'jquery-ui-core', 'jquery-ui-slider' ), null, true );
	}

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-slider customize-control-hidden';

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		?>
		<label>
			<?php if ( ! empty( $this->label ) ) : ?>
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php endif;
			if ( ! empty( $this->description ) ) : ?>
				<span class="description customize-control-description"><?php echo $this->description; ?></span>
			<?php endif; ?>
			<div class="slider"></div>
			<input type="hidden" <?php $this->input_attrs(); ?> value="<?php echo esc_attr( $this->value() ); ?>" <?php $this->link(); ?> />
		</label>
		<?php
	}
}

/**
 * Customize Multiple Checkboxes Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Web_Fonts_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'webfonts';

	/**
	 * Enqueue control related scripts/styles.
	 *
	 * @since 3.4.0
	 */
	public function enqueue() {
		wp_enqueue_style( 'enlightenment-customize-controls', enlightenment_styles_directory_uri() . '/customize-controls.css', false, null );
		wp_enqueue_script( 'enlightenment-customize-controls', enlightenment_scripts_directory_uri() . '/customize-controls.js', array( 'customize-controls' ), null, true );
	}

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-checkbox customize-control-' . $this->type;

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}

	/**
	 * Get the data link attribute for a setting.
	 *
	 * @since 3.4.0
	 *
	 * @param string $setting_key
	 * @return string Data link parameter, if $setting_key is a valid setting, empty string otherwise.
	 */
	public function get_link( $setting_key = 'default' ) {
		if ( ! isset( $this->settings[ $setting_key ] ) )
			return '';

		return 'data-customize-setting-link="' . esc_attr( $this->settings[ $setting_key ]->id ) . '[]"';
	}

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		$name    = '_customize-checkboxes-' . $this->id;
		$fonts   = array_keys( enlightenment_web_fonts() );
		$checked = '' === $this->value() ? $fonts : $this->value();

		if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif;
		if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description ; ?></span>
		<?php endif; ?>

		<div class="google-fonts-list">

			<?php foreach ( $fonts as $font ) : ?>
				<label>
					<input type="checkbox" value="<?php echo esc_attr( $font ); ?>" name="<?php echo esc_attr( $name ); ?>[]" <?php $this->link(); checked( in_array( $font, $checked ) ); ?> />
					<?php echo esc_html( $font ); ?><br/>
				</label>
			<?php endforeach; ?>

			<h3>
				<?php if( '' == get_theme_mod( 'google_api_key' ) ) {
					_e( 'Obtain a Google Developer API key to see all fonts in the Google Directory.', 'enlightenment' );
				} else {
					_e( 'Please wait while the fonts list is being populated.', 'enlightenment' );
				} ?>
			</h3>

		</div>

		<?php
	}
}

/**
 * Customize Reset Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Export_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @since 4.2.0
	 * @access public
	 * @var string
	 */
	public $type = 'export';

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif;
		if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description ; ?></span>
		<?php endif; ?>

		<a href="<?php echo admin_url( 'admin-ajax.php/?action=enlightenment_export_settings' ); ?>"><?php _e( 'Download export file', 'enlightenment' ); ?></a>

		<?php
	}
}

/**
 * Customize Reset Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Import_Control extends WP_Customize_Upload_Control {

	/**
	 * Control type.
	 *
	 * @since 4.2.0
	 * @access public
	 * @var string
	 */
	public $type = 'import';

	/**
	 * Media control mime type.
	 *
	 * @since 4.2.0
	 * @access public
	 * @var string
	 */
	public $mime_type = 'application/json';

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-upload customize-control-' . $this->type;

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}
}

$wp_customize->register_control_type( 'Enlightenment_Customize_Import_Control' );

/**
 * Customize Reset Control class.
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Reset_Control extends WP_Customize_Control {

	/**
	 * @access public
	 * @var string
	 */
	public $type = 'reset';

	/**
	 * @access public
	 * @var string
	 */
	public $value = '';

	/**
	 * Render the control's content.
	 *
	 * Allows the content to be overriden without having to rewrite the wrapper in $this->render().
	 *
	 * Supports basic input types `text`, `checkbox`, `textarea`, `radio`, `select` and `dropdown-pages`.
	 * Additional input types such as `email`, `url`, `number`, `hidden` and `date` are supported implicitly.
	 *
	 * Control content can alternately be rendered in JS. See {@see WP_Customize_Control::print_template()}.
	 *
	 * @since 3.4.0
	 */
	public function render_content() {
		if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif;
		if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description ; ?></span>
		<?php endif;

		?>
		<button type="button" class="button reset-button" value="0"><?php echo esc_attr( $this->value ); ?></button>
		<?php
	}
}

/**
 * Customize Sidebar Location Control Class.
 *
 * This custom control is only needed for JS.
 *
 * @since 4.3.0
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Sidebar_Location_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @since 4.3.0
	 * @access public
	 * @var string
	 */
	public $type = 'select';

	/**
	 * Render content just like a normal select control.
	 *
	 * @since 4.3.0
	 * @access public
	 */
	public function render_content() {
		if ( empty( $this->choices ) ) {
			return;
		}
		?>
		<label>
			<?php if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description; ?></span>
			<?php endif; ?>

			<select <?php $this->link(); ?>>
				<?php
				foreach ( $this->choices as $value => $label ) :
					echo '<option value="' . esc_attr( $value ) . '"' . selected( $this->value(), $value, false ) . '>' . $label . '</option>';
				endforeach;
				?>
			</select>
		</label>
		<button type="button" class="button-link edit-sidebar<?php if ( ! $this->value() ) { echo ' hidden'; } ?>" aria-label="<?php esc_attr_e( 'Edit selected sidebar' ); ?>"><?php _e( 'Edit Sidebar' ); ?></button>
		<?php
	}
}

/**
 * Customize Sidebar Location Control Class.
 *
 * This custom control is only needed for JS.
 *
 * @since 4.3.0
 *
 * @see WP_Customize_Control
 */
class Enlightenment_Customize_Template_Hook_Control extends WP_Customize_Control {

	/**
	 * Control type.
	 *
	 * @since 4.3.0
	 * @access public
	 * @var string
	 */
	public $type = 'hidden';

	/**
	 * Constructor.
	 *
	 * Supplied `$args` override class property defaults.
	 *
	 * If `$args['settings']` is not defined, use the $id as the setting ID.
	 *
	 * @since 3.4.0
	 *
	 * @param WP_Customize_Manager $manager Customizer bootstrap instance.
	 * @param string               $id      Control ID.
	 * @param array                $args    Optional. Arguments to override class property defaults.
	 */
	public function __construct( $manager, $id, $args = array() ) {
		parent::__construct( $manager, $id, $args );

		add_action( 'customize_controls_print_footer_scripts', array( $this, 'output_function_control_templates' ) );
	}

	/**
	 * Renders the control wrapper and calls $this->render_content() for the internals.
	 *
	 * @since 3.4.0
	 */
	protected function render() {
		$id    = 'customize-control-' . str_replace( '[', '-', str_replace( ']', '', $this->id ) );
		$class = 'customize-control customize-control-template-hook customize-control-' . $this->type;

		if( '' === $this->value() ) {
			$class .= ' loading';
		}

		?><li id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>">
			<?php $this->render_content(); ?>
		</li><?php
	}

	/**
	 * Render content just like a normal select control.
	 *
	 * @since 4.3.0
	 * @access public
	 */
	public function render_content() {
		if ( empty( $this->choices ) ) {
			return;
		}

		$id        = str_replace( array( '[', ']' ), array( '-', '' ), $this->id );
		$functions = '' === $this->value() ? array() : (array) $this->value();

		if ( ! empty( $this->label ) ) : ?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
		<?php endif;

		if ( ! empty( $this->description ) ) : ?>
			<span class="description customize-control-description"><?php echo $this->description; ?></span>
		<?php endif; ?>

		<span class="spinner"></span>

		<div class="hooked-functions-list<?php echo empty( $functions ) ? ' empty' : ''; ?>">
			<?php foreach( $functions as $function => $name ) : ?>
				<?php $this->output_function_control_template( $function, $name ); ?>
			<?php endforeach; ?>
		</div>

		<input type="<?php echo esc_attr( $this->type ); ?>" <?php $this->input_attrs(); ?> value="<?php echo esc_attr( join( ',', $functions ) ); ?>" <?php $this->link(); ?> />

		<button type="button" class="button-secondary add-new-widget add-new-function" aria-expanded="false" aria-controls="available-functions-<?php echo esc_attr( $id ); ?>">
			<?php _e( 'Add a Function' ); ?>
		</button>

		<button type="button" class="button-link reorder-toggle reorder-functions" aria-label="<?php esc_attr_e( 'Reorder functions' ); ?>" aria-describedby="reorder-widgets-desc-<?php echo esc_attr( $id ); ?>">
			<span class="reorder"><?php _ex( 'Reorder', 'Reorder functions in Customizer' ); ?></span>
			<span class="reorder-done"><?php _ex( 'Done', 'Cancel reordering functions in Customizer' ); ?></span>
		</button>

		<p class="screen-reader-text" id="reorder-widgets-desc-<?php echo esc_attr( $id ); ?>"><?php _e( 'When in reorder mode, additional controls to reorder functions will be available in the functions list above.' ); ?></p>
		<?php
	}

	/**
	 * Renders the function form control templates into the DOM.
	 *
	 * @since 3.9.0
	 * @access public
	 */
	public function output_function_control_templates() {
		$id        = str_replace( array( '[', ']' ), array( '-', '' ), $this->id );
		$section   = str_replace( ']', '', str_replace( 'template_hooks[', 'template-', str_replace( '][', '-hook-', $this->id ) ) );
		$functions = array_diff( $this->choices, ( '' === $this->value() ? array() : (array) $this->value() ) );

		?>
		<div class="available-functions" id="available-functions-<?php echo esc_attr( $id ); ?>">
			<div class="customize-section-title">
				<button class="customize-section-back" tabindex="-1">
					<span class="screen-reader-text"><?php _e( 'Back' ); ?></span>
				</button>

				<h3><?php _e( 'Available Functions', 'enlightenment' ); ?></h3>
			</div>

			<div class="available-functions-list">
				<?php foreach ( $functions as $function => $name ): ?>
					<?php $this->output_function_control_template( $function, $name ); ?>
				<?php endforeach; ?>
			</div><!-- .available-functions-list -->
		</div><!-- #available-functions-<?php echo esc_attr( $id ); ?> -->
		<?php
	}

	/**
	 * Renders the function form control templates into the DOM.
	 *
	 * @since 3.9.0
	 * @access public
	 */
	public function output_function_control_template( $function, $name ) {
		?>
		<div class="widget-tpl function-tpl function-tpl-<?php echo esc_attr( $function ) ?>" data-function-name="<?php echo esc_attr( $function ) ?>" tabindex="0">
			<div class="widget function">
				<div class="widget-top function-top">
					<div class="function-title widget-title">
						<h3><?php echo $name; ?></h3>

						<span class="in-function-title in-widget-title">
							<span class="move-function-down move-widget-down" tabindex="0"><?php printf( __( '%s: Move down', 'enlightenment' ), $name ); ?></span>
							<span class="move-function-up move-widget-up" tabindex="0"><?php printf( __( '%s: Move up', 'enlightenment' ), $name ); ?></span>
							<button type="button" class="button-link item-delete submitdelete deletion"><span class="screen-reader-text"><?php printf( __( 'Remove Function: %s', 'enlightenment' ), $name ); ?></span></button>
						</span>
					</div>

					<div class="function-description widget-description"></div>
				</div>
			</div>
		</div>
		<?php
	}
}
