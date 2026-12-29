<?php

namespace Jiejia\ArsHaze\Customizer;

defined('ABSPATH') || exit;

use Jiejia\ArsHaze\Branding\Logo;

/**
 * Customizer picker for the logo icon: a grid of radio buttons, each showing the icon.
 *
 * Only load this class inside customize_register, where WP_Customize_Control exists.
 */
final class LogoIconControl extends \WP_Customize_Control
{
    /**
     * Control type.
     *
     * @var string
     */
    public $type = 'ars_haze_logo_icon';

    /**
     * Print the picker. The controls pane does not load theme.css, so the icon colors are set here.
     *
     * @return void
     */
    protected function render_content(): void
    {
        $name = '_customize-radio-' . $this->id;
        ?>
        <style>
          .haze-logo-picker { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; margin-top: 6px; }
          .haze-logo-picker label { display: grid; place-items: start center; align-content: start; gap: 4px; padding: 8px 2px 6px; border: 1px solid #dcdcde; border-radius: 8px; background: #fff; cursor: pointer; font-size: 11px; line-height: 1.2; text-align: center; }
          .haze-logo-picker input { position: absolute; opacity: 0; }
          .haze-logo-picker label:has(input:checked) { border-color: #2271b1; box-shadow: 0 0 0 1px #2271b1; }
          .haze-logo-picker label:has(input:focus-visible) { outline: 2px solid #2271b1; outline-offset: 1px; }
          .haze-logo-picker svg, .haze-logo-picker .mark { width: 30px; height: 30px; }
          .haze-logo-picker .mark { display: grid; place-items: center; border-radius: 9999px; background: oklch(19% 0.01 270); color: #fff; }
          .haze-logo-picker .mark svg { width: 16px; height: 16px; }
          .haze-logo-picker .lp { fill: oklch(19% 0.01 270); }
          .haze-logo-picker .ls { fill: oklch(67% 0.2 27); }
          .haze-logo-picker .lw { fill: oklch(82% 0.15 85); }
          .haze-logo-picker .la { fill: oklch(74% 0.12 225); }
          .haze-logo-picker .lc { fill: oklch(21% 0.006 285.885); }
          .haze-logo-picker .lb { fill: #fff; }
          .haze-logo-picker .lp-s { stroke: oklch(19% 0.01 270); }
          .haze-logo-picker .ls-s { stroke: oklch(67% 0.2 27); }
          .haze-logo-picker .la-s { stroke: oklch(74% 0.12 225); }
          .haze-logo-picker .lb-s { stroke: #fff; }
        </style>
        <?php if ($this->label !== '') : ?>
          <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
        <?php endif; ?>
        <?php if ($this->description !== '') : ?>
          <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
        <?php endif; ?>
        <div class="haze-logo-picker" role="radiogroup" aria-label="<?php echo esc_attr($this->label); ?>">
          <?php foreach (Logo::labels() as $slug => $label) : ?>
            <label>
              <input type="radio" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($slug); ?>" <?php $this->link(); ?> <?php checked($this->value(), $slug); ?> />
              <?php echo Logo::icon($slug); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG shipped with the theme. ?>
              <span><?php echo esc_html($label); ?></span>
            </label>
          <?php endforeach; ?>
        </div>
        <?php
    }
}
