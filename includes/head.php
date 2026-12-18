<?php if (!empty($thankYouConversion)) { ?>
<!-- Sniffer Dogs thank-you conversion — fires right above GTM per the tracking spec -->
<script>
window.dataLayer = window.dataLayer || [];
window.dataLayer.push({
    'event': 'thank_you_conversion',
    'campaign_cause': 'sniffer_dogs',
    'donation_value': <?php echo 0 + (float) (isset($row1['amount']) ? $row1['amount'] : 0); ?>,
    'currency': 'INR',
    'transaction_id': <?php echo json_encode(isset($row1['trans_id']) ? $row1['trans_id'] : ''); ?>,
    'user_email': <?php echo json_encode(isset($row1['email']) ? $row1['email'] : ''); ?>
});
</script>
<?php } ?>
 <!-- Google Tag Manager -->

<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':

new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],

j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=

'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);

})(window,document,'script','dataLayer','GTM-TWPQBR5T');</script>

<!-- End Google Tag Manager -->
    
