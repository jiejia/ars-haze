/**
 * Widgets screen and Customizer: the "Select image" button of the Haze banners widget. The widget forms are added to the
 * page while it is open (block widget editor, Customizer), so the click is handled on the document.
 */
(function ($) {
  'use strict';

  $(document).on('click', '[data-ars-haze-pick]', function (event) {
    event.preventDefault();

    const slide = $(this).closest('.ars-haze-slide');
    const image = slide.find('[data-ars-haze-image]');
    const alt = slide.find('[data-ars-haze-alt]');
    const strings = window.hazeWidgets || {};
    const frame = wp.media({ title: strings.title, button: { text: strings.button }, library: { type: 'image' }, multiple: false });

    frame.on('select', function () {
      const attachment = frame.state().get('selection').first().toJSON();

      // A change event, so the Customizer and the block widget editor notice the new value and save it.
      image.val(attachment.url).trigger('input').trigger('change');

      if (!alt.val() && attachment.alt) {
        alt.val(attachment.alt).trigger('input').trigger('change');
      }
    });

    frame.open();
  });
})(jQuery);
