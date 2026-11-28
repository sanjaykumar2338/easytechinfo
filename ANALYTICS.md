# Google Analytics 4 verification

This site uses the existing GA4 web stream with measurement ID `G-SEPYR5QG6X` (stream ID `9852814317`). The tag is loaded only on `easytechinfo.net` after a visitor accepts analytics. No tag or events are sent on localhost.

## After publishing

1. Open the production site in a fresh private browser window. Before choosing, check the Network panel: there should be no request to `googletagmanager.com/gtag/js`.
2. Choose **Reject**. Reload and confirm the banner stays closed and no Google tag request appears.
3. Use **Cookie settings** in the footer, choose **Accept analytics**, and reload. Confirm a single `gtag/js?id=G-SEPYR5QG6X` request and one homepage `page_view`. The choice should persist.
4. Open Google Analytics **Reports → Realtime** for the existing property. Your visit and page view should appear after processing. Click the WhatsApp, phone, email, quote, service, portfolio, GitHub, and LinkedIn links; check the corresponding custom event names in Realtime. Only the ToolPool.dev portfolio card currently has a project link to open.
5. For **Admin → DebugView**, enable the Google Analytics Debugger browser extension in the test browser, reload the accepted site, and repeat the clicks. DebugView should show the page view and custom events for that device. Turn the debugger off afterward.
6. Return to **Cookie settings**, choose **Reject**, and confirm additional clicks no longer create custom events. Check that the Google tag is not loaded in a fresh rejected session.

The current homepage has no live enquiry form or configured delivery endpoint. `generate_lead` is emitted only by the form success branch after a successful server response; the email fallback and failed responses do not emit it. Test this event once an actual enquiry endpoint is configured. No event sends a contact address, phone number, enquiry text, or outbound link URL as a parameter.
