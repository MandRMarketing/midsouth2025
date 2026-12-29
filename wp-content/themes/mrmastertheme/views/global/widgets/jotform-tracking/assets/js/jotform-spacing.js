//JotForm leaves blank space at the bottom of its frame. On landing pages, the CSS trims it from frames with this class.
//Only the application itself is thousands of pixels tall, so the short thank-you & error messages are never trimmed.
(function () {
    if (!document.body.classList.contains('page-category-landing-page')) return;

    var frame = document.querySelector('#application iframe');
    if (!frame) return;

    function update() {
        frame.classList.toggle('is-application', frame.offsetHeight > 2000);
    }

    //JotForm changes the frame's height in its style attribute
    new MutationObserver(update).observe(frame, { attributes: true, attributeFilter: ['style'] });
    update();
})();
