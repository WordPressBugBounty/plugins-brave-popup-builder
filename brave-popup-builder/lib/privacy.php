<?php
defined('ABSPATH') || exit;

// Tell the WP Consent API that the plugin checks consent.
if ( defined('BRAVEPOP_PLUGIN_FILE') ) {
   add_filter( 'wp_consent_api_registered_' . plugin_basename( BRAVEPOP_PLUGIN_FILE ), '__return_true' );
}

// JS condition for inline scripts that can run before brave.js loads.
function bravepop_consent_js_check( $category ) {
   if ( !function_exists('wp_has_consent') ) { return 'true'; }
   return '(typeof wp_has_consent === "function" && wp_has_consent(' . wp_json_encode( $category ) . '))';
}

add_action( 'admin_init', 'bravepop_add_privacy_policy_content' );
function bravepop_add_privacy_policy_content() {
   if ( !function_exists('wp_add_privacy_policy_content') ) { return; }

   $content  = '<h2>' . __( 'Popups and campaigns', 'bravepop' ) . '</h2>';
   $content .= '<p class="privacy-policy-tutorial">' . __( 'This site uses Brave to show popups and other campaigns. Edit the text below to match the campaigns that you use.', 'bravepop' ) . '</p>';

   $content .= '<h3>' . __( 'Data stored in your browser', 'bravepop' ) . '</h3>';
   $content .= '<p>' . __( 'We store these items in the local storage of your browser. They let us show campaigns at the correct time and not show them too frequently. They do not leave your browser.', 'bravepop' ) . '</p>';
   $content .= '<ul>';
   $content .= '<li><code>brave_page_visited</code>: ' . __( 'the pages of this site that you visited, the time of the last visit and the number of visits. It keeps a maximum of 200 pages.', 'bravepop' ) . '</li>';
   $content .= '<li><code>brave_popup_[ID]_viewed</code>, <code>brave_popup_[ID]_view_stat</code>: ' . __( 'how many times, and when, you saw a campaign. A session storage copy of the view count is deleted when you close the browser.', 'bravepop' ) . '</li>';
   $content .= '<li><code>brave_popup_[ID]_closed</code>: ' . __( 'how many times, and when, you closed a campaign.', 'bravepop' ) . '</li>';
   $content .= '<li><code>brave_popup_[ID]_last_viewed_step</code>: ' . __( 'the last step of a campaign that you saw.', 'bravepop' ) . '</li>';
   $content .= '<li><code>brave_popup_[ID]_formsubmitted</code>, <code>brave_popup_[ID]_goal_complete</code>: ' . __( 'that you sent a form, or completed the goal of a campaign, and when.', 'bravepop' ) . '</li>';
   if ( class_exists('BravePop_Element_Countdown') ) {
      $content .= '<li><code>[...]brave_endDate</code>: ' . __( 'the end time of a countdown timer.', 'bravepop' ) . '</li>';
   }
   if ( function_exists('bravepop_linkedin_auth_template') ) {
      $content .= '<li><code>brave_linkedin_auth</code>: ' . __( 'your LinkedIn profile data, when you sign in with LinkedIn through a campaign.', 'bravepop' ) . '</li>';
   }
   $content .= '</ul>';
   $content .= '<p>' . __( 'A form can also store a field value that you enter, under a name that we select. We use it to show that value in other campaigns.', 'bravepop' ) . '</p>';
   $content .= '<p>' . __( 'If this site asks for your consent, we store these items only after you accept preference storage.', 'bravepop' ) . '</p>';

   $content .= '<h3>' . __( 'Campaign statistics', 'bravepop' ) . '</h3>';
   $content .= '<p>' . __( 'When a campaign opens, your browser tells this site the campaign ID, the date and the page address. We keep only a count of views for each campaign.', 'bravepop' ) . '</p>';
   if ( class_exists('BravePop_Geolocation') ) {
      $content .= '<p>' . __( 'When you complete the goal of a campaign, we record the time, the page, your device type, your user ID (if you are logged in) and your country. We can also record your IP address. To find your country, we can send your IP address to ip-api.com or ipinfo.io, if a local database is not available.', 'bravepop' ) . '</p>';
   }

   $content .= '<h3>' . __( 'Forms', 'bravepop' ) . '</h3>';
   $content .= '<p>' . __( 'When you send a campaign form, we receive the data that you enter. We can send it to an email or newsletter service that this site uses.', 'bravepop' ) . '</p>';

   $content .= '<h3>' . __( 'Google Fonts', 'bravepop' ) . '</h3>';
   $content .= '<p>' . __( 'If a campaign uses a Google font, your browser loads the font from Google servers (ajax.googleapis.com, fonts.googleapis.com and fonts.gstatic.com). Google receives your IP address. If this site asks for your consent, we load these fonts only after you accept marketing services. See the Google privacy policy: https://policies.google.com/privacy', 'bravepop' ) . '</p>';

   wp_add_privacy_policy_content( 'Brave Conversion Engine', wp_kses_post( $content ) );
}
