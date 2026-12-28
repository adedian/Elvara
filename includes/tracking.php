<?php
/**
 * ELVARA — konektor marketing (GA4, Meta Pixel, verifikasi domain).
 * ID diisi lewat Admin › Pengaturan Website › Marketing. Kosong = tidak ada yang dimuat.
 */

/** Format yang diterima, dipakai juga oleh validasi di admin/settings.php. */
const TRACKING_PATTERNS = [
    'ga4_id' => '/^G-[A-Z0-9]{6,15}$/',
    'meta_pixel_id' => '/^\d{10,20}$/',
    'google_site_verification' => '/^[A-Za-z0-9_\-]{20,100}$/',
    'meta_domain_verification' => '/^[a-z0-9]{20,64}$/',
];

/** Nilai pengaturan bila formatnya sah, selain itu ''. */
function tracking_value(string $key): string
{
    $v = setting($key);
    return preg_match(TRACKING_PATTERNS[$key], $v) ? $v : '';
}

/** Hanya situs produksi yang mengirim data, supaya uji coba di komputer lokal tidak mengotori laporan. */
function tracking_live(): bool
{
    return APP_ENV === 'production';
}

/** Tag verifikasi kepemilikan domain + skrip pelacakan untuk <head>. $lead = asal formulir yang baru saja terkirim. */
function render_tracking_head(string $lead = ''): void
{
    foreach (['google_site_verification' => 'google-site-verification', 'meta_domain_verification' => 'facebook-domain-verification'] as $key => $name) {
        if (($v = tracking_value($key)) !== '') {
            echo '<meta name="' . $name . '" content="' . e($v) . '">' . "\n";
        }
    }
    if (!tracking_live()) {
        return;
    }
    // Hanya jenis formulir yang dikirim; nama, email, dan isi pesan tidak pernah ikut.
    $leadJson = json_encode($lead, JSON_HEX_TAG | JSON_HEX_AMP);

    if (($ga = tracking_value('ga4_id')) !== '') {
        echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . e($ga) . '"></script>' . "\n"
            . "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . $ga . "');"
            . ($lead !== '' ? "gtag('event','generate_lead',{lead_source:" . $leadJson . '});' : '') . "</script>\n";
    }
    if (($px = tracking_value('meta_pixel_id')) !== '') {
        echo "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');"
            . "fbq('init','" . $px . "');fbq('track','PageView');"
            . ($lead !== '' ? "fbq('track','Lead',{content_category:" . $leadJson . '});' : '') . "</script>\n";
    }
}
