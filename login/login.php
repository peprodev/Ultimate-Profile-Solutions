<?php
/*
 * @Author: Amirhossein Hosseinpour <https://amirhp.com>
 * @Last modified by: amirhp-com <its@amirhp.com>
 * @Last modified time: 2025/05/28 08:39:04
*/

defined("ABSPATH") or die("PeproDev Ultimate Profile Solutions :: Unauthorized Access! (https://pepro.dev/)");

if ("yes" == $this->read("activesecurity")) {
  require_once plugin_dir_path(__FILE__) . "include/class-login-permalink.php";
}

if (!class_exists("PeproDevUPS_Login")) {
  class PeproDevUPS_Login extends PeproDevUPS {
    public $parent;
    public $version = "8.0.0";
    public $current_version = "8.0.0";
    public $db_version = "8.0.0";
    public $priority;
    public $id;
    public $hwnd;
    public $instance;
    public $menu_label;
    public $page_label;
    public $icon_html;
    public $date_last_edit;
    public $wp_tested;
    public $wp_minimum;
    public $wc_tested;
    public $wc_minimum;
    public $php_minimum;
    public $php_recomonded;
    public $pepc_tested;
    public $pepc_minimum;
    public $setting_slug;
    public $activation_status;
    public $html_wrapper;
    public $ajax_hndlr;
    public $developer;
    public $developerURI;
    public $author;
    public $register_fields;
    public $login_fields;
    public $authorURI;
    public $copyright;
    public $license;
    public $licenseURI;
    public $pluginURI;
    public $lang;
    public $title;
    public $td;
    public $db_table;
    public $show_password_field;
    public $auto_login_after_reg;
    public $show_email_login_form;
    public $show_mobile_login_form;
    public $active_mobile_login_form;
    public $force_register_form;
    public $no_popup_alert;
    public $verify_email;
    public $verify_mobile;
    public $use_mobile_as_username;
    public $use_email_as_username;
    public $hide_email_field;
    public $hide_username_field;
    public $login_mobile_otp;
    public $sms_api_url;
    public $sms_api2_url;
    public $sms_secret_key;
    public $sms_api_key;
    public $sms_ultrafastsend;
    public $reg_add_firstname;
    public $is_add_firstname_req;
    public $reg_add_lastname;
    public $is_add_lastname_req;
    public $reg_add_displayname;
    public $is_add_displayname_req;
    public $reg_add_mobile;
    public $is_add_mobile_req;
    public $show_email_field;
    public $is_email_field_req;
    public $login_email_otp;
    public $is_password_field_req;
    public $auth_expire;
    public $sms_expiration;
    public $email_expiration;
    public $verification_digits;
    public $verification_email_digits;
    public $verification_email_sender;
    public $verification_email_sender_name;
    public $verification_email_template;
    public $verification_email_subject;
    public $def_mail_body;
    public $default_sender;
    public $from_name;
    public $from_address;
    public $is_username_field_req;
    public $change_number_text;
    public $description;
    public $assets_url;
    public $save_prefix;
    public $form_register_fields;
    public $form_resetpass_fields;
    public $verify_mobile_fields;
    public $form_class;
    public $reglogin_type;
    public $pro_verify;
    public $assets_dir;
    protected $file;
    public function __construct() {
      parent::__construct(false);
      global $wpdb;
      $this->db_table = "{$wpdb->prefix}peprofile_subscribers";
      if (class_exists("WPS_Hide_Login")) { new WPS_Hide_Login; }
      $this->priority                       = 3;
      $this->assets_url                     = plugins_url("/", __FILE__);
      $this->assets_dir                     = plugin_dir_path(__FILE__);
      $this->instance                       = $this;
      $this->file                           = plugin_basename(__FILE__);
      $this->hwnd                           = __CLASS__;
      $this->setting_slug                   = "loginregister";
      $this->id                             = "loginregister";
      $this->td                             = "peprodev-ups";
      $this->menu_label                     = __("Login/Register", "peprodev-ups");
      $this->page_label                     = __("Login Setting", "peprodev-ups");
      $this->developer                      = __("Pepro Dev. Group", "peprodev-ups");
      $this->author                         = __("Pepro Dev. Group", "peprodev-ups");
      $this->license                        = __("Pepro Dev License", "peprodev-ups");
      $this->icon_html                      = "<i class=\"material-icons\">fingerprint</i>";
      $this->date_last_edit                 = "1400/06/03";
      $this->wp_tested                      = "5.8";
      $this->wp_minimum                     = "5.0";
      $this->wc_tested                      = "5.5.2";
      $this->wc_minimum                     = "5.0";
      $this->php_minimum                    = "5.6";
      $this->php_recomonded                 = "7.3";
      $this->pepc_tested                    = "1.7.0";
      $this->pepc_minimum                   = "1.7.0";
      $this->save_prefix                    = "PeproDevUPS_Core___{$this->setting_slug}";
      $this->html_wrapper                   = array($this, "htmlwrapper");
      $this->ajax_hndlr                     = array($this, "ajaxhandler");
      $this->developerURI                   = "https://pepro.dev";
      $this->authorURI                      = "https://pepro.dev";
      $this->licenseURI                     = "https://pepro.dev/license";
      $this->pluginURI                      = "https://pepro.dev/ups";
      $this->lang                           = dirname(plugin_basename(__FILE__)) . "/languages/";
      $this->copyright                      = sprintf(__("Copyright (c) %s Pepro Dev. Group, All rights reserved", "peprodev-ups"), date("Y"));

      $this->reglogin_type                  = $this->read("login_register_type");
      $this->pro_verify                     = $this->read("login_pro_verify");
      $this->auto_login_after_reg           = "yes" == $this->read("auto_login_after_reg");
      $this->show_email_login_form          = "yes" == $this->read("show_email_login_form");
      $this->show_mobile_login_form         = "yes" == $this->read("show_mobile_login_form");
      $this->active_mobile_login_form       = "yes" == $this->read("active_mobile_login_form");
      $this->force_register_form            = $this->read("force_register_form");
      $this->no_popup_alert                 = "yes" == $this->read("no_popup_alert");
      $this->login_mobile_otp               = "mobile" == $this->reglogin_type;
      $this->login_email_otp                = "mailotp" == $this->reglogin_type;
      $this->use_mobile_as_username         = "mobile" == $this->reglogin_type;
      $this->use_email_as_username          = "email" == $this->reglogin_type;
      $this->show_password_field            = "yes" == $this->read("regdef_passwords");
      $this->is_password_field_req          = "yes" == $this->read("regdef_passwords_req");
      $this->reg_add_firstname              = "yes" == $this->read("regdef_firstname");
      $this->is_add_firstname_req           = "yes" == $this->read("regdef_firstname_req");
      $this->reg_add_lastname               = "yes" == $this->read("regdef_lastname");
      $this->is_add_lastname_req            = "yes" == $this->read("regdef_lastname_req");
      $this->reg_add_displayname            = "yes" == $this->read("regdef_displayname");
      $this->is_add_displayname_req         = "yes" == $this->read("regdef_displayname_req");
      $this->reg_add_mobile                 = "yes" == $this->read("regdef_mobile");
      $this->is_add_mobile_req              = "yes" == $this->read("regdef_mobile_req");
      $this->hide_email_field               = "yes" !== $this->read("regdef_email");
      $this->show_email_field               = "yes" == $this->read("regdef_email");
      $this->is_email_field_req             = "yes" == $this->read("regdef_email_req");
      $this->hide_username_field            = "yes" !== $this->read("regdef_username");
      $this->is_username_field_req          = "yes" == $this->read("regdef_username_req");
      $this->auth_expire                    = $this->read("auth_expire", 0);
      $this->sms_expiration                 = $this->read("sms_expiration", "90");
      $this->email_expiration               = $this->read("email_expiration", "120");
      $this->verification_digits            = $this->read("verification_digits", "5");
      $this->verification_email_digits      = $this->read("verification_email_digits", "8");
      $this->verification_email_sender      = $this->read("verify_mail_sender");
      $this->verification_email_sender_name = $this->read("verify_mail_sender_name", get_bloginfo('name', 'display'));
      $this->verification_email_template    = html_entity_decode(stripslashes((string) $this->read("verify_mail_template", "")));
      // empty subject = built-in (translatable) default, resolved when the e-mail is sent
      $this->verification_email_subject     = trim((string) $this->read("verify_mail_subject", ""));

      $this->change_number_text = __("Change Number", "peprodev-ups");
      if ($this->login_mobile_otp) $this->change_number_text = __("Change Number", "peprodev-ups");
      if ($this->login_email_otp) $this->change_number_text  = __("Change Email", "peprodev-ups");

      // default verification e-mail template: assets/mail-template-default[-fa_IR].html (legacy body as fallback)
      $this->def_mail_body               = $this->get_default_mail_body();
      $this->verification_email_template = $this->effective_mail_template($this->verification_email_template);
      $this->default_sender        = "wordpress@" . wp_parse_url(get_bloginfo('url'), PHP_URL_HOST);
      $this->from_name             = !empty($this->verification_email_sender_name) ? trim($this->verification_email_sender_name) : get_bloginfo('name', 'display');
      $this->from_address          = !empty($this->verification_email_sender) ? trim($this->verification_email_sender) : $this->default_sender;
      $this->register_fields       = $this->get_register_fields();
      $this->login_fields          = $this->get_login_fields("sms");
      $this->form_register_fields  = $this->get_form_register_fields("sms");
      $this->verify_mobile_fields  = $this->get_verify_mobile_fields();
      $this->form_resetpass_fields = $this->get_form_resetpass_fields();

      add_filter("pepro_reglogin_get_register_fields", array($this, "pepro_reglogin_get_register_fields"));
      add_action("pepro_reglogin_show_hide_defaul_registeration_fields", array($this, "form_defaul_registeration_fields"), 99999);
      add_action("auth_cookie_expiration", array($this, "auth_cookie_expiration"), 10, 3);


      add_action("init", array($this, "wp_init"));
      add_action("register_form", array($this, "register_form"));
      add_action("user_new_form", array($this, "register_form_admin"));
      add_action("manage_users_extra_tablenav", array($this, "manage_users_extra_tablenav"));
      add_action("user_register", array($this, "user_register"));
      add_action("edit_user_created_user", array($this, "user_register"));
      add_action("show_user_profile", array($this, "show_profile_custom_fields"), 10, 3);
      add_action("edit_user_profile", array($this, "show_profile_custom_fields"), 10, 3);
      add_action("personal_options_update", array($this, "update_profile_custom_fields"));
      add_action("edit_user_profile_update", array($this, "update_profile_custom_fields"));
      add_action("registration_errors", array($this, "registration_errors"), 10, 3);
      add_action("user_profile_update_errors", array($this, "registration_errors_admin"), 10, 3);
      add_action("manage_users_columns", array($this, "manage_users_columns"));
      add_action("manage_users_custom_column", array($this, "manage_users_custom_column"), 100, 3);
      add_action("admin_enqueue_scripts", array($this, "admin_enqueue_scripts"));
      add_action("login_form_register", array($this, "login_form_register"));
      add_action("login_form_logout", array($this, "login_form_logout"));
      add_action("woocommerce_checkout_update_user_meta", array($this, "checkout_update_user_meta"), 10, 2);
      add_action("woocommerce_after_checkout_validation", array($this, "checkout_validate_mobile"), 10, 2);
      add_filter("peprofile_shortcodes", array($this, "add_peprofile_shortcodes"), 11000);
      add_filter("teeny_mce_plugins", array($this, "teeny_mce_plugins"), 10, 2);
      add_shortcode("pepro-login", array($this, "shortcode__pepro_login_form"));
      add_shortcode("pepro-login-form", array($this, "shortcode__pepro_login_form"));
      add_shortcode("pepro-login-popup", array($this, "shortcode__pepro_login_popup"));
      add_shortcode("logout-url", array($this, "shortcode__logout_url"));
      add_shortcode("verified-mobile", array($this, "shortcode__user_verified_mobile"));
      add_shortcode("verified-email", array($this, "shortcode__user_verified_email"));
      add_shortcode("current_url", array($this, "shortcode__current_url"));
      add_shortcode("loggedin", array($this, "shortcode__check_loggedin"));
      add_shortcode("guest", array($this, "shortcode__check_loggedout"));
      add_shortcode("loggedout", array($this, "shortcode__check_loggedout"));
      add_shortcode("pepro-smart-btn", array($this, "shortcode__smart_btn"));
      // administrators can upload SVG icons (Smart Button guest icon); shown only through <img>, which does not run scripts
      add_filter("upload_mimes", function ($mimes) {
        if (current_user_can("manage_options")) $mimes["svg"] = "image/svg+xml";
        return $mimes;
      });
      add_filter("wp_check_filetype_and_ext", function ($data, $file, $filename, $mimes) {
        if (current_user_can("manage_options") && "svg" === strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION))) {
          $data["ext"] = "svg"; $data["type"] = "image/svg+xml";
        }
        return $data;
      }, 10, 4);
      add_shortcode("pepro-sms-subscription", array($this, "shortcode__sms_subscription"));

      add_action("wp_ajax_pepro_reglogin", array($this, "handel_ajax_req"));
      add_action("wp_ajax_nopriv_pepro_reglogin", array($this, "handel_ajax_req"));
      add_action("wp_ajax_pepro_reglogin_test_mail", array($this, "ajax_test_verification_email"));
      add_action("wp_ajax_pepro_reglogin_preview_mail", array($this, "ajax_preview_verification_email"));
      add_action("admin_init", array($this, "maybe_upgrade_mail_template"));

      if (isset($_GET["bulk_mobile_convert"]) && !empty($_GET["bulk_mobile_convert"]) && current_user_can("manage_options") && wp_verify_nonce($_GET["_wpnonce"] ?? "", "peprodev_bulk_mobile_convert")) {
        if (!is_user_logged_in()) return;
        ob_implicit_flush(true);
        ob_start(); ?>
        <!DOCTYPE html>

        <head>
          <style media="screen">
            body {
              font-size: 14px;
              margin: 0;
              font-family: Segoe UI, Tahoma, sans-serif;
            }

            a.button {
              display: inline-block;
              border: none;
              padding: 0.5rem 1rem;
              margin: 0;
              text-decoration: none;
              background: #0069ed;
              color: #ffffff;
              line-height: 1;
              cursor: pointer;
              text-align: center;
              transition: background 250ms ease-in-out, transform 150ms ease;
              appearance: none;
              -webkit-appearance: none;
              -moz-appearance: none;
              border-radius: 4px;
            }

            a.button:hover,
            a.button:focus {
              background: #0053ba;
            }

            a.button:focus {
              outline: 1px solid #fff;
              outline-offset: -4px;
            }

            a.button:active {
              transform: scale(0.99);
            }

            .heading th {
              background: #ebebeb;
              font-weight: bold;
            }

            body> :not(table) {
              padding: 0 1rem;
            }

            table {
              border: none;
              border-collapse: collapse;
              width: 100%;
              position: relative;
              margin-bottom: 3rem;
            }

            table::after {
              content: attr(data-prc);
              bottom: 0;
              left: calc(50% - 40px);
              background: #f6fd0e;
              margin-left: auto;
              display: block;
              position: fixed;
              width: 80px;
              text-align: center;
              font-size: medium;
              padding: 5px 0;
              border-radius: 7px 7px 0 0;
              box-shadow: 0 4px 12px -3px #010101;
            }

            td:nth-last-of-type(2) {
              min-width: max-content;
            }

            tr td {
              padding: 0.5rem 1.5rem;
              word-wrap: break-word;
            }

            tr {
              box-shadow: 0 4px 4px -3px rgba(0, 0, 0, .4);
            }

            tr td:last-of-type,
            tr td:first-of-type {
              min-width: max-content;
            }

            tr.heading th {
              min-width: max-content;
              padding: 1rem 1rem;
              text-align: left;
            }

            .scoolbar {
              overflow: auto;
            }

            th {
              position: -webkit-sticky;
              position: sticky;
              top: 0;
              box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
            }
            #hide_error:checked+table tr.fixed-true{
              display: none;
            }
          </style>
        </head>

        <body>
          <title>Bulk User Mobile Check/Fix</title>
          <h2>Bulk User Mobile Check/Fix | Press ESC to STOP | Developed by Amirhp.com</h2><hr>
          <label for="hide_error">Hide Successful items</label>
          <input type="checkbox" name="" id="hide_error" />
          <table id="data" data-prc='load..'>
            <thead>
              <tr class="heading">
                <th class="thead">#</th>
                <th class="thead">USER NAME</th>
                <th class="thead">USER EMAIL</th>
                <th class="thead">BILLING PHONE</th>
                <th class="thead">DIGITS PHONE</th>
                <th class="thead">PEPRO MOBILE</th>
                <th class="thead">EDIT USER</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $res = get_users();
              if (!empty($res)) {
                ob_implicit_flush(true);
                ob_start();
                echo "<script>document.title = 'In progress ...';</script>";
                $i = 0;
                $steps = floor((count($res) > 300 ? (count($res) / 300) : (count($res) > 200 ? (count($res) / 200) : (count($res) > 100 ? (count($res) / 100) : count($res)))));
                $n = count($res);
                foreach ($res as $key => $res) {
                  $i++;
                  $link          = admin_url("users.php?s={$res->user_email}");
                  $link2         = admin_url("user-edit.php?user_id={$res->ID}#application-passwords-section");
                  $billing_phone = get_the_author_meta("billing_phone", $res->ID);
                  $digits_phone  = get_the_author_meta("digits_phone_no", $res->ID);
                  $pepro_mobile  = get_the_author_meta("user_mobile", $res->ID);
                  $billing_phone = trim($billing_phone);
                  if (empty($pepro_mobile)) {
                    $mobile_to_set = !empty(trim($digits_phone)) ? $digits_phone : (!empty(trim($billing_phone)) ? $billing_phone : "");
                    if (!empty($mobile_to_set)) {
                      update_user_meta($res->ID, "user_mobile", $this->clean_mobile_number($mobile_to_set, "CLEAN_MOBILE_NUMBER", true));
                    }
                  }
                  update_user_meta($res->ID, "pepro_user_is_sms_verified", "yes");
                  $pepro_mobile = get_the_author_meta("user_mobile", $res->ID);
                  $fixed = "yes" == get_the_author_meta("pepro_user_is_sms_verified", $res->ID) && !empty(get_the_author_meta("user_mobile", $res->ID));
                  $bgcolor = $fixed ? "#5ae45a80" : "#e45a8e80";
                  $trow = "<tr id='id_{$res->ID}' class='".($fixed ? "fixed-true" : "fixed-fail")."' style='background: $bgcolor;'>";
                  $pepro_mobile  = get_the_author_meta("user_mobile", $res->ID);
                  echo "$trow
                            <td>" . sprintf("%'05.2f%% — %03d / %03d", min(100, 100 * $i / $n), $i, $n)  . " (" . (get_the_author_meta("pepro_user_is_sms_verified", $res->ID)) . ")</td>
                            <td>{$res->display_name}</td>
                            <td>{$res->user_email}</td>
                            <td>{$billing_phone}</td>
                            <td>{$digits_phone}</td>
                            <td>".get_the_author_meta("user_mobile", $res->ID)."</td>
                            <td><a href='$link' class='button' target='_blank'>SEARCH USER</a> &nbsp; <a href='$link2' class='button' target='_blank'>EDIT USER</a></td>
                          </tr>";
                  if ($i % $steps == 0) {
                    echo "<script>
                            document.title = 'Progressing " . sprintf("%'05.2f%%", min(100, 100 * $i / $n)) . "';
                            document.getElementById('data').attributes['data-prc'].value = '" . sprintf("%'05.2f%%", min(100, 100 * $i / $n)) . "';
                            window.scrollTo(0, document.body.scrollHeight);</script>";
                  }
                  ob_end_flush();
                  ob_flush();
                  flush();
                  ob_start();
                }
                echo "<script>document.title = 'Bulk Mobile Check/Fix Done!';document.getElementById('data').attributes['data-prc'].value = 'Done';</script>";
                ob_end_flush();
              }
              ?>
            </tbody>
          </table>
        </body>
        <?php
        ob_end_flush();
        exit;
      }

      $this->form_class = array();
      if ($this->show_email_login_form) $this->form_class[] = "show_email_login_form";
      if ($this->show_mobile_login_form) $this->form_class[] = "show_mobile_login_form";
      if ($this->no_popup_alert) $this->form_class[] = "no_popup_alert";
      if ($this->login_mobile_otp || $this->login_email_otp) $this->form_class[] = "center_extra_button";
      $this->form_class = implode(" ", apply_filters("pepro_reglogin_action_form_classes", $this->form_class));

      require_once plugin_dir_path(__FILE__) . "include/class-sms-ir.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-faraz.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-kavenegar.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-green.php";
      require_once plugin_dir_path(__FILE__) . "include/abstract-sms-gateway.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-farazsms.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-ippanel-new.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-wpsms.php";
      require_once plugin_dir_path(__FILE__) . "include/class-sms-pwsms.php";
      require_once plugin_dir_path(__FILE__) . "include/class-social-google.php";

      add_action("admin_init", array($this, "check_database"));
    }
    public function check_database(){
      $cur_version = $this->read("subscribers_db_version", NULL);
      // Check if it's the first install or if an update is required
      if (is_null($cur_version) || version_compare($cur_version, $this->db_version, "lt")) {
        $this->create_database(true); // Create or update the database
        $this->set("subscribers_db_version", $this->db_version); // Update the stored version
      }
    }
    public function shortcode__current_url() {
      return esc_url((string) get_the_permalink());
    }
    /**
     * Shortcode "trigger" attribute: a comma separated CSS selector list. Markup characters are
     * removed, so jQuery can never read it as HTML ( $("<img onerror=...>") ).
     */
    public function sanitize_trigger_selector($trigger = "") {
      $trigger = wp_strip_all_tags(html_entity_decode((string) $trigger, ENT_QUOTES, "UTF-8"));
      return trim((string) preg_replace('/[<>`\\\\]/', "", $trigger));
    }
    public function checkout_validate_mobile($fields, $errors) {
      if (isset($fields["billing_phone"])) {
        $valid_mobile = $this->clean_mobile_number($fields["billing_phone"]);
        if ($valid_mobile) {
          $user_id = $this->get_user_by_mobile($valid_mobile);
          if (!is_user_logged_in()) {
            if ($user_id && (int) $user_id > 0) {
              $errors->add("validation", __("The mobile number is currently in use by another account.", "peprodev-ups"));
            }
          }
        } else {
          // $errors->add("validation", _x("You should enter a valid mobile number", "js-translate", "peprodev-ups"));
        }
      }
    }
    public function checkout_update_user_meta($customer_id, $data) {
      if (get_current_user_id() != $customer_id || !current_user_can("edit_user", $customer_id)) return;
      $pepro_mobile  = get_the_author_meta("user_mobile", $customer_id);
      if ((!$pepro_mobile || empty($pepro_mobile)) && (isset($data["billing_phone"]) && !empty($data["billing_phone"]))) {
        update_user_meta($customer_id, "user_mobile", $this->clean_mobile_number($data["billing_phone"]));
        // update_user_meta($customer_id, "pepro_user_is_sms_verified", "yes");
      }
      // update_user_meta($customer_id, "pepro_user_is_email_verified", "yes");
    }
    public function shortcode__sms_subscription($atts = array(), $content = "") {
      $atts = extract(shortcode_atts(array(
        'btnclass'  => "subscribe_btn w-btn us-btn-style_1",
        'subscribe' => __("Subscribe", $this->td),
        'mobile'    => __("Mobile", $this->td),
        'name'      => __("Name", $this->td),
        'verify'    => __("Verify Code", $this->td),
      ), $atts));
      ob_start();
      $ver = defined("PEPRODEVUPS") ? PEPRODEVUPS : $this->version;
      wp_enqueue_script("pepro-login-reg-countdown"         , "{$this->assets_url}assets/jquery.countdown.min.js", array("jquery"), $ver, true);
      wp_enqueue_style("pepro-sms_subscription"             , "{$this->assets_url}assets/subscribe.css", array(), $ver);
      wp_enqueue_script("pepro-sms_subscription"            , "{$this->assets_url}assets/subscribe.js", array("jquery"), $ver, true);
      wp_localize_script("pepro-sms_subscription"           , "_pdss", array(
        "ajaxurl"     => admin_url('admin-ajax.php')        ,
        "nonce"       => wp_create_nonce("peprodev-ups")    ,
        "loading"     => _x("Please wait ..."               , "js-translate", "peprodev-ups"),
        "your_name"   => _x("You should fill in your name"  , "js-translate", "peprodev-ups"),
        "your_mobile" => _x("You should fill in your mobile", "js-translate", "peprodev-ups"),
        "your_otp"    => _x("You should fill in OTP code"   , "js-translate", "peprodev-ups"),
        "error"       => _x("An unknown error occured."     , "js-translate", "peprodev-ups"),
        "resendtime"  => __("Resend Code in (%s)"           , "peprodev-ups"),
        "resendnow"   => __("Resend OTP Code"               , "peprodev-ups"),
        "gohome_url"  => home_url() ,
      ));
      ?>
      <!-- PeproDev Ultimate Profile Solutions SMS Subscription Form -->
      <form class="pepro-sms-subscription pss-container <?php echo $this->form_class; ?>" novalidate action="/" method="POST">
        <div class="pss-subcontainer">
          <div class="pss-input-container pssname">
            <input type="text" id="pssname" onchange="this.setAttribute('value', this.value.trim());" required autocomplete="off" name="pssname" value="<?php echo (get_current_user_id() ? esc_attr(get_the_author_meta("display_name", get_current_user_id())) : ""); ?>" />
            <label for="pssname"><?php echo esc_html($name); ?></label>
          </div>
          <div class="pss-input-container pssmobile">
            <input type="text" id="pssmobile" onchange="this.setAttribute('value', this.value.trim());" required autocomplete="off" name="pssmobile" value="<?php echo (get_current_user_id() ? esc_attr(get_the_author_meta("user_mobile", get_current_user_id())) : ""); ?>" />
            <label for="pssmobile"><?php echo esc_html($mobile); ?></label>
          </div>
          <div class="pss-input-container pssverify hide">
            <input type="text" id="pssverify" class="otp-verification" onchange="this.setAttribute('value', this.value.trim());" autocomplete="off" name="pssverify" value="" />
            <label for="pssverify"><?php echo esc_html($verify); ?></label>
          </div>
          <div class="pss-submit-container">
            <a href="javascript:;" style="display: none;" class="otp-changenum"><?php echo $this->change_number_text; ?></a>
            <a href="javascript:;" style="display: none;" class="otp-resend"><?php printf(__("Resend Code in (%s)", "peprodev-ups"), 60); ?></a>
            <button type="submit" class="<?php echo esc_attr($btnclass); ?>" id="pssverifysms"><?php echo esc_html($subscribe); ?></button>
          </div>
        </div>
      </form>
      <?php
      $htmloutput = ob_get_contents();
      ob_end_clean();
      return $htmloutput;
    }
    public function sendmsg_sms($numbers = "", $message = "", $otp_code = 0) {
      $method   = $this->read("sms_method", "smsir");
      $gateways = (array) apply_filters("pepro_reglogin_sms_verification_gateways", array());
      if (isset($gateways[$method]["fn_send"]) && is_callable($gateways[$method]["fn_send"])) {
        return call_user_func_array($gateways[$method]["fn_send"], func_get_args());
      } else {
        return false;
      }
    }
    public function auth_cookie_expiration($expiration, $user_id, $remember) {
      if ((string) "-1" === (string) $this->auth_expire) {
        return 1000 * YEAR_IN_SECONDS;
      }
      if ((string) "0" === (string) $this->auth_expire) {
        return $expiration;
      }
      if (is_numeric($this->auth_expire) && intval($this->auth_expire) > 0) {
        return ((int) $this->auth_expire) * HOUR_IN_SECONDS;
      }
      return $expiration;
    }
    public function shortcode__smart_btn($atts = array(), $content = "") {
      global $PeproDevUPS_Profile;
      $login       = __("Login", "peprodev-ups");
      $register    = __("Register", "peprodev-ups");
      $recover     = __("Recover Password", "peprodev-ups");
      $profile_url = $PeproDevUPS_Profile->get_profile_page(["i" => current_time("timestamp")]);      ;
      $atts        = extract(shortcode_atts(array(
        "loggedin_text"         => "Hi {display_name}",
        "loggedin_href"         => $profile_url,
        "loggedin_avatar"       => "yes",
        "loggedin_avatar_size"  => "32",
        "loggedin_class"        => "",
        "loggedout_text"        => "Login/Register",
        "loggedout_form"        => "login",
        "loggedout_class"       => "",
        "trigger"               => "",
        "login_popup_title"     => $login,
        "register_popup_title"  => $register,
        "resetpass_popup_title" => $recover,
        "loggedout_icon"        => "",
      ), $atts));
      ob_start();
      $uniqid = uniqid("peprodev-smartbtn--");
      if (is_user_logged_in()) {
        $avatar = "";
        $cur_user = get_current_user_id();
        if ("yes" == $loggedin_avatar) {
          $avatar = get_avatar($cur_user, $loggedin_avatar_size);
        }
        $matches = array();
        // author input: safe HTML only; user fields are escaped below
        $loggedin_text = wp_kses_post($loggedin_text);
        if (!empty($loggedin_text)) {
          preg_match('#\{(.*?)\}#', $loggedin_text, $matches);
          foreach ($matches as $match) {
            $user_meta = $this->is_private_user_field($match) ? "" : get_the_author_meta($match, $cur_user);
            $loggedin_text = str_replace("{{$match}}", esc_html(is_scalar($user_meta) ? $user_meta : ""), $loggedin_text);
          }
        }
        echo "<style>
        .peprodev-smart-btn.logged-in .avatar.photo {
        float: left;
        border-radius: 34px;
        margin-right: 0.4rem;
        margin-left: 0;
        }
        [dir='rtl'] .peprodev-smart-btn.logged-in .avatar.photo {
        float: right;
        margin-right: 0;
        margin-left: 0.4rem;
        }

        .peprodev-smart-btn.logged-in {
        vertical-align: middle;
        line-height: 32px;
        }</style>";
        echo "<a id='" . esc_attr($uniqid) . "' href='" . esc_url($loggedin_href) . "' class='peprodev-ultimate-profile-solution peprodev-smart-btn logged-in " . esc_attr($loggedin_class) . "'>{$avatar}$loggedin_text</a>";
      } else {
        $trigger = $this->sanitize_trigger_selector($trigger);
        $trigger = !empty($trigger) ? ",$trigger" : "";
        $loggedout_text = wp_kses_post($loggedout_text);
        $guest_icon = $this->smart_btn_guest_icon_html($loggedout_icon);
        if ("" !== $guest_icon) $loggedout_text = $guest_icon . "<span class='peprodev-smart-btn__text'>{$loggedout_text}</span>";
        echo "[pepro-login-popup trigger='#".esc_attr($uniqid . $trigger)."' title='".esc_attr($login_popup_title)."' reg_title='".esc_attr($register_popup_title)."' reset_title='".esc_attr($resetpass_popup_title)."' active='".esc_attr($loggedout_form)."'] <a id='".esc_attr($uniqid)."' href='".esc_attr($profile_url)."' class='peprodev-ultimate-profile-solution peprodev-smart-btn logged-out ".esc_attr($loggedout_class)."'>$loggedout_text</a>";
      }

      $htmloutput = ob_get_contents();
      ob_end_clean();
      return do_shortcode($htmloutput);
    }
    /**
     * User fields the Smart Button text may print ({display_name} ...). Anything else (password hash, keys,
     * OTP codes, contact data) could be placed by a post author inside an image URL and leak from every viewer.
     * Extend with the "peprodev_ups_public_user_fields" filter.
     */
    public function is_private_user_field($key = "") {
      $public = (array) apply_filters("peprodev_ups_public_user_fields", array("first_name", "last_name", "display_name", "nickname", "description", "user_firstname", "user_lastname", "user_nicename", "user_url"));
      return !in_array(strtolower(trim((string) $key)), $public, true);
    }
    /**
     * Icon shown before the Smart Button text for guests: the built-in user icon, an image picked in
     * Login/Register > Smart Button, or nothing. The shortcode attribute loggedout_icon="no" or an image URL wins.
     */
    public function smart_btn_guest_icon_html($attr = "") {
      $attr = trim((string) $attr);
      $mode = "" !== $attr ? (in_array(strtolower($attr), array("no", "none", "false", "0"), true) ? "none" : "custom") : (string) $this->read("smart_btn_guest_icon_mode", "default");
      $url  = "" !== $attr ? $attr : (string) $this->read("smart_btn_guest_icon", "");
      if ("none" === $mode) return "";
      $style = "<style>.peprodev-smart-btn.logged-out{display:inline-flex;align-items:center;gap:.45em}.peprodev-smart-btn__icon{display:inline-flex;width:1.6em;height:1.6em;flex:none}.peprodev-smart-btn__icon svg,.peprodev-smart-btn__icon img{width:100%;height:100%;object-fit:contain;border-radius:50%}</style>";
      if ("custom" === $mode && "" !== $url) {
        return $style . "<span class='peprodev-smart-btn__icon' aria-hidden='true'><img src='" . esc_url($url) . "' alt='' /></span>";
      }
      return $style . "<span class='peprodev-smart-btn__icon' aria-hidden='true'><svg viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'><circle cx='12' cy='12' r='10.2' opacity='.35'/><circle cx='12' cy='9.6' r='3.4'/><path d='M5.9 18.4c1.3-2.2 3.5-3.4 6.1-3.4s4.8 1.2 6.1 3.4'/></svg></span>";
    }
    public function shortcode__check_loggedin($params, $content = null) {
      if (is_user_logged_in()) {
        return do_shortcode($content);
      }
      return "";
    }
    public function shortcode__check_loggedout($params, $content = null) {
      if (!is_user_logged_in()) {
        return do_shortcode($content);
      }
      return "";
    }
    public function convert_to_english($string) {
      $newNumbers = range(0, 9);
      // 1. Persian HTML decimal
      $persianDecimal = array('&#1776;', '&#1777;', '&#1778;', '&#1779;', '&#1780;', '&#1781;', '&#1782;', '&#1783;', '&#1784;', '&#1785;');
      // 2. Arabic HTML decimal
      $arabicDecimal = array('&#1632;', '&#1633;', '&#1634;', '&#1635;', '&#1636;', '&#1637;', '&#1638;', '&#1639;', '&#1640;', '&#1641;');
      // 3. Arabic Numeric
      $arabic = array('٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩');
      // 4. Persian Numeric
      $persian = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');

      $string =  str_replace($persianDecimal, $newNumbers, $string);
      $string =  str_replace($arabicDecimal, $newNumbers, $string);
      $string =  str_replace($arabic, $newNumbers, $string);
      return str_replace($persian, $newNumbers, $string);
    }
    public function var_dump($value = '') {
      ob_start();
      var_dump($value);
      $htmloutput = ob_get_contents();
      ob_end_clean();
      return $htmloutput;
    }
    public function get_registeration_form_defaul_fields() {
      $form_default_fields = array(
        "regdef_firstname"       => __("User First name", "peprodev-ups"),
        "regdef_lastname"        => __("User Last name", "peprodev-ups"),
        "regdef_displayname"     => __("User Display name", "peprodev-ups"),
        "regdef_mobile"          => __("Mobile Field", "peprodev-ups"),
        "regdef_email"           => __("Email Field", "peprodev-ups"),
        "regdef_username"        => __("Username Field", "peprodev-ups"),
        "regdef_passwords"       => __("Password Fields", "peprodev-ups"),
      );
      if ($this->_wc_activated()) {
        $_wc_active = array(
          "regdef_wc_country" => __("WooCommerce Billing Country", "peprodev-ups"),
          "regdef_wc_state"   => __("WooCommerce Billing State", "peprodev-ups"),
          "regdef_wc_city"    => __("WooCommerce Billing City", "peprodev-ups"),
        );
        $form_default_fields = array_merge($form_default_fields, $_wc_active);
      }
      return apply_filters("pepro_reglogin_get_registeration_form_defaul_fields", $form_default_fields);
    }
    public function _wc_activated() {
      if (!function_exists('is_woocommerce') || !class_exists('woocommerce')) return false;
      return true;
    }
    public function _ld_activated() {
      return defined('LEARNDASH_LMS_PLUGIN_DIR') && function_exists("learndash_user_get_enrolled_courses");
    }
    public function _vc_activated() {
      if (defined('WPB_VC_VERSION')) return true;
      return false;
    }
    public function form_defaul_registeration_fields() {
      $form_default_fields = $this->get_registeration_form_defaul_fields();
      foreach ($form_default_fields as $key => $value) {
      ?>
        <div class="register-field-single pd-deffield _no_opt_fields <?php echo esc_attr($key); ?> ">
          <div class="register-field-single-title">
            <div class="field-opt-<?php echo esc_attr($key); ?> checkbox-wrapper pd-deffield-row">
              <label class="pd-deffield-main">
                <input autocomplete="off" type="checkbox" class='form-checkbox iostoggle single-required main_checkbox <?php echo esc_attr($key); ?>' <?php echo checked($this->read($key) === "yes", true); ?> name="<?php echo esc_attr($key); ?>" />
                <span><?php echo esc_html($value); ?></span>
                <input name="type" value="<?php echo esc_attr($key); ?>" autocomplete="off" type="hidden" class="form-input meta-name" />
              </label>
              <label class="pd-deffield-req" title="<?php esc_attr_e("Required?", "peprodev-ups"); ?>">
                <input autocomplete="off" type="checkbox" class='form-checkbox single-required is_required' <?php echo checked($this->read("{$key}_req") === "yes", true); ?> name="<?php echo esc_attr($key); ?>-req" />
                <span><?php esc_html_e("Required?", "peprodev-ups"); ?></span>
              </label>
            </div>
          </div>
        </div>
      <?php
      }
    }
    public function pepro_reglogin_get_register_fields($fields = array()) {
      $reg_add_firstname   = array(
        "meta_name"    => "first_name",
        "type"         => "text",
        "title"        => __("First Name", "peprodev-ups"),
        "placeholder"  => "",
        "classes"      => "",
        "attributes"   => "",
        "default"      => "",
        "login"        => "yes",
        "verification" => "yes",
        "is-required"  => $this->is_add_firstname_req ? "yes" : "no",
        "is-editable"  => "no",
        "is-public"    => "yes",
        "in-column"    => "yes",
      );
      $reg_add_lastname    = array(
        "meta_name"    => "last_name",
        "type"         => "text",
        "title"        => __("Last Name", "peprodev-ups"),
        "placeholder"  => "",
        "classes"      => "",
        "attributes"   => "",
        "default"      => "",
        "login"        => "yes",
        "verification" => "yes",
        "is-required"  => $this->is_add_lastname_req ? "yes" : "no",
        "is-editable"  => "no",
        "is-public"    => "yes",
        "in-column"    => "yes",
      );
      $reg_add_displayname = array(
        "meta_name"    => "display_name",
        "type"         => "text",
        "title"        => __("Display Name", "peprodev-ups"),
        "placeholder"  => "",
        "classes"      => "",
        "attributes"   => "",
        "default"      => "",
        "login"        => "yes",
        "verification" => "yes",
        "is-required"  => $this->is_add_displayname_req ? "yes" : "no",
        "is-editable"  => "no",
        "is-public"    => "yes",
        "in-column"    => "yes",
      );
      if ($this->reg_add_mobile || is_admin()) {
        array_push($fields, array(
          "meta_name"   => "user_mobile",
          "type"        => "mobile",
          "title"       => __("Mobile", "peprodev-ups"),
          "placeholder" => __("Mobile", "peprodev-ups"),
          "default"     => "",
          "is-required" => "no",
          "is-public"   => "yes",
          "is-editable" => "yes",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "mobile-verification force-ltr",
          "attributes"  => "pattern=" . esc_attr("^(\+98|0098|98|0)?9\d{9}$") . " data-error-text=\"" . esc_attr__("Enter mobile number with English numbers,<br>e.g. <en>09123456789</en>", "peprodev-ups") . "\" maxlength=14",
        ));
      }

      if ($this->_wc_activated()) {
        if ("yes" == $this->read("regdef_wc_city")) {
          $reg_add_city = array(
            "meta_name"   => "billing_city",
            "type"        => "text",
            "title"       => __("City", "peprodev-ups"),
            "is-required" => "yes" == $this->read("regdef_wc_city_req") ? "yes" : "no",
            "is-public"   => "yes",
            "is-editable" => "no",
            "in-column"   => "no",
          );
          array_unshift($fields, $reg_add_city);
        }
        if ("yes" == $this->read("regdef_wc_state")) {
        $reg_add_state = array(
            "meta_name"   => "billing_state",
            "type"        => "wc_state",
            "title"       => __("State / County", "peprodev-ups"),
            "is-required" => "yes" == $this->read("regdef_wc_state_req") ? "yes" : "no",
            "is-public"   => "yes",
            "is-editable" => "no",
            "in-column"   => "no",
          );
          array_unshift($fields, $reg_add_state);
        }
        if ("yes" == $this->read("regdef_wc_country")) {
        $reg_add_country = array(
            "meta_name"   => "billing_country",
            "type"        => "wc_country",
            "title"       => __("Country / Region", "peprodev-ups"),
            "is-required" => "yes" == $this->read("regdef_wc_country_req") ? "yes" : "no",
            "is-public"   => "yes",
            "is-editable" => "no",
            "in-column"   => "no",
          );
          array_unshift($fields, $reg_add_country);
        }
      }
      if ($this->reg_add_displayname) {
        array_unshift($fields, $reg_add_displayname);
      }
      if ($this->reg_add_lastname) {
        if (!is_admin()) { array_unshift($fields, $reg_add_lastname); }
      }
      if ($this->reg_add_firstname) {
        if (!is_admin()) { array_unshift($fields, $reg_add_firstname); }
      }
      return apply_filters("pepro_reglogin_get_register_fields_altered", $fields);
    }
    public function shortcode__user_verified_email($atts = array(), $content = "") {
      extract(shortcode_atts(array("reverse" => ""), $atts));
      $verified = get_the_author_meta("pepro_user_is_email_verified", get_current_user_id());
      if (!is_user_logged_in()) $verified = "no";
      if (!empty($reverse)) {
        $return = "yes" !== $verified ? do_shortcode($content) : "";
      } else {
        $return = "yes" === $verified ? do_shortcode($content) : "";
      }
      return $return;
    }
    public function shortcode__user_verified_mobile($atts = array(), $content = "") {
      extract(shortcode_atts(array("reverse" => ""), $atts));
      $verified = get_the_author_meta("pepro_user_is_sms_verified", get_current_user_id());
      if (!is_user_logged_in()) $verified = "no";
      if (!empty($reverse)) {
        $return = "yes" !== $verified ? do_shortcode($content) : "";
      } else {
        $return = "yes" === $verified ? do_shortcode($content) : "";
      }
      return $return;
    }
    public function get_wc_countries() {
      if (function_exists("WC")) {
        return wp_json_encode(array_merge(WC()->countries->get_allowed_country_states(), WC()->countries->get_shipping_country_states()));
      }
      return wp_json_encode(array());
    }
    public function get_wc_iran_cities() {
      include plugin_dir_path(__FILE__) . "/include/class-iran-cities.php";
      return apply_filters("pepro_reglogin_get_iran_cities", $cities);
    }
    public function enqueue_shortcode_styles($args = array()) {
      static $shared_assets_printed = false, $form_css = null;
      $ver = defined("PEPRODEVUPS") ? PEPRODEVUPS : $this->version;
      // form CSS is printed inline with the form (the shortcode runs after wp_head), so the same file is not enqueued again
      if (null === $form_css) $form_css = (string) @file_get_contents(plugin_dir_path(__FILE__) . "assets/main-form.css");
      echo "<style id='_peprodev_profile_login_css'>" . $form_css . "</style>";
      wp_register_style("pepro-login-reg-formaction"  , false, array(), $ver);
      wp_enqueue_style("pepro-login-reg-formaction");
      wp_enqueue_style("pepro-login-reg-confirm"      , "{$this->assets_url}assets/jquery-confirm.css", array(), $ver);
      wp_enqueue_script("pepro-login-reg-confirm"     , "{$this->assets_url}assets/jquery-confirm.js", array("jquery"), $ver, true);
      wp_enqueue_script("pepro-login-reg-popper"      , "{$this->assets_url}assets/popper.min.js", array("jquery"), $ver, true);
      wp_enqueue_script("pepro-login-reg-tippy-bundle", "{$this->assets_url}assets/tippy-bundle.umd.min.js", array("jquery"), $ver, true);
      // moment.js (~1.4MB with timezone data) is no longer needed by the form; kept registered for third-party code depending on these handles
      wp_register_script("pepro-login-reg-moment"     , "{$this->assets_url}assets/moment-with-locales.js", array("jquery"), $ver, true);
      wp_register_script("pepro-login-reg-moment-tz"  , "{$this->assets_url}assets/moment-timezone-with-data.js", array("pepro-login-reg-moment"), $ver, true);
      wp_enqueue_script("pepro-login-reg-countdown"   , "{$this->assets_url}assets/jquery.countdown.min.js", array("jquery"), $ver, true);
      wp_enqueue_script("pepro-login-reg-formaction"  , "{$this->assets_url}assets/main-form-ajax.js", array("jquery"), $ver, true);
      remove_all_filters("wp_date");
      remove_all_filters("date_i18n");
      if (!$shared_assets_printed) {
        wp_localize_script("pepro-login-reg-formaction", "pepro_reglogin_shared", array(
          "countries"   => $this->get_wc_countries(),
          "iran_cities" => $this->get_wc_iran_cities(),
        ));
      }
      wp_localize_script("pepro-login-reg-formaction", $args["uniqd"], array(
        "instance"          => $args["uniqd"],
        "trigger"           => $args["trigger"] ?? "",
        "ajaxurl"           => admin_url('admin-ajax.php'),
        "timezone"          => function_exists("wp_timezone_string") ? wp_timezone_string() : (string) get_option("timezone_string"),
        "nonce"             => wp_create_nonce("peprodev-ups"),
        "loading"           => _x("Please wait ...", "js-translate", "peprodev-ups"),
        "error"             => _x("An unknown error occured.", "js-translate", "peprodev-ups"),
        "errorTxt"          => _x("Error", "js-translate", "peprodev-ups"),
        "gohome_txt"        => _x("Go Home", "js-translate", "peprodev-ups"),
        "gohome_url"        => home_url(),
        "resendtime"        => __("Resend Code in (%s)", "peprodev-ups"),
        "resendnow"         => __("Resend OTP Code", "peprodev-ups"),
        'select_state_text' => esc_attr__("Select an option&hellip;", "peprodev-ups"),
        'placeholder_state' => esc_attr__("Enter State / County &hellip;", "peprodev-ups"),
        'placeholder_city'  => esc_attr__("Enter City &hellip;", "peprodev-ups"),
        "confirmTxt"        => _x("Confirm", "js-translate", "peprodev-ups"),
        "successTtl"        => _x("Success", "js-translate", "peprodev-ups"),
        "submitTxt"         => _x("Submit", "js-translate", "peprodev-ups"),
        "loginTxt"          => _x("Login", "js-translate", "peprodev-ups"),
        "okTxt"             => _x("Okay", "js-translate", "peprodev-ups"),
        "txtYes"            => _x("Yes", "js-translate", "peprodev-ups"),
        "txtNop"            => _x("No", "js-translate", "peprodev-ups"),
        "cancelbTn"         => _x("Cancel", "js-translate", "peprodev-ups"),
        "fixerr"            => _x("One or more fields have an error. Please check and try again.", "js-translate", "peprodev-ups"),
        "closeTxt"          => _x("Close", "js-translate", "peprodev-ups"),
        "check_validity"    => _x("Please check this field validity", "js-translate", "peprodev-ups"),
        "check_required"    => _x("This field is required, Please check its validity", "js-translate", "peprodev-ups"),
        "captcha"           => _x("<strong>Error:</strong> Please check the reCAPTCHA challenge.", "reg-form-error", "peprodev-ups"),
      ));
      if (!$shared_assets_printed) {
        wp_add_inline_style("pepro-login-reg-formaction", (string) $this->read("login_custom_css", ""));
        $this->add_recaptcha_js();
      }
      $shared_assets_printed = true;
    }
    public function verify_user_mobile_email_inline() {
      if ($this->pro_verify == "none") return "";
      $uniqd = uniqid("pepro_verify_");
      ob_start();
      $this->enqueue_shortcode_styles(array("uniqd" => $uniqd,));
      if (get_current_user_id()) {
        ?>
        <div class='overview-wrap' id='address'><h2 class='title-1'><?php esc_html_e("Verification Setting", "peprodev-ups");?></h2></div>
        <div class="tabbed-wrapper">
          <div class="tab-names">
            <?php if ( $this->pro_verify == "email" || $this->pro_verify == "both" ) : ?>
              <a href='javascript:;' class='change-tab <?php echo $this->pro_verify == "both" || $this->pro_verify == "email" ? "active" : "";?>' data-tab='email_verify'><?php esc_html_e("Verify Email", "peprodev-ups"); ?></a>
            <?php endif; ?>
            <?php if ( $this->pro_verify == "sms" || $this->pro_verify == "both" ) : ?>
              <a href='javascript:;' class='change-tab <?php echo $this->pro_verify == "sms" ? "active" : "";?>' data-tab='sms_verify'><?php esc_html_e("Verify Mobile", "peprodev-ups"); ?></a>
            <?php endif; ?>
          </div>
          <div class="tab-content">
            <?php if ( $this->pro_verify == "email" || $this->pro_verify == "both" ) : ?>
              <div data-tab="email_verify" class="tab-entry card <?php echo $this->pro_verify == "both" || $this->pro_verify == "email" ? "active" : "";?>">
                <div class="card">
                  <div class="card-body">
                    <div class="pepro-verify-container" id="<?php echo esc_attr($uniqd); ?>" data-pepro-reglogin="<?php echo esc_attr($uniqd); ?>">
                      <!-- PeproDev Ultimate Profile Solutions Verify email Form -->
                      <form class="pepro-verify inline <?php echo $this->form_class; ?>" id="pepro-verify-inline" method="post">
                        <?php
                        if ("yes" == get_the_author_meta("pepro_user_is_email_verified", get_current_user_id())) {
                        ?>
                          <div id="login_error" class="login_error success">
                            <?php
                            _e("You Email address is already verified!", "peprodev-ups");
                            ?>
                          </div>
                        <?php
                        } else {
                        ?>
                          <div id="login_error" class="login_error error">
                            <?php
                            _e("You Email address is not verified!", "peprodev-ups");
                            ?>
                          </div>
                        <?php
                        }
                        ?>
                        <?php
                        $this->printout_fields(array(
                          "style"           => "div",
                          "row_class"       => "pepro-login-reg-field",
                          "item_class"      => "form-control",
                          "loop_fields"     => apply_filters("pepro_reglogin_shortcode_verify_email_fields", $this->get_verify_email_fields("btn btn-lg btn-info btn-block loadingRings")),
                          "skip_not_public" => true,
                          "skip_recaptcha"  => false,
                          "echo"            => true,
                        ));
                        ?>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>
            <?php if ( $this->pro_verify == "sms" || $this->pro_verify == "both" ) : ?>
              <div data-tab="sms_verify" class="tab-entry card <?php echo $this->pro_verify == "sms" ? "active" : "";?>">
                <div class="card">
                  <div class="card-body">
                    <div class="pepro-verify-container" id="<?php echo esc_attr($uniqd); ?>" data-pepro-reglogin="<?php echo esc_attr($uniqd); ?>">
                      <!-- PeproDev Ultimate Profile Solutions Verify mobile Form -->
                      <form class="pepro-verify inline <?php echo $this->form_class; ?>" id="pepro-verify-inline-force" method="post">
                        <?php
                        if ("yes" == get_the_author_meta("pepro_user_is_sms_verified", get_current_user_id())) {
                        ?>
                          <div id="login_error" class="login_error success">
                            <?php
                            _e("You mobile is already verified!", "peprodev-ups");
                            ?>
                          </div>
                        <?php
                        } else {
                        ?>
                          <div id="login_error" class="login_error error">
                            <?php
                            _e("You mobile is not verified!", "peprodev-ups");
                            ?>
                          </div>
                        <?php
                        }
                        $this->printout_fields(array(
                          "style"           => "div",
                          "row_class"       => "pepro-login-reg-field",
                          "item_class"      => "form-control",
                          "loop_fields"     => apply_filters("pepro_reglogin_shortcode_verify_mobile_fields", $this->get_verify_mobile_fields("btn btn-lg btn-info btn-block loadingRings", 1)),
                          "skip_not_public" => true,
                          "skip_recaptcha"  => false,
                          "echo"            => true,
                        ));
                        ?>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            <?php endif; ?>

          </div>
        </div>
        <?php
      }
      $htmloutput = ob_get_contents();
      ob_end_clean();
      return $htmloutput;
    }
    private function parseTemplate($contents) {
      preg_match('!/\*[^*]*\*+([^/][^*]*\*+)*/!', $contents, $themeinfo);
      $ss = str_ireplace(array("\n"), "|", $themeinfo[0]);
      $ss = substr($ss, 4, -3);
      $ss = str_ireplace(array("\n", "\r\n", "\r"), "", $ss);
      $styleExifDAta = array();
      foreach (explode("|", $ss) as $tt) {
        $uu = explode(":", $tt);
        $styleExifDAta[strtolower($uu[0])] = substr($uu[1], 1);
      }
      return $styleExifDAta;
    }
    public function get_user_by_mobile($mobile = "") {
      $users = get_users(
        array(
          "meta_key"     => "user_mobile",
          "meta_value"   => $this->clean_mobile_number($mobile),
          "meta_compare" => "=",
          "order"        => "ASC",
          "orderby"      => "registered",
          "fields"       => "ID",
          "number"       => "1",
        )
      );
      return $users ? $users[0] : false;
    }
    public function get_users_by_mobile($mobile = "") {
      if (empty($mobile)) return false;
      $users = get_users(
        array(
          "meta_key"     => 'user_mobile',
          "meta_value"   => $this->clean_mobile_number($mobile),
          "meta_compare" => '=',
          "order"        => 'ASC',
          "orderby"      => 'registered',
          "fields"       => "ID",
        )
      );
      return $users;
    }
    public function mobile_is_valid($mobile = "", $field_id = "") {
      if (empty($mobile)) {
        $preg_match = false;
      } else {
        $preg_match = preg_match('/^(\+98|0098|98|0)?9\d{9}$/', $this->convert_to_english($mobile));
      }
      return apply_filters("pepro_reglogin_mobile_is_valid", $preg_match, $mobile, $field_id);
    }
    public function clean_mobile_number($mobile="", $field_id="CLEAN_MOBILE_NUMBER", $bypass_valid=false) {
      $mobile = $this->convert_to_english($mobile);
      if ($this->mobile_is_valid($mobile, $field_id) || $bypass_valid === true) {
        $mobile = preg_replace('/^(0098|\+98|98|0)/', '', $mobile);
        return $mobile;
      }
      return false;
    }
    public function shortcode__logout_url($atts = array(), $content = "") {
      $atts = extract(shortcode_atts(array(
        'redirect' => '',
        'button'   => '',
        'class'    => '',
        'extras'   => '',
      ), $atts));
      // CVE-2026-4791: button/extras are author input, only safe HTML is kept
      $link = is_user_logged_in() ? esc_url(wp_logout_url(esc_url_raw((string) $redirect))) : "#";
      if (!empty($button)) {
        return "<a href='$link' class='" . esc_attr($class) . "' >" . wp_kses_post($button) . "</a>";
      }
      if (!empty($extras)) {
        return str_replace("{url}", $link, wp_kses_post($extras));
      }
      if (!empty($content)) {
        return str_replace("{url}", $link, wp_kses_post($content));
      }
      return $link;
    }
    public function add_peprofile_shortcodes($array = array()) {
      $array["pepro-login-form"] = array(
        "sample" => "[pepro-login-form]" . PHP_EOL . "Hi [user meta='user_firstname'], to sign out [logout-url button='Click here']" . PHP_EOL . "You can also check your profile from [pepro-profile-url button='here']" . PHP_EOL . "[/pepro-login-form]",
        "title"  => __("Login/Register Inline form", "peprodev-ups"),
        "syntax" => array(
          "before"       => __("Content before form", "peprodev-ups"),
          "after"        => __("Content after form", "peprodev-ups"),
          "title"        => __("Login Form title", "peprodev-ups"),
          'active'       => __("Default active form: login/register/resetpass", "peprodev-ups"),
          "reg_title"    => __("Register Form title", "peprodev-ups"),
          "reset_title"  => __("Reset Password Form title", "peprodev-ups"),
          __("content between shortcode tags", "peprodev-ups") => __("Content to show to logged in users", "peprodev-ups"),
        ),
      );
      $array["pepro-login-popup"] = array(
        "sample" => "[pepro-login-popup button='Open Login']" . PHP_EOL . "[pepro-login-popup trigger='#popup']<a id='popup' href='#'>Login/Register</a>",
        "title"  => __("Login/Register Popup form", "peprodev-ups"),
        "syntax" => array(
          "trigger"      => __("A jQuery selector to trigger popup", "peprodev-ups"),
          "button"       => __("Trigger call-to-action anchor text, leave empty to use jQuery trigger", "peprodev-ups"),
          "class"        => __("Trigger call-to-action anchor class", "peprodev-ups"),
          "before"       => __("Content before form", "peprodev-ups"),
          "after"        => __("Content after form", "peprodev-ups"),
          "before_popup" => __("Content before popup form", "peprodev-ups"),
          "after_popup"  => __("Content after popup form", "peprodev-ups"),
          "title"        => __("Login Form title", "peprodev-ups"),
          'active'       => __("Default active form: login/register/resetpass", "peprodev-ups"),
          "reg_title"    => __("Register Form title", "peprodev-ups"),
          "reset_title"  => __("Reset Password Form title", "peprodev-ups"),
          "extras"       => __("Content instead of trigger call-to-action", "peprodev-ups"),
          __("content between shortcode tags", "peprodev-ups") => __("Content instead of trigger call-to-action", "peprodev-ups"),
        ),
      );
      $array["logout-url"] = array(
        "sample" => "[logout-url]",
        "title"  => __("Returns Logout URL/Link", "peprodev-ups"),
        "syntax" => array(
          "redirect" => __("URL to redirect on logout", "peprodev-ups"),
          "button"  => __("Logout call-to-action anchor text, leave empty to return url", "peprodev-ups"),
          "class"   => __("Logout call-to-action anchor class", "peprodev-ups"),
          "extras"  => __("Content instead of Logout call-to-action, use {url} to replace with logout link", "peprodev-ups"),
          __("content between shortcode tags", "peprodev-ups")  => __("Content instead of Logout call-to-action, use {url} to replace with logout link", "peprodev-ups"),
        ),
      );
      $array["verified-email"] = array(
        "sample" => "[verified-email]Content for users with verified email[/verified-email]",
        "title"  => __("Show content if user has verified Email", "peprodev-ups"),
        "syntax" => array(
          "reverse=1" => __("Show Content between tags if opposite of the condition is true", "peprodev-ups"),
          __("content between shortcode tags", "peprodev-ups")  => __("Content to show if condition were true, can use other shortcodes too", "peprodev-ups"),
        ),
      );
      $array["verified-mobile"] = array(
        "sample" => "[verified-mobile]Content for users with verified mobile[/verified-mobile]",
        "title"  => __("Show content if user has verified Mobile", "peprodev-ups"),
        "syntax" => array(
          "reverse=1" => __("Show Content between tags if opposite of the condition is true", "peprodev-ups"),
          __("content between shortcode tags", "peprodev-ups")  => __("Content to show if condition were true, can use other shortcodes too", "peprodev-ups"),
        ),
      );
      $array["loggedin"] = array(
        "sample" => "[loggedin]some text or shortcode[/loggedin]",
        "title"  => __("Show content if user is Logged In", "peprodev-ups"),
        "syntax" => array(
          __("content between shortcode tags", "peprodev-ups")  => __("Content to show if condition were true, can use other shortcodes too", "peprodev-ups"),
        ),
      );
      $array["guest"] = array(
        "sample" => "[guest]some text or shortcode[/guest]",
        "title"  => __("Show content if user is Guest", "peprodev-ups"),
        "syntax" => array(
          __("content between shortcode tags", "peprodev-ups")  => __("Content to show if condition were true, can use other shortcodes too", "peprodev-ups"),
        ),
      );
      $array["loggedout"] = array(
        "sample" => "[loggedout]some text or shortcode[/loggedout]",
        "title"  => __("Show content if user is Logged Out", "peprodev-ups"),
        "syntax" => array(
          __("content between shortcode tags", "peprodev-ups")  => __("Content to show if condition were true, can use other shortcodes too", "peprodev-ups"),
        ),
      );
      return $array;
    }
    /**
     * Resolve the profile logo (Settings > Profile > Profile Logo Image) to a usable image URL.
     * Prefers the stored URL when it points to an image file, falls back to the attachment id.
     *
     * @return string image URL or empty string when no valid logo is set
     */
    public function get_profile_logo_url() {
      $url = trim(html_entity_decode((string) $this->read("custom_logo", ""), ENT_QUOTES));
      $id  = absint($this->read("custom_logo_id", 0));
      // older versions saved the (non-existent) bundled placeholder icon as the logo; treat it as "not set"
      if ("/profile/libs/templates/images/icon/logo.png" === substr((string) wp_parse_url($url, PHP_URL_PATH), -44)) {
        $url = "";
      }
      if (!empty($url)) {
        $url  = esc_url_raw($url);
        $type = wp_check_filetype(wp_parse_url($url, PHP_URL_PATH) ?: "");
        if (!empty($url) && !empty($type["type"]) && 0 === strpos($type["type"], "image/")) {
          return $url;
        }
      }
      if ($id && wp_attachment_is_image($id)) {
        $att_url = wp_get_attachment_image_url($id, "full");
        if ($att_url) return $att_url;
      }
      return "";
    }
    /**
     * Logo markup printed as the first child of the front-end login/register container.
     *
     * @return string html or empty string when no logo is set
     */
    public function get_login_form_logo_html() {
      $url = $this->get_profile_logo_url();
      if (empty($url)) return "";
      return '<div class="pepro-login-logo"><img src="' . esc_url($url) . '" alt="' . esc_attr(get_bloginfo("name", "display")) . '" loading="eager" decoding="async"></div>';
    }
    public function shortcode__pepro_login_form($atts = array(), $content = "") {
      if (is_user_logged_in()) return $content;
      extract(
        shortcode_atts(array(
          'before'      => '',
          'after'       => '',
          'title'       => '',
          'redirect_to' => '',
          'class'       => 'inline-form',
          'active'      => 'login', /*login register resetpass*/
          'reg_title'   => '',
          'reset_title' => '',
          'trigger'     => '',
          'loggedout'   => 'yes',
        ), $atts)
      );
      // shortcode attributes are author input: a CSS selector for trigger, HTML only through wp_kses_post
      $trigger = $this->sanitize_trigger_selector($trigger);
      ob_start();
      $uniqd = uniqid("pepro_reg_login_");
      $condition = !is_user_logged_in();
      $redirect_to = do_shortcode($redirect_to);
      $this->enqueue_shortcode_styles(array("uniqd" => $uniqd, "trigger" => $trigger,));
      if ("0" == $redirect_to) $redirect_to = esc_url_raw(home_url(add_query_arg(NULL, NULL)));
      if ($this->startsWith($redirect_to, "#")) $redirect_to = esc_url_raw(home_url(add_query_arg(NULL, NULL)) . $redirect_to);
      $def_redirect_to = $this->get_form_redirect_to($redirect_to);
      ?>
      <section id="pepro-profile">
        <div class="login-form-container" data-nonce="<?php echo esc_attr( wp_create_nonce("peprodev-ups") );?>">
          <?php
          $via = "via-email-active";
          if ($this->show_mobile_login_form) {$via = "via-sms-active";}
          if ($this->show_email_login_form) {$via = "via-email-active";}
          if ($this->active_mobile_login_form) {$via = "via-sms-active";}
          $force_sms_reg = false; $force_email_reg = false;
          if ("email" == $this->force_register_form) {
            $this->change_number_text  = __("Change Email", "peprodev-ups");
            $force_sms_reg = false;
            $force_email_reg = true;
          }
          if ("sms" == $this->force_register_form) {
            $this->change_number_text = __("Change Number", "peprodev-ups");
            $force_sms_reg = true;
            $force_email_reg = false;
          }

          echo "<div class=\"pepro-login-reg-container $via " . esc_attr($class) . '" id="' . esc_attr($uniqd) . '" data-pepro-reglogin="' . esc_attr($uniqd) . '">';
          // optional profile logo, must stay the first child of the container
          echo $this->get_login_form_logo_html();
          echo do_shortcode(PeproDevUPS_WPML::translate("login: header html", (string) $this->read("login_header_html", "")));
          // e.g. Social Login error notice
          do_action("pepro_reglogin_form_top", array("redirect_to" => $def_redirect_to, "active" => $active));
          if ($condition) {
            if ($this->show_email_login_form && $this->show_mobile_login_form) {
              ?>
              <div class="switcher">
                <a href="#" class="switch-mobile first"><?php echo __("Via Mobile", "peprodev-ups"); ?></a>
                <a href="#" class="switch-email second"><?php echo __("Via Email", "peprodev-ups"); ?></a>
              </div>
              <?php
            }
            echo wp_kses_post($before);
            if ($this->show_mobile_login_form) {
              ?>
              <!-- PeproDev Ultimate Profile Solutions SMS Login Form -->
              <form novalidate id="pepro-login-inline" class="pepro-login-reg sms-wrapper form-login via-sms <?php echo $this->form_class . ("login" === $active ? " inline " : ""); ?>" method="post">
                <input type="hidden" name="redirect_to" value="<?php echo esc_attr($def_redirect_to); ?>" />
                <h6 style="margin-bottom: 1rem; border-bottom: 1px solid #ccc;padding: 0 0 1rem 0;"><?php echo __("Login via Mobile", "peprodev-ups"); ?></h6>
                <div id="login_error"></div>
                <?php
                $this->printout_fields(array(
                  "style"           => "div",
                  "row_class"       => "pepro-login-reg-field",
                  "item_class"      => "form-text",
                  "loop_fields"     => apply_filters("pepro_reglogin_shortcode_login_fields", $this->get_login_fields("sms")),
                  "skip_not_public" => true,
                  "skip_recaptcha"  => false,
                  "echo"            => true,
                ));
                ?>
                <div class="pepro-form-links">
                  <a href="javascript:;" style="display: none;" class="otp-changenum"><?php _e("Change Number", "peprodev-ups"); ?></a>
                  <a href="javascript:;" style="display: none;" class="otp-resend"><?php printf(__("Resend Code in (%s)", "peprodev-ups"), 60); ?></a>
                  <span class="switch-form-register item"><?php if (get_option('users_can_register')) { ?><?php echo __("Not Registered before?", $this->td);?>&nbsp;<a class="switch-form-register" href="javascript:;"><?php esc_html_e("Register", "peprodev-ups"); ?></a><?php } ?></span>
                </div>
              </form>
              <!-- PeproDev Ultimate Profile Solutions SMS Register Form -->
              <?php
              if (get_option('users_can_register')) {
                ?>
                <form novalidate id="pepro-reg-inline" class="pepro-login-reg form-register sms-wrapper via-sms <?php echo $this->form_class . ("register" === $active ? " inline " : ""); ?>" method="post">
                  <input type="hidden" name="redirect_to" value="<?php echo esc_attr($def_redirect_to); ?>" />
                  <h6 style="margin-bottom: 1rem; border-bottom: 1px solid #ccc;padding: 0 0 1rem 0;"><?php echo __("Register via Mobile", "peprodev-ups"); ?></h6>
                  <div id="login_error"></div>
                  <?php
                  $this->printout_fields(array(
                    "style"           => "div",
                    "row_class"       => "pepro-login-reg-field",
                    "item_class"      => "form-text",
                    "loop_fields"     => apply_filters("pepro_reglogin_shortcode_register_fields", $this->get_form_register_fields($force_email_reg ? "email" : "sms"), $force_email_reg ? "email" : "sms"),
                    "skip_not_public" => true,
                    "skip_recaptcha"  => false,
                    "echo"            => true,
                  ));
                  ?>
                  <div class="pepro-form-links">
                    <a href="javascript:;" style="display: none;" class="otp-changenum"><?php echo $this->change_number_text; ?></a>
                    <a href="javascript:;" style="display: none;" class="otp-resend"><?php printf(__("Resend Code in (%s)", "peprodev-ups"), 60); ?></a>
                    <a class="switch-form-login" href="javascript:;"><?php esc_html_e("Back to Login", "peprodev-ups"); ?></a>
                  </div>
                </form>
                <?php
              }
            }
            if ($this->show_email_login_form) {
              ?>
              <!-- PeproDev Ultimate Profile Solutions Email Login Form -->
              <form novalidate id="pepro-login-inline" class="pepro-login-reg via-email form-login <?php echo $this->form_class . ("login" === $active ? " inline " : ""); ?>" method="post">
                <input type="hidden" name="redirect_to" value="<?php echo esc_attr($def_redirect_to); ?>" />
                <h6 style="margin-bottom: 1rem; border-bottom: 1px solid #ccc;padding: 0 0 1rem 0;"><?php echo __("Login via Email", "peprodev-ups"); ?></h6>
                <div id="login_error"></div>
                <?php
                $this->printout_fields(array(
                  "style"           => "div",
                  "row_class"       => "pepro-login-reg-field",
                  "item_class"      => "form-text",
                  "loop_fields"     => apply_filters("pepro_reglogin_shortcode_login_fields", $this->get_login_fields("email")),
                  "skip_not_public" => true,
                  "skip_recaptcha"  => false,
                  "echo"            => true,
                ));
                ?>
                <div class="pepro-form-links">
                  <a href="javascript:;" style="display: none;" class="otp-changenum"><?php _e("Change Email", "peprodev-ups"); ?></a>
                  <a href="javascript:;" style="display: none;" class="otp-resend"><?php printf(__("Resend Code in (%s)", "peprodev-ups"), 60); ?></a>
                  <a class="switch-form-lost-pass" href="javascript:;"><?php esc_html_e("Lost Password?", "peprodev-ups"); ?></a>
                  <span class="switch-form-register item"><?php if (get_option('users_can_register')) { ?><?php echo __("Not Registered before?", $this->td);?>&nbsp;<a class="switch-form-register" href="javascript:;"><?php esc_html_e("Register", "peprodev-ups"); ?></a><?php } ?></span>
                </div>
              </form>
              <!-- PeproDev Ultimate Profile Solutions Email Register Form -->
              <?php
              if (get_option('users_can_register')) {
                ?>
                <form novalidate id="pepro-reg-inline" class="pepro-login-reg form-register via-email <?php echo $this->form_class . ("register" === $active ? " inline " : ""); ?>" method="post">
                  <input type="hidden" name="redirect_to" value="<?php echo esc_attr($def_redirect_to); ?>" />
                  <h6 style="margin-bottom: 1rem; border-bottom: 1px solid #ccc;padding: 0 0 1rem 0;"><?php echo __("Register via Email", "peprodev-ups"); ?></h6>
                  <div id="login_error"></div>
                  <?php
                  $this->printout_fields(array(
                    "style"           => "div",
                    "row_class"       => "pepro-login-reg-field",
                    "item_class"      => "form-text",
                    "loop_fields"     => apply_filters("pepro_reglogin_shortcode_register_fields", $this->get_form_register_fields($force_sms_reg ? "sms" : "email"), $force_sms_reg ? "sms" : "email"),
                    "skip_not_public" => true,
                    "skip_recaptcha"  => false,
                    "echo"            => true,
                  ));
                  ?>
                  <div class="pepro-form-links">
                    <a href="javascript:;" style="display: none;" class="otp-changenum"><?php _e("Change Email", "peprodev-ups"); ?></a>
                    <a href="javascript:;" style="display: none;" class="otp-resend"><?php printf(__("Resend Code in (%s)", "peprodev-ups"), 60); ?></a>
                    <a class="switch-form-login" href="javascript:;"><?php esc_html_e("Back to Login", "peprodev-ups"); ?></a>
                  </div>
                </form>
                <?php
              }
              ?>
              <!-- PeproDev Ultimate Profile Solutions Email Reset Password Form -->
              <form novalidate id="pepro-pass-inline" class="pepro-login-reg via-email <?php echo $this->form_class . ("resetpass" === $active ? " inline " : ""); ?>" method="post">
                <input type="hidden" name="redirect_to" value="<?php echo esc_attr($def_redirect_to); ?>" />
                <h6 style="margin-bottom: 1rem; border-bottom: 1px solid #ccc;padding: 0 0 1rem 0;"><?php echo __("Recover Email Password", $this->td); ?></h6>
                <div id="login_error"></div>
                <?php
                $this->printout_fields(array(
                  "style"           => "div",
                  "row_class"       => "pepro-login-reg-field",
                  "item_class"      => "form-text",
                  "loop_fields"     => apply_filters("pepro_reglogin_shortcode_resetpass_fields", $this->form_resetpass_fields),
                  "skip_not_public" => true,
                  "skip_recaptcha"  => false,
                  "echo"            => true,
                ));
                ?>
                <div class="pepro-form-links">
                  <a href="javascript:;" style="display: none;" class="otp-changenum"><?php _e("Change Email", "peprodev-ups"); ?></a>
                  <a href="javascript:;" style="display: none;" class="otp-resend"><?php printf(__("Resend Code in (%s)", "peprodev-ups"), 60); ?></a>
                  <a class="switch-form-login" href="javascript:;"><?php esc_html_e("Back to Login", "peprodev-ups"); ?></a>
                </div>
              </form>
              <?php
            }
            echo wp_kses_post($after);
            // e.g. "Sign in with Google" button under the forms
            do_action("pepro_reglogin_form_bottom", array("redirect_to" => $def_redirect_to, "active" => $active));
          }
          echo do_shortcode(PeproDevUPS_WPML::translate("login: footer html", (string) $this->read("login_footer_html", "")));
          echo "<span class='return-back-home'><a href='" . esc_url(home_url()) . "'>" . esc_html__("Back to home", "peprodev-ups") . "</a></span>";
          echo '</div>';
          ?>
        </div>
      </section>
      <?php
      $htmloutput = ob_get_contents();
      ob_end_clean();
      return do_shortcode($htmloutput);
    }
    public function shortcode__pepro_login_popup($atts = array(), $content = "") {
      if (is_user_logged_in()) return $content;
      extract(shortcode_atts(array(
        'trigger'      => uniqid("pepro_popup_"),
        'button'       => '',
        'class'        => '',
        'before'       => '',
        'after'        => '',
        'title'        => '',
        'active'       => 'login',
        'reg_title'    => '',
        'reset_title'  => '',
        'before_popup' => '',
        'after_popup'  => '',
        'extras'       => '',
      ), $atts));
      $trigger      = $this->sanitize_trigger_selector($trigger);
      $extras       = wp_kses_post($extras);
      $before_popup = wp_kses_post($before_popup);
      $after_popup  = wp_kses_post($after_popup);
      ob_start();
      if (!empty($button)) { $extras = "<a href='javascript:;' data-trigger='" . esc_attr($trigger) . "' class='" . esc_attr($class) . "'>" . wp_kses_post($button) . "</a>$extras"; }
      echo "<div style='display: none;' data-trigger-ref='" . esc_attr($trigger) . "' class='pepro-regpepro-login-popup-wrapper'>{$before_popup}" . $this->shortcode__pepro_login_form(array(
          "before"    => $before,
          "class"     => "popup-from",
          "after"     => $after,
          "trigger"   => $trigger,
          "active"    => $active,
          "title"     => $title,
          "reg_title" => $reg_title,
          "reset_title" => $reset_title,
          "loggedout" => "no",
        ), $content) . "{$after_popup}</div>{$extras}";

      $htmloutput = ob_get_contents();
      ob_end_clean();
      return $htmloutput;
      return do_shortcode($htmloutput);
    }
    public function is_localhost() {
      return isset($_SERVER['SERVER_ADDR']) && $_SERVER['SERVER_ADDR'] == '127.0.0.1';
    }
    /**
     * Validate a redirect target: same host only (wp_validate_redirect), never back to login/ajax endpoints or the profile page itself.
     * @param  mixed   $url
     * @param  boolean $from_referer stricter rules for HTTP referer values
     * @return string  validated URL or empty string
     */
    public function validate_redirect_target($url = "", $from_referer = false) {
      if (!is_string($url)) return "";
      $url = trim($url);
      if ("" === $url || "0" === $url) return "";
      $url = wp_validate_redirect(esc_url_raw($url), "");
      if (empty($url)) return "";
      $path = untrailingslashit((string) wp_parse_url($url, PHP_URL_PATH));
      $blocked = array("wp-login.php", "admin-ajax.php", "admin-post.php", "xmlrpc.php", "wp-cron.php");
      if ($from_referer) { $blocked[] = "/wp-admin"; $blocked[] = "/wp-json"; }
      foreach ($blocked as $item) {
        if (false !== stripos($path, $item)) return "";
      }
      $login_path = untrailingslashit((string) wp_parse_url(wp_login_url(), PHP_URL_PATH));
      if (!empty($login_path) && $login_path === $path) return "";
      global $PeproDevUPS_Profile;
      if ($PeproDevUPS_Profile && method_exists($PeproDevUPS_Profile, "get_profile_page")) {
        $profile_path = untrailingslashit((string) wp_parse_url($PeproDevUPS_Profile->get_profile_page(true), PHP_URL_PATH));
        if (!empty($profile_path) && $profile_path === $path) return "";
      }
      return $url;
    }
    /**
     * Redirect target printed into the login/register forms: explicit shortcode attribute, then an explicit ?redirect_to= on the current page.
     * No HTTP referer / current page fallback: an empty value lets redirect_after_login_register() use the
     * matching redirection rule, then the profile dashboard (also for header/popup forms on other pages).
     */
    public function get_form_redirect_to($shortcode_redirect = "") {
      $target = $this->validate_redirect_target($shortcode_redirect);
      if (empty($target) && isset($_GET["redirect_to"]) && is_string($_GET["redirect_to"])) {
        $target = $this->validate_redirect_target(wp_unslash($_GET["redirect_to"]));
      }
      return apply_filters("pepro_reglogin_form_redirect_to", $target, $shortcode_redirect);
    }
    /**
     * Default target after login/register when neither an explicit redirect_to nor a redirection rule applies: the profile dashboard.
     * Not passed through validate_redirect_target() on purpose (that refuses the profile page as a redirect_to value).
     *
     * @return string|true profile page URL, or true (reload) when the profile module is unavailable
     */
    public function get_default_login_redirect() {
      global $PeproDevUPS_Profile;
      $url = "";
      if ($PeproDevUPS_Profile && method_exists($PeproDevUPS_Profile, "get_profile_page")) {
        $url = (string) $PeproDevUPS_Profile->get_profile_page(true);
        $url = (string) apply_filters("wpml_permalink", $url, apply_filters("wpml_current_language", null));
      }
      $url = wp_validate_redirect(esc_url_raw($url), "");
      $url = apply_filters("pepro_reglogin_default_login_redirect", $url);
      return !empty($url) && is_string($url) ? $url : true;
    }
    /**
     * Validated redirect_to value posted with the AJAX login/register forms.
     */
    public function get_posted_redirect_to() {
      if (empty($_POST["param"]) || !is_string($_POST["param"])) return "";
      parse_str(stripslashes_deep($_POST["param"]), $param);
      return isset($param["redirect_to"]) ? $this->validate_redirect_target($param["redirect_to"]) : "";
    }
    public function handel_ajax_req() {
      if (wp_doing_ajax() && "pepro_reglogin" === $_POST['action']) {

        if (!isset($_POST["nonce"])) { wp_send_json_error(array("msg" => __("Unauthorized Access!", "peprodev-ups"), "err" => "nonce1", "nonce" => $_POST["nonce"],)); }

        if (!wp_verify_nonce($_REQUEST["nonce"], "peprodev-ups")){ wp_send_json_error(array("msg" => __("Unauthorized Access!", "peprodev-ups"), "err" => "nonce2", "nonce" => $_POST["nonce"],)); }

        $act = trim(sanitize_text_field($_POST["order"]));
        remove_all_filters("wp_date");
        remove_all_filters("date_i18n");

        // Update v.8, fixed CVE-2025-3924, CVE-2025-3921, CVE-2025-3844
        switch ($act) {

          // ✅ newsletter
          case 'smsnewsletter':
            $pssname      = sanitize_text_field(trim($_POST["pssname"]));
            $pssmobile    = sanitize_text_field(trim($_POST["pssmobile"]));
            $pssverify    = $this->convert_to_english(sanitize_text_field(trim($_POST["pssverify"])));
            $valid_mobile = $this->clean_mobile_number($pssmobile);

            if (empty($pssname)) wp_send_json_error(["msg" => _x("You should fill in your name", "js-translate", "peprodev-ups"), "is_otp" => false]);
            if (empty($pssmobile)) wp_send_json_error(["msg" => _x("You should fill in your mobile", "js-translate", "peprodev-ups"), "is_otp" => false]);
            if (!$valid_mobile) wp_send_json_error(["msg" => _x("You should enter a valid mobile number", "js-translate", "peprodev-ups"), "is_otp" => false]);
            if (!empty($pssname) && !empty($pssmobile) && empty($pssverify)) wp_send_json_error(["msg" => _x("You should enter code sent to your mobile", "js-translate", "peprodev-ups"), "is_otp" => false]);

            // send OTP Code via SMS
            if ($valid_mobile && !empty($pssname) && !empty($pssmobile) && $pssverify == "false") {
              if ($this->get_subscriber_by_mobile($valid_mobile)) wp_send_json_error(array("msg" => __("This mobile number is currently subscribed.", "peprodev-ups"), "is_otp" => false));
              $_otp_now = $this->wp_date(NULL);
              $last_attempt = $this->get_session("_sms_otp_{$valid_mobile}_date", false);
              if ($last_attempt) {
                $today  = strtotime($_otp_now);
                $expire = strtotime("{$last_attempt} +{$this->sms_expiration} seconds");
                if ($today >= $expire) {
                  $last_attempt = $this->wp_date(NULL);
                  $sms = $this->send_dummyuser_verification_sms($valid_mobile);
                  if ($sms) {
                    wp_send_json_success(array(
                      "msg"          => __("Verification SMS sent, Enter code in the field.", "peprodev-ups"),
                      "is_otp"       => true,
                      "focus"        => ".otp-verification",
                      "hide"         => ".switch-form-login",
                      "show"         => ".otp-resend,.otp-changenum",
                      "last_attempt" => $last_attempt,
                      "cur_time"     => $this->wp_date(NULL),
                      "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                    ));
                  } else {
                    wp_send_json_error(array(
                      "msg"       => sprintf(__("Sending Verification to %s failed, Please try again.", "peprodev-ups"), $valid_mobile),
                      "is_otp"    => true,
                      "hide"      => ".switch-form-login",
                      "focus"     => ".mobile-verification",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                } else {
                  wp_send_json_error(array(
                    "msg"          => sprintf(__("Sending Verification failed, you can request one code every %s seconds.", "peprodev-ups"), $this->sms_expiration),
                    "is_otp"       => true,
                    "focus"        => ".mobile-verification",
                    "hide"         => ".switch-form-login",
                    "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                    "last_attempt" => $last_attempt,
                    "cur_time"     => $this->wp_date(NULL),
                    "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                  ));
                }
              }
              else {
                $last_attempt = $this->wp_date(NULL);
                $sms = $this->send_dummyuser_verification_sms($valid_mobile);
                if ($sms) {
                  wp_send_json_success(array(
                    "msg"          => __("We've sent a verification SMS if the mobile you entered is linked to an account.", "peprodev-ups"),
                    "is_otp"       => true,
                    "focus"        => ".otp-verification",
                    "hide"         => ".switch-form-login",
                    "show"         => ".otp-resend,.otp-changenum",
                    "last_attempt" => $last_attempt,
                    "cur_time"     => $this->wp_date(NULL),
                    "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                  ));
                } else {
                  wp_send_json_error(array(
                    "msg"       => __("Sending Verification SMS failed, Please try again.", "peprodev-ups"),
                    "is_otp"    => true,
                    "hide"      => ".switch-form-login",
                    "focus"     => ".mobile-verification",
                    "show"      => ".otp-resend,.otp-changenum",
                    "timerdown" => 0,
                  ));
                }
              }
            }

            // verify OTP, if success ~> +[ADD SUBSCRIBER]
            if (!empty(trim($pssname)) && !empty(trim($pssmobile)) && $valid_mobile && !empty(trim($pssverify))) {
              $verified = $this->check_dummyuser_otp_verification($valid_mobile, $pssverify);
              if ($verified) {
                $newUser = $this->register_newsletter_user($pssname, $pssmobile);
                if ($newUser) {
                  wp_send_json_success(array("msg" => __("You've successfully registered to the newsletter.", "peprodev-ups"), "is_otp" => false));
                }
                else {
                  wp_send_json_error(array("msg" => __("There was an error registering you!", "peprodev-ups"), "is_otp" => false));
                }
              }
              else {
                wp_send_json_error(array(
                  "msg"       => __("Verification code is incorrect/expired!", "peprodev-ups"),
                  "is_otp"    => true,
                  "focus"     => ".otp-verification",
                  "select"    => ".otp-verification",
                  "show"      => ".otp-resend,.otp-changenum",
                  "timerdown" => 0,
                ));
              }
            }

            wp_send_json_error(array("msg" => __("An unknown error occured.", "peprodev-ups")));
          break;

          // ✅ email login
          case 'login':
            if (is_user_logged_in()) wp_send_json_error(array("msg" => __("You are already logged-in.", "peprodev-ups")));
            $param = sanitize_post($_POST["param"]);
            parse_str(stripslashes_deep($param), $param);
            if (empty($param)) wp_send_json_error(array("msg" => __("Source data is not valid.", "peprodev-ups")));

            $custom_mode = isset($param["checkmobile"]) ? "sms" : (isset($param["checkemail"]) ? "email" : false);
            $redirect_to = $this->validate_redirect_target($param["redirect_to"] ?? "") ?: true;

            foreach ($this->get_login_fields($custom_mode) as $field) {
              if ("recaptcha" == $field["type"]) {
                if (!isset($param['g-recaptcha-response']) || empty($param['g-recaptcha-response'])) {
                  wp_send_json_error(array("msg" => __("Please check the reCAPTCHA challenge.", "peprodev-ups"),));
                  return false;
                }
              }
            }

            // login by email
            if (("email" == $custom_mode || false == $custom_mode) && isset($param["username"]) && filter_var(sanitize_email($param["username"]), FILTER_VALIDATE_EMAIL)) {
              $user = get_user_by('email', $param["username"]);
            } elseif (isset($param["username"])) {
              // login by username if registeration type is not Mobile OTP
              $user = $this->login_mobile_otp ? false : get_user_by('login', $param["username"]);
              if (!$user) {
                // login by mobile
                if (isset($param["checkmobile"])) {
                  $valid_mobile = $this->clean_mobile_number($param["username"]);
                  if ($valid_mobile) {
                    $user_id = $this->get_user_by_mobile($valid_mobile);
                    if (false == $user_id) {
                      wp_send_json_error(array(
                        "msg"    => __("The mobile number is not currently in use by any account.", "peprodev-ups"),
                        "is_otp" => true,
                        "focus"  => ".mobile-verification",
                        "select" => ".mobile-verification",
                        "hide"   => ".optverify-wrap, .verification-wrap",
                        "show"   => ".switch-form-register, .switch-form-register *",
                        "mobile" => $valid_mobile,
                      ));
                    }
                    // verify sms if OTP passed for login
                    if (isset($param["optverify"]) && !empty($param["optverify"])) {
                      $verified = $this->check_verification_sms($user_id, trim(sanitize_text_field($this->convert_to_english($param["optverify"]))));
                      if ($verified) {
                        wp_clear_auth_cookie();
                        $user = new \WP_User($user_id);
                        $this->login_user($user->ID);
                        $username = get_the_author_meta("display_name", $user->ID);
                        if (get_current_user_id() == $user->ID && current_user_can("edit_user", $user->ID)){
                          update_user_meta($user->ID, "pepro_user_is_sms_verified", "yes");
                        }
                        wp_send_json_success(array(
                          "msg"           => sprintf(__("Hi %s, You have successfully logged in!", "peprodev-ups"), $username),
                          "redirect"      => $this->redirect_after_login_register($redirect_to, "ajax_login", $user),
                          "redirect_text" => $this->redirect_after_login_register(false, "ajax_text", $user),
                          "logout_txt"    => __("Logout", "peprodev-ups"),
                          "logout_url"    => wp_logout_url(),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => __("Login verification code is incorrect/expired!", "peprodev-ups"),
                          "is_otp"    => true,
                          "focus"     => ".otp-verification",
                          "select"    => ".otp-verification",
                          "hide"      => ".switch-form-login",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    }
                    // send sms verification for login
                    else {
                      $last_attempt = get_the_author_meta("_sms_otp_date", $user_id);
                      $_otp_now = $this->wp_date(NULL);
                      if ($last_attempt) {
                        $today  = strtotime($_otp_now);
                        $expire = strtotime("{$last_attempt} +{$this->sms_expiration} seconds");
                        //  14:30     15:00
                        if ($today >= $expire) {
                          $last_attempt = $this->wp_date(NULL);
                          $sms = $this->send_verification_sms($user_id);
                          if ($sms) {
                            wp_send_json_success(array(
                              "msg"          => __("Verification SMS sent, Enter in the field below.", "peprodev-ups"),
                              "is_otp"       => true,
                              "focus"        => ".otp-verification",
                              "hide"         => ".switch-form-login",
                              "show"         => ".otp-resend,.otp-changenum",
                              "last_attempt" => $last_attempt,
                              "cur_time"     => $this->wp_date(NULL),
                              "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                            ));
                          } else {
                            wp_send_json_error(array(
                              "msg"       => sprintf(__("Error Sending Verification SMS to %s. Try again.", "peprodev-ups"), $valid_mobile),
                              "is_otp"    => true,
                              "focus"     => ".mobile-verification",
                              "hide"      => ".switch-form-login",
                              "show"      => ".otp-resend,.otp-changenum",
                              "timerdown" => 0,
                            ));
                          }
                        } else {
                          wp_send_json_error(array(
                            "msg"          => sprintf(__("Error Sending Verification SMS, you can request one code every %s seconds.", "peprodev-ups"), $this->sms_expiration),
                            "is_otp"       => true,
                            "focus"        => ".mobile-verification",
                            "hide"         => ".switch-form-login",
                            "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                            "last_attempt" => $last_attempt,
                            "cur_time"     => $this->wp_date(NULL),
                            // "offset"       => $this->sms_expiration,
                            "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                          ));
                        }
                      } else {
                        $last_attempt = $this->wp_date(NULL);
                        $sms = $this->send_verification_sms($user_id);
                        if ($sms) {
                          wp_send_json_success(array(
                            "msg"          => __("We've sent a verification SMS if the mobile you entered is linked to an account.", "peprodev-ups"),
                            "is_otp"       => true,
                            "hide"         => ".switch-form-login",
                            "focus"        => ".otp-verification",
                            "show"         => ".otp-resend,.otp-changenum",
                            "last_attempt" => $last_attempt,
                            "cur_time"     => $this->wp_date(NULL),
                            // "offset"       => $this->sms_expiration,
                            "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                          ));
                        } else {
                          wp_send_json_error(array(
                            "msg"       => __("Error Sending Verification SMS. Try again.", "peprodev-ups"),
                            "is_otp"    => true,
                            "hide"      => ".switch-form-login",
                            "focus"     => ".mobile-verification",
                            "show"      => ".otp-resend,.otp-changenum",
                            "timerdown" => 0,
                          ));
                        }
                      }
                    }
                  } else {
                    if (isset($param["username"])) {
                      wp_send_json_error(array("msg" => __("Please enter a valid email/username/mobile.", "peprodev-ups"),));
                    }
                    wp_send_json_error(array("msg" => __("Please enter a valid mobile number.", "peprodev-ups"),));
                  }
                }
                wp_send_json_error(array("msg" => __("Please enter a valid Username/Email.", "peprodev-ups"), "err" => "emble",));
              }
            }

            // we have received email/username and email-otp is ON
            if ("email" == $custom_mode) {
              if (!$user) {
                wp_send_json_error(array("msg" => __("Please enter a valid Username/Email.", "peprodev-ups"), "err" => "mail-otp",));
              }
              // if email is not verified, skip login! :/
              else {
                $user_id = $user->ID;
                if ("yes" != get_the_author_meta("pepro_user_is_email_verified", $user_id)) {
                  wp_send_json_error(array("msg" => __("User E-mail address could not be verified!", "peprodev-ups"),));
                }
                // verify email if OTP passed
                if (isset($param["verification"]) && !empty($param["verification"])) {
                  $verified = $this->check_verification_email($user->ID, sanitize_text_field($param["verification"]));
                  if ($verified) {
                    wp_clear_auth_cookie();
                    $user = new \WP_User($user_id);
                    $this->login_user($user->ID);
                    $username = get_the_author_meta("display_name", $user->ID);
                    wp_send_json_success(array(
                      "msg"           => sprintf(__("Hi %s, You have successfully logged in!", "peprodev-ups"), $username),
                      "redirect"      => $this->redirect_after_login_register($redirect_to, "ajax_login", $user),
                      "redirect_text" => $this->redirect_after_login_register(false, "ajax_text", $user),
                      "logout_txt"    => __("Logout", "peprodev-ups"),
                      "logout_url"    => wp_logout_url(),
                    ));
                  } else {
                    wp_send_json_error(array(
                      "msg"       => __("Email verification code is incorrect/expired!", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".code-verification",
                      "select"    => ".code-verification",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                }
                // send verification mail for mail-otp login
                else {
                  $_otp_now = $this->wp_date(NULL);
                  $last_attempt = get_the_author_meta("_email_otp_date", $user_id);
                  if ($last_attempt) {
                    $today  = strtotime($_otp_now);
                    $expire = strtotime("{$last_attempt} +{$this->email_expiration} seconds");
                    if ($today >= $expire) {
                      $last_attempt = $this->wp_date(NULL);
                      $email = $this->send_verification_email($user->user_email);
                      if ($email) {
                        wp_send_json_success(array(
                          "msg"          => __("We've sent a verification email if the address you entered is linked to an account.", "peprodev-ups"),
                          "is_otp"       => true,
                          "focus"        => ".code-verification",
                          "hide"         => ".switch-form-login",
                          "show"         => ".otp-resend,.otp-changenum",
                          "last_attempt" => $last_attempt,
                          "cur_time"     => $this->wp_date(NULL),
                          "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => __("Error Sending Verification Email. Try again.", "peprodev-ups"),
                          "is_otp"    => true,
                          "focus"     => ".code-verification",
                          "hide"        => ".switch-form-login",
                          "select"    => ".code-verification",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    } else {
                      wp_send_json_error(array(
                        "msg"          => sprintf(__("Error Sending Verification Email, you can request one code every %s seconds.", "peprodev-ups"), $this->email_expiration),
                        "is_otp"       => true,
                        "focus"        => ".code-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                      ));
                    }
                  } else {
                    $last_attempt = $this->wp_date(NULL);
                    $email = $this->send_verification_email($user->user_email);
                    if ($email) {
                      wp_send_json_success(array(
                        "msg"          => __("We've sent a verification email if the address you entered is linked to an account.", "peprodev-ups"),
                        "focus"        => ".code-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend,.otp-changenum",
                        "cur_time"     => $this->wp_date(NULL),
                        "last_attempt" => $last_attempt,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                        "is_otp"       => true,
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => __("Error Sending Verification Email. Try again.", "peprodev-ups"),
                        "is_otp"    => true,
                        "focus"     => ".code-verification",
                        "hide"        => ".switch-form-login",
                        "select"    => ".code-verification",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  }
                }
              }
            }

            if ($user && wp_check_password($param["password"], $user->data->user_pass, $user->ID)) {
              $this->login_user($user->ID);
              $username = get_the_author_meta("display_name", $user->ID);
              wp_send_json_success(array(
                "msg"           => sprintf(__("Hi %s, You have successfully logged in!", "peprodev-ups"), $username),
                "redirect"      => $this->redirect_after_login_register($redirect_to, "ajax_login", $user),
                "redirect_text" => $this->redirect_after_login_register(false, "ajax_text", $user),
                "logout_txt"    => __("Logout", "peprodev-ups"),
                "logout_url"    => wp_logout_url(),
              ));
            } else {
              wp_send_json_error(array("msg" => __("Password does not match!", "peprodev-ups"),));
            }
          break;

          // ✅ email verified
          case 'verify':
            if (!is_user_logged_in()) wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            $param = sanitize_post($_POST["param"]);
            parse_str(stripslashes_deep($param), $param);
            if (empty($param)) wp_send_json_error(array("msg" => __("Source data is not valid.", "peprodev-ups")));
            $user = false;
            $user = wp_get_current_user();
            $user_id = $user->ID;
            foreach ($this->login_fields as $field) {
              if ("recaptcha" == $field["type"]) {
                if (!isset($param['g-recaptcha-response']) || empty($param['g-recaptcha-response'])) {
                  wp_send_json_error(array("msg" => __("Please check the reCAPTCHA challenge.", "peprodev-ups"),));
                  return false;
                }
              }
            }

            // VERIFY MOBILE SMS
            if (isset($param["checkemobile"])) {
              $valid_mobile = $this->clean_mobile_number($param["username"]);
              if ($valid_mobile) {
                $user_id = $this->get_user_by_mobile($valid_mobile);
                if ($user_id && (int) $user_id !== (int) $user->ID) {
                  wp_send_json_error(array(
                    "msg"    => __("The mobile number is currently in use by another account.", "peprodev-ups"),
                    "is_otp" => true,
                    "focus"  => ".mobile-verification",
                    "select" => ".mobile-verification",
                  ));
                  return false;
                }
                // verify sms if OTP passed
                if (isset($param["verification"]) && !empty($param["verification"])) {
                  $verified = $this->check_verification_sms($user->ID, trim(sanitize_text_field($this->convert_to_english($param["verification"]))), $valid_mobile);
                  if ($verified) {
                    if (get_current_user_id() == $user->ID && current_user_can("edit_user", $user->ID)){
                      update_user_meta($user->ID, "user_mobile", $valid_mobile);
                      update_user_meta($user->ID, "pepro_user_is_sms_verified", "yes");
                    }
                    $username = get_the_author_meta("display_name", $user->ID);
                    wp_send_json_success(array(
                      "msg"           => sprintf(__("Hi %s, You have successfully verified your mobile number!", "peprodev-ups"), $username),
                      "redirect"      => true,
                      "redirect_text" => false,
                    ));
                  } else {
                    wp_send_json_error(array(
                      "msg" => __("Mobile verification code is incorrect/expired!", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".code-verification",
                      "select"    => ".code-verification",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                } else {
                  // send verification
                  $_otp_now    = $this->wp_date(NULL);
                  $last_attempt = get_the_author_meta("_sms_otp_date", $user->ID);
                  if ($last_attempt) {
                    $today  = strtotime($_otp_now);
                    $expire = strtotime("{$last_attempt} +{$this->sms_expiration} seconds");
                    if ($today >= $expire) {
                      $last_attempt = $this->wp_date(NULL);
                      $sms = $this->send_verification_sms($user->ID, $valid_mobile);
                      if ($sms) {
                        wp_send_json_success(array(
                          "msg"         => __("Verification code sent, Enter in field below.", "peprodev-ups"),
                          "is_otp"      => true,
                          "focus"       => ".code-verification",
                          "hide"        => ".switch-form-login",
                          "show"        => ".otp-resend,.otp-changenum",
                          "last_attempt" => $last_attempt,
                          "cur_time"    => $this->wp_date(NULL),
                          // "offset"       => $this->sms_expiration,
                          "timerdown"   => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => sprintf(__("Error Sending Verification to %s. Try again.", "peprodev-ups"), $valid_mobile),
                          "is_otp"    => true,
                          "focus"     => ".mobile-verification",
                          "hide"        => ".switch-form-login",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    } else {
                      wp_send_json_error(array(
                        "msg"          => sprintf(__("Error Sending Verification, you can request one code every %s seconds.", "peprodev-ups"), $this->sms_expiration),
                        "is_otp"       => true,
                        "focus"        => ".mobile-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->sms_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                      ));
                    }
                  } else {
                    $last_attempt = $this->wp_date(NULL);
                    $sms = $this->send_verification_sms($user->ID, $valid_mobile);
                    if ($sms) {
                      wp_send_json_success(array(
                        "msg"          => __("We've sent a verification SMS if the mobile you entered is linked to an account.", "peprodev-ups"),
                        "is_otp"       => true,
                        "focus"        => ".code-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend,.otp-changenum",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->sms_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => __("Error Sending Verification code. Try again.", "peprodev-ups"),
                        "is_otp"    => true,
                        "focus"     => ".mobile-verification",
                        "hide"        => ".switch-form-login",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  }
                }
              } else {
                wp_send_json_error(array("msg" => __("Please enter a valid mobile number.", "peprodev-ups"),));
              }
            }
            // VERIFY EMAIL
            else {
              if (!filter_var($param["username"], FILTER_VALIDATE_EMAIL)) {
                wp_send_json_error(array("msg" => __("E-mail address could not be validated!", "peprodev-ups"),));
              }
              $valid_email = filter_var($param["username"], FILTER_VALIDATE_EMAIL);
              if ($valid_email == $user->user_email && "yes" == get_the_author_meta("pepro_user_is_email_verified", get_current_user_id())) {
                wp_send_json_success(array(
                  "msg"           => __("You Email address is already verified!", "peprodev-ups"),
                  "redirect"      => false,
                  "redirect_text" => false,
                ));
              } elseif ($valid_email) {
                $find = get_user_by("email", $valid_email);
                if ($find && $find->ID !== get_current_user_id()) {
                  wp_send_json_error(array(
                    "msg"    => __("The Email address is currently in use by another account.", "peprodev-ups"),
                    "is_otp" => true,
                    "focus"  => ".email-verification",
                    "select" => ".email-verification",
                  ));
                  return false;
                }

                // verify email if OTP passed
                if (isset($param["verification"]) && !empty($param["verification"])) {
                  $verified = $this->check_verification_email($user->ID, sanitize_text_field($param["verification"]));
                  if ($verified) {
                    $finduser = get_user_by('email', $valid_email);
                    if (get_current_user_id() == $finduser->ID && current_user_can("edit_user", $finduser->ID)){
                      if ($finduser && $finduser->ID == $user_id) {
                        // already a member! we check verification, if verified ~> verify
                        update_user_meta($user_id, "pepro_user_is_email_verified", "yes");
                      }
                      else {
                        // we check verification, if verified ~> verify AND change user email
                        wp_update_user(array('ID' => $user_id, 'user_email' => esc_attr($valid_email)));
                        update_user_meta($user_id, "pepro_user_is_email_verified", "yes");
                      }
                    }
                    $username = get_the_author_meta("display_name", $user_id);
                    wp_send_json_success(array(
                      "msg"           => sprintf(__("Hi %s, You have successfully verified your email address!", "peprodev-ups"), $username),
                      "redirect"      => false,
                      "redirect_text" => false,
                    ));
                  } else {
                    wp_send_json_error(array(
                      "msg"       => __("Email verification code is incorrect/expired!", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".code-verification",
                      "select"    => ".code-verification",
                      "hide"      => ".switch-form-login",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                }
                // send verficitation mail
                else {
                  $last_attempt = get_the_author_meta("_email_otp_date", get_current_user_id());
                  $_otp_now  = $this->wp_date(NULL);
                  if ($last_attempt) {
                    $today  = strtotime($_otp_now);
                    $expire = strtotime("{$last_attempt} +{$this->email_expiration} seconds");
                    if ($today >= $expire) {
                      $last_attempt = $this->wp_date(NULL);
                      $email = $this->send_verification_email($valid_email);
                      if ($email) {
                        wp_send_json_success(array(
                          "msg"          => sprintf(__("Verification Email sent to %s.", "peprodev-ups"), $valid_email),
                          "is_otp"       => true,
                          "focus"        => ".code-verification",
                          "hide"         => ".switch-form-login",
                          "show"         => ".otp-resend,.otp-changenum",
                          "last_attempt" => $last_attempt,
                          "cur_time"     => $this->wp_date(NULL),
                          // "offset"       => $this->email_expiration,
                          "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => __("Error Sending Verification code. Try again.", "peprodev-ups"),
                          "is_otp"    => true,
                          "focus"     => ".email-verification",
                          "hide"      => ".switch-form-login",
                          "select"    => ".email-verification",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    } else {
                      wp_send_json_error(array(
                        "msg"          => sprintf(__("Error Sending Verification, you can request one code every %s seconds.", "peprodev-ups"), $this->email_expiration),
                        "is_otp"       => true,
                        "focus"        => ".email-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->email_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                      ));
                    }
                  } else {
                    $last_attempt = $this->wp_date(NULL);
                    $email = $this->send_verification_email($valid_email);
                    if ($email) {
                      wp_send_json_success(array(
                        "msg"          => sprintf(__("Verification Email sent to %s.", "peprodev-ups"), $valid_email),
                        "focus"        => ".code-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend,.otp-changenum",
                        "is_otp"       => true,
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->email_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => __("Error Sending Verification code. Try again.", "peprodev-ups"),
                        "is_otp"    => true,
                        "focus"     => ".email-verification",
                        "hide"        => ".switch-form-login",
                        "select"    => ".email-verification",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  }
                }
              } else {
                wp_send_json_error(array("msg" => __("E-mail address could not be validated!", "peprodev-ups"),));
              }
            }
          break;

          // ✅ sms verified
          case 'verifyforce':
            if (!is_user_logged_in()) wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            $param = sanitize_post($_POST["param"]);
            parse_str(stripslashes_deep($param), $param);
            if (empty($param)) {
              wp_send_json_error(array("msg" => __("Source data is not valid.", "peprodev-ups")));
            }
            $user = false;
            $user = wp_get_current_user();
            $user_id = $user->ID;
            foreach ($this->login_fields as $field) {
              if ("recaptcha" == $field["type"]) {
                if (!isset($param['g-recaptcha-response']) || empty($param['g-recaptcha-response'])) {
                  wp_send_json_error(array("msg" => __("Please check the reCAPTCHA challenge.", "peprodev-ups"),));
                  return false;
                }
              }
            }

            // VERIFY MOBILE SMS
            if (isset($param["checkemobile"])) {
              $valid_mobile = $this->clean_mobile_number($param["username"]);
              if ($valid_mobile == get_the_author_meta("user_mobile", get_current_user_id()) && "yes" == get_the_author_meta("pepro_user_is_sms_verified", get_current_user_id())) {
                wp_send_json_success(array(
                  "msg"           => __("You mobile is already verified!", "peprodev-ups"),
                  "redirect"      => false,
                  "redirect_text" => false,
                ));
              } elseif ($valid_mobile) {
                $user_id = $this->get_user_by_mobile($valid_mobile);
                if ($user_id && (int) $user_id !== (int) $user->ID) {
                  wp_send_json_error(array(
                    "msg"    => __("The mobile number is currently in use by another account.", "peprodev-ups"),
                    "is_otp" => true,
                    "focus"  => ".mobile-verification",
                    "select" => ".mobile-verification",
                  ));
                  return false;
                }
                // verify sms if OTP passed
                if (isset($param["verification"]) && !empty($param["verification"])) {
                  $verified = $this->check_verification_sms($user->ID, trim(sanitize_text_field($this->convert_to_english($param["verification"]))), $valid_mobile);
                  if ($verified) {
                    if (get_current_user_id() == $user->ID && current_user_can("edit_user", $user->ID)){
                      update_user_meta($user->ID, "user_mobile", $valid_mobile);
                      update_user_meta($user->ID, "pepro_user_is_sms_verified", "yes");
                    }
                    $username = get_the_author_meta("display_name", $user->ID);
                    wp_send_json_success(array(
                      "msg"           => sprintf(__("Hi %s, You have successfully verified your mobile number!", "peprodev-ups"), $username),
                      "redirect"      => true,
                      "redirect_text" => false,
                    ));
                  } else {
                    wp_send_json_error(array(
                      "msg" => __("Mobile verification code is incorrect/expired!", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".code-verification",
                      "select"    => ".code-verification",
                      "hide"        => ".switch-form-login",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                } else {
                  // send verification
                  $_otp_now = $this->wp_date(NULL);
                  $last_attempt = get_the_author_meta("_sms_otp_date", $user->ID);
                  if ($last_attempt) {
                    $today  = strtotime($_otp_now);
                    $expire = strtotime("{$last_attempt} +{$this->sms_expiration} seconds");
                    if ($today >= $expire) {
                      $last_attempt = $this->wp_date(NULL);
                      $sms = $this->send_verification_sms($user->ID, $valid_mobile);
                      if ($sms) {
                        wp_send_json_success(array(
                          "msg"          => __("Verification code sent, Enter in field below.", "peprodev-ups"),
                          "is_otp"       => true,
                          "hide"         => ".switch-form-login",
                          "show"         => ".otp-resend,.otp-changenum",
                          "focus"        => ".code-verification",
                          "last_attempt" => $last_attempt,
                          "cur_time"     => $this->wp_date(NULL),
                          // "offset"       => $this->sms_expiration,
                          "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => sprintf(__("Error Sending Verification to %s. Try again.", "peprodev-ups"), $valid_mobile),
                          "is_otp"    => true,
                          "focus"     => ".mobile-verification",
                          "hide"        => ".switch-form-login",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    } else {
                      wp_send_json_error(array(
                        "msg"          => sprintf(__("Error Sending Verification, you can request one code every %s seconds.", "peprodev-ups"), $this->sms_expiration),
                        "is_otp"       => true,
                        "focus"        => ".mobile-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->sms_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                      ));
                    }
                  } else {
                    $last_attempt = $this->wp_date(NULL);
                    $sms = $this->send_verification_sms($user->ID, $valid_mobile);
                    if ($sms) {
                      wp_send_json_success(array(
                        "msg"          => __("We've sent a verification SMS if the mobile you entered is linked to an account.", "peprodev-ups"),
                        "is_otp"       => true,
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend,.otp-changenum",
                        "focus"        => ".code-verification",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->sms_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => __("Error Sending Verification code. Try again.", "peprodev-ups"),
                        "is_otp"    => true,
                        "focus"     => ".mobile-verification",
                        "hide"        => ".switch-form-login",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  }
                }
              } else {
                wp_send_json_error(array("msg" => __("Please enter a valid mobile number.", "peprodev-ups"),));
              }
            }
          break;

          // ✅ email register
          case 'register':
            $param = sanitize_post($_POST["param"]);
            parse_str(stripslashes_deep($param), $param);

            $custom_mode = isset($param["checkmobile"]) ? "sms" : (isset($param["checkemail"]) ? "email" : false);
            $redirect_to = $this->validate_redirect_target($param["redirect_to"] ?? "") ?: true;

            if (empty($param)) {
              wp_send_json_error(array("msg" => __("<strong>Error:</strong> Source data is not valid.", "peprodev-ups")));
            }
            if (!get_option('users_can_register')) {
              wp_send_json_error(array("msg" => __("<strong>Error:</strong> User registration is not allowed!", "peprodev-ups")));
            }
            $error_array = array();
            $username    = false;
            $email       = false;
            if ("email" == $custom_mode) {
              if (!$this->hide_username_field) {
                if ($this->is_username_field_req && empty($param["username"])) {
                  $error_array['pepro_dev_login_username'] = _x("<strong>Error:</strong> Please enter a username.", "reg-form-error", "peprodev-ups");
                }
                if ($this->is_username_field_req && isset($param["username"]) && !empty($param["username"])) {
                  $param["username"] = strtolower($param["username"]);
                  if (username_exists($param["username"])) {
                    $error_array['pepro_dev_login_username_exists'] = _x("<strong>Error</strong>: This username is already registered. Please choose another one.", "reg-form-error", "peprodev-ups");
                  }
                  if (!validate_username($param["username"])) {
                    $error_array['pepro_dev_login_invalid_username'] = _x("<strong>Error</strong>: This username is invalid because it uses illegal characters. Please enter a valid username.", "reg-form-error", "peprodev-ups");
                  }
                  $illegal_logins = (array) apply_filters('illegal_user_logins', array());
                  if (in_array(strtolower($param["username"]), array_map('strtolower', $illegal_logins), true)) {
                    $error_array['pepro_dev_login_invalid_username'] = _x("<strong>Error</strong>: Sorry, that username is not allowed.", "reg-form-error", "peprodev-ups");
                  }
                  $username = sanitize_user(wp_unslash(strtolower($param["username"])), true);
                }
              }
              if (empty($param["email"])) {
                $error_array['pepro_dev_login_invalid_email'] = _x("<strong>Error</strong>: Please enter an email address.", "reg-form-error", "peprodev-ups");
              }
              $param["email"] = strtolower($param["email"]);
              if (!filter_var($param["email"], FILTER_VALIDATE_EMAIL)) {
                $error_array['pepro_dev_login_invalid_email'] = _x("<strong>Error</strong>: The given email address is not valid.", "reg-form-error", "peprodev-ups");
              }
              if (!is_email($param["email"])) {
                $error_array['pepro_dev_login_invalid_email'] = _x("<strong>Error</strong>: The given email address is not valid.", "reg-form-error", "peprodev-ups");
              }
              if (email_exists($param["email"])) {
                $error_array['pepro_dev_login_email_exists'] = _x("<strong>Error</strong>: This email is already registered. Please choose another one.", "reg-form-error", "peprodev-ups");
              }
              $email = sanitize_text_field(wp_unslash(strtolower($param["email"])));
            }
            foreach ($this->get_form_register_fields("email") as $field) {
              if (in_array($field["meta_name"], ["username", "email", "password1", "password2"])) continue;
              switch ($field["type"]) {
                case 'recaptcha':
                  if (!isset($param['g-recaptcha-response']) || empty($param['g-recaptcha-response'])) {
                    $error_array["pepro_dev_login_{$field["meta_name"]}"] = _x("<strong>Error:</strong> Please check the reCAPTCHA challenge.", "reg-form-error", "peprodev-ups");
                  }
                  break;
                case 'button':
                  // skip
                  break;
                case 'tel':
                case 'mobile':
                  if ("yes" == $field["is-required"] && (!isset($param[$field["meta_name"]]) || empty(trim($param[$field["meta_name"]])))) {
                    $error_array["pepro_dev_login_{$field["meta_name"]}"] = sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]);
                  }
                  if (isset($param[$field["meta_name"]])) {
                    $valid_mobile = $this->clean_mobile_number($param[$field["meta_name"]], $field["meta_name"]);
                    if (!empty(trim($param[$field["meta_name"]])) && !$valid_mobile) {
                      $error_array["pepro_dev_login_{$field["meta_name"]}_invalid"] = _x("<strong>Error:</strong> Please enter a valid mobile number.", "reg-form-error", "peprodev-ups");
                    }
                    $get_user_by_mobile = $this->get_user_by_mobile($param[$field["meta_name"]]);
                    if (!empty($param[$field["meta_name"]]) && "yes" == $field["is-required"] && $get_user_by_mobile) {
                      $error_array["pepro_dev_login_{$field["meta_name"]}_exist"] = _x("<strong>Error:</strong> This mobile number is already registered. Please choose another one.", "reg-form-error", "peprodev-ups");
                    }
                  }
                  break;
                default:
                  if ("yes" == $field["is-required"] && (!isset($param[$field["meta_name"]]) || empty(trim($param[$field["meta_name"]])))) {
                    $error_array["pepro_dev_login_{$field["meta_name"]}"] = sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]);
                  }
                  break;
              }
            }
            if ("email" == $custom_mode) {
              if (empty(trim($param['password1']))) {
                $error_array['pepro_dev_login_password1_error'] = _x("<strong>ERROR</strong>: Password field is required.", "reg-form-error", "peprodev-ups");
              }
              if (empty(trim($param['password2']))) {
                $error_array['pepro_dev_login_password2_error'] = _x("<strong>ERROR</strong>: Confirm Password field is required.", "reg-form-error", "peprodev-ups");
              }
              if (false !== strpos(wp_unslash($param['password1']), '\\')) {
                $error_array['pepro_dev_login_password_error'] = _x('<strong>Error</strong>: Passwords may not contain the character "\\".', "reg-form-error", "peprodev-ups");
              }
              if ($param['password1'] != $param['password2']) {
                $error_array['pepro_dev_login_password12_error'] = _x("<strong>ERROR</strong>: Password field and Confirm Password field do not match.", "reg-form-error", "peprodev-ups");
              }
            }
            if (!empty($error_array)) {
              $error_msg = [];
              foreach ($error_array as $key => $value) {
                $error_msg[] = $value;
              }
              wp_send_json_error(array("msg" => implode("<br />", $error_msg), "errs" => $error_array));
            }
            $valid_mobile = false;
            if (isset($param["user_mobile"])) {
              $valid_mobile = $this->clean_mobile_number($param["user_mobile"]);
            }


            if (isset($param["checkmobile"])) {
              if ($valid_mobile) {
                // wp_send_json_error(["msg"=>"got her! $valid_mobile"]);
                $user_id = $this->get_user_by_mobile($valid_mobile);
                if ($user_id) {
                  wp_send_json_error(array(
                    "msg"    => __("<strong>Error:</strong> The mobile number is currently in use by another account.", "peprodev-ups"),
                    "is_otp" => true,
                    "focus"  => ".mobile-verification",
                    "select" => ".mobile-verification",
                  ));
                }
                // verify sms if OTP passed
                if (isset($param["optverify"]) && !empty($param["optverify"])) {
                  $verified = $this->check_dummyuser_otp_verification($valid_mobile, trim(sanitize_text_field($this->convert_to_english($param["optverify"]))));
                  if ($verified) {

                    // register new user
                    $newUser = $this->register_new_user($username, $email, $valid_mobile, $param);

                    if ($newUser) {
                      $username = get_the_author_meta("display_name", $newUser->ID);
                      if (is_a($newUser, "WP_User") && $newUser->exists()){
                        update_user_meta($newUser->ID, "user_mobile", sanitize_text_field($valid_mobile));
                        update_user_meta($newUser->ID, "billing_phone", sanitize_text_field($valid_mobile));
                        update_user_meta($newUser->ID, "pepro_user_is_sms_verified", "yes");
                      }
                      wp_send_json_success(array(
                        "msg"           => sprintf(__("Hi %s, You have successfully registered!", "peprodev-ups"), $username),
                        "redirect"      => $this->redirect_after_login_register($redirect_to, "ajax_register", $newUser),
                        "redirect_text" => $this->redirect_after_login_register(false, "ajax_text", $newUser),
                        "logout_txt"    => __("Logout", "peprodev-ups"),
                        "logout_url"    => wp_logout_url(),
                      ));
                    } else {
                      wp_send_json_error(array("msg" => __("<strong>Error:</strong> There was an error creating new user!", "peprodev-ups"), "er" => 1));
                    }
                  } else {
                    wp_send_json_error(array(
                      "msg"       => __("<strong>Error:</strong> Verification code is incorrect/expired!", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".otp-verification",
                      "select"    => ".otp-verification",
                      "hide"      => ".switch-form-login",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                } else {
                  // send verification
                  $_otp_now = $this->wp_date(NULL);
                  $last_attempt = $this->get_session("_sms_otp_{$valid_mobile}_date");
                  if ($last_attempt) {
                    $today  = strtotime($_otp_now);
                    $expire = strtotime("{$last_attempt} +{$this->sms_expiration} seconds");
                    if ($today >= $expire) {
                      $last_attempt = $this->wp_date(NULL);
                      $sms = $this->send_dummyuser_verification_sms($valid_mobile);
                      if ($sms) {
                        wp_send_json_success(array(
                          "msg"          => __("Verification code sent, Enter in field below.", "peprodev-ups"),
                          "is_otp"       => true,
                          "focus"        => ".otp-verification",
                          "hide"         => ".switch-form-login",
                          "show"         => ".otp-resend,.otp-changenum",
                          "last_attempt" => $last_attempt,
                          "cur_time"     => $this->wp_date(NULL),
                          // "offset"       => $this->sms_expiration,
                          "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => sprintf(__("<strong>Error:</strong> Sending Verification to %s failed. Try again.", "peprodev-ups"), $valid_mobile),
                          "is_otp"    => true,
                          "focus"     => ".mobile-verification",
                          "hide"      => ".switch-form-login",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    } else {
                      wp_send_json_error(array(
                        "msg"          => sprintf(__("<strong>Error:</strong> Sending Verification failed, you can request one code every %s seconds.", "peprodev-ups"), $this->sms_expiration),
                        "is_otp"       => true,
                        "focus"        => ".mobile-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->sms_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                      ));
                    }
                  } else {
                    $last_attempt = $this->wp_date(NULL);
                    $sms = $this->send_dummyuser_verification_sms($valid_mobile);
                    if ($sms) {
                      wp_send_json_success(array(
                        "msg"          => __("We've sent a verification SMS if the mobile you entered is linked to an account.", "peprodev-ups"),
                        "is_otp"       => true,
                        "focus"        => ".otp-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend,.otp-changenum",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->sms_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->sms_expiration),
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => __("<strong>Error:</strong> Sending Verification code failed. Try again.", "peprodev-ups"),
                        "is_otp"    => true,
                        "focus"     => ".mobile-verification",
                        "hide"      => ".switch-form-login",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  }
                }
              } else {
                wp_send_json_error(array(
                  "msg"    => __("<strong>Error:</strong> Please enter a valid mobile number.", "peprodev-ups"),
                  "is_otp" => true,
                  "focus"  => ".mobile-verification",
                ));
              }
            }

            if (isset($param["checkemail"])) {
              $valid_email = apply_filters("pepro_reglogin_ajax_register_filter_email", $email, $param);
              if ($valid_email) {
                $user_id = get_user_by("email", $valid_email);
                if ($user_id) {
                  wp_send_json_error(array(
                    "msg"    => __("<strong>Error:</strong> The email address is currently in use by another account.", "peprodev-ups"),
                    "is_otp" => true,
                    "focus"  => ".email-verification",
                    "select" => ".email-verification",
                  ));
                }
                // verify email if OTP passed
                if (isset($param["optverify"]) && !empty($param["optverify"])) {
                  $verified = $this->check_dummyuser_otp_verification($valid_email, trim(sanitize_text_field($this->convert_to_english($param["optverify"]))), "email");
                  if ($verified) {

                    // register new user
                    $newUser = $this->register_new_user($username, $valid_email, $valid_mobile, $param);

                    if ($newUser) {
                      $username = get_the_author_meta("display_name", $newUser->ID);
                      if (is_a($newUser, "WP_User") && $newUser->exists()){
                        update_user_meta($newUser->ID, "billing_email", sanitize_email($valid_email));
                        update_user_meta($newUser->ID, "pepro_user_is_email_verified", "yes");
                      }
                      wp_send_json_success(array(
                        "msg"           => sprintf(__("Hi %s, You have successfully registered!", "peprodev-ups"), $username),
                        "redirect"      => $this->redirect_after_login_register($redirect_to, "ajax_register", $newUser),
                        "redirect_text" => $this->redirect_after_login_register(false, "ajax_text", $newUser),
                        "logout_txt"    => __("Logout", "peprodev-ups"),
                        "logout_url"    => wp_logout_url(),
                      ));
                    } else {
                      wp_send_json_error(array("msg" => __("<strong>Error:</strong> There was an error creating new user!", "peprodev-ups"), "er" => 2));
                    }
                  } else {
                    wp_send_json_error(array(
                      "msg"       => __("<strong>Error:</strong> Verification code is incorrect/expired!", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".otp-verification",
                      "select"    => ".otp-verification",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                } else {
                  // send verification
                  $_otp_now    = $this->wp_date(NULL);
                  $last_attempt = $this->get_session("_email_otp_{$valid_email}_date");
                  if ($last_attempt) {
                    $today  = strtotime($_otp_now);
                    $expire = strtotime("{$last_attempt} +{$this->email_expiration} seconds");
                    if ($today >= $expire) {
                      $last_attempt = $this->wp_date(NULL);
                      $sent_email  = $this->send_dummyuser_verification_email($valid_email);
                      if ($sent_email) {
                        wp_send_json_success(array(
                          "msg"          => __("Verification code sent, Enter in field below.", "peprodev-ups"),
                          "is_otp"       => true,
                          "focus"        => ".otp-verification",
                          "hide"         => ".user_mobile-wrap",
                          "show"         => ".otp-resend,.otp-changenum",
                          "last_attempt" => $last_attempt,
                          "cur_time"     => $this->wp_date(NULL),
                          // "offset"       => $this->email_expiration,
                          "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                        ));
                      } else {
                        wp_send_json_error(array(
                          "msg"       => sprintf(__("<strong>Error:</strong> Sending Verification to %s failed. Try again.", "peprodev-ups"), $valid_email),
                          "is_otp"    => true,
                          "focus"     => ".email-verification",
                          "show"      => ".otp-resend,.otp-changenum",
                          "timerdown" => 0,
                        ));
                      }
                    } else {
                      wp_send_json_error(array(
                        "msg"          => sprintf(__("<strong>Error:</strong> Sending Verification failed, you can request one code every %s seconds.", "peprodev-ups"), $this->email_expiration),
                        "is_otp"       => true,
                        "focus"        => ".email-verification",
                        "hide"         => ".switch-form-login",
                        "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->email_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                      ));
                    }
                  } else {
                    $last_attempt = $this->wp_date(NULL);
                    $sent_email = $this->send_dummyuser_verification_email($valid_email);
                    if ($sent_email) {
                      wp_send_json_success(array(
                        "msg"          => sprintf(__("Verification Email sent to %s.", "peprodev-ups"), $valid_email),
                        "is_otp"       => true,
                        "focus"        => ".otp-verification",
                        "show"         => ".otp-resend,.otp-changenum",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->email_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => __("<strong>Error:</strong> Sending Verification code failed. Try again.", "peprodev-ups"),
                        "is_otp"    => true,
                        "focus"     => ".email-verification",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  }
                }
              } else {
                wp_send_json_error(array(
                  "msg"    => __("<strong>Error:</strong> Please enter a valid email address.", "peprodev-ups"),
                  "is_otp" => true,
                  "valid" => $email,
                  "custom_mode" => $custom_mode,
                  "focus"  => ".email-verification",
                  "select" => ".email-verification",
                ));
              }
            }

            wp_send_json_error(array("msg" => __("<strong>Error:</strong> There was an error processing your request!", "peprodev-ups"), "er" => 3));
          break;

          // ✅ email reset password
          case 'resetpass':
            $param = sanitize_post($_POST["param"]);
            parse_str(stripslashes_deep($param), $param);
            if (empty($param)) {
              wp_send_json_error(array("msg" => __("<strong>Error:</strong> Source data is not valid.", "peprodev-ups")));
            }
            $error_array = array();
            $username    = false;
            $email       = false;
            $username    = isset($param["username"]) ? sanitize_text_field(trim($param["username"])) : false;
            $redirect_to = $this->validate_redirect_target($param["redirect_to"] ?? "") ?: true;
            if (!$username || empty($username)) {
              wp_send_json_error(array("msg" => __("<strong>Error:</strong> Username/Email field is required!", "peprodev-ups")));
            }
            // login by email
            if (!empty(sanitize_email($username)) && filter_var(sanitize_email($username), FILTER_VALIDATE_EMAIL)) {
              $user = get_user_by('email', $username);
            }
            // login by username
            if (!$user) {
              $user = get_user_by('login', $username);
            }
            // if not user found, break!
            if (!$user) {
              wp_send_json_error(array("msg" => __("<strong>Error:</strong> Please enter a valid Username/Email!", "peprodev-ups")));
            }
            $user_id = $user->ID;
            $email   = $user->user_email;
            $verfied = "yes" == get_the_author_meta("pepro_user_is_email_verified", $user_id);
            if (!$email || empty($email) || !$verfied) {
              wp_send_json_error(array("msg" => __("<strong>Error:</strong> No Verified Email Address is connected to your account!", "peprodev-ups")));
            }
            foreach ($this->form_resetpass_fields as $field) {
              if (in_array($field["meta_name"], ["username", "email", "password1", "password2"])) continue;
              switch ($field["type"]) {
                case 'recaptcha':
                  if (!isset($param['g-recaptcha-response']) || empty($param['g-recaptcha-response'])) {
                    $error_array["pepro_dev_login_{$field["meta_name"]}"] = _x("<strong>Error:</strong> Please check the reCAPTCHA challenge.", "reg-form-error", "peprodev-ups");
                  }
                  break;
                case 'button':
                  // skip
                  break;
                default:
                  if ("yes" == $field["is-required"] && (!isset($param[$field["meta_name"]]) || empty(trim($param[$field["meta_name"]])))) {
                    $error_array["pepro_dev_login_{$field["meta_name"]}"] = sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]);
                  }
                  break;
              }
            }
            if (empty(trim($param['password1']))) {
              $error_array['pepro_dev_login_password1_error'] = _x("<strong>ERROR</strong>: Password field is required.", "reg-form-error", "peprodev-ups");
            }
            if (empty(trim($param['password2']))) {
              $error_array['pepro_dev_login_password2_error'] = _x("<strong>ERROR</strong>: Confirm Password field is required.", "reg-form-error", "peprodev-ups");
            }
            if (false !== strpos(wp_unslash($param['password1']), '\\')) {
              $error_array['pepro_dev_login_password_error'] = _x('<strong>Error</strong>: Passwords may not contain the character "\\".', "reg-form-error", "peprodev-ups");
            }
            if ($param['password1'] != $param['password2']) {
              $error_array['pepro_dev_login_password12_error'] = _x("<strong>ERROR</strong>: Password field and Confirm Password field do not match.", "reg-form-error", "peprodev-ups");
            }
            if (!empty($error_array)) {
              $error_msg = [];
              foreach ($error_array as $key => $value) {
                $error_msg[] = $value;
              }
              wp_send_json_error(array("msg" => implode("<br />", $error_msg),));
            }
            if (isset($param["checkemail"])) {
              $valid_email = apply_filters("pepro_reglogin_ajax_register_filter_email", $email, $param);
              // verify email if OTP passed
              if (isset($param["optverify"]) && !empty($param["optverify"])) {
                $verified = $this->check_dummyuser_otp_verification($valid_email, trim(sanitize_text_field($this->convert_to_english($param["optverify"]))), "email");
                if ($verified) {
                  // reset pass
                  if (get_current_user_id() == $user_id && current_user_can("edit_user", $user_id)) {
                    wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
                  }
                  $update = wp_update_user(array('ID' => $user_id, 'user_pass' => trim($param['password1'])));
                  if ($update) {
                    if ($this->auto_login_after_reg) { $this->login_user($user_id); }
                    update_user_meta($user_id, "pepro_user_is_email_verified", "yes");
                    wp_send_json_success(array(
                      "msg"           => sprintf(__("Hi %s, You have successfully reset your password!", "peprodev-ups"), get_the_author_meta("display_name", $user_id)),
                      "redirect"      => $this->redirect_after_login_register($redirect_to, "ajax_login", $user),
                      "redirect_text" => $this->redirect_after_login_register(false, "ajax_text", $user),
                      "logout_txt"    => __("Logout", "peprodev-ups"),
                      "logout_url"    => wp_logout_url(),
                    ));
                  } else {
                    wp_send_json_error(array("msg" => __("<strong>Error:</strong> There was an error processing your request!", "peprodev-ups"),));
                  }
                } else {
                  wp_send_json_error(array(
                    "msg"       => __("<strong>Error:</strong> Verification code is incorrect/expired!", "peprodev-ups"),
                    "is_otp"    => true,
                    "focus"     => ".otp-verification",
                    "select"    => ".otp-verification",
                    "show"      => ".otp-resend,.otp-changenum",
                    "timerdown" => 0,
                  ));
                }
              }
              // send verification
              else {
                $last_attempt = $this->get_session("_email_otp_{$valid_email}_date");
                $_otp_now    = $this->wp_date(NULL);
                if ($last_attempt) {
                  $today  = strtotime($_otp_now);
                  $expire = strtotime("{$last_attempt} +{$this->email_expiration} seconds");
                  if ($today >= $expire) {
                    $last_attempt = $this->wp_date(NULL);
                    $sent_email  = $this->send_dummyuser_verification_email($valid_email);
                    $last_code   = $this->get_session("_email_otp_{$valid_email}_code");
                    if ($sent_email) {
                      wp_send_json_success(array(
                        "msg"          => __("Verification code sent, Enter in field below.", "peprodev-ups"),
                        "is_otp"       => true,
                        "focus"        => ".otp-verification",
                        "show"         => ".otp-resend,.otp-changenum",
                        "last_attempt" => $last_attempt,
                        "cur_time"     => $this->wp_date(NULL),
                        // "offset"       => $this->email_expiration,
                        "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                      ));
                    } else {
                      wp_send_json_error(array(
                        "msg"       => sprintf(__("<strong>Error:</strong> Sending Verification to %s failed. Try again.", "peprodev-ups"), $valid_email),
                        "is_otp"    => true,
                        "focus"     => ".email-verification",
                        "show"      => ".otp-resend,.otp-changenum",
                        "timerdown" => 0,
                      ));
                    }
                  } else {
                    wp_send_json_error(array(
                      "msg"          => sprintf(__("<strong>Error:</strong> Sending Verification failed, you can request one code every %s seconds.", "peprodev-ups"), $this->email_expiration),
                      "is_otp"       => true,
                      "focus"        => ".email-verification",
                      "hide"         => ".switch-form-login",
                      "show"         => ".otp-resend, .otp-changenum, .optverify-wrap, .verification-wrap",
                      "last_attempt" => $last_attempt,
                      "cur_time"     => $this->wp_date(NULL),
                      // "offset"       => $this->email_expiration,
                      "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                    ));
                  }
                } else {
                  $last_attempt = $this->wp_date(NULL);
                  $sent_email = $this->send_dummyuser_verification_email($valid_email);
                  $last_code   = $this->get_session("_email_otp_{$valid_email}_code");
                  if ($sent_email) {
                    wp_send_json_success(array(
                      "msg"          => sprintf(__("Verification Email sent to %s.", "peprodev-ups"), $valid_email),
                      "is_otp"       => true,
                      "focus"        => ".otp-verification",
                      "show"         => ".otp-resend,.otp-changenum",
                      "last_attempt" => $last_attempt,
                      "cur_time"     => $this->wp_date(NULL),
                      // "offset"       => $this->email_expiration,
                      "timerdown"    => $this->calc_timer_down($last_attempt, $this->email_expiration),
                    ));
                  } else {
                    wp_send_json_error(array(
                      "msg"       => __("<strong>Error:</strong> Sending Verification code failed. Try again.", "peprodev-ups"),
                      "is_otp"    => true,
                      "focus"     => ".email-verification",
                      "show"      => ".otp-resend,.otp-changenum",
                      "timerdown" => 0,
                    ));
                  }
                }
              }
            }
            wp_send_json_error(array("msg" => __("<strong>Error:</strong> There was an error processing your request!", "peprodev-ups"),));
          break;

          // change user meta
          case 'change_user_meta':
            $user_id = absint($_POST["lparam"] ?? 0);
            $sparam = sanitize_key($_POST["sparam"] ?? "");
            $dparam = "yes" === sanitize_text_field($_POST["dparam"] ?? "no") ? "yes" : "no";
            // Fixed CVE-2025-3921: only admins (users list screen) may toggle the two verification flags
            if (!$user_id || !current_user_can("edit_users") || !current_user_can("edit_user", $user_id) || !in_array($sparam, array("pepro_user_is_sms_verified", "pepro_user_is_email_verified"), true)) {
              wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            }
            update_user_meta($user_id, $sparam, $dparam);
            $now = $this->wp_date(NULL);
            $userObj = get_userdata($user_id);
            update_user_meta($user_id, "_sms_otp_date", $now);
            update_user_meta($user_id, "_email_otp_date", $now);
            if (!empty($userObj->user_email)) {
              $this->set_session("_email_otp_{$userObj->user_email}_date", $now);
            }
            wp_send_json_success(array("msg" => __("User details successfully changed.", "peprodev-ups")));
          break;

          case 'delete_item':
            global $wpdb;
            if (!current_user_can("manage_options")) {
              wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            }
            $id = (int) trim($_POST["lparam"]);
            $del = $wpdb->delete($this->db_table, array('ID' => $id));
            if (false !== $del) {
              wp_send_json_success(array("msg" => sprintf(__("Submition ID %s Successfully Deleted.", $this->td), $id)));
            } else {
              wp_send_json_error(array("msg" => sprintf(__("Error Deleting Submition ID %s.", $this->td), $id)));
            }
          break;

          case 'clear_db':
            global $wpdb;
            if (!current_user_can("manage_options")) {
              wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            }
            $del = $wpdb->query("TRUNCATE TABLE `$this->db_table`");
            if (false !== $del) {
              wp_send_json_success(array("msg" => __("Database Successfully Cleared.", $this->td)));
            } else {
              wp_send_json_error(array("msg" => __("Error Clearing Database.", $this->td)));
            }
          break;

          default:
            wp_send_json_error(array("msg" => __("An unknown error occured.", "peprodev-ups")));
          break;

        }

        wp_send_json_error(array("msg" => __("An unknown error occured.", "peprodev-ups")));
      }
    }
    public function register_newsletter_user($pssname = "", $pssmobile = "", $pass_email = "", $extra_info = "") {
      global $wpdb;
      $db_insert = $wpdb->insert($this->db_table, array(
        'user'       => get_current_user_id(),
        'name'       => $pssname,
        'mobile'     => $pssmobile,
        'email'      => $pass_email,
        'extra_info' => $extra_info,
      ), "%s");
      return $db_insert;
    }
    public function get_subscriber_by_mobile($mobile = 0) {
      global $wpdb;
      $found = $wpdb->get_row($wpdb->prepare("SELECT ID FROM $this->db_table WHERE `mobile` = '%s' ORDER BY `date_created` DESC LIMIT 1", $this->clean_mobile_number($mobile)));
      if ($found && !is_null($found) && !empty($found)) {
        return $found->ID;
      }
      return false;
    }
    public function register_new_user($username = false, $email = false, $mobile = false, $params = array()) {
      $userdata = array();
      $userdata['user_login'] = sanitize_user(uniqid("user-"));

      $params = array_filter((array) $params, function ($value) { return is_scalar($value) && trim((string) $value); });

      if ($mobile) {
        $userdata['user_login'] = sanitize_user($mobile);
      }

      if ($email) {
        $userdata['user_email'] = $email;
        $userdata['user_login'] = $username ? $username : sanitize_user($email);
      }
      if ($this->show_password_field && isset($params["password1"])) {
        $userdata['user_pass']  = $params["password1"];
      }

      $userdata['first_name']   = isset($params["first_name"]) ? $params["first_name"] : "";
      $userdata['last_name']    = isset($params["last_name"]) ? $params["last_name"] : "";

      if ($this->reg_add_firstname) {
        $userdata['first_name']   = $params["first_name"] ?? "";
      }
      if ($this->reg_add_lastname) {
        $userdata['last_name']    = $params["last_name"] ?? "";
      }

      $userdata['display_name'] = $userdata['first_name'] . " " . $userdata['last_name'];

      if (empty(trim($userdata['first_name'])) && empty(trim($userdata['last_name']))) {
        if ($email) {
          $emailusername = explode("@", $email);
          $emailusername = isset($emailusername[0]) ? $emailusername[0] : str_replace("@", "--", $email);
          $emailusername = ucfirst($emailusername);
          $userdata['first_name'] = $email ? $emailusername : "";
          $userdata['display_name'] = $email ? $emailusername : ($mobile ? $mobile : "");
        }
      }

      if ($this->reg_add_displayname) {
        $userdata['display_name'] = $userdata['first_name'] . " " . $userdata['last_name'];
        $userdata['display_name'] = isset($params["display_name"]) && !empty($params["display_name"]) ? $params["display_name"] : $userdata['display_name'];
      }

      if (empty(trim($userdata['display_name']))) {
        $userdata['display_name'] = __("Dear user", "peprodev-ups");
      }
      if (empty(trim($userdata['first_name']))) {
        $userdata['first_name']     = __("New user", "peprodev-ups");
      }

      $user_id = wp_insert_user($userdata);
      if (is_wp_error($user_id) || empty($user_id)) return false;

      if ($this->auto_login_after_reg) {
        $this->login_user($user_id);
      }

      // the account was just created by this request, so only the admin-defined registration fields are written to it
      if ($user_id) {
        // fresh list: the cached one is built before the default (first/last name, WooCommerce address) fields are hooked in
        foreach ($this->get_form_register_fields("sms") as $field) {
          if (in_array($field["meta_name"], ["username", "email", "password1", "password2", "checkmobile", "checkemail", "optverify"])) continue;
          switch ($field["type"]) {
            case 'recaptcha':
            case 'button':
              // skip
              break;
            case 'textarea':
            case 'editor':
              if (isset($params[$field["meta_name"]])) {
                update_user_meta($user_id, $field["meta_name"], sanitize_textarea_field($params[$field["meta_name"]]));
              }
              break;
            case 'tel':
            case 'mobile':
              if (isset($params[$field["meta_name"]])) {
                $valid_mobile = $this->clean_mobile_number($params[$field["meta_name"]], $field["meta_name"]);
                update_user_meta($user_id, $field["meta_name"], sanitize_text_field($valid_mobile));
              }
              break;
            default:
              if (isset($params[$field["meta_name"]])) {
                update_user_meta($user_id, $field["meta_name"], sanitize_text_field($params[$field["meta_name"]]));
              }
              break;
          }
        }
        if (isset($userdata["first_name"])) {
          update_user_meta($user_id, 'first_name', sanitize_text_field($userdata["first_name"]));
          update_user_meta($user_id, 'billing_first_name', sanitize_text_field($userdata["first_name"]));
        }
        if (isset($userdata["last_name"])) {
          update_user_meta($user_id, 'last_name', sanitize_text_field($userdata["last_name"]));
          update_user_meta($user_id, 'billing_last_name', sanitize_text_field($userdata["last_name"]));
        }
        do_action("pepro_reglogin_register_new_user", $user_id, $username, $email, $mobile, $params);
        return new \WP_User($user_id);
      }
      return false;
    }
    protected function login_user($user_id = 0) {
      wp_clear_auth_cookie();
      wp_set_current_user($user_id);
      $remember = false;
      if ("-1" === (string) $this->auth_expire) {
        $remember = true;
      }
      if ("0" !== (string) $this->auth_expire && is_numeric($this->auth_expire) && ((int) $this->auth_expire) > 1) {
        $remember = true;
      }
      wp_set_auth_cookie($user_id, $remember, is_ssl());
    }
    protected function generate_otp_code($otp_digits = 5) {
      $otp_code = "";
      $otp_digits = max(1, (int) $otp_digits);
      for ($i = 0; $i < $otp_digits; $i++) {
        $otp_code .= (string) random_int(0, 9);
      }
      return $otp_code;
    }
    protected function client_ip() {
      return isset($_SERVER["REMOTE_ADDR"]) ? sanitize_text_field(wp_unslash($_SERVER["REMOTE_ADDR"])) : "";
    }
    protected function otp_rate_bucket($key, $window) {
      $bucket = get_transient($key);
      if (!is_array($bucket) || empty($bucket["start"]) || (time() - (int) $bucket["start"]) > $window) {
        $bucket = array("start" => time(), "count" => 0, "last" => 0);
      }
      return $bucket;
    }
    protected function otp_rate_hit($key, $bucket, $window) {
      $bucket["count"] = (int) $bucket["count"] + 1;
      $bucket["last"]  = time();
      set_transient($key, $bucket, $window);
    }
    /**
     * Throttle OTP sending (SMS/email): short cooldown and hourly cap per identifier+IP, plus an hourly cap per identifier.
     * @param  string $identifier mobile number or email address
     * @return boolean
     */
    public function otp_send_allowed($identifier = "") {
      if (current_user_can("manage_options")) return true;
      $identifier = strtolower(trim((string) $identifier));
      if ("" === $identifier) return false;
      $limits = wp_parse_args(apply_filters("pepro_reglogin_otp_send_limits", array()), array("cooldown" => 30, "per_hour" => 5, "per_hour_identifier" => 10));
      $key_pair = "pdups_otps_" . md5($identifier . "|" . $this->client_ip());
      $key_id   = "pdups_otpi_" . md5($identifier);
      $pair     = $this->otp_rate_bucket($key_pair, HOUR_IN_SECONDS);
      $ident    = $this->otp_rate_bucket($key_id, HOUR_IN_SECONDS);
      if (!empty($pair["last"]) && (time() - (int) $pair["last"]) < (int) $limits["cooldown"]) return false;
      if ($pair["count"] >= (int) $limits["per_hour"] || $ident["count"] >= (int) $limits["per_hour_identifier"]) return false;
      $this->otp_rate_hit($key_pair, $pair, HOUR_IN_SECONDS);
      $this->otp_rate_hit($key_id, $ident, HOUR_IN_SECONDS);
      return true;
    }
    /**
     * Limit wrong OTP entries per identifier+IP (default: 5 wrong codes per 15 minutes).
     */
    public function otp_verify_locked($identifier = "") {
      $max = (int) apply_filters("pepro_reglogin_otp_max_verify_attempts", 5);
      $bucket = $this->otp_rate_bucket("pdups_otpv_" . md5(strtolower(trim((string) $identifier)) . "|" . $this->client_ip()), 15 * MINUTE_IN_SECONDS);
      return $bucket["count"] >= $max;
    }
    public function otp_verify_failed($identifier = "") {
      $key = "pdups_otpv_" . md5(strtolower(trim((string) $identifier)) . "|" . $this->client_ip());
      $this->otp_rate_hit($key, $this->otp_rate_bucket($key, 15 * MINUTE_IN_SECONDS), 15 * MINUTE_IN_SECONDS);
    }
    public function otp_verify_reset($identifier = "") {
      delete_transient("pdups_otpv_" . md5(strtolower(trim((string) $identifier)) . "|" . $this->client_ip()));
    }
    private function make_otp($user_id = 0, $otp_digits = 5, $type = "sms") {
      $otp_code = $this->generate_otp_code($otp_digits);
      update_user_meta($user_id, "_{$type}_otp_code", $otp_code);
      update_user_meta($user_id, "_{$type}_otp_date", $this->wp_date(NULL));
      do_action("pepro_reglogin_make_otp", $otp_code, $user_id, $otp_digits, $type);
      return apply_filters("pepro_reglogin_make_otp", $otp_code, $user_id, $otp_digits, $type);
    }
    public function make_dummyuser_otp($user = "", $otp_digits = 5, $type = "sms") {
      $otp_code = $this->generate_otp_code($otp_digits);
      $this->set_session("_{$type}_otp_{$user}_code", md5($otp_code));
      $this->set_session("_{$type}_otp_{$user}_date", $this->wp_date(NULL));
      do_action("pepro_reglogin_make_dummyuser_otp", $otp_code, $user, $otp_digits, $type);
      return apply_filters("pepro_reglogin_make_dummyuser_otp", $otp_code, $user, $otp_digits, $type);
    }
    public function send_verification_sms($user_id = 0, $mobile = false) {
      if (!$mobile) $mobile = get_the_author_meta("user_mobile", $user_id);
      $valid_mobile = $this->clean_mobile_number($mobile);
      if (!$mobile || empty($mobile) || !$valid_mobile) {
        return false;
      }
      if (!$this->otp_send_allowed($valid_mobile)) return false;
      $otp_code = $this->make_otp($user_id, $this->verification_digits);
      update_user_meta($user_id, "_sms_otp_mobile", $valid_mobile);
      $this->is_localhost() && defined("WP_DEBUG") && WP_DEBUG and error_log("SMS OTP $mobile : $otp_code");
      return $this->sendmsg_sms($valid_mobile, $otp_code, $otp_code);
    }
    public function get_session($key="", $default=""){
      $slug = md5(__CLASS__ . $key);
      return get_transient($slug);
    }
    public function set_session($key="", $value=""){
      $slug = md5(__CLASS__ . $key);
      set_transient($slug, $value, HOUR_IN_SECONDS);
    }
    public function delete_session($key=""){
      $slug = md5(__CLASS__ . $key);
      delete_transient($slug);
    }
    /**
     * @param int          $user_id
     * @param string       $verification code the user typed
     * @param string|false $mobile       when set, the code must have been sent to this number
     */
    public function check_verification_sms($user_id = 0, $verification = "", $mobile = false) {
      if (false !== $mobile && (string) $mobile !== (string) get_the_author_meta("_sms_otp_mobile", $user_id)) return false;
      $_otp_code = get_the_author_meta("_sms_otp_code", $user_id);
      $_otp_date = get_the_author_meta("_sms_otp_date", $user_id);
      $_otp_now  = $this->wp_date(NULL);
      if (!$user_id || !$verification || !$_otp_date || !$_otp_code) return false;
      if ($this->otp_verify_locked("sms:user:{$user_id}")) return false;
      $today  = strtotime($_otp_now);
      $expire = strtotime("{$_otp_date} +{$this->sms_expiration} seconds");
      if ($today >= $expire) {
        // expired
        update_user_meta($user_id, "_sms_otp_date", "");
      } else {
        if (hash_equals((string) $_otp_code, (string) $this->convert_to_english(trim($verification)))) {
          update_user_meta($user_id, "_sms_otp_date", "");
          $this->otp_verify_reset("sms:user:{$user_id}");
          return true;
        }
        update_user_meta($user_id, "_sms_otp_date", "");
        $this->otp_verify_failed("sms:user:{$user_id}");
        // else ~> expired
      }
      return false;
    }
    public function send_verification_email($email = "") {
      $current_user = wp_get_current_user();
      if (!$current_user) {
        return $this->send_dummyuser_verification_email($email);
      }
      if (!$this->otp_send_allowed($email)) return false;
      $otp_code = $this->make_otp($current_user->ID, $this->verification_email_digits, "email");
      $replace = apply_filters("pepro_reglogin_verification_email_replacements", array(
        "[OTP]"           => $otp_code,
        "[request_email]" => $email,
        "[username]"      => $current_user->user_login,
        "[first_name]"    => $current_user->user_firstname,
        "[last_name]"     => $current_user->user_lastname,
        "[display_name]"  => $current_user->display_name,
        "[user_email]"    => $current_user->user_email,
      ) + $this->get_common_mail_replacements());
      $email_content = apply_filters("pepro_reglogin_verification_email_template", PeproDevUPS_WPML::translate("email: verification email template", $this->verification_email_template));
      foreach ($replace as $key => $value) {
        $email_content = str_replace($key, $value, $email_content);
      }
      $email_content = apply_filters("pepro_reglogin_send_verification_email_content", $email_content);
      $this->is_localhost() && defined("WP_DEBUG") && WP_DEBUG and error_log("MAIL OTP $email : $otp_code");
      $mail = $this->send_otp_mail($email, $otp_code, $email_content, $replace);
      return $this->is_localhost() ? true : $mail;
    }
    public function check_verification_email($user_id = 0, $verification = "") {
      $_otp_code = get_the_author_meta("_email_otp_code", $user_id);
      $_otp_date = get_the_author_meta("_email_otp_date", $user_id);
      $_otp_now  = $this->wp_date(NULL);
      if (!$user_id || !$verification || !$_otp_date || !$_otp_code) return false;
      if ($this->otp_verify_locked("email:user:{$user_id}")) return false;
      $today  = strtotime($_otp_now);
      $expire = strtotime("{$_otp_date} +{$this->email_expiration} seconds");
      if ($today >= $expire) {
        // expired
        update_user_meta($user_id, "_email_otp_date", "");
      } else {
        if (hash_equals((string) $_otp_code, (string) trim($this->convert_to_english($verification)))) {
          update_user_meta($user_id, "_email_otp_date", "");
          $this->otp_verify_reset("email:user:{$user_id}");
          return true;
        }
        update_user_meta($user_id, "_email_otp_date", "");
        $this->otp_verify_failed("email:user:{$user_id}");
        // else ~> expired
      }
      return false;
    }
    public function send_dummyuser_verification_sms($mobile = "") {
      $valid_mobile = $this->clean_mobile_number($mobile);
      if (!$mobile || empty($mobile) || !$valid_mobile) {
        return false;
      }
      if (!$this->otp_send_allowed($valid_mobile)) return false;
      $otp_code = $this->make_dummyuser_otp($mobile, $this->verification_digits);
      return $this->sendmsg_sms($valid_mobile, $otp_code, $otp_code);
    }
    public function send_dummyuser_verification_email($email = "") {
      if (!$this->otp_send_allowed($email)) return false;
      $otp_code      = $this->make_dummyuser_otp($email, $this->verification_email_digits, "email");
      $replace       = apply_filters("pepro_reglogin_verification_email_replacements", array("[OTP]" => $otp_code, "[request_email]" => $email,) + $this->get_common_mail_replacements());
      $email_content = apply_filters("pepro_reglogin_verification_email_template", PeproDevUPS_WPML::translate("email: verification email template", $this->verification_email_template));
      foreach ($replace as $key => $value) {
        $email_content = str_replace($key, $value, $email_content);
      }
      $email_content = apply_filters("pepro_reglogin_send_verification_email_content", $email_content);
      $this->is_localhost() && defined("WP_DEBUG") && WP_DEBUG and error_log("DUMMY-MAIL OTP $email : $otp_code");
      $mail = $this->send_otp_mail($email, $otp_code, $email_content, $replace);
      return $this->is_localhost() ? true : $mail;
    }
    /**
     * Old built-in verification e-mail body (before 8.1.0), used to detect untouched templates.
     *
     * @return string html
     */
    public function get_legacy_mail_body() {
      return implode(PHP_EOL, [
        '<!DOCTYPE html>', '<html>', '  <head>', '    <meta charset="utf-8">', '  </head>', '  <body>',
        '    <div style="display:block; width:450px; border-radius:0.5rem; margin: 1rem auto; text-align: center; color: #2b2b2b; padding: 1rem; box-shadow: 0 2px 5px 1px #0003; border: 1px solid #ccc;">',
        '      <h2>Verify your account</h2>',
        '      <h3>Use code below to verify your account:</h3>',
        '      <h1>', '        <strong>[OTP]</strong>', '      </h1>',
        '      <br>',
        '    </div>',
        '    <p style="text-align: center;">', '       <small style="color: #717171;">Copyright &copy; ' . date("Y") . ', all rights reserved.</small>', '    </p>', '  </body>', '</html>'
      ]);
    }
    /**
     * Persian default of an unreleased 8.0.5 development build (now assets/mail-template-default-fa_IR.html), kept verbatim
     * so a stored copy that was never customised can be upgraded to the current default file.
     *
     * @return string html
     */
    public function get_previous_default_mail_body() {
      return <<<'HTML_PREV'
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>[OTP]</title>
</head>
<body style="margin:0;padding:0;background:#f5f1ea;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">Your verification code is [OTP]. کد تأیید شما: [OTP]</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5f1ea;padding:32px 12px;">
  <tr>
    <td align="center">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border:1px solid #e8e1d6;border-radius:20px;font-family:Tahoma,Arial,sans-serif;color:#231f1a;direction:rtl;text-align:right;">
        <tr>
          <td style="padding:32px 32px 8px;text-align:center;">[site_logo]</td>
        </tr>
        <tr>
          <td style="padding:0 32px;">
            <h1 style="margin:0 0 8px;font-size:20px;line-height:1.6;">کد تأیید شما</h1>
            <p style="margin:0 0 20px;font-size:14px;line-height:2;color:#756c61;">برای ادامه‌ی ورود یا ثبت نام در [site_name]، این کد را در صفحه‌ی سایت وارد کنید.</p>
          </td>
        </tr>
        <tr>
          <td style="padding:0 32px;" align="center" dir="ltr">
            <div style="background:#f5f1ea;border-radius:16px;padding:18px 12px;text-align:center;direction:ltr;">
              <div style="font-size:12px;color:#756c61;margin-bottom:8px;font-family:Arial,sans-serif;">Verification code</div>
              <div style="font-family:'SFMono-Regular',Menlo,Consolas,'Courier New',monospace;font-size:34px;font-weight:bold;letter-spacing:10px;color:#231f1a;">[OTP]</div>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding:18px 32px 8px;">
            <p style="margin:0;font-size:13px;line-height:2;color:#756c61;" dir="ltr" align="left">Your verification code is: <strong style="color:#231f1a;">[OTP]</strong></p>
            <p style="margin:4px 0 0;font-size:13px;line-height:2;color:#756c61;">این کد تا [expire_minutes] دقیقه‌ی دیگر معتبر است.</p>
          </td>
        </tr>
        <tr>
          <td style="padding:16px 32px 28px;">
            <p style="margin:0;padding-top:16px;border-top:1px dashed #e8e1d6;font-size:12px;line-height:2;color:#9a9086;">اگر این درخواست را شما ثبت نکرده‌اید، این ایمیل را نادیده بگیرید. این کد را در اختیار هیچ‌کس قرار ندهید.</p>
          </td>
        </tr>
      </table>
      <p style="margin:16px 0 0;font-family:Tahoma,Arial,sans-serif;font-size:11px;color:#9a9086;text-align:center;">&copy; [year] [site_name]</p>
    </td>
  </tr>
</table>
</body>
</html>
HTML_PREV;
    }
    /**
     * Whether the given (decoded) template is exactly the previous default file (line endings and outer whitespace ignored).
     *
     * @param  string $html template html
     * @return boolean
     */
    public function is_previous_default_mail_template($html = "") {
      $normalize = function ($str) { return trim(str_replace(array("\r\n", "\r"), "\n", (string) $str)); };
      $html = $normalize($html);
      if ("" === $html || $html === $normalize($this->def_mail_body)) return false;
      return $html === $normalize($this->get_previous_default_mail_body());
    }
    /**
     * Whether the given (decoded) template is still an outdated built-in default:
     * the old pre-8.1.0 body (visible text compared, whitespace, markup and the baked-in year ignored,
     * so any wording change made by the admin keeps the template untouched) or the exact previous default file.
     *
     * @param  string $html template html
     * @return boolean
     */
    public function is_legacy_mail_template($html = "") {
      $html = (string) $html;
      if ($this->is_previous_default_mail_template($html)) return true;
      if (false === stripos($html, "Verify your account") || false === stripos($html, "Use code below to verify your account")) return false;
      $normalize = function ($str) {
        $str = html_entity_decode(wp_strip_all_tags(html_entity_decode($str, ENT_QUOTES, "UTF-8")), ENT_QUOTES, "UTF-8");
        $str = preg_replace('/\d+/', "", $str);
        return strtolower((string) preg_replace('/[\s\x{00A0}]+/u', "", $str));
      };
      return $normalize($html) === $normalize($this->get_legacy_mail_body());
    }
    /**
     * Whether the site language is Persian (selects the Persian default e-mail template).
     *
     * @return boolean
     */
    public function is_persian_locale() {
      return 0 === strpos((string) get_locale(), "fa");
    }
    /**
     * Built-in default verification e-mail template for the site language.
     * English: assets/mail-template-default.html, Persian: assets/mail-template-default-fa_IR.html.
     *
     * @return string html
     */
    public function get_default_mail_body() {
      $files = array("mail-template-default.html");
      if ($this->is_persian_locale()) array_unshift($files, "mail-template-default-fa_IR.html");
      $body = "";
      foreach ($files as $file) {
        $path = $this->assets_dir . "assets/{$file}";
        if (is_readable($path)) $body = (string) file_get_contents($path);
        if ("" !== trim($body)) break;
      }
      if ("" === trim($body)) $body = $this->get_legacy_mail_body();
      return (string) apply_filters("pepro_reglogin_default_mail_template", $body);
    }
    /**
     * Whether a stored, untouched pre-8.1 default template should be replaced by the new default.
     * Off by default so existing sites keep sending exactly the same e-mail; use "Reset to default" in the settings
     * or return true from the "pepro_reglogin_upgrade_legacy_mail_template" filter to switch.
     *
     * @return boolean
     */
    public function upgrade_legacy_mail_templates() {
      return (bool) apply_filters("pepro_reglogin_upgrade_legacy_mail_template", false);
    }
    /**
     * Template actually used for sending: the stored one, the built-in default when nothing is stored,
     * or the new default for an outdated built-in template (see upgrade_legacy_mail_templates()).
     *
     * @param  string $template decoded stored template
     * @return string html
     */
    public function effective_mail_template($template = "") {
      $template = (string) $template;
      if ("" === trim($template)) return $this->def_mail_body;
      if ($this->is_previous_default_mail_template($template)) return $this->def_mail_body;
      if ($this->upgrade_legacy_mail_templates() && $this->is_legacy_mail_template($template)) return $this->def_mail_body;
      return $template;
    }
    /**
     * Persist the upgrade of an outdated built-in template (see effective_mail_template()).
     * Stored the same way the settings save handler does (htmlentities). Empty values are left empty,
     * so the language-specific built-in default keeps being used.
     */
    public function maybe_upgrade_mail_template() {
      if (!current_user_can("manage_options")) return;
      if ($this->is_legacy_mail_template($this->def_mail_body)) return; // new default file missing, nothing to upgrade to
      $stored = html_entity_decode(stripslashes((string) $this->read("verify_mail_template", "")));
      if ("" === trim($stored)) return;
      $effective = $this->effective_mail_template($stored);
      if ($effective === $stored) return;
      $this->set("verify_mail_template", htmlentities($effective));
      $this->verification_email_template = $effective;
    }
    /**
     * Site-wide placeholders for the verification e-mail template.
     *
     * @return array placeholder => value
     */
    public function get_common_mail_replacements() {
      $site_name = wp_specialchars_decode(get_bloginfo("name", "display"), ENT_QUOTES);
      $logo_url  = $this->get_profile_logo_url();
      if (empty($logo_url)) {
        $custom_logo_id = absint(get_theme_mod("custom_logo"));
        if ($custom_logo_id) $logo_url = (string) wp_get_attachment_image_url($custom_logo_id, "full");
      }
      if (!empty($logo_url)) {
        $site_logo = '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr($site_name) . '" style="display:inline-block;max-width:180px;max-height:72px;width:auto;height:auto;border:0;outline:none;text-decoration:none;">';
      } else {
        $site_logo = '<div style="font-family:Tahoma,Arial,sans-serif;font-size:22px;font-weight:bold;line-height:1.6;color:#231f1a;">' . esc_html($site_name) . '</div>';
      }
      return array(
        "[site_name]"      => esc_html($site_name),
        "[site_logo]"      => $site_logo,
        "[expire_minutes]" => max(1, (int) ceil(absint($this->email_expiration) / 60)),
        "[year]"           => date_i18n("Y"),
      );
    }
    /**
     * Built-in default of the verification e-mail subject (placeholders are replaced on send).
     *
     * @return string
     */
    public function get_default_mail_subject() {
      /* translators: keep [site_name] untouched. */
      return __("[site_name] | Verify Email", "peprodev-ups");
    }
    /**
     * Build the verification e-mail subject from a subject template and the placeholder replacements.
     * User placeholders unknown for this send (e.g. guests) are removed, markup/entities are flattened to plain text.
     *
     * @param  string $subject_tpl subject template
     * @param  array  $replace     placeholder => value (same array used for the body)
     * @param  string $otp_code    verification code (fallback subject)
     * @return string
     */
    public function build_otp_mail_subject($subject_tpl, $replace, $otp_code) {
      $subject = (string) $subject_tpl;
      foreach ((array) $replace as $key => $value) {
        if (is_scalar($value)) $subject = str_replace($key, (string) $value, $subject);
      }
      $subject = str_replace(array("[OTP]", "[request_email]", "[username]", "[first_name]", "[last_name]", "[display_name]", "[user_email]"), array($otp_code, "", "", "", "", "", ""), $subject);
      $subject = html_entity_decode(wp_strip_all_tags($subject), ENT_QUOTES, "UTF-8");
      $subject = trim((string) preg_replace('/\s+/u', " ", $subject));
      if ("" === $subject) $subject = "{$otp_code} is your verification code";
      return $subject;
    }
    /**
     * Send an OTP verification e-mail: configurable subject (default starts with the code), a plain-text
     * alternative part starting with "Your verification code is CODE" and auto-generated headers,
     * so mail clients (Gmail code card, OS one-time-code autofill) can detect the code.
     *
     * @param  string $email       recipient
     * @param  string $otp_code    verification code
     * @param  string $mail_body   html body (placeholders already replaced)
     * @param  array  $replace     placeholder replacements used for the body (reused for the subject)
     * @param  string $subject_tpl subject template, empty = saved setting (translated)
     * @return boolean wp_mail result
     */
    public function send_otp_mail($email, $otp_code, $mail_body, $replace = array(), $subject_tpl = "") {
      $site_name = wp_specialchars_decode(get_bloginfo("name", "display"), ENT_QUOTES);
      if (empty($replace) || !is_array($replace)) {
        $replace = array("[OTP]" => $otp_code, "[request_email]" => $email) + $this->get_common_mail_replacements();
      }
      if ("" === trim((string) $subject_tpl)) {
        $subject_tpl = "" !== $this->verification_email_subject ? PeproDevUPS_WPML::translate("email: verification email subject", $this->verification_email_subject) : $this->get_default_mail_subject();
      }
      $subject   = $this->build_otp_mail_subject($subject_tpl, $replace, $otp_code);
      $subject   = apply_filters("pepro_reglogin_verification_email_subject", $subject, $otp_code, $email);
      $minutes   = max(1, (int) ceil(absint($this->email_expiration) / 60));
      // the first line stays in English on purpose: mail clients detect one-time codes from it
      $alt_lines = array("Your verification code is {$otp_code}");
      /* translators: %s: verification code. */
      $alt_local = sprintf(__("Your verification code: %s", "peprodev-ups"), $otp_code);
      if ("Your verification code: {$otp_code}" !== $alt_local) $alt_lines[] = $alt_local;
      $alt_lines[] = "";
      /* translators: %s: number of minutes. */
      $alt_lines[] = sprintf(_n("This code expires in %s minute.", "This code expires in %s minutes.", $minutes, "peprodev-ups"), number_format_i18n($minutes));
      $alt_lines[] = "";
      $alt_lines[] = $site_name;
      $alt_body  = implode("\n", $alt_lines);
      $set_alt_body = function ($phpmailer) use ($alt_body) {
        $phpmailer->AltBody = $alt_body;
      };
      add_action("phpmailer_init", $set_alt_body);
      $mail = $this->send_mail($email, $subject, $mail_body, array(
        "Auto-Submitted: auto-generated",
        "X-Auto-Response-Suppress: All",
      ));
      remove_action("phpmailer_init", $set_alt_body);
      return $mail;
    }
    /**
     * Sample verification e-mail from the (possibly unsaved) template and subject posted by the settings editor,
     * filled with a random code and the current admin's data.
     *
     * @param  string $email recipient shown for [request_email]
     * @return array  [otp code, replacements, html body, subject template]
     */
    protected function sample_verification_email($email) {
      // full html is allowed here, admins can already save the same template
      $template = isset($_POST["template"]) ? wp_unslash((string) $_POST["template"]) : "";
      if ("" === trim($template)) $template = $this->verification_email_template;
      // subject from the (possibly unsaved) settings field, empty = saved setting
      $subject_tpl = isset($_POST["subject"]) ? sanitize_text_field(wp_unslash((string) $_POST["subject"])) : "";
      $digits   = min(12, max(4, absint($this->verification_email_digits)));
      $otp_code = (string) random_int(1, 9);
      for ($i = 1; $i < $digits; $i++) $otp_code .= (string) random_int(0, 9);
      $current_user = wp_get_current_user();
      $replace = apply_filters("pepro_reglogin_verification_email_replacements", array(
        "[OTP]"           => $otp_code,
        "[request_email]" => $email,
        "[username]"      => $current_user->user_login,
        "[first_name]"    => $current_user->user_firstname,
        "[last_name]"     => $current_user->user_lastname,
        "[display_name]"  => $current_user->display_name,
        "[user_email]"    => $current_user->user_email,
      ) + $this->get_common_mail_replacements());
      $email_content = apply_filters("pepro_reglogin_verification_email_template", $template);
      foreach ($replace as $key => $value) {
        $email_content = str_replace($key, $value, $email_content);
      }
      $email_content = apply_filters("pepro_reglogin_send_verification_email_content", $email_content);
      return array($otp_code, $replace, $email_content, $subject_tpl);
    }
    /**
     * Admin AJAX: preview of the verification e-mail (unsaved editor content included), shown in the settings editor.
     */
    public function ajax_preview_verification_email() {
      check_ajax_referer("pepro_reglogin_test_mail", "nonce");
      if (!current_user_can("manage_options")) {
        wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
      }
      $email = wp_get_current_user()->user_email;
      list($otp_code, $replace, $email_content, $subject_tpl) = $this->sample_verification_email($email);
      if ("" === trim($subject_tpl)) $subject_tpl = $this->get_default_mail_subject();
      wp_send_json_success(array(
        "html"    => $email_content,
        "subject" => $this->build_otp_mail_subject($subject_tpl, $replace, $otp_code),
      ));
    }
    /**
     * Admin AJAX: send a test verification e-mail using the (possibly unsaved) template from the settings editor.
     */
    public function ajax_test_verification_email() {
      check_ajax_referer("pepro_reglogin_test_mail", "nonce");
      if (!current_user_can("manage_options")) {
        wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
      }
      $email = sanitize_email(wp_unslash((string) ($_POST["email"] ?? "")));
      if (!is_email($email)) {
        wp_send_json_error(array("msg" => __("Please enter a valid email address.", "peprodev-ups")));
      }
      list($otp_code, $replace, $email_content, $subject_tpl) = $this->sample_verification_email($email);
      $mail_error = "";
      $catch_error = function ($error) use (&$mail_error) {
        if (is_wp_error($error)) $mail_error = $error->get_error_message();
      };
      add_action("wp_mail_failed", $catch_error);
      $sent = $this->send_otp_mail($email, $otp_code, $email_content, $replace, $subject_tpl);
      remove_action("wp_mail_failed", $catch_error);
      if ($sent) {
        /* translators: 1: recipient email address, 2: sample verification code. */
        wp_send_json_success(array("msg" => sprintf(__("Test email sent to %1\$s (sample code: %2\$s).", "peprodev-ups"), $email, $otp_code)));
      }
      wp_send_json_error(array("msg" => __("Sending the test email failed.", "peprodev-ups") . ($mail_error ? " " . $mail_error : "")));
    }
    public function check_dummyuser_otp_verification($user = "", $verification = "", $type = "sms") {
      $_otp_code = $this->get_session("_{$type}_otp_{$user}_code", "");
      $_otp_date = $this->get_session("_{$type}_otp_{$user}_date", "");
      if (!$user || !$verification || !$_otp_date || !$_otp_code) return false;
      if ($this->otp_verify_locked("{$type}:{$user}")) return false;
      $_otp_now  = $this->wp_date(NULL);
      $today  = strtotime($_otp_now);
      $expiretime = "sms" === $type ? $this->sms_expiration : $this->email_expiration;
      $expiretime = apply_filters("pepro_reglogin_check_dummyuser_otp_expiration_time", $expiretime, $_otp_date);
      $expire = strtotime("{$_otp_date} +{$expiretime} seconds");
      if ($today >= $expire){ // expired
        $this->delete_session("_{$type}_otp_{$user}_date");
      }
      else{
        if (hash_equals((string) $_otp_code, md5($this->convert_to_english(trim($verification))))) {
          $this->delete_session("_{$type}_otp_{$user}_date");
          $this->otp_verify_reset("{$type}:{$user}");
          return true;
        } // else ~> expired
        $this->delete_session("_{$type}_otp_{$user}_date");
        $this->otp_verify_failed("{$type}:{$user}");
      }
      return false;
    }
    public function send_mail($email, $subject, $mail_body, $extra_headers = array()) {
      $from_name = $this->from_name;
      if ("" !== trim((string) $this->verification_email_sender_name)) $from_name = trim(PeproDevUPS_WPML::translate("email: sender name", trim($this->verification_email_sender_name)));
      // header-safe display name (no line breaks, quotes or angle brackets)
      $from_name = trim((string) preg_replace('/[\r\n"<>]+/', " ", wp_specialchars_decode((string) $from_name, ENT_QUOTES)));
      if ("" === $from_name) $from_name = wp_specialchars_decode(get_bloginfo("name", "display"), ENT_QUOTES);
      // configured sender: a bare local part (e.g. "noreply") gets the site host, invalid values fall back to the default sender
      $from_address = trim((string) $this->from_address);
      if ("" !== $from_address && false === strpos($from_address, "@")) $from_address .= "@" . wp_parse_url(get_bloginfo("url"), PHP_URL_HOST);
      if (!is_email($from_address)) $from_address = $this->default_sender;
      $headers = array_merge(array(
        "Content-Type: text/html; charset=UTF-8",
        "From: $from_name <$from_address>",
      ), (array) $extra_headers);
      return wp_mail($email, $subject, $mail_body, $headers);
    }
    public function get_register_fields() {
      $json = wp_unslash($this->read("fileds_register"));
      if (!empty($json)) {
        $_array = json_decode($json, true);
        if (!$_array || empty($_array) || json_last_error() !== 0) {
          return apply_filters("pepro_reglogin_get_register_fields", array());
        } else {
          $_array_new = array();
          foreach ($_array as $value) {
            if ("select" == $value["type"]) {
              $_opts = array();
              $opts  = explode("\n", $value["options"]);
              foreach ($opts as $opts_value) {
                $tempdata = explode(":", $opts_value);
                $_opts[trim($tempdata[0])] = trim($tempdata[1]);
              }
              $value["options"] = $_opts;
            }
            if ("recaptcha" == $value["type"]) {
              $value["is-required"] = "no";
              $value["is-editable"] = "no";
              $value["is-public"]   = "yes";
              $value["in-column"]   = "no";
              $value["skip"]        = "yes";
            }
            if ("mobile" == $value["type"]) {
              $value["type"] = "tel";
            }
            $value["meta_name"] = str_replace("-", "_", sanitize_title($value["meta_name"]));
            $value = PeproDevUPS_WPML::translate_register_field($value);
            $_array_new[] = $value;
          }
          return apply_filters("pepro_reglogin_get_register_fields", $_array_new);
        }
      }
      return apply_filters("pepro_reglogin_get_register_fields", array());
    }
    /**
     * return login fields
     * @param  bool $custom_mode false use setting
     * @param  bool $custom_mode "sms" use mobile otp setting
     * @param  bool $custom_mode "email" use email setting
     */
    public function get_login_fields($custom_mode = false) {
      // default login inputs
      $login_fields  = array(
        array(
          "meta_name"   => "username",
          "type"        => "text",
          "title"       => __("Username/Email", "peprodev-ups"),
          "default"     => isset($_GET["username"]) && !empty($_GET["username"]) ? str_replace(array("[", "]"), "", sanitize_text_field(esc_html(trim((string) $_GET["username"])))) : "",
          "is-required" => "yes",
          "is-public"   => "yes",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "",
          "attributes"  => "tabindex=1 autocapitalize=none size=20 data-error-text=\"" . esc_attr__("Enter username or email address correctly", "peprodev-ups") . "\" ",
        ),
        array(
          "meta_name"   => "password",
          "type"        => "password",
          "title"       => __("Password", "peprodev-ups"),
          "placeholder" => "",
          "classes"     => "password-input",
          "attributes"  => "tabindex=2 autocomplete=off size=20 data-error-text=\"" . esc_attr__("You have to enter a password", "peprodev-ups") . "\"",
          "default"     => "",
          "is-required" => "yes",
          "is-public"   => "yes",
          "is-editable" => "no",
          "in-column"   => "no"
        ),
      );
      $login_mailotp = array(
        array(
          "meta_name"   => "username",
          "type"        => "text",
          "title"       => __("Username/Email", "peprodev-ups"),
          "default"     => isset($_GET["username"]) && !empty($_GET["username"]) ? str_replace(array("[", "]"), "", sanitize_text_field(esc_html(trim((string) $_GET["username"])))) : "",
          "is-required" => "yes",
          "is-public"   => "yes",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "",
          "attributes"  => "tabindex=1 autocapitalize=none size=20 data-error-text=\"" . esc_attr__("Enter username or email address correctly", "peprodev-ups") . "\" ",
        ),
        array(
          "meta_name"   => "verification",
          "type"        => "text",
          "title"       => __("Verification Code", "peprodev-ups"),
          "row-class"   => "hide",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "no-label"    => "no",
          "placeholder" => "",
          "classes"     => "code-verification force-ltr",
          "attributes"  => "autocomplete=off min=0 tabindex=2 data-error-text=\"" . esc_attr__("You have to enter a Verification code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" pattern=" . esc_attr("^\d{{$this->verification_email_digits}}$") . " maxlength=$this->verification_email_digits minlength=$this->verification_email_digits",
          "default"     => "",
        ),
        array(
          "meta_name"   => "checkmailotp",
          "type"        => "hidden",
          "title"       => "",
          "row-class"   => "hide",
          "default"     => "1",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "",
          "attributes"  => "",
        )
      );
      $mobile_fields = array(
        array(
          "meta_name"   => "username",
          "type"        => "mobile",
          "title"       => __("Mobile", "peprodev-ups"),
          "default"     => isset($_GET["username"]) && !empty($_GET["username"]) ? str_replace(array("[", "]"), "", sanitize_text_field(esc_html(trim((string) $_GET["username"])))) : "",
          "is-required" => "yes",
          "is-public"   => "yes",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => __("Mobile", "peprodev-ups"),
          "classes"     => "mobile-verification force-ltr",
          "attributes"  => "tabindex=1 data-error-text=\"" . esc_attr__("Enter mobile number with English numbers,<br>e.g. <en>09123456789</en>", "peprodev-ups") . "\" pattern=" . esc_attr("^(\+98|0098|98|0)?9\d{9}$") . " maxlength=14",
        ),
        array(
          "meta_name"   => "optverify",
          "type"        => "text",
          "title"       => __("OTP Code", "peprodev-ups"),
          "row-class"   => "hide",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "no-label"    => "no",
          "placeholder" => __("OTP Code", "peprodev-ups"),
          "classes"     => "otp-verification force-ltr",
          "attributes"  => "autocomplete=off min=0 tabindex=2 data-error-text=\"" . esc_attr__("You have to enter an OTP code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" pattern=" . esc_attr("^\d{{$this->verification_digits}}$") . " maxlength=$this->verification_digits minlength=$this->verification_digits",
          "default"     => "",
        ),
        array(
          "meta_name"   => "checkmobile",
          "type"        => "hidden",
          "title"       => "",
          "row-class"   => "hide",
          "default"     => "1",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "",
          "attributes"  => "",
        ),
      );


      if ("sms" == $custom_mode) {
        $login_fields = $mobile_fields;
      } elseif ("email" == $custom_mode) {
        $login_fields = $login_fields;
      } else {
        // default otp-login
        if ($this->login_mobile_otp && !$this->show_email_field) $login_fields = $mobile_fields;
        if ($this->login_mobile_otp && $this->show_email_field) $login_fields = array_merge($login_fields, $mobile_fields);
        if ($this->login_email_otp && $this->show_email_field) {
          $login_fields = $login_mailotp;
        }
        if ($this->login_mobile_otp) $login_fields = $mobile_fields;
      }


      $num = 2;
      // add reCaptcha
      foreach ($this->register_fields as $field) {
        if ("recaptcha" == $field["type"] && "yes" == $field["login"]) {
          $num++;
          array_push($login_fields, $field);
        }
      }

      $textSend   = __("Login", "peprodev-ups");
      $textVerify = __("Verify & Login", "peprodev-ups");
      $num++;
      array_push($login_fields, array(
        "meta_name"   => "submit",
        "type"        => "button",
        "btn-type"    => "submit",
        "title"       => $textSend,
        "classes"     => "button button-primary",
        "attributes"  => "tabindex=$num data-send=\"" . esc_attr($textSend) . "\" data-verify=\"" . esc_attr($textVerify) . "\"",
        "is-required" => "yes",
        "no-label"    => "yes",
        "is-public"   => "yes",
      ));

      return apply_filters("pepro_reglogin_get_login_fields", $login_fields);
    }
    /**
     * return register fields
     * @param  bool $custom_mode false use setting
     * @param  bool $custom_mode "sms" use mobile otp setting
     * @param  bool $custom_mode "email" use email setting
     */
    public function get_form_register_fields($custom_mode = false) {
      // default login inputs
      $login_fields = array();
      $num = 0;
      foreach ((array) $this->get_register_fields() as $field) {
        if ("tel" == $field["type"] || "mobile" == $field["type"]) {
          $field["classes"]    = $field["classes"] . " mobile-verification force-ltr";
          $field["attributes"] = " data-error-text=\"" . esc_attr__("Enter mobile number with English numbers,<br>e.g. <en>09123456789</en>", "peprodev-ups") . "\" tabindex=$num pattern=" . esc_attr("^(\+98|0098|98|0)?9\d{9}$") . " maxlength=14";
        }
        if (($this->login_mobile_otp || $this->reg_add_mobile) && "user_mobile" == $field["meta_name"]) continue;
        if ("recaptcha" == $field["type"] && "yes" == $field["is-public"]) continue;
        $num++;
        $field["attributes"] = "tabindex=$num " . (isset($field["attributes"]) ? $field["attributes"] : "");
        array_push($login_fields, $field);
      }

      if (!$this->hide_username_field) {
        $num++;
        array_push($login_fields, array(
          "title"       => __("Username", "peprodev-ups"),
          "type"        => "text",
          "meta_name"   => "username",
          "classes"     => "",
          "attributes"  => "tabindex=$num data-error-text=\"" . esc_attr__("Enter username correctly", "peprodev-ups") . "\"",
          "is-required" => $this->is_username_field_req ? "yes" : "no",
          "is-public"   => "yes",
          "no-label"    => "no",
        ));
      }
      if ($custom_mode === "email") {
        $num++;
        array_push( $login_fields, array(
            "title"       => __("Email", "peprodev-ups"),
            "type"        => "email",
            "meta_name"   => "email",
            "classes"     => "email-verification force-ltr",
            "attributes"  => "tabindex=$num data-error-text=\"" . esc_attr__("Enter email address correctly", "peprodev-ups") . "\"",
            "placeholder" => __("Email", "peprodev-ups"),
            "is-required" => "yes",
            "is-public"   => "yes",
            "no-label"    => "no",
          ),
          array(
            "meta_name"   => "optverify",
            "type"        => "text",
            "title"       => __("OTP Code", "peprodev-ups"),
            "row-class"   => "hide",
            "is-public"   => "yes",
            "is-required" => "no",
            "is-editable" => "no",
            "in-column"   => "no",
            "no-label"    => "no",
            "placeholder" => __("OTP Code", "peprodev-ups"),
            "classes"     => "otp-verification force-ltr",
            "attributes"  => "autocomplete=off min=0 tabindex=" . ($num + 1) . " data-error-text=\"" . esc_attr__("You have to enter an OTP code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" pattern=" . esc_attr("^\d{{$this->verification_email_digits}}$") . " maxlength=$this->verification_email_digits minlength=$this->verification_email_digits",
            "default"     => "",
          ),
          array(
            "meta_name"   => "checkemail",
            "type"        => "hidden",
            "title"       => "",
            "row-class"   => "hide",
            "default"     => "1",
            "is-public"   => "yes",
            "is-required" => "no",
            "is-editable" => "no",
            "in-column"   => "no",
            "placeholder" => "",
            "classes"     => "",
            "attributes"  => "",
          )
        );
        if ($this->reg_add_mobile) {
          $num++;
          array_push($login_fields, array(
            "meta_name"   => "user_mobile",
            "type"        => "mobile",
            "title"       => __("Mobile", "peprodev-ups"),
            "placeholder" => __("Mobile", "peprodev-ups"),
            "default"     => "",
            "is-required" => $this->is_add_mobile_req ? "yes" : "no",
            "is-public"   => "yes",
            "is-editable" => "no",
            "in-column"   => "no",
            "classes"     => "mobile-verification force-ltr",
            "attributes"  => "tabindex=$num pattern=" . esc_attr("^(\+98|0098|98|0)?9\d{9}$") . " data-error-text=\"" . esc_attr__("Enter mobile number with English numbers,<br>e.g. <en>09123456789</en>", "peprodev-ups") . "\" maxlength=14",
          ));
        }
      }
      // default otp-login
      if ($custom_mode === "sms") {
        $num++;
        array_push(
          $login_fields,
          array(
            "meta_name"   => "user_mobile",
            "type"        => "mobile",
            "title"       => __("Mobile", "peprodev-ups"),
            "placeholder" => __("Mobile", "peprodev-ups"),
            "default"     => "",
            "is-required" => "yes",
            "is-public"   => "yes",
            "is-editable" => "no",
            "in-column"   => "no",
            "classes"     => "mobile-verification force-ltr",
            "attributes"  => "tabindex=$num pattern=" . esc_attr("^(\+98|0098|98|0)?9\d{9}$") . " data-error-text=\"" . esc_attr__("Enter mobile number with English numbers,<br>e.g. <en>09123456789</en>", "peprodev-ups") . "\" maxlength=14",
          ),
          array(
            "meta_name"   => "optverify",
            "type"        => "text",
            "title"       => __("OTP Code", "peprodev-ups"),
            "row-class"   => "hide",
            "is-public"   => "yes",
            "is-required" => "no",
            "is-editable" => "no",
            "in-column"   => "no",
            "no-label"    => "no",
            "placeholder" => __("OTP Code", "peprodev-ups"),
            "classes"     => "otp-verification force-ltr",
            "attributes"  => "autocomplete=off min=0 tabindex=" . ($num + 1) . " data-error-text=\"" . esc_attr__("You have to enter an OTP code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" pattern=" . esc_attr("^\d{{$this->verification_digits}}$") . " maxlength=$this->verification_digits minlength=$this->verification_digits",
            "default"     => "",
          ),
          array(
            "meta_name"   => "checkmobile",
            "type"        => "hidden",
            "title"       => "",
            "row-class"   => "hide",
            "default"     => "1",
            "is-public"   => "yes",
            "is-required" => "no",
            "is-editable" => "no",
            "in-column"   => "no",
            "placeholder" => "",
            "classes"     => "",
            "attributes"  => "",
          )
        );
        $num++;
      }

      if ($custom_mode == "email") {
        $num++;
        array_push(
          $login_fields,
          array(
            "title"       => __("Password", "peprodev-ups"),
            "type"        => "password",
            "meta_name"   => "password1",
            "classes"     => "",
            "attributes"  => "tabindex=$num ",
            "is-required" => "yes",
            "is-public"   => "yes",
            "no-label"    => "no",
          ),
          array(
            "title"       => __("Confirm Password", "peprodev-ups"),
            "type"        => "password",
            "meta_name"   => "password2",
            "classes"     => "",
            "attributes"  => "tabindex=" . ($num + 1),
            "is-required" => "yes",
            "is-public"   => "yes",
            "no-label"    => "no",
          )
        );
      }
      foreach ($this->register_fields as $field) {
        if ("recaptcha" == $field["type"] && "yes" == $field["is-public"]) {
          $num++;
          $field["attributes"] = "tabindex=$num " . (isset($field["attributes"]) ? $field["attributes"] : "");
          array_push($login_fields, $field);
        }
      }
      $textSend   = __("Register", "peprodev-ups");
      $textVerify = __("Verify & Register", "peprodev-ups");
      $num++;
      array_push($login_fields, array(
        "meta_name"   => "submit",
        "type"        => "button",
        "btn-type"    => "submit",
        "title"       => __("Register", "peprodev-ups"),
        "classes"     => "button button-primary",
        "attributes"  => "tabindex=$num data-send=\"" . esc_attr($textSend) . "\" data-verify=\"" . esc_attr($textVerify) . "\"",
        "is-required" => "yes",
        "no-label"    => "yes",
        "is-public"   => "yes",
      ));
      return apply_filters("pepro_reglogin_get_form_register_fields", $login_fields);
    }
    public function printout_fields($config) {
      ob_start();
      $config = wp_parse_args($config, array(
        "style"           => "table",
        "row_class"       => "",
        "item_class"      => "regular-text",
        "loop_fields"     => $this->register_fields,
        "echo"            => false,
        "skip_not_public" => false,
        "label_class"     => "",
        "user_id"         => false,
        "skip_recaptcha"  => false,
        "isourprofile"    => false,
        "skip_profile"    => false,
      ));
      extract($config);
      $printr = "table" === $style;
      if ($skip_profile && is_admin()) {
        $loop_fields[] = array(
          "meta_name"   => "pepro_user_is_sms_verified",
          "type"        => "select",
          "title"       => __("Mobile Verified", "peprodev-ups"),
          "options"     => array(
            ""    => __("- Not Set -", "peprodev-ups"),
            "yes" => __("Yes", "peprodev-ups"),
            "no"  => __("No", "peprodev-ups"),
          ),
          "default"     => "",
          "is-required" => "no",
          "is-public"   => "yes",
          "is-editable" => "yes",
          "in-column"   => "no",
        );
        $loop_fields[] = array(
          "meta_name"   => "pepro_user_is_email_verified",
          "type"        => "select",
          "title"       => __("Email Verified", "peprodev-ups"),
          "options"     => array(
            ""    => __("- Not Set -", "peprodev-ups"),
            "yes" => __("Yes", "peprodev-ups"),
            "no"  => __("No", "peprodev-ups"),
          ),
          "default"     => "",
          "is-required" => "no",
          "is-public"   => "yes",
          "is-editable" => "yes",
          "in-column"   => "no",
        );
      }
      foreach ($loop_fields as $field) {
        if ($skip_not_public && "yes" !== $field["is-public"]) continue;
        if ($skip_profile && "yes" !== $field["is-editable"] && !is_admin()) continue;
        if ($isourprofile && "user_mobile" == $field["meta_name"]) continue;
        if ($skip_profile && is_admin() && "display_name" == $field["meta_name"]) continue;
        if ($skip_profile && is_admin() && "billing_country" == $field["meta_name"]) continue;
        if ($skip_profile && is_admin() && "billing_state" == $field["meta_name"]) continue;
        if ($skip_profile && is_admin() && "billing_city" == $field["meta_name"]) continue;
        if ($skip_recaptcha && "recaptcha" == $field["type"]) continue;

        if ($user_id) $field["default"] = get_the_author_meta($field["meta_name"], $user_id);

        $no_label = isset($field["no-label"]) && "yes" == $field["no-label"];

        $row_class = $config["row_class"];
        $row_class .= isset($field["row-class"]) ? " {$field["row-class"]} " : "";

        if (empty(trim($field["title"]))) {
          $no_label = true;
        }
        if ("recaptcha" == $field["type"]) {
          $no_label = true;
        }
        if ("mobile" == $field["type"]) {
          $field["type"] = "tel";
        }

        $field = wp_parse_args($field, array(
          "meta_name"    => "sample_meta",
          "type"         => "test",
          "is-required"  => "no",
          "is-editable"  => "no",
          "is-public"    => "no",
          "no-label"     => "no",
          "in-column"    => "no",
          "btn-type"     => "",
          "title"        => "",
          "placeholder"  => "",
          "classes"      => "",
          "attributes"   => "",
          "site-key"     => "",
          "secret-key"   => "",
          "size"         => "",
          "theme"        => "",
          "options"      => "",
          "default"      => "",
          "login"        => "",
          "verification" => "",
        ));

        if (!empty(trim($field["placeholder"]))) {
          $row_class .= " has-placeholder ";
        }
        if ("select" == $field["type"]) {
          $row_class .= " has-dropdown ";
        }
        if ("button" != $field["type"]) {
          $row_class .= " {$field["type"]}";
        }
        if (empty($field["placeholder"])) {
          $field["placeholder"] = $field["title"];
        }
        switch ($field["type"]) {
          case 'select':
            $select_options = "";
            foreach ((array) $field["options"] as $key => $value) {
              $selected = selected(trim($field["default"]), trim($key), false);
              $select_options .= "<option $selected value='" . esc_attr(trim($key)) . "'>" . esc_attr(trim($value)) . "</option>";
            }
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "") . "<select autocomplete='off' type=\"" . esc_attr($field["type"]) . "\"
                                              class=\"$item_class " . esc_attr($field["classes"]) . "\"
                                              id=\"" . esc_attr($field["meta_name"]) . "\"
                                              name=\"" . esc_attr($field["meta_name"]) . "\"
                                              " . esc_attr("yes" == $field["is-required"] ? "required" : "") . "
                                              " . $field["attributes"] . ">
                                            $select_options
                                           </select>" .
              ($printr ? "</td>" : "") .
              ($printr ? "</tr>" : "</{$style}>");
          break;

          case 'wc_country':
            global $woocommerce;
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "");
            woocommerce_form_field('billing_country', array('type' => 'country'));
            echo ($printr ? "</td>" : "") . ($printr ? "</tr>" : "</{$style}>");
          break;

          case 'wc_state':
            global $woocommerce;
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "");
            woocommerce_form_field('billing_state', array('type' => 'state'));
            echo ($printr ? "</td>" : "") . ($printr ? "</tr>" : "</{$style}>");
          break;

          case 'textarea':
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "") . "<textarea autocomplete='off' type=\"" . esc_attr($field["type"]) . "\"
                                           placeholder=\"" . esc_attr($field["placeholder"]) . "\"
                                           class=\"$item_class " . esc_attr($field["classes"]) . "\"
                                           id=\"" . esc_attr($field["meta_name"]) . "\"
                                           name=\"" . esc_attr($field["meta_name"]) . "\"
                                           " . esc_attr("yes" == $field["is-required"] ? "required" : "") . "
                                           " . $field["attributes"] . ">" . esc_attr($field["default"]) . "</textarea>" .
              ($printr ? "</td>" : "") .
              ($printr ? "</tr>" : "</{$style}>");
          break;

          case 'editor':
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "");
            wp_editor($field["default"], strtolower(str_replace(array('-', '_', ' ', '*'), '', $field["meta_name"])), array(
              'editor_height' => 150,
              'media_buttons' => false,
              'teeny'         => true,
              'tinymce'       => array('toolbar1' => 'bold,italic,underline,separator,bullist,numlist,separator,undo,redo,fullscreen',),
              'quicktags'     => false,
              'editor_class'  => "",
              'textarea_name' => $field["meta_name"],
            ));
            echo ($printr ? "</td>" : "") . ($printr ? "</tr>" : "</{$style}>");
          break;

          case 'recaptcha':
            $recap_id = uniqid("pepro--recaptcha-");
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "' data-recaptcha=\"{$recap_id}\" >
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "") . "<div class='g-recaptcha' id=\"{$recap_id}\" data-theme=\"" . esc_attr($field["theme"]) . "\" data-size=\"" . esc_attr($field["size"]) . "\" data-sitekey=\"" . esc_attr($field["site-key"]) . "\"></div>" . ($printr ? "</td>" : "") . ($printr ? "</tr>" : "</{$style}>");
          break;

          case 'button':
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                    <button type=\"" . esc_attr($field["btn-type"]) . "\" class=\"" . esc_attr($field["classes"]) . "\" id=\"" . esc_attr($field["meta_name"]) . "\" " . $field["attributes"] . " >" . esc_html($field["title"]) . "</button>" .
              ($printr ? "</tr>" : "</{$style}>");
          break;

          default:
            echo "<" . ($printr ? "tr" : "{$style}") . " class='{$row_class} {$field["meta_name"]}-wrap " . ("yes" == $field["is-required"] ? "form-required" : "") . "'>
                   " . ($printr ? "<th>" : "") . ($no_label ? "" : "<label class=\"" . esc_attr($label_class) . "\" for=\"{$field["meta_name"]}\">" . esc_html($field["title"]) . "</label>") . ($printr ? "</th>" : "") . "
                   " . ($printr ? "<td>" : "") . "<input type=\"" . esc_attr($field["type"]) . "\"
                                           placeholder=\"" . esc_attr($field["placeholder"]) . "\"
                                           value=\"" . esc_attr($field["default"]) . "\"
                                           class=\"$item_class " . esc_attr($field["classes"]) . "\"
                                           id=\"" . esc_attr($field["meta_name"]) . "\"
                                           name=\"" . esc_attr($field["meta_name"]) . "\"
                                           " . esc_attr("yes" == $field["is-required"] ? "required" : "") . "
                                           " . $field["attributes"] . " />" .
              ($printr ? "</td>" : "") .
              ($printr ? "</tr>" : "</{$style}>");
          break;
        }
      }
      $content = ob_get_contents();
      $content = apply_filters("pepro_reglogin_printout_fields", $content, $config, $loop_fields);
      ob_end_clean();
      if ($echo) { echo $content; return; }
      return $content;
    }
    public function get_verify_email_fields($class = "button button-primary", $force = false) {
      // default login inputs
      $current_user = wp_get_current_user();
      $login_fields = array(
        array(
          "meta_name"   => "username",
          "type"        => "email",
          "title"       => __("Email", "peprodev-ups"),
          "default"     => (string) $current_user->user_email,
          "is-required" => "yes",
          "is-public"   => "yes",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "email-verification force-ltr",
          "attributes"  => "tabindex=1 data-error-text=\"" . esc_attr__("Enter username or email address correctly", "peprodev-ups") . "\" ",
        ),
        array(
          "meta_name"   => "verification",
          "type"        => "text",
          "title"       => __("Verification Code", "peprodev-ups"),
          "row-class"   => "hide",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "no-label"    => "no",
          "placeholder" => "",
          "classes"     => "code-verification force-ltr",
          "attributes"  => "autocomplete=off min=0 tabindex=2 data-error-text=\"" . esc_attr__("You have to enter a Verification code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" pattern=" . esc_attr("^\d{{$this->verification_email_digits}}$") . " maxlength=$this->verification_email_digits minlength=$this->verification_email_digits",
          "default"     => "",
        ),
      );

      // add reCaptcha
      foreach ($this->register_fields as $value) {
        if ("recaptcha" == $value["type"] && "yes" == $value["verification"]) {
          array_push($login_fields, $value);
        }
      }

      $textSend   = __("Receive Code", "peprodev-ups");
      $textVerify = __("Verify Code", "peprodev-ups");

      array_push($login_fields, array(
        "meta_name"   => "submit",
        "type"        => "button",
        "btn-type"    => "submit",
        "title"       => $textSend,
        "classes"     => $class,
        "attributes"  => "tabindex=3 data-send=\"" . esc_attr($textSend) . "\" data-verify=\"" . esc_attr($textVerify) . "\"",
        "is-required" => "yes",
        "no-label"    => "yes",
        "is-public"   => "yes",
      ));

      return apply_filters("pepro_reglogin_get_verify_email_fields", $login_fields);
    }
    public function get_form_resetpass_fields() {
      // default login inputs
      $login_fields = array();
      $num = 0;
      $num++;
      $login_fields = array(
        array(
          "title"       => __("Username/Email", "peprodev-ups"),
          "type"        => "text",
          "meta_name"   => "username",
          "classes"     => "email-verification force-ltr",
          "attributes"  => "tabindex=$num data-error-text=\"" . esc_attr__("Enter email address correctly", "peprodev-ups") . "\"",
          "is-required" => "yes",
          "is-public"   => "yes",
          "no-label"    => "no",
        ),
        array(
          "title"       => __("New Password", "peprodev-ups"),
          "type"        => "password",
          "meta_name"   => "password1",
          "classes"     => "",
          "attributes"  => "tabindex=" . ($num + 2) . " ",
          "is-required" => "yes",
          "is-public"   => "yes",
          "no-label"    => "no",
        ),
        array(
          "title"       => __("Confirm New Password", "peprodev-ups"),
          "type"        => "password",
          "meta_name"   => "password2",
          "classes"     => "",
          "attributes"  => "tabindex=" . ($num + 3),
          "is-required" => "yes",
          "is-public"   => "yes",
          "no-label"    => "no",
        ),
        array(
          "meta_name"   => "optverify",
          "type"        => "text",
          "title"       => __("Email OTP Verification", "peprodev-ups"),
          "row-class"   => "hide",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "no-label"    => "no",
          "placeholder" => "",
          "classes"     => "otp-verification force-ltr",
          "attributes"  => "autocomplete=off min=0 tabindex=" . ($num + 1) . " data-error-text=\"" . esc_attr__("You have to enter an OTP code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" pattern=" . esc_attr("^\d{{$this->verification_email_digits}}$") . " maxlength=$this->verification_email_digits minlength=$this->verification_email_digits",
          "default"     => "",
        ),
        array(
          "meta_name"   => "checkemail",
          "type"        => "hidden",
          "title"       => "",
          "row-class"   => "hide",
          "default"     => "1",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "",
          "attributes"  => "",
        )
      );
      $num += 3;
      // add reCaptcha
      foreach ($this->register_fields as $value) {
        if ("recaptcha" == $value["type"] && "yes" == $value["verification"]) {
          array_push($login_fields, $value);
        }
      }
      $textSend   = __("Reset Password", "peprodev-ups");
      $textVerify = __("Verify & Reset Password", "peprodev-ups");
      $num++;
      array_push($login_fields, array(
        "meta_name"   => "submit",
        "type"        => "button",
        "btn-type"    => "submit",
        "title"       => $textSend,
        "classes"     => "button button-primary",
        "attributes"  => "tabindex=$num data-send=\"" . esc_attr($textSend) . "\" data-verify=\"" . esc_attr($textVerify) . "\"",
        "is-required" => "yes",
        "no-label"    => "yes",
        "is-public"   => "yes",
      ));
      return apply_filters("pepro_reglogin_get_form_resetpass_fields", $login_fields);
    }
    public function get_verify_mobile_fields($class = "button button-primary", $force = false) {
      $current_user = wp_get_current_user();
      $login_fields = array(
        array(
          "meta_name"   => "username",
          "type"        => "mobile",
          "title"       => __("Mobile", "peprodev-ups"),
          "placeholder" => __("Mobile", "peprodev-ups"),
          "default"     => get_the_author_meta("user_mobile", $current_user->ID),
          "is-required" => "yes",
          "is-public"   => "yes",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "mobile-verification force-ltr",
          "attributes"  => "tabindex=1 autocomplete=off data-error-text=\"" . esc_attr__("Enter mobile number with English numbers,<br>e.g. <en>09123456789</en>", "peprodev-ups") . "\" pattern=" . esc_attr("^(\+98|0098|98|0)?9\d{9}$") . " maxlength=14",
        ),
        array(
          "meta_name"   => "verification",
          "type"        => "text",
          "title"       => __("OTP Code", "peprodev-ups"),
          "row-class"   => "hide",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "no-label"    => "no",
          "placeholder" => "",
          "classes"     => "code-verification force-ltr",
          "attributes"  => "autocomplete=off min=0 tabindex=2 data-error-text=\"" . esc_attr__("You have to enter an OTP code or leave it empty and press Enter to receive a new one", "peprodev-ups") . "\" tabindex=2 pattern=" . esc_attr("^\d{{$this->verification_digits}}$") . " maxlength=$this->verification_digits minlength=$this->verification_digits",
          "default"     => "",
        ),
        array(
          "meta_name"   => "checkemobile",
          "type"        => "hidden",
          "title"       => "",
          "row-class"   => "hide",
          "default"     => "1",
          "is-public"   => "yes",
          "is-required" => "no",
          "is-editable" => "no",
          "in-column"   => "no",
          "placeholder" => "",
          "classes"     => "",
          "attributes"  => "",
        ),
      );
      $num = 2;
      // add reCaptcha
      foreach ($this->register_fields as $value) {
        if ("recaptcha" == $value["type"] && "yes" == $value["login"]) {
          array_push($login_fields, $value);
        }
      }

      $textSend   = __("Receive Code", "peprodev-ups");
      $textVerify = __("Verify Code", "peprodev-ups");

      array_push($login_fields, array(
        "meta_name"   => "submit",
        "type"        => "button",
        "btn-type"    => "submit",
        "title"       => $this->login_mobile_otp || $force ? $textSend : __("Login", "peprodev-ups"),
        "classes"     => $class,
        "attributes"  => "tabindex=" . ($num + 1) . " " . ($this->login_mobile_otp || $force ? "data-send=\"" . esc_attr($textSend) . "\" data-verify=\"" . esc_attr($textVerify) . "\"" : ""),
        "is-required" => "yes",
        "no-label"    => "yes",
        "is-public"   => "yes",
      ));

      return apply_filters("pepro_reglogin_get_verify_mobile_fields", $login_fields);
    }
    /**
     * Redirect after login/register (or the popup button text for "ajax_text"). Order:
     * explicit validated redirect_to (posted hidden field, or $redirect_to when it is a URL) -> matching redirection rule -> profile dashboard.
     */
    public function redirect_after_login_register($redirect_to = false, $requested_redirect_to = false, $user = null) {
      $is_text = "ajax_text" === $requested_redirect_to;
      $default_redirect = $is_text ? false : $this->get_default_login_redirect();
      $redirect_to_fallback = $is_text ? false : $default_redirect;
      if (is_a($user, 'WP_User') && $user->exists()) {
        $user_mobile = get_the_author_meta("user_mobile", $user->ID);
        $valid_mobile = $this->clean_mobile_number($user_mobile);
        delete_option(__CLASS__ . "_sms_otp_{$valid_mobile}_date");
        delete_option(__CLASS__ . "_sms_otp_{$valid_mobile}_code");
        delete_option(__CLASS__ . "_email_otp_{$user->user_email}_date");
        delete_option(__CLASS__ . "_email_otp_{$user->user_email}_code");
        $this->delete_session("_sms_otp_{$valid_mobile}_code");
        $this->delete_session("_sms_otp_{$valid_mobile}_date");
        $this->delete_session("_email_otp_{$user->user_email}_code");
        $this->delete_session("_email_otp_{$user->user_email}_date");
      }

      // an explicit, validated redirect_to (hidden form field filled from the shortcode or ?redirect_to=) wins over the redirection rules
      $redirect_to_post = $this->get_posted_redirect_to();
      if (empty($redirect_to_post) && is_string($redirect_to)) $redirect_to_post = $this->validate_redirect_target($redirect_to);
      if (!empty($redirect_to_post)) return $is_text ? false : $redirect_to_post;

      if (empty($this->get_redirection_fields())) return $default_redirect;

      if (!is_a($user, 'WP_User') || !$user->exists()) $user = wp_get_current_user();

      foreach ((array) $this->get_redirection_fields() as $key => $value) {
        if (!is_array($value)) continue;
        $value = wp_parse_args($value, array("role" => "", "url" => "", "login" => "", "register" => ""));
        if (("ajax_login" === $requested_redirect_to || "login_redirect" == current_action()) && "yes" == $value["login"]) {
          if ("everyone" == $value["role"]) {
            $redirect_to = $this->parse_redirection_url($value["url"]);
            return wp_validate_redirect($redirect_to, $redirect_to_fallback);
          } else {
            if (is_a($user, 'WP_User') && $user->exists()) {
              if (in_array($value["role"], $user->roles)) {
                $redirect_to = $this->parse_redirection_url($value["url"]);
                return wp_validate_redirect($redirect_to, $redirect_to_fallback);
              }
            }
          }
        }
        if ("ajax_text" === $requested_redirect_to && "yes" == $value["login"]) {
          if ("everyone" == $value["role"]) {
            return isset($value["text"]) ? $value["text"] : false;
          } else {
            if (is_a($user, 'WP_User') && $user->exists()) {
              if (in_array($value["role"], $user->roles)) {
                return isset($value["text"]) ? $value["text"] : false;
              }
            }
          }
        }
        if (("ajax_register" === $requested_redirect_to || "registration_redirect" == current_action()) && "yes" == $value["register"]) {
          if ("everyone" == $value["role"]) {
            $redirect_to = $this->parse_redirection_url(trim($value["url"]));
            return wp_validate_redirect($redirect_to, $redirect_to_fallback);
          } else {
            if (is_a($user, 'WP_User') && in_array($value["role"], (array) $user->roles)) {
              $redirect_to = $this->parse_redirection_url(trim($value["url"]));
              return wp_validate_redirect($redirect_to, $redirect_to_fallback);
            }
          }
        }
      }
      return $default_redirect;
    }
    public function redirect_after_logout($user_id = 0, $return = false) {
      $redirect_to = home_url();
      $user_id = get_current_user_id();
      foreach ((array) $this->get_redirection_fields() as $key => $value) {
        if ("everyone" == $value["role"] && "yes" == $value["logout"]) {
          $redirect_to = $this->parse_redirection_url($value["url"]);
          if ($return) {
            return $redirect_to;
          }
          wp_safe_redirect($redirect_to);
          exit();
        } else {
          if ("yes" == $value["logout"]) {
            $user = new \WP_User($user_id);
            if (is_a($user, 'WP_User') && $user->exists()) {
              if (in_array($value["role"], $user->roles) || "everyone" == $value["role"]) {
                $redirect_to = $this->parse_redirection_url($value["url"]);
                if ($return) {
                  return $redirect_to;
                }
                wp_safe_redirect($redirect_to);
                exit();
              }
            }
          }
        }
      }
      wp_safe_redirect(home_url());
      exit();
    }
    public function logout_redirect($redirect_to, $requested_redirect_to, $user) {
      foreach ((array) $this->get_redirection_fields() as $key => $value) {
        if ("everyone" == $value["role"] && "yes" == $value["logout"]) {
          $redirect_to = $this->parse_redirection_url($value["url"]);
          return $redirect_to;
        } else {
          if ("yes" == $value["logout"]) {
            $user = new \WP_User($user);
            if (is_a($user, 'WP_User') && $user->exists()) {
              if (in_array($value["role"], $user->roles) || "everyone" == $value["role"]) {
                $redirect_to = $this->parse_redirection_url($value["url"]);
                return $redirect_to;
              }
            }
          }
        }
      }
      return home_url();
    }
    public function login_form_logout($user_id = 0, $return = false) {
      $redirect_to = home_url();
      $user_id = get_current_user_id();
      wp_logout();
      foreach ((array) $this->get_redirection_fields() as $key => $value) {
        if ("everyone" == $value["role"] && "yes" == $value["logout"]) {
          $redirect_to = $this->parse_redirection_url($value["url"]);
          if ($return) {
            return $redirect_to;
          }
          wp_safe_redirect($redirect_to);
          exit();
        } else {
          if ("yes" == $value["logout"]) {
            $user = new \WP_User($user_id);
            if (is_a($user, 'WP_User') && $user->exists()) {
              if (in_array($value["role"], $user->roles) || "everyone" == $value["role"]) {
                $redirect_to = $this->parse_redirection_url($value["url"]);
                if ($return) {
                  return $redirect_to;
                }
                wp_safe_redirect($redirect_to);
                exit();
              }
            }
          }
        }
      }
      wp_safe_redirect(home_url());
      exit();
    }
    public function parse_redirection_url($url = "") {
      if (empty($url)) return home_url();
      #page_id / @page_slug / {special_pages} / Full URL
      $url = trim($url);
      if ($this->startsWith($url, "#")) {
        return get_permalink(ltrim($url, "#"));
      }
      if ($this->startsWith($url, "@")) {
        $slug = ltrim($url, "@");
        return home_url("/$slug");
      }
      $url = $this->special_pages_to_url($url);
      return sanitize_url($url);
    }
    public function special_pages_to_url($url = "") {
      global $PeproDevUPS_Profile;
      $url = str_replace(["{home}", "{admin}", "{profile}", "{profile_edit}",], [
        home_url(),
        admin_url(),
        $PeproDevUPS_Profile->get_profile_page(true),
        $PeproDevUPS_Profile->get_profile_page(["section" => "edit"]),
      ], $url);
      return apply_filters("pepro_reglogin_special_pages", $url);
    }
    public function startsWith($string, $startString) {
      $len = strlen($startString);
      return (substr($string, 0, $len) === $startString);
    }
    public function endsWith($string, $endString) {
      $len = strlen($endString);
      if ($len == 0) {
        return true;
      }
      return (substr($string, -$len) === $endString);
    }
    public function manage_users_columns($user_columns) {
      $user_columns['_email_verification'] = _x("Verified Email", "metabox", "peprodev-ups");
      $user_columns['_sms_verification']   = _x("Verified Mobile", "metabox", "peprodev-ups");
      foreach ($this->get_register_fields() as $field) {
        if ("yes" == $field["in-column"]) {
          if (is_admin() && "display_name" == $field["meta_name"]) continue;
          if (is_admin() && "billing_country" == $field["meta_name"]) continue;
          if (is_admin() && "billing_state" == $field["meta_name"]) continue;
          if (is_admin() && "billing_city" == $field["meta_name"]) continue;
          $user_columns[$field["meta_name"]] = $field["title"];
        }
      }
      return $user_columns;
    }
    public function manage_users_custom_column($value, $column_name, $user_id) {
      switch ($column_name) {
        case '_email_verification':
          ob_start();
          $verfied = "yes" == get_the_author_meta("pepro_user_is_email_verified", $user_id);
      ?>
          <div class="pepro-reg-login-checkbox-wrapper">
            <input class="pepro-reg-login-checkbox edit-user" style="transform: scale(0.75);" data-id="<?php echo esc_attr($user_id); ?>" data-param="pepro_user_is_email_verified" data-nonce="<?php echo esc_attr(wp_create_nonce("peprodev-ups")); ?>" type="checkbox" autocomplete="off" value="yes" <?php echo checked(true, $verfied, false); ?>>
          </div>
        <?php
          $return = ob_get_contents();
          ob_end_clean();
          return $return;
          break;
        case '_sms_verification':
          ob_start();
          $mobile = get_the_author_meta("user_mobile", $user_id);
          $verfied = "yes" == get_the_author_meta("pepro_user_is_sms_verified", $user_id);
        ?>
          <div class="pepro-reg-login-checkbox-wrapper">
            <?php echo esc_html($mobile); ?>
            <input class="pepro-reg-login-checkbox edit-user" style="transform: scale(0.75);" data-id="<?php echo esc_attr($user_id); ?>" data-param="pepro_user_is_sms_verified" data-nonce="<?php echo esc_attr(wp_create_nonce("peprodev-ups")); ?>" type="checkbox" autocomplete="off" value="yes" <?php echo checked(true, $verfied, false); ?>>
          </div>
        <?php
          $return = ob_get_contents();
          ob_end_clean();
          return $return;
          break;
      }
      foreach ($this->get_register_fields() as $field) {
        if (isset($field["in-column"]) && "yes" == $field["in-column"] && $field["meta_name"] == $column_name) {
          $value = get_the_author_meta($field["meta_name"], $user_id);
          if ("select" == $field["type"]) {
            $value = $field["options"][$value] ?? $value;
          }
          if ("textarea" == $field["type"] || "editor" == $field["type"]) {
            $box_id = esc_attr("{$field["meta_name"]}__{$user_id}");
            $value = empty($value) ? "" : "<div id='{$box_id}' style='display:none;'>" . wp_kses_post($value) . "</div><a class='thickbox' title='" . esc_attr($field["title"]) . "' href='#TB_inline?width=900&height=600&inlineId={$box_id}'>" . __("Read value", "peprodev-ups") . "</a>";
            return $value;
          }
          return esc_html(is_scalar($value) ? $value : "");
        }
      }
      return $value;
    }
    public function admin_enqueue_scripts($hook) {
      $screen = get_current_screen();
      if ("users.php" == $hook) {
        add_thickbox();
        wp_enqueue_style("pepro_users_reg_login", "{$this->assets_url}assets/backend-admin-edit.css", array(), $this->current_version);
        wp_register_script("pepro_users_reg_login", "{$this->assets_url}assets/backend-admin-edit.js", array("jquery"), $this->current_version);
        wp_localize_script("pepro_users_reg_login", "pepr_reg_login", array(
          "_td"     => $this->td,
          "_ajax"   => admin_url("admin-ajax.php"),
          "loading" => _x("Please wait ...", "js-translate", "peprodev-ups"),
          "success" => _x("Operation done successfully", "wc-setting-js", "peprodev-ups"),
          "error"   => _x("An unknown error occured", "js-translate", "peprodev-ups"),
          "fixerr" => _x("Plese fix errors in form", "js-translate", "peprodev-ups"),
        ));
        wp_enqueue_script("pepro_users_reg_login");
      }
    }
    public function show_profile_custom_fields($user) {
      $fields = $this->printout_fields(array(
        "item_class"   => "regular-text",
        "skip_profile" => true,
        "loop_fields"  => $this->get_register_fields(),
        "user_id"      => $user->ID,
      ));
      if (!empty($fields)) {
        ?>
        <style>
          .peprodev-profile-edit {
            padding: 1rem;
            background: #fbf6f2;
            border-radius: 0.5rem;
            margin: 1rem 0;
            border: 2px solid orange;
            position: relative;
          }
          .peprodev-profile-edit h3 {
            margin: 0 auto 1rem auto;
            font-weight: 800;
            font-size: large;
          }
          .peprodev-profile-edit::after {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            content: "";
            background: url('<?php echo "{$this->assets_url_raw}img/peprodev.svg";?>') no-repeat 100% center / 41%;
            pointer-events: none;
            z-index: 0;
            filter: opacity(0.1);
          }
        </style>
        <div class='peprodev-profile-edit'>
          <h3><?php esc_html_e("User Custom Meta", "peprodev-ups");?></h3>
          <i><?php echo sprintf(__("This setting is Provieded by %s v.%s", $this->td), "<a target='_blank' href='".admin_url("admin.php?page=peprodev-ups&section=loginregister#tab_registration")."'>{$this->title}</a>", $this->version);?></i>
          <table class='form-table'><?=$fields;?></table>
        </div>
        <?php
      }
    }
    public function update_profile_custom_fields($user_id) {
      if (!current_user_can('edit_user', $user_id)) { return false; }
      $fields = $this->get_register_fields();
      if (empty($fields)) return false;
      $fields[] = array(
        "meta_name"   => "pepro_user_is_sms_verified",
        "type"        => "select",
        "title"       => __("Mobile Verified", "peprodev-ups"),
        "options"     => array(
          "yes" => __("Yes", "peprodev-ups"),
          "no"  => __("No", "peprodev-ups"),
        ),
        "default"     => "",
        "is-required" => "no",
        "is-public"   => "yes",
        "is-editable" => "yes",
        "in-column"   => "no",
      );
      $fields[] = array(
        "meta_name"   => "pepro_user_is_email_verified",
        "type"        => "select",
        "title"       => __("Email Verified", "peprodev-ups"),
        "options"     => array(
          "yes" => __("Yes", "peprodev-ups"),
          "no"  => __("No", "peprodev-ups"),
        ),
        "default"     => "",
        "is-required" => "no",
        "is-public"   => "yes",
        "is-editable" => "yes",
        "in-column"   => "no",
      );
      foreach ($fields as $field) {
        if (isset($_POST[$field["meta_name"]]) && is_scalar($_POST[$field["meta_name"]])) {
          $meta_value = $this->sanitize_field_value(wp_unslash($_POST[$field["meta_name"]]), $field["type"]);
          if ("mobile" == $field["type"] || "tel" == $field["type"]) {
            $valid_mobile = $this->clean_mobile_number($meta_value, $field["meta_name"]);
            if (false != $valid_mobile) {
              $found_prev_user = (array) $this->get_users_by_mobile($valid_mobile);
              if (!empty($found_prev_user)) {
                if (count($found_prev_user) == 1 && in_array((string) $user_id, $found_prev_user)) {
                  update_user_meta($user_id, $field["meta_name"], $valid_mobile);
                }
              } else {
                update_user_meta($user_id, $field["meta_name"], $valid_mobile);
              }
            }
            if ("yes" != $field["is-required"]) {
              update_user_meta($user_id, $field["meta_name"], $valid_mobile ? $valid_mobile : "");
            }
          } else {
            update_user_meta($user_id, $field["meta_name"], $meta_value);
          }
        }
      }
    }
    public function sanitize_field_value($value = "", $type = "text") {
      $value = trim((string) $value);
      if ("editor" == $type) return wp_kses_post($value);
      if ("textarea" == $type) return sanitize_textarea_field($value);
      return sanitize_text_field($value);
    }
    public function error_log_dump($value = "", $extas = "") {
      ob_start();
      var_dump($value);
      $htmloutput = ob_get_contents();
      ob_end_clean();
      error_log("$extas ~> $htmloutput");
    }
    public function user_register($user_id) {
      if (get_current_user_id() != $user_id || !current_user_can("edit_user", $user_id)) return ;
      foreach ($this->get_register_fields() as $field) {
        if (isset($_POST[$field["meta_name"]]) && is_scalar($_POST[$field["meta_name"]])) {
          $meta_value = $this->sanitize_field_value(wp_unslash($_POST[$field["meta_name"]]), $field["type"]);
          if ("mobile" == $field["type"] || "tel" == $field["type"]) {
            $valid_mobile = $this->clean_mobile_number($meta_value, $field["meta_name"]);
            if (false != $valid_mobile) {
              $found_prev_user = (array) $this->get_users_by_mobile($valid_mobile);
              if (!empty($found_prev_user)) {
                if (count($found_prev_user) == 1 && in_array((string) $user_id, $found_prev_user)) {
                  update_user_meta($user_id, $field["meta_name"], $valid_mobile);
                  // auto verify_mobile added by admin
                  if (is_admin()) {
                    update_user_meta($user_id, "pepro_user_is_sms_verified", "yes");
                    update_user_meta($user_id, "pepro_user_is_email_verified", "yes");
                  }
                }
              } else {
                update_user_meta($user_id, $field["meta_name"], $valid_mobile);
                // auto verify_mobile added by admin
                if (is_admin()) {
                  update_user_meta($user_id, "pepro_user_is_sms_verified", "yes");
                  update_user_meta($user_id, "pepro_user_is_email_verified", "yes");
                }
              }
            }
          } else {
            update_user_meta($user_id, $field["meta_name"], $meta_value);
          }
        }
      }
      if ("user_register" == current_action()) {
        global $_POST;
        if ($this->show_password_field && isset($_POST['password1'])) {
          wp_set_password($_POST['password1'], $user_id); //Password previously checked in add_filter > registration_errors
        }
        if ($this->auto_login_after_reg && (isset($_POST['peprologinregisterform']) && "yes" == $_POST['peprologinregisterform'])) {
          $this->login_user($user_id);
          $redirect = isset($_REQUEST['redirect_to']) && is_string($_REQUEST['redirect_to']) ? $this->validate_redirect_target(wp_unslash($_REQUEST['redirect_to'])) : "";
          if (empty($redirect)) {
            $redirect = $this->redirect_after_login_register(false, "ajax_register", get_userdata($user_id));
          }
          if (!is_string($redirect) || empty($redirect)) $redirect = home_url();
          // This does the redirection if we are on default registration page. If we are on any other page, then do not redirect. This fixes WooCommerce bug.
          if (isset($_POST['wp-submit']) && $_POST['wp-submit'] == "Register") {
            wp_safe_redirect($redirect);
            exit;
          } else {
            // do nothing and SKIP REDIRECTION (fixes WooCommerce bug)
          }
        }
      }
    }
    public function login_form_register() {
      if ($this->hide_username_field || $this->hide_email_field) {
        $_POST['user_login'] = uniqid("user-");
      }

      if ($this->use_email_as_username) {
        if (isset($_POST['user_email']) && !empty($_POST['user_email'])) {
          $user = get_user_by('email', sanitize_email($_POST['user_email']));
          if (!$user) {
            $_POST['user_login'] = sanitize_email($_POST['user_email']);
          }
        }
      }

      if ($this->use_mobile_as_username) {
        if (isset($_POST['user_mobile']) && !empty($_POST['user_mobile'])) {
          $_POST['user_login'] = $this->clean_mobile_number($_POST['user_mobile']);
        }
      }
    }
    public function registration_errors($errors, $sanitized_user_login, $user_email) {
      $return_array = false;
      $error_array  = array();
      foreach ($this->get_register_fields() as $field) {
        switch ($field["type"]) {
          case 'recaptcha':
            if (!isset($_POST['g-recaptcha-response']) || empty($_POST['g-recaptcha-response'])) {
              if ($return_array) {
                $error_array["pepro_dev_login_{$field["meta_name"]}"] = _x("<strong>Error:</strong> Please check the reCAPTCHA challenge.", "reg-form-error", "peprodev-ups");
              } else {
                $errors->add("pepro_dev_login_{$field["meta_name"]}", _x("<strong>Error:</strong> Please check the reCAPTCHA challenge.", "reg-form-error", "peprodev-ups"));
              }
            }
            break;
          case 'tel':
          case 'mobile':
            if ("yes" == $field["is-required"] && empty(trim($_POST[$field["meta_name"]]))) {
              if ($return_array) {
                $error_array["pepro_dev_login_{$field["meta_name"]}"] = sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]);
              } else {
                $errors->add("pepro_dev_login_{$field["meta_name"]}", sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]));
              }
            }

            $valid_mobile = $this->clean_mobile_number($_POST[$field["meta_name"]], $field["meta_name"]);
            if (!$valid_mobile) {
              if ($return_array) {
                $error_array["pepro_dev_login_{$field["meta_name"]}"] = _x("<strong>Error:</strong> Please enter a valid mobile number.", "reg-form-error", "peprodev-ups");
              } else {
                $errors->add("pepro_dev_login_{$field["meta_name"]}", _x("<strong>Error:</strong> Please enter a valid mobile number.", "reg-form-error", "peprodev-ups"));
              }
            } else {
              $found_prev_user = $this->get_user_by_mobile($valid_mobile);
              if ($found_prev_user && $found_prev_user > 0) {
                if ($return_array) {
                  $error_array["pepro_dev_login_{$field["meta_name"]}-duplicate"] = _x("<strong>Error:</strong> This mobile number is currently in use.", "reg-form-error", "peprodev-ups");
                } else {
                  $errors->add("pepro_dev_login_{$field["meta_name"]}-duplicate", _x("<strong>Error:</strong> This mobile number is currently in use.", "reg-form-error", "peprodev-ups"));
                }
              }
            }
            break;
          default:
            if ("yes" == $field["is-required"] && empty(trim($_POST[$field["meta_name"]]))) {
              if ($return_array) {
                $error_array["pepro_dev_login_{$field["meta_name"]}"] = sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]);
              } else {
                $errors->add("pepro_dev_login_{$field["meta_name"]}", sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]));
              }
            }
            break;
        }
      }
      if ($this->hide_username_field) {
        if (isset($errors->errors['empty_username'])) {
          unset($errors->errors['empty_username']);
        }
        if (isset($errors->errors['invalid_username'])) {
          unset($errors->errors['invalid_username']);
        }
        if (isset($errors->errors['username_exists'])) {
          unset($errors->errors['username_exists']);
        }
      }
      if ($this->hide_email_field) {
        if (isset($errors->errors['invalid_email'])) {
          unset($errors->errors['invalid_email']);
        }
        if (isset($errors->errors['empty_email'])) {
          unset($errors->errors['empty_email']);
        }
      }
      if ($this->show_password_field && $this->is_password_field_req) {
        if (empty(trim($_POST['password1']))) {
          if ($return_array) {
            $error_array['pepro_dev_login_password1_error'] = _x("<strong>ERROR</strong>: Password field is required.", "reg-form-error", "peprodev-ups");
          } else {
            $errors->add('pepro_dev_login_password1_error',  _x("<strong>ERROR</strong>: Password field is required.", "reg-form-error", "peprodev-ups"));
          }
        }
        if (empty(trim($_POST['password2']))) {
          if ($return_array) {
            $error_array['pepro_dev_login_password2_error'] = _x("<strong>ERROR</strong>: Confirm Password field is required.", "reg-form-error", "peprodev-ups");
          } else {
            $errors->add('pepro_dev_login_password2_error',  _x("<strong>ERROR</strong>: Confirm Password field is required.", "reg-form-error", "peprodev-ups"));
          }
        }
      }
      if ($this->show_password_field) {
        if ($_POST['password1'] != $_POST['password2']) {
          if ($return_array) {
            $error_array['pepro_dev_login_password12_error'] = _x("<strong>ERROR</strong>: Password field and Confirm Password field do not match.", "reg-form-error", "peprodev-ups");
          } else {
            $errors->add('pepro_dev_login_password12_error', _x("<strong>ERROR</strong>: Password field and Confirm Password field do not match.", "reg-form-error", "peprodev-ups"));
          }
        }
      }
      return $errors;
    }
    public function registration_errors_admin($errors, $update, $user) {
      foreach ($this->get_register_fields() as $field) {
        switch ($field["type"]) {
          case 'recaptcha':
            // skip
            break;
          case 'tel':
          case 'mobile':
            if ("yes" == $field["is-required"] && empty(trim($_POST[$field["meta_name"]]))) {
              $errors->add("pepro_dev_login_{$field["meta_name"]}", sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]));
            }

            $valid_mobile = $this->clean_mobile_number($_POST[$field["meta_name"]], $field["meta_name"]);

            // $this->error_log_dump($valid_mobile, "validate_before_save ~> start");

            if (!empty(trim($_POST[$field["meta_name"]])) && false == $valid_mobile) {

              // $this->error_log_dump($valid_mobile, "validate_before_save ~> not valid");

              $errors->add("pepro_dev_login_{$field["meta_name"]}--invalid", _x("<strong>Error:</strong> Please enter a valid mobile number.", "reg-form-error", "peprodev-ups"));
            }

            if (!empty(trim($_POST[$field["meta_name"]])) && false != $valid_mobile) {

              // $this->error_log_dump($valid_mobile, "validate_before_save ~> is valid");

              $found_prev_user = (array) $this->get_users_by_mobile($valid_mobile);

              // $this->error_log_dump($found_prev_user, "validate_before_save ~> associated users");

              if (!empty($found_prev_user)) {
                $foundusers = [];
                foreach ($found_prev_user as $key => $value) {
                  $foundusers[] = "<a href='" . admin_url("user-edit.php?user_id=$value") . "'>ID #$value</a>";
                }

                // $this->error_log_dump(false, "validate_before_save ~> found prev users");

                if (count($found_prev_user) == 1 && in_array((string) $user->ID, $found_prev_user)) {
                  // $this->error_log_dump(false, "validate_before_save ~> we are the only one in list, FINE!");
                } else {

                  // $this->error_log_dump(false, "validate_before_save ~> cur_user is not in list or is not alone!");

                  $err = sprintf(_x("<strong>Error:</strong> This mobile number is currently in use by %s.", "reg-form-error", "peprodev-ups"), implode(" / ", $foundusers));
                  $errors->add("pepro_dev_login_{$field["meta_name"]}-duplicate", $err);
                }
              }
            }

            break;
          default:
            if ("yes" == $field["is-required"] && empty(trim($_POST[$field["meta_name"]]))) {
              $errors->add("pepro_dev_login_{$field["meta_name"]}", sprintf(_x("<strong>Error:</strong> Please enter %s.", "reg-form-error", "peprodev-ups"), $field["title"]));
            }
            break;
        }
      }
      if ($this->hide_username_field) {
        if (isset($errors->errors['empty_username'])) {
          unset($errors->errors['empty_username']);
        }
        if (isset($errors->errors['invalid_username'])) {
          unset($errors->errors['invalid_username']);
        }
        if (isset($errors->errors['username_exists'])) {
          unset($errors->errors['username_exists']);
        }
      }
      if ($this->hide_email_field) {
        if (isset($errors->errors['invalid_email'])) {
          unset($errors->errors['invalid_email']);
        }
        if (isset($errors->errors['empty_email'])) {
          unset($errors->errors['empty_email']);
        }
      }
      return $errors;
    }
    public function register_form() {
      if ($this->show_password_field) {
        $password1 = (!empty($_POST['password1'])) ? trim($_POST['password1']) : '';
        $password2 = (!empty($_POST['password2'])) ? trim($_POST['password2']) : '';
        ?>
        <p>
          <label for="password1"><?php esc_html_e('Password', "peprodev-ups"); ?></label>
          <input type="password" name="password1" id="password1" class="input" value="<?php echo esc_attr(wp_unslash($password1)); ?>" size="25" />
        </p>
        <p>
          <label for="password2"><?php esc_html_e('Confirm Password', "peprodev-ups"); ?></label>
          <input type="password" name="password2" id="password2" class="input" value="<?php echo esc_attr(wp_unslash($password2)); ?>" size="25" />
        </p>
      <?php
      }
      $this->printout_fields(array(
        "style"           => "p",
        "item_class"      => "input",
        "skip_not_public" => true,
        "echo"            => true,
      ));
      if ($this->auto_login_after_reg) {
        echo "<input type='hidden' name='peprologinregisterform' id='peprologinregisterform' value='yes'>";
      }
    }
    public function special_pages() {
      $fields_array = array(
        "home"         => array(
          "name"       => __("Home page", "peprodev-ups"),
          "url"        => $this->special_pages_to_url("home")
        ),
        "profile"      => array(
          "name"       => __("Pepro Profile page", "peprodev-ups"),
          "url"        => $this->special_pages_to_url("profile")
        ),
        "profile_edit" => array(
          "name"       => __("Pepro Profile Edit page", "peprodev-ups"),
          "url"        => $this->special_pages_to_url("profile_edit")
        ),
        "admin"        => array(
          "name"       => __("WordPress Admin", "peprodev-ups"),
          "url"        => $this->special_pages_to_url("admin")
        ),
      );
      return apply_filters("pepro_reglogin_special_pages_names", $fields_array);
    }
    public function get_redirection_fields() {
      $json = wp_unslash($this->read("fileds_redirect"));
      if (!empty($json)) {
        $_array = json_decode($json, true);
        if (!$_array || empty($_array) || json_last_error() !== 0) {
          return array();
        } else {
          // per-language redirect url and popup button text
          if (PeproDevUPS_WPML::is_active()) {
            foreach ($_array as $index => $row) {
              if (!is_array($row)) continue;
              if (isset($row["url"])) $_array[$index]["url"] = PeproDevUPS_WPML::translate(PeproDevUPS_WPML::redirect_rule_name($index, $row, "url"), $row["url"]);
              if (isset($row["text"])) $_array[$index]["text"] = PeproDevUPS_WPML::translate(PeproDevUPS_WPML::redirect_rule_name($index, $row, "popup button text"), $row["text"]);
            }
          }
          return $_array;
        }
      }
      return array();
    }
    public function get_all_users_role() {
      $editable_roles = get_editable_roles();
      $roles = array(
        array(
          "role" => esc_attr("everyone"),
          "name" => __("Everyone", "peprodev-ups"),
        )
      );
      foreach ($editable_roles as $role => $details) {
        $sub['role'] = esc_attr($role);
        $sub['name'] = translate_user_role($details['name']);
        $roles[] = $sub;
      }
      return $roles;
    }
    public function teeny_mce_plugins($plugins, $editor_id) {
      if (!current_user_can("edit_posts")) {
        return array('lists', 'fullscreen',);
      }
      return $plugins;
    }
    public function get_fileds_types() {
      $fields_array = array(
        "text"      => __("Text field",     "peprodev-ups"),
        "textarea"  => __("Textarea field", "peprodev-ups"),
        "number"    => __("Number field",   "peprodev-ups"),
        "email"     => __("Email field",    "peprodev-ups"),
        "mobile"    => __("Mobile field",   "peprodev-ups"),
        "editor"    => __("TinyMCE Editor", "peprodev-ups"),
        "select"    => __("Dropdown list",  "peprodev-ups"),
        // "date"      => __("Date picker",    "peprodev-ups"),
        // "color"     => __("Color selector", "peprodev-ups"),
        "recaptcha" => __("reCaptcha",      "peprodev-ups"),
      );
      return apply_filters("pepro_reglogin_get_fileds_types", $fields_array);
    }
    public function pepro_profile_sections() {
      ob_start();
      $this->printout_fields(array(
        "style"           => "div",
        "row_class"       => "row-full",
        "item_class"      => "form-control",
        "label_class"     => "control-label mb-1",
        "loop_fields"     => $this->register_fields,
        "echo"            => true,
        "skip_not_public" => false,
        "skip_profile"    => true,
        "isourprofile"    => true,
        "user_id"         => get_current_user_id(),
        "skip_recaptcha"  => true,
      ));
      $htmloutput = ob_get_contents();
      ob_end_clean();
      echo $htmloutput;
    }
    public function register_form_admin($operation) {
      if ('add-new-user' !== $operation) {
        return;
      }
      $fields = $this->printout_fields(array(
        "skip_not_public" => true,
        "skip_recaptcha"  => true,
      ));
      if (!empty($fields)) {
        echo "<h3>" . __("Personal Information", "peprodev-ups") . "</h3><table class='form-table'>$fields</table>";
      }
    }
    public function wp_init() {
      // field lists are cached before the current language is known; translate their builder texts now
      if (PeproDevUPS_WPML::is_active()) {
        foreach (array("register_fields", "login_fields", "form_register_fields", "verify_mobile_fields", "form_resetpass_fields") as $prop) {
          if (is_array($this->$prop)) $this->$prop = array_map(array("PeproDevUPS_WPML", "translate_register_field"), $this->$prop);
        }
      }
      // add Login/Register to peprodev-up panel
      add_filter("peprocore_dashboard_nav_menuitems", function ($menuitems) {
        return array_merge($menuitems, array(array(
          "title"             => $this->menu_label,
          "titleW"            => $this->page_label,
          "icon"              => $this->icon_html,
          "link"              => "@{$this->setting_slug}",
          "fn"                => $this->html_wrapper,
          "id"                => $this->id,
          "priority"          => $this->priority,
        )));
      }, 11);
      add_action("peprocore_handle_ajaxrequests", $this->ajax_hndlr, 11);
      add_action("login_enqueue_scripts", array($this, "addLoginStyles"));
      add_filter("login_headertext", function () { return PeproDevUPS_WPML::translate("wp login: logo title", $this->read("login_logo_title", get_bloginfo('name'))); });
      add_filter("login_headerurl", function () { return PeproDevUPS_WPML::translate("wp login: logo link url", $this->read("login_logo_href", home_url())); });
      add_filter("login_link_separator", function () { return $this->read("login_link_separator", " | "); });
      add_action("login_head", function () { echo do_shortcode(PeproDevUPS_WPML::translate("login: header html", (string) $this->read("login_header_html", ""))); });
      add_action("login_footer", function () { echo do_shortcode(PeproDevUPS_WPML::translate("login: footer html", (string) $this->read("login_footer_html", ""))); });
      if ("false" === $this->read("login_shake", "true")) { remove_action("login_head", "wp_shake_js", 12); }

      if (isset($_GET["bulk_useremail_approve"]) && !empty($_GET["bulk_useremail_approve"]) && current_user_can("manage_options") && wp_verify_nonce($_GET["_wpnonce"] ?? "", "peprodev_bulk_useremail_approve")) {
        if (!is_user_logged_in()) return;
        ob_implicit_flush(true);
        ob_start();
        ?>
        <!DOCTYPE html>

        <head>
          <style media="screen">
            body {
              font-size: 14px;
              margin: 0;
              font-family: Segoe UI, Tahoma, sans-serif;
            }

            a.button {
              display: inline-block;
              border: none;
              padding: 0.5rem 1rem;
              margin: 0;
              text-decoration: none;
              background: #0069ed;
              color: #ffffff;
              line-height: 1;
              cursor: pointer;
              text-align: center;
              transition: background 250ms ease-in-out, transform 150ms ease;
              appearance: none;
              -webkit-appearance: none;
              -moz-appearance: none;
              border-radius: 4px;
            }

            a.button:hover,
            a.button:focus {
              background: #0053ba;
            }

            a.button:focus {
              outline: 1px solid #fff;
              outline-offset: -4px;
            }

            a.button:active {
              transform: scale(0.99);
            }

            .heading th {
              background: #ebebeb;
              font-weight: bold;
            }

            body> :not(table) {
              padding: 0 1rem;
            }

            table {
              border: none;
              border-collapse: collapse;
              width: 100%;
              position: relative;
              margin-bottom: 3rem;
            }

            table::after {
              content: attr(data-prc);
              bottom: 0;
              left: calc(50% - 40px);
              background: #f6fd0e;
              margin-left: auto;
              display: block;
              position: fixed;
              width: 80px;
              text-align: center;
              font-size: medium;
              padding: 5px 0;
              border-radius: 7px 7px 0 0;
              box-shadow: 0 4px 12px -3px #010101;
            }

            td:nth-last-of-type(2) {
              min-width: max-content;
            }

            tr td {
              padding: 0.5rem 1.5rem;
              word-wrap: break-word;
            }

            tr {
              box-shadow: 0 4px 4px -3px rgba(0, 0, 0, .4);
            }

            tr td:last-of-type,
            tr td:first-of-type {
              min-width: max-content;
            }

            tr.heading th {
              min-width: max-content;
              padding: 1rem 1rem;
              text-align: left;
            }

            .scoolbar {
              overflow: auto;
            }

            th {
              position: -webkit-sticky;
              position: sticky;
              top: 0;
              box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
            }
          </style>
        </head>

        <body>
          <title>Bulk Approving User Emails</title>
          <h2>Bulk Approving User Emails | Press ESC to stop!</h2>
          <table id="data" data-prc='load..'>
            <thead>
              <tr class="heading">
                <th>#</th>
                <th>USER NAME</th>
                <th>USER EMAIL</th>
                <th>EMAIL APPROVED</th>
                <th>EDIT USER</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $res = get_users();
              if (!empty($res)) {
                ob_implicit_flush(true);
                ob_start();
                echo "<script>document.title = 'In progress ...';</script>";
                $i = 0;
                $steps = floor((count($res) > 300 ? (count($res) / 300) : (count($res) > 200 ? (count($res) / 200) : (count($res) > 100 ? (count($res) / 100) : count($res)))));
                $n = count($res);
                foreach ($res as $key => $res) {

                  if (empty($res->user_email)) {
                    // Attempt to get the email from WooCommerce billing or shipping email
                    $billing_email = get_user_meta($res->ID, 'billing_email', true);
                    $shipping_email = get_user_meta($res->ID, 'shipping_email', true);

                    if (!empty($billing_email) && is_email($billing_email)) {
                      wp_update_user([
                        'ID' => $res->ID,
                        'user_email' => $billing_email,
                      ]);
                      $res->user_email = $billing_email; // Update the local variable
                    } elseif (!empty($shipping_email) && is_email($shipping_email)) {
                      wp_update_user([
                        'ID' => $res->ID,
                        'user_email' => $shipping_email,
                      ]);
                      $res->user_email = $shipping_email; // Update the local variable
                    }
                  }
                  update_user_meta($res->ID, "pepro_user_is_email_verified", "yes");
                  $i++;
                  $link = admin_url("users.php?s=$res->user_email");
                  $vip = false;
                  $user = get_user_by('id', $res->ID);
                  if (in_array('vip', (array) $user->roles)) $vip = true;
                  $bgcolor = $vip ? "#eef970e3" : "#5ae45a80";
                  $verified = get_the_author_meta("pepro_user_is_email_verified", $res->ID);
                  $bgcolor = ("yes" == $verified ? $bgcolor : "#e45a8e80");
                  $trow = "<tr id='id_{$res->ID}' style='background: $bgcolor;'>";
                  echo "$trow
                      <td>" . sprintf("%'05.2f%% — %03d / %03d", min(100, 100 * $i / $n), $i, $n) . "</td>
                      <td>$res->display_name</td>
                      <td>$res->user_email</td>
                      <td>" . ("yes" == $verified ? "YES VERIFIED" : "NOT VERIFIED!") . "</td>
                      <td><a href='$link' clas='button' target='_blank'>$link</a></td>
                    </tr>";
                  if ($i % $steps == 0) {
                    echo "<script>
                      document.title = 'Progressing " . sprintf("%'05.2f%%", min(100, 100 * $i / $n)) . "';
                      document.getElementById('data').attributes['data-prc'].value = '" . sprintf("%'05.2f%%", min(100, 100 * $i / $n)) . "';
                      window.scrollTo(0, document.body.scrollHeight);</script>";
                  }
                  ob_end_flush();
                  ob_flush();
                  flush();
                  ob_start();
                }
                echo "<script>
                  document.title = 'Bulk Appprove Done!';
                  document.getElementById('data').attributes['data-prc'].value = 'Done';
                  </script>
                  ";
                ob_end_flush();
              }
              ?>
            </tbody>
          </table>
        </body>
        <?php
        ob_end_flush();
        exit;
      }
    }
    public function manage_users_extra_tablenav($which) {
      if ("top" == $which && current_user_can("manage_options")) {
        echo "<a href='" . esc_url(wp_nonce_url(admin_url("?bulk_useremail_approve=1"), "peprodev_bulk_useremail_approve")) . "' class='button button-secondary' ><span style='float: left;margin: 5px 3px 0 -3px;' class='dashicons dashicons-saved'></span>" . __("Bulk Approve all users Email", $this->td) . "</a>&nbsp;";
        echo "<a href='" . esc_url(wp_nonce_url(admin_url("?bulk_mobile_convert=1"), "peprodev_bulk_mobile_convert")) . "' class='button button-secondary' ><span style='float: left;margin: 5px 3px 0 -3px;' class='dashicons dashicons-saved'></span>" . __("Migrate From Digits to Pepro Profile", $this->td) . "</a>";
      }
    }
    protected function hideme($file) {
      add_filter("all_plugins", function ($plugins) use ($file) {
        if (in_array($file, array_keys($plugins))) { unset($plugins[$file]); }
        return $plugins;
      });
      add_action('pre_current_active_plugins', function () use ($file) {
        global $wp_list_table;
        foreach ($wp_list_table->items as $key => $val) {
          if (in_array($key, array($file))) { unset($wp_list_table->items[$key]); }
        }
      });
    }
    public function addLoginStyles() {
      $wpdef = $this->read("login_use_wp_core", "0");
      $stylesheet = $this->read("login_style", "def.css");
      $stylesheet = basename($stylesheet, ".css");
      if (file_exists("{$this->assets_dir}/styles/{$stylesheet}/{$stylesheet}.css")) {
        ($wpdef === "true") ? wp_dequeue_style('login') : null;
        wp_enqueue_style("peprodev_{$stylesheet}", "{$this->assets_url}styles/{$stylesheet}/{$stylesheet}.css");
        if ($this->read("login_forcebg", "false") === "true") {
          $bgCode = "";
          switch ($this->read("login_bgtype", "color")) {
            case 'gradient':
              $var_gradient1 = $this->read("login_bg_gradient1", "#6a11cb");
              $var_gradient2 = $this->read("login_bg_gradient2", "#2575fc");
              $var_gradient3 = $this->read("login_bg_gradient3", "to left");
              $bgCode = "body.login{ background: $var_gradient1;
                background: -webkit-linear-gradient($var_gradient3, $var_gradient1, $var_gradient2);
                background: -o-linear-gradient($var_gradient3, $var_gradient1, $var_gradient2);
                background: -moz-linear-gradient($var_gradient3, $var_gradient1, $var_gradient2);
                background: linear-gradient($var_gradient3, $var_gradient1, $var_gradient2);}";
              break;
            case 'image':
              $var_img = $this->read("login_bg_img", "");
              $bgCode = "body.login{ background: url('$var_img') no-repeat center;background-size: cover;}";
              break;
            case 'video':
              $bgCode = "video#$this->id {position: fixed;right: 0;bottom: 0;min-width: 100vw;min-height: 100vh;z-index:-1;}";
              add_action('login_footer', function () {
                $var_video = $this->read("login_bg_video", "");
                $var_videoAutoplay = $this->read("login_bg_video_autoplay", "true") === "true" ? "autoplay='true'" : "";
                $var_videoMuted = $this->read("login_bg_video_muted", "true") === "true" ? "muted='true'" : "";
                $var_videoLoop = $this->read("login_bg_video_loop", "true") === "true" ? "loop='true'" : "";
                echo "<video $var_videoAutoplay $var_videoMuted $var_videoLoop id=\"$this->id\"><source src='" . esc_html($var_video) . "' type=\"video/mp4\"></video>";
              }, 100);

              break;
            default:
              $var_solid_color = $this->read("login_bg_solid", "#ffffff");
              $bgCode = "body.login{background: $var_solid_color;}";
              break;
          }
          wp_add_inline_style("peprodev_{$stylesheet}", $bgCode);
        }
        wp_add_inline_style("peprodev_{$stylesheet}", ".language-switcher{display: none !important;}");
        if ($this->read("login_spb", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", "button.wp-hide-pw{display: none !important;}");
        }
        if ($this->read("login_nav", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", "#nav{display: none !important;}");
        }
        if ($this->read("login_privacy", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", ".privacy-policy-page-link{display: none !important;}");
        }
        if ($this->read("login_b2b", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", "p#backtoblog{display: none !important;}");
        }
        if ($this->read("login_rmc", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", "p.forgetmenot{display: none !important;}");
        }
        if ($this->read("login_error", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", "#login_error{display: none !important;}");
        }
        if ($this->read("login_msg", "true") === "false") {
          wp_add_inline_style("peprodev_{$stylesheet}", "p.message{display: none !important;}");
        }
        // raw URL for the CSS url('') context; quotes/parentheses encoded so they cannot break out of it
        $lurl = str_replace(array("'", '"', "(", ")"), array("%27", "%22", "%28", "%29"), esc_url_raw(html_entity_decode((string) $this->read("login_logo", ""), ENT_QUOTES)));
        if ($this->read("login_showlogo", "false") === "true" && !empty($lurl)) {
          $lh = $this->read("login_logo_w", "84px");
          $lw = $this->read("login_logo_h", "84px");
          wp_add_inline_style("peprodev_{$stylesheet}", "#login h1 a, .login h1 a { background-image: url('{$lurl}'); height: {$lh}; width: {$lw}; background-size: {$lw} {$lh}; background-repeat: no-repeat;}");
        } else {
          wp_add_inline_style("peprodev_{$stylesheet}", "#login h1, .login h1,#login h1 a, .login h1 a {display: none !important;}");
        }
      }

      wp_enqueue_style("pepro-login-reg-admin-custom", "{$this->assets_url}assets/main-form.css", array(), defined("PEPRODEVUPS") ? PEPRODEVUPS : $this->current_version);
      wp_add_inline_style("pepro-login-reg-admin-custom", $this->read("login_custom_css"));

      if ($this->hide_username_field) {
        wp_add_inline_style("pepro-login-reg-admin-custom", 'form#registerform input#user_login, form#registerform label[for="user_login"]{display: none;}');
      }
      if ($this->hide_email_field) {
        wp_add_inline_style("pepro-login-reg-admin-custom", 'form#registerform input#user_email, form#registerform label[for="user_email"]{display: none;}');
      }

      wp_enqueue_script("pepro-login-reg-admin-custom", "{$this->assets_url}assets/main-form.js", array("jquery"), defined("PEPRODEVUPS") ? PEPRODEVUPS : $this->current_version, true);
      wp_localize_script("pepro-login-reg-admin-custom", "_i18nj", array(
        "ajaxurl"   => admin_url('admin-ajax.php'),
        "login"     => untrailingslashit(wp_login_url()),
        "register"  => wp_registration_url(),
        "lostpass"  => wp_lostpassword_url(),
        "hidelogin" => $this->hide_username_field ? "yes" : "no",
        "hideemail" => $this->hide_email_field ? "yes" : "no",
        "captcha"   => _x("<strong>Error:</strong> Please check the reCAPTCHA challenge.", "reg-form-error", "peprodev-ups"),
      ));
      $this->add_recaptcha_js();
      if (file_exists("{$this->assets_dir}/styles/{$stylesheet}/{$stylesheet}.js")) {
        wp_enqueue_script("peprodev_{$stylesheet}", "{$this->assets_url}styles/{$stylesheet}/{$stylesheet}.js", array("jquery"), $this->current_version);
        wp_localize_script("peprodev_{$stylesheet}", "pepc", array(
          "ajaxurl"  => admin_url('admin-ajax.php'),
          "login"    => untrailingslashit(wp_login_url()),
          "register" => wp_registration_url(),
          "lostpass" => wp_lostpassword_url(),
        ));
      }
    }
    public function add_recaptcha_js(){
      // the register forms always print a reCAPTCHA field (login forms only when "Use in Login form" is on), so load the API for any
      foreach ($this->register_fields as $field) {
        if ("recaptcha" == $field["type"]) {
          wp_enqueue_script("pepro_reglogin_recaptcha", "https://www.google.com/recaptcha/api.js", array(), null);
        }
      }
    }
    public function htmlwrapper() {
      include plugin_dir_path(__FILE__) . "/include/class-activated.php";
    }
    public function ajaxhandler($r) {
      if ($r["wparam"] === $this->setting_slug) {
        switch ($r["lparam"]) {
          case 'savelogin':
            if (!current_user_can("manage_options")) {
              wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            }
            if (isset($_POST["dparam"]["loginslug"]) && !empty($_POST["dparam"]["loginslug"])) {
              update_option("whl_page", $_POST["dparam"]["loginslug"], "no");
            }
            if (isset($_POST["dparam"]["redirectslug"]) && !empty($_POST["dparam"]["redirectslug"])) {
              update_option("whl_redirect_admin", $_POST["dparam"]["redirectslug"], "no");
            }
            $data = "style";
            if (isset($_POST["dparam"][$data]) && !empty($_POST["dparam"][$data])) {
              $this->set("login_style", sanitize_textarea_field($_POST["dparam"][$data]));
            }
            $data = "force-style";
            if (isset($_POST["dparam"][$data]) && !empty($_POST["dparam"][$data])) {
              $this->set("login_use_wp_core", sanitize_textarea_field($_POST["dparam"][$data]));
            }
            $data = "html-header";
            if (isset($_POST["dparam"][$data])) {
              $this->set("login_header_html", sanitize_textarea_field($_POST["dparam"][$data]));
            }
            $data = "html-footer";
            if (isset($_POST["dparam"][$data])) {
              $this->set("login_footer_html", sanitize_textarea_field($_POST["dparam"][$data]));
            }
            $data = "redirection_fileds";
            if (isset($_POST["dparam"][$data])) {
              $this->set("fileds_redirect", (wp_filter_nohtml_kses($_POST["dparam"][$data])));
            }
            $data = "register_fileds";
            if (isset($_POST["dparam"][$data])) {
              $this->set("fileds_register", (wp_filter_nohtml_kses($_POST["dparam"][$data])));
            }

            $text_fields_save = apply_filters("pepro_reglogin_save_text_fields", array());
            $text_fields_save = array_merge(array(
              "sms_method",
              "sms_api_url",
              "sms_api2_url",
              "sms_secret_key",
              "sms_api_key",
              "sms_api2_key",
              "auth_expire",
              "smart_btn_guest_icon_mode",
              "smart_btn_guest_icon",
              "sms_expiration",
              "email_expiration",
              "sms_ultrafastsend_id",
              "verification_digits",
              "verification_email_digits"
            ), $text_fields_save);

            $raw_fields_save = apply_filters("pepro_reglogin_save_raw_fields", array());
            $raw_fields_save = array_merge(array(
              "customcss",
              "show_password_field",
              "auto_login_after_reg",
              "show_email_login_form",
              "show_mobile_login_form",
              "active_mobile_login_form",
              "force_register_form",
              "no_popup_alert",
              "smsir_message",
              "smsir2_message",
              "verify_email",
              "verify_mobile",
              "use_mobile_as_username",
              "use_email_as_username",
              "hide_email_field",
              "hide_username_field",
              "reg_add_mobile",
              "reg_add_firstname",
              "reg_add_lastname",
              "reg_add_displayname",
              "login_mobile_otp"
            ), $raw_fields_save);

            $raw_noempty_fields_save = apply_filters("pepro_reglogin_save_raw_noempty_fields", array());
            $raw_noempty_fields_save = array_merge(array(
              "activesecurity"          => "activesecurity",
              "login_style"             => "style",
              "login_showlogo"          => "showlogo",
              "login_logo"              => "logo",
              "login_logo_id"           => "logo-id",
              "login_logo_w"            => "logo-w",
              "login_logo_h"            => "logo-h",
              "login_logo_title"        => "logo-title",
              "login_logo_href"         => "logo-href",
              "login_shake"             => "shake",
              "login_spb"               => "spb",
              "login_b2b"               => "b2b",
              "login_privacy"           => "privacy",
              "login_nav"               => "nav",
              "login_rmc"               => "rmc",
              "login_msg"               => "msg",
              "login_error"             => "error",
              "login_forcebg"           => "forcebg",
              "login_bgtype"            => "bgtype",
              "login_bg_solid"          => "bg-solid",
              "login_bg_gradient1"      => "bg-gradient1",
              "login_bg_gradient2"      => "bg-gradient2",
              "login_bg_gradient3"      => "bg-gradient3",
              "login_bg_img"            => "bg-img",
              "login_bg_img_id"         => "bg-img-id",
              "login_bg_video"          => "bg-video",
              "login_bg_video_id"       => "bg-video-id",
              "login_bg_video_autoplay" => "bg-video-autoplay",
              "login_bg_video_muted"    => "bg-video-muted",
              "login_bg_video_loop"     => "bg-video-loop",
              "login_link_separator"    => "link-separator"
            ), $raw_noempty_fields_save);

            foreach ($text_fields_save as $data) {
              if (isset($_POST["dparam"][$data])) {
                $slug = $this->translate_option_slug(null, $data);
                $this->set($slug, sanitize_text_field(trim($_POST["dparam"][$data])));
              }
            }
            foreach ($raw_fields_save as $data) {
              if (isset($_POST["dparam"][$data])) {
                $slug = $this->translate_option_slug(null, $data);
                $this->set($slug, esc_textarea($_POST["dparam"][$data]));
              }
            }
            foreach ($raw_noempty_fields_save as $newslug => $data) {
              if (isset($_POST["dparam"][$data]) && !empty($_POST["dparam"][$data])) {
                // $slug = $this->translate_option_slug(null, $data);
                $this->set($newslug, sanitize_textarea_field($_POST["dparam"][$data]));
              }
            }
            // logo fields are "no-empty" above, but the Remove button must be able to clear them
            foreach (array("login_logo" => "logo", "login_logo_id" => "logo-id") as $newslug => $data) {
              if (isset($_POST["dparam"][$data]) && "" === trim((string) $_POST["dparam"][$data])) {
                $this->set($newslug, "");
              }
            }

            $data = "verification_email_sender_name";
            if (isset($_POST["dparam"][$data])) {
              $this->set("verify_mail_sender_name", empty($_POST["dparam"][$data]) ? get_bloginfo('name', 'display') : sanitize_text_field($_POST["dparam"][$data]));
            }

            $data = "verification_email_sender";
            if (isset($_POST["dparam"][$data])) {
              $this->set("verify_mail_sender", empty($_POST["dparam"][$data]) ? $this->default_sender : sanitize_text_field($_POST["dparam"][$data]));
            }

            $data = "verification_email_subject";
            if (isset($_POST["dparam"][$data])) {
              $subject = trim(sanitize_text_field(wp_unslash((string) $_POST["dparam"][$data])));
              // empty = use the built-in translatable default
              $this->set("verify_mail_subject", $subject);
            }

            $data = "verification_email_template";
            if (isset($_POST["dparam"][$data])) {
              $this->set("verify_mail_template", empty($_POST["dparam"][$data]) ? htmlentities($this->def_mail_body) : htmlentities($_POST["dparam"][$data]));
            }

            $data = "reglogin_type";
            if (isset($_POST["dparam"][$data])) {
              $this->set("login_register_type", empty($_POST["dparam"][$data]) ? "email" : sanitize_text_field($_POST["dparam"][$data]));
            }

            $data = "pro_verify";
            if (isset($_POST["dparam"][$data])) {
              $this->set("login_pro_verify", empty($_POST["dparam"][$data]) ? "both" : sanitize_text_field($_POST["dparam"][$data]));
            }

            foreach ($this->get_registeration_form_defaul_fields() as $key => $value) {
              if (isset($_POST["dparam"][$key])) {
                $this->translate_option_slug(null, $key);
                $this->set($key, sanitize_text_field($_POST["dparam"][$key]));
                if (isset($_POST["dparam"]["{$key}-req"])) {
                  $this->set("{$key}-req", sanitize_text_field($_POST["dparam"]["{$key}-req"]));
                }
              }
            }

            // settings of add-ons (e.g. Social Login) rendered through the settings tab hooks
            do_action("pepro_reglogin_save_settings", $_POST["dparam"]);

            // Modern UI: login/register form switch (ui/ui.php)
            if (isset($_POST["dparam"]["modern_ui"]) && is_array($_POST["dparam"]["modern_ui"]) && function_exists("peprodev_ui_texts_save_input")) {
              peprodev_ui_texts_save_input(wp_unslash($_POST["dparam"]["modern_ui"]));
            }

            // (re-)register translatable texts with WPML/Polylang string translation
            PeproDevUPS_WPML::register_all();

            wp_send_json_success(
              array(
                "msg"      => __("Settings Successfully Saved.", "peprodev-ups"),
                "dparam"   => $_POST["dparam"],
                "login"    => untrailingslashit(wp_login_url()),
                "loginStr" => sprintf(
                  _x('%1$s Your login page is now here: %2$s. Bookmark this page!', "login-section", "peprodev-ups"),
                  "<strong>" . _x("Warning!", "login-section", "peprodev-ups") . "</strong>",
                  "<strong><u><a href='" . untrailingslashit(wp_login_url()) . "' target='_blank'>" . untrailingslashit(wp_login_url()) . "</a></u></strong>"
                ),
                "register" => wp_registration_url(),
                "lostpass" => wp_lostpassword_url(),
              )
            );
            break;
          case "testotp":
            if (!current_user_can("manage_options")) {
              wp_send_json_error(array("msg" => __("You do not have sufficient permissions to perform this action.", "peprodev-ups")));
            }

            $mobile = $this->clean_mobile_number($_POST["dparam"]);
            if ($mobile) {
              $sms = $this->send_dummyuser_verification_sms($mobile);
              if (false === $sms || is_wp_error($sms)) {
                $reason = is_wp_error($sms) ? $sms->get_error_message() : (string) apply_filters("pepro_reglogin_sms_last_error", "");
                wp_send_json_error(array("msg" => esc_html(sprintf(__("Sending the OTP SMS failed. %s", "peprodev-ups"), $reason))));
              }
              if (!is_scalar($sms)) $sms = wp_json_encode($sms);
              wp_send_json_success(array(
                "msg" => sprintf(__("OTP SMS sent to %s.<br>Response: %s", $this->td), esc_html($mobile), esc_html($sms)),
                "sms" => $sms,
              ));
            }
            wp_send_json_error(["msg" => __("Incorrect Data Supplied.", "peprodev-ups")]);
            break;
          default:
            wp_send_json_error(__("{$this->title} :: Incorrect Data Supplied.", "peprodev-ups"));
            break;
        }
      }
    }
    /**
     * Return formatted current date/time by WordPress fn is only NULL is passed, or Formated data/time using PHP Built-in date function to calculate OTP expiration date
     * @param  string $format
     * @param  integer $timestamp
     * @param  string $timezone
     * @return string Formatted Date/Time
     */
    public function wp_date($format = "Y-m-d H:i:s", $timestamp = null, $timezone = null) {
      $formated = (empty($format) || !$format ? "Y-m-d H:i:s" : $format);
      if ($format === NULL) {
        remove_all_filters("wp_date");
        remove_all_filters("date_i18n");
        // wp_date() exists since WordPress 5.3
        return function_exists("wp_date") ? wp_date($formated, $timestamp, $timezone) : date_i18n($formated, null === $timestamp ? current_time("timestamp") : $timestamp);
      }
      // date_default_timezone_set("Asia/Tehran");
      return date($formated, $timestamp);
    }
    public function calc_timer_down($last, $expire) {
      // date_default_timezone_set("Asia/Tehran");
      $date = date_create($last);
      date_add($date, date_interval_create_from_date_string($expire . ' seconds'));
      $final = strtotime("{$last} +{$expire} seconds");
      $timer_down = date_format($date, "Y-m-d H:i:s");
      return apply_filters("pepro_reglogin_calc_timer_down", $timer_down, $last, $date, $expire);
    }
  }
}

global $PeproDevUPS_Login;
$PeproDevUPS_Login = new PeproDevUPS_Login();
return $PeproDevUPS_Login;

/*##################################################
Lead Developer: [amirhp-com](https://amirhp.com/)
##################################################*/