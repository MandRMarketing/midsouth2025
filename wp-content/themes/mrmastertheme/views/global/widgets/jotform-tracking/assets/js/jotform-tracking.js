//JotForm reports a completed submission to the page that embeds it. On landing pages, we pass that along to GTM as a
//dataLayer event so submitted loan applications can be counted as conversions. No applicant data is read or sent.
(function () {
    if (!document.body.classList.contains('page-category-landing-page')) return;

    var tracked = false;

    window.addEventListener('message', function (e) {
        var host;
        try {
            host = new URL(e.origin).hostname;
        } catch (err) {
            return;
        }
        if (host !== 'jotform.com' && !host.endsWith('.jotform.com')) return;

        var data = e.data;
        if (typeof data === 'string') {
            try {
                data = JSON.parse(data);
            } catch (err) {
                return;
            }
        }
        if (tracked || !data || data.action !== 'submission-completed') return;

        tracked = true;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
            event: 'loan_application_submitted',
            form_id: String(data.formID || ''),
            landing_page: window.location.pathname,
        });
    });
})();
