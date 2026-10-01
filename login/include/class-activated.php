<?php
defined("ABSPATH") || exit;
# @Last modified by:   Amirhosseinhpv
# @Last modified time: 2022/02/20 01:22:20
// cache-busting by the plugin version: $this->version of the login module is a fixed "8.0.0"
$pd_asset_ver = defined("PEPRODEVUPS") ? PEPRODEVUPS : $this->version;
add_thickbox();
wp_enqueue_style("wp-color-picker");
wp_enqueue_script("wp-color-picker");
wp_enqueue_style("pepro-register-fields-ide",      "{$this->assets_url}assets/ide/ace.css", array(), "1.6.0");
wp_enqueue_style("pepro-register-fields",          "{$this->assets_url}assets/register.css", array(), "1.6.0." . $pd_asset_ver);
wp_enqueue_style("pepro-register-jqconfirm",       "{$this->assets_url}assets/jquery-confirm.css", array(), "1.6.0");
wp_enqueue_script("pepro-register-jqconfirm",      "{$this->assets_url}assets/jquery-confirm.js", array('jquery'), "1.6.0");
wp_enqueue_script("color-picker-alpha",            "{$this->assets_url}assets/wp-color-picker-alpha.min.js", array("jquery"), "1.6.0");
wp_enqueue_script("pepro-register-fields-hotkeys", "{$this->assets_url}assets/hotkeys.min.js", array('jquery'), "1.6.0");
wp_enqueue_script("pepro-register-fields-ide",     "{$this->assets_url}assets/ide/ace.js", array('jquery'), "1.6.0");
wp_enqueue_script("pepro-register-fields",         "{$this->assets_url}assets/register.js", array("jquery"), "1.6.3." . $pd_asset_ver);
wp_localize_script("pepro-register-fields",        "_register_fields", array(
  "_added"     => __("New Field Successfully Added", "peprodev-ups"),
  "_removed"   => __("Field Successfully Removed",   "peprodev-ups"),
  "_palett"    => array('#444444', '#dd3333', '#dd9933', '#eeee22', '#81d742', '#1e73be', '#8224e3', '#ff2255', '#559999', '#99CCFF', '#00c1e8', '#F9DE0E', '#111111', '#EEEEDD'),
  "_copy"      => __("Copied!",   "peprodev-ups"),
  "saving"     => __("Saving ...",   "peprodev-ups"),
  "loading"    => _x("Please wait ...", "js-translate", "peprodev-ups"),
  "error"      => _x("An unknown error occured.", "js-translate", "peprodev-ups"),
  "errorTxt"   => _x("Error", "js-translate", "peprodev-ups"),
  "gohome_txt" => _x("Go Home", "js-translate", "peprodev-ups"),
  "confirmTxt" => _x("Confirm", "js-translate", "peprodev-ups"),
  "confirmCap" => _x("You sure to clear out all items?<red>THIS CANNOT BE UNDONE.", "js-translate", "peprodev-ups"),
  "successTtl" => _x("Success", "js-translate", "peprodev-ups"),
  "closeTxt"   => _x("Close", "js-translate", "peprodev-ups"),
  "locked"     => _x("This item is locked! To unlock, Change Login/Registeration Type field.", "js-translate", "peprodev-ups"),
  "successCap" => _x("All items deleted successfully", "js-translate", "peprodev-ups"),
  "submitTxt"  => _x("Submit", "js-translate", "peprodev-ups"),
  "okTxt"      => _x("Okay", "js-translate", "peprodev-ups"),
  "txtYes"     => _x("Yes", "js-translate", "peprodev-ups"),
  "txtNop"     => _x("No", "js-translate", "peprodev-ups"),
  "cancelbTn"  => _x("Cancel", "js-translate", "peprodev-ups"),
  "mail_default"      => $this->def_mail_body,
  "mail_default_subj" => $this->get_default_mail_subject(),
  "mail_test_nonce"   => wp_create_nonce("pepro_reglogin_test_mail"),
  "mail_reset_conf"   => __("Replace the current email subject and template in the editor with the defaults? (Nothing is saved until you click Save Settings.)", "peprodev-ups"),
  "mail_reset_done"   => __("Default subject and template loaded into the editor. Click Save Settings to keep them.", "peprodev-ups"),
  "mail_test_sending" => __("Sending test email ...", "peprodev-ups"),
  "mail_test_invalid" => __("Please enter a valid email address.", "peprodev-ups"),
  "mail_subject_label" => _x("Subject:", "email-editor", "peprodev-ups"),
));

$styles = "";
$styleFiles = glob(dirname(plugin_dir_path(__FILE__)) . "/styles/*/*.css");
foreach ($styleFiles as $style) {
  $contents = '';
  $file = file($style);
  foreach ($file as $lines => $line) {
    $contents .= $line;
  }
  $badge = "";
  $styleExifDAta = $this->parseTemplate($contents);
  $theme = sprintf(_x('%1$s theme by %2$s', "theme-name", "peprodev-ups"), $styleExifDAta["name"], $styleExifDAta["designer"]);
  if (isset($styleExifDAta["original"]) && !empty($styleExifDAta["original"])  && strtolower($styleExifDAta["original"]) === "yes") {
    $badge = "data-verified='true'";
  }
  $styles .= "<option " . selected($this->read("login_style", "default.css"), basename($style), false) . " $badge value='" . esc_attr(basename($style)) . "'>" . esc_html($theme) . "</option>";
}
?>
<div class="row">
  <div class="col-lg-12 col-md-12">
    <div class="card mb-2">
      <div class="nav-tabs-navigation card-header-primary m-0">
        <div class="nav-tabs-wrapper">
          <ul class="nav nav-tabs">
            <li class="nav-item tab_smart_button">
              <a class="nav-link active show" href="#tab_smart_button"><i class="material-icons">auto_fix_high</i> <?php echo esc_html_x("Samrt Button", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_registration">
              <a class="nav-link" href="#tab_registration"><i class="material-icons">app_registration</i> <?php echo esc_html_x("Login & Registration", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_register_fields">
              <a class="nav-link" href="#tab_register_fields"><i class="material-icons">list_alt</i> <?php echo esc_html_x("Registration Fields", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_verification">
              <a class="nav-link" href="#tab_verification"><i class="material-icons">sms</i> <?php echo esc_html_x("SMS Verification", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_email_verification">
              <a class="nav-link" href="#tab_email_verification"><i class="material-icons">mark_email_read</i> <?php echo esc_html_x("Email Verification", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_redirection">
              <a class="nav-link" href="#tab_redirection"><i class="material-icons">call_split</i> <?php echo esc_html_x("Redirection", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_wp_login">
              <a class="nav-link" href="#tab_wp_login"><i class="material-icons">login</i> <?php echo esc_html_x("WordPress Built-in Login", "login-section", "peprodev-ups"); ?></a>
            </li>
            <?php do_action("pepro_reglogin_settings_tabs_nav"); ?>
            <li class="nav-item tab_advanced">
              <a class="nav-link" href="#tab_advanced"><i class="material-icons">developer_board</i> <?php echo esc_html_x("Advanced", "login-section", "peprodev-ups"); ?></a>
            </li>
            <li class="nav-item tab_migrate">
              <a class="nav-link" href="#tab_migrate"><i class="material-icons">cloud_done</i> <?php echo esc_html_x("Import/Export", "login-section", "peprodev-ups"); ?></a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <br>
    <div class="tab-content">
      <div class="tab-pane active show" id="tab_smart_button">
        <?php
        $smart_login    = __("Login", $this->td);
        $smart_register = __("Register", $this->td);
        $smart_guest    = __("Login/Register", $this->td);
        $smart_hi       = __("Hi {display_name}", $this->td);
        $smart_samples  = array(
          array(
            "title" => _x("Basic button", "smart-btn", "peprodev-ups"),
            "desc"  => _x("Guests see a Login/Register button that opens the login popup. Logged-in users see their avatar and name, linked to the profile page.", "smart-btn", "peprodev-ups"),
            "code"  => "[pepro-smart-btn]",
          ),
          array(
            "title" => _x("Header button with your theme style", "smart-btn", "peprodev-ups"),
            "desc"  => _x("Custom texts and popup titles; loggedout_class takes your theme's button classes so the button matches the header.", "smart-btn", "peprodev-ups"),
            "code"  => "[pepro-smart-btn\nloggedin_href=\"/profile\" trigger=\".openlogin, .openregister\"\nloggedin_class=\"\" loggedout_class=\"w-btn us-btn-style_1 ush_btn_1\"\nloggedin_text=\"$smart_hi\" loggedout_text=\"$smart_guest\"\nlogin_popup_title=\"$smart_login\" register_popup_title=\"$smart_register\"]",
          ),
          array(
            "title" => _x("Open the Register form first", "smart-btn", "peprodev-ups"),
            "desc"  => _x("loggedout_form chooses the form the popup opens with: login, register or resetpass.", "smart-btn", "peprodev-ups"),
            "code"  => "[pepro-smart-btn loggedout_form=\"register\"\nloggedout_text=\"$smart_register\" register_popup_title=\"$smart_register\"]",
          ),
          array(
            "title" => _x("Open the popup from menu items and other links", "smart-btn", "peprodev-ups"),
            "desc"  => _x("Add the openlogin class to any link or menu item (Appearance > Menus > CSS Classes); clicking it opens the same popup. WooCommerce's \"Click here to login\" link on checkout works too.", "smart-btn", "peprodev-ups"),
            "code"  => "[pepro-smart-btn trigger=\".openlogin, .woocommerce-info a.showlogin\"]\n\n<a href=\"#\" class=\"openlogin\">$smart_login</a>",
          ),
          array(
            "title" => _x("First name only, without avatar", "smart-btn", "peprodev-ups"),
            "desc"  => _x("loggedin_text replaces one public user field written in braces: {first_name}, {last_name}, {display_name} or {nickname}.", "smart-btn", "peprodev-ups"),
            "code"  => "[pepro-smart-btn loggedin_avatar=\"no\"\nloggedin_text=\"{first_name}\" loggedin_href=\"/my-account\"]",
          ),
          array(
            "title" => _x("Different content for guests and members", "smart-btn", "peprodev-ups"),
            "desc"  => _x("[loggedin] and [guest] show their content only to logged-in users or only to guests. [current_url] sends the user back to this page after login.", "smart-btn", "peprodev-ups"),
            "code"  => "[loggedin]\n[pepro-smart-btn loggedin_text=\"$smart_hi\"] [logout-url button=\"" . __("Logout", $this->td) . "\"]\n[/loggedin]\n[guest]<a href=\"" . home_url("/profile?redirect_to=[current_url]") . "\">$smart_guest</a>[/guest]",
          ),
        );
        $smart_attrs = array(
          array("loggedout_text", "Login/Register", _x("Button text for guests.", "smart-btn", "peprodev-ups")),
          array("loggedout_class", "", _x("CSS classes of the guest button, e.g. your theme's button classes.", "smart-btn", "peprodev-ups")),
          array("loggedout_form", "login", _x("Form the popup opens with: login, register or resetpass.", "smart-btn", "peprodev-ups")),
          array("trigger", "", _x("More CSS selectors, comma separated, that also open the popup, e.g. .openlogin", "smart-btn", "peprodev-ups")),
          array("login_popup_title", $smart_login, _x("Popup title on the login form.", "smart-btn", "peprodev-ups")),
          array("register_popup_title", $smart_register, _x("Popup title on the register form.", "smart-btn", "peprodev-ups")),
          array("resetpass_popup_title", __("Recover Password", $this->td), _x("Popup title on the password recovery form.", "smart-btn", "peprodev-ups")),
          array("loggedin_text", "Hi {display_name}", _x("Text for logged-in users. One user field in braces is replaced, e.g. {first_name}.", "smart-btn", "peprodev-ups")),
          array("loggedin_href", _x("Profile page", "smart-btn", "peprodev-ups"), _x("Link of the button for logged-in users.", "smart-btn", "peprodev-ups")),
          array("loggedin_class", "", _x("CSS classes of the logged-in button.", "smart-btn", "peprodev-ups")),
          array("loggedin_avatar", "yes", _x("Show the user avatar: yes or no.", "smart-btn", "peprodev-ups")),
          array("loggedin_avatar_size", "32", _x("Avatar size in pixels.", "smart-btn", "peprodev-ups")),
          array("loggedout_icon", "", _x("Guest icon: no to hide it, or an image URL; empty uses the Guest icon setting above.", "smart-btn", "peprodev-ups")),
        );
        $smart_related = array(
          array("[loggedin]...[/loggedin]", _x("Shows the content only to logged-in users.", "smart-btn", "peprodev-ups")),
          array("[guest]...[/guest]", _x("Shows the content only to guests ([loggedout] works too).", "smart-btn", "peprodev-ups")),
          array("[current_url]", _x("Address of the current page, useful in redirect_to.", "smart-btn", "peprodev-ups")),
          array("[logout-url button=\"" . __("Logout", $this->td) . "\"]", _x("Logout link; without button it prints only the URL.", "smart-btn", "peprodev-ups")),
          array("[pepro-login-popup button=\"$smart_login\"]", _x("Login popup with its own button, without the logged-in part.", "smart-btn", "peprodev-ups")),
          array("[pepro-login-form]", _x("Inline login/register form inside the page.", "smart-btn", "peprodev-ups")),
          array("[verified-mobile]...[/verified-mobile]", _x("Content for users with a verified mobile; add reverse=\"yes\" to show it to unverified users.", "smart-btn", "peprodev-ups")),
          array("[verified-email]...[/verified-email]", _x("Same as above for a verified email address.", "smart-btn", "peprodev-ups")),
        );
        ?>
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("Samrt Button", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("Use this button to show login/register popup to guests and welcome logged in users", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body">
            <?php $smart_icon_mode = (string) $this->read("smart_btn_guest_icon_mode", "default"); $smart_icon_url = (string) $this->read("smart_btn_guest_icon", ""); ?>
            <div class="border p-3 mb-4 save_sms_settings pd-guest-icon">
              <p class="text-bold mb-1"><?php echo esc_html_x("Guest icon", "smart-btn", "peprodev-ups"); ?></p>
              <p class="small text-muted mb-3"><?php echo esc_html_x("Icon shown before the button text for visitors who are not logged in (logged-in users see their avatar).", "smart-btn", "peprodev-ups"); ?></p>
              <div class="d-flex flex-wrap align-items-center" style="gap:12px">
                <select name="smart_btn_guest_icon_mode" class="form-input" style="max-width:240px" onchange="jQuery('.pd-guest-icon-custom').toggle(this.value==='custom')">
                  <option value="default" <?php selected($smart_icon_mode, "default"); ?>><?php echo esc_html_x("Default user icon", "smart-btn", "peprodev-ups"); ?></option>
                  <option value="custom" <?php selected($smart_icon_mode, "custom"); ?>><?php echo esc_html_x("My own icon (SVG or image)", "smart-btn", "peprodev-ups"); ?></option>
                  <option value="none" <?php selected($smart_icon_mode, "none"); ?>><?php echo esc_html_x("No icon", "smart-btn", "peprodev-ups"); ?></option>
                </select>
                <span class="pd-guest-icon-custom d-inline-flex align-items-center" style="gap:8px;<?php echo "custom" === $smart_icon_mode ? "" : "display:none!important"; ?>">
                  <img id="smart-btn-guest-icon-preview" src="<?php echo esc_url($smart_icon_url); ?>" alt="" style="width:36px;height:36px;object-fit:contain;<?php echo "" === $smart_icon_url ? "display:none;" : ""; ?>" />
                  <input type="text" dir="ltr" class="form-input" id="smart-btn-guest-icon" name="smart_btn_guest_icon" value="<?php echo esc_attr($smart_icon_url); ?>" placeholder="https://.../icon.svg" style="max-width:280px" />
                  <button type="button" class="btn btn-sm btn-info m-0 mediapicker" data-ref="#smart-btn-guest-icon" data-ref4="#smart-btn-guest-icon-preview" data-title="<?php echo esc_attr_x("Guest icon", "smart-btn", "peprodev-ups"); ?>"><?php echo esc_html_x("Upload / choose", "smart-btn", "peprodev-ups"); ?></button>
                </span>
              </div>
              <button class="login-section-save btn btn-success btn-primary icn-btn mt-3 mb-0" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn=""><i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?></button>
            </div>
            <p class="text-bold"><?php echo esc_html_x("To set-up you just need to copy shortcode below and use it in everywhere you want e.g. header.", "login-section", "peprodev-ups"); ?></p>
            <div class="row smart_btn_workspace">
              <?php foreach ($smart_samples as $n => $sample) : ?>
                <div class="col-lg-6 mb-4">
                  <div class="border p-3 h-100 smart-btn-sample">
                    <p class="text-bold mb-1"><?php echo esc_html($sample["title"]); ?></p>
                    <p class="small text-muted mb-2"><?php echo esc_html($sample["desc"]); ?></p>
                    <pre id="smart-btn-sample-<?php echo esc_attr($n); ?>" class="border p-3 mb-2 text-left copymedata" style="direction: ltr; white-space: pre-wrap; word-break: break-word;"><?php echo esc_html($sample["code"]); ?></pre>
                    <button type="button" class="btn btn-sm btn-primary copyhwnd m-0" data-copy="#smart-btn-sample-<?php echo esc_attr($n); ?>"><span class="material-icons">content_copy</span> <?php echo __("Copy", "peprodev-ups"); ?></button>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="row smart-btn-guide">
              <div class="col-lg-6 mb-4">
                <div class="border p-3 h-100">
                  <p class="text-bold"><?php echo esc_html_x("Smart Button attributes", "smart-btn", "peprodev-ups"); ?></p>
                  <div class="table-responsive">
                    <table class="table table-sm mb-0">
                      <thead><tr><th><?php echo esc_html_x("Attribute", "smart-btn", "peprodev-ups"); ?></th><th><?php echo esc_html_x("Default", "smart-btn", "peprodev-ups"); ?></th><th><?php echo esc_html_x("Description", "smart-btn", "peprodev-ups"); ?></th></tr></thead>
                      <tbody>
                        <?php foreach ($smart_attrs as $attr) : ?>
                          <tr><td><copy dir="ltr"><?php echo esc_html($attr[0]); ?></copy></td><td><?php echo "" === $attr[1] ? "&mdash;" : "<bdi>" . esc_html($attr[1]) . "</bdi>"; ?></td><td><?php echo esc_html($attr[2]); ?></td></tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mb-4">
                <div class="border p-3 h-100">
                  <p class="text-bold"><?php echo esc_html_x("Related shortcodes", "smart-btn", "peprodev-ups"); ?></p>
                  <div class="table-responsive">
                    <table class="table table-sm">
                      <tbody>
                        <?php foreach ($smart_related as $rel) : ?>
                          <tr><td><copy dir="ltr"><?php echo esc_html($rel[0]); ?></copy></td><td><?php echo esc_html($rel[1]); ?></td></tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                  <p class="text-bold mt-3 mb-2"><?php echo esc_html_x("Tips", "smart-btn", "peprodev-ups"); ?></p>
                  <ul class="small pl-3 pr-3 mb-0">
                    <li><?php echo esc_html_x("Click any shortcode or attribute name to copy it.", "smart-btn", "peprodev-ups"); ?></li>
                    <li><?php echo esc_html_x("In page builders, put the shortcode in a Shortcode widget (Elementor) or a Shortcode block (Gutenberg).", "smart-btn", "peprodev-ups"); ?></li>
                    <li><?php echo esc_html_x("To open the popup from several places, add their selectors to trigger instead of repeating the button.", "smart-btn", "peprodev-ups"); ?></li>
                    <li><?php echo esc_html_x("The popup uses the forms, fields and verification set in the other tabs of this page.", "smart-btn", "peprodev-ups"); ?></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_registration">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("Popup or Inline Login/Registration Configuration", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("You can control the Popup/Inline login and registration form configuration from this section. Registration form fields have their own tab.", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body">
            <?php if (!get_option("users_can_register")) : ?>
              <div class="alert alert-warning mb-3"><?php printf(esc_html_x("Registration is closed in WordPress, so the Register tab and register forms are not shown. To allow registration, enable \"Anyone can register\" in %s.", "login-section", "peprodev-ups"), "<a href='" . esc_url(admin_url("options-general.php")) . "' target='_blank' style='color:inherit;text-decoration:underline'>" . esc_html_x("Settings > General", "login-section", "peprodev-ups") . "</a>"); ?></div>
            <?php endif; ?>
            <div class="row">
              <div class="col-lg-6 mb-3">
                <div class="card m mb-0 h-100">
                  <div class="card-body">
                    <p class="text-bold"><?php esc_html_e("Registeration Type", "peprodev-ups"); ?></p>
                    <div class="save_checkboxes">
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 reglogin_type' <?php checked($this->reglogin_type === "mobile", true); ?> name="reglogin_type" value="mobile" /><?php esc_html_e("Using Mobile OTP", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 reglogin_type' <?php checked($this->reglogin_type === "mailotp", true); ?> name="reglogin_type" value="mailotp" /><?php esc_html_e("Using Email OTP", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 reglogin_type' <?php checked($this->reglogin_type === "email", true); ?> name="reglogin_type" value="email" /><?php esc_html_e("Using Email/Username & Password", "peprodev-ups"); ?>
                          </label>
                          <p class="text-bold mt-4 mb-2"><?php esc_html_e("Profile Verification Form", "peprodev-ups"); ?></p>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 pro_verify' <?php checked($this->pro_verify === "none", true); ?> name="pro_verify" value="none" /><?php esc_html_e("None of Email & Mobile forms", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 pro_verify' <?php checked($this->pro_verify === "both", true); ?> name="pro_verify" value="both" /><?php esc_html_e("Both Email & Mobile forms", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 pro_verify' <?php checked($this->pro_verify === "sms", true); ?> name="pro_verify" value="sms" /><?php esc_html_e("Only SMS form", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 pro_verify' <?php checked($this->pro_verify === "email", true); ?> name="pro_verify" value="email" /><?php esc_html_e("Only Email form", "peprodev-ups"); ?>
                          </label>
                          <p class="text-bold mt-4 mb-2"><?php esc_html_e("Registeration Form", "peprodev-ups"); ?></p>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 force_register_form' <?php checked($this->force_register_form === "none", true); ?> name="force_register_form" value="none" /><?php esc_html_e("Auto based on Active Form", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 force_register_form' <?php checked($this->force_register_form === "sms", true); ?> name="force_register_form" value="sms" /><?php esc_html_e("Force Mobile Registration form", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="radio" class='form-checkbox iostoggle single-required mr-2 force_register_form' <?php checked($this->force_register_form === "email", true); ?> name="force_register_form" value="email" /><?php esc_html_e("Force Email Registration form", "peprodev-ups"); ?>
                          </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mb-3">
                <div class="card m mb-0 h-100">
                  <div class="card-body">
                    <div class="save_checkboxes">
                          <p class="text-bold mb-2"><?php esc_html_e("Login/Register Form", "peprodev-ups"); ?></p>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="checkbox" class='form-checkbox iostoggle single-required mr-2 show_mobile_login_form' <?php checked($this->show_mobile_login_form, true); ?> name="show_mobile_login_form" /> <?php esc_html_e("Show Mobile Login/Registration form", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2 mt-0">
                            <input autocomplete="off" type="checkbox" class='form-checkbox iostoggle single-required mr-2 show_email_login_form' <?php checked($this->show_email_login_form, true); ?> name="show_email_login_form" /> <?php esc_html_e("Show Email Login/Registration form", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="checkbox" class='form-checkbox iostoggle single-required mr-2 active_mobile_login_form' <?php checked($this->active_mobile_login_form, true); ?> name="active_mobile_login_form" /> <?php esc_html_e("Make Mobile Login/Registration Activated by Default", "peprodev-ups"); ?>
                          </label>
                          <p class="text-bold mt-4 mb-2"><?php esc_html_e("Extras", "peprodev-ups"); ?></p>
                          <label class="w-100 row align-items-center m-0 mb-2 mt-2">
                            <input autocomplete="off" type="checkbox" class='form-checkbox iostoggle single-required mr-2 auto_login_after_reg' <?php checked($this->auto_login_after_reg, true); ?> name="auto_login_after_reg" /> <?php esc_html_e("Auto-login After Registeration", "peprodev-ups"); ?>
                          </label>
                          <label class="w-100 row align-items-center m-0 mb-2">
                            <input autocomplete="off" type="checkbox" class='form-checkbox iostoggle single-required mr-2 no_popup_alert' <?php checked($this->no_popup_alert, true); ?> name="no_popup_alert" /> <?php esc_html_e("Don't use Popup after Login/Register", "peprodev-ups"); ?>
                          </label>
                    </div>
                        <div class="login-authexpire save_sms_settings">
                          <p class="text-bold mt-4 mb-2"><?php echo esc_html_x("Auth. Expiration", "login-section", "peprodev-ups"); ?></p>
                          <input class="form-input single-required mb-2" name="auth_expire" type="number" min="-1" step="1" lang="en_US" dir="ltr" value="<?php echo esc_attr($this->read("auth_expire", "0")); ?>" placeholder="<?php echo esc_html_x("Auth. Expiration", "login-section", "peprodev-ups"); ?>" />
                          <p class="small"><?php echo __("How long a user stay logged in? Enter time in hour format (<ltr>1</ltr>: one hour | <ltr>24</ltr>: one day | <ltr>168</ltr>: one week | <ltr>0</ltr>: Default | <ltr>-1</ltr>: Forevr)", "peprodev-ups"); ?></p>
                        </div>
                    <?php if (function_exists("peprodev_ui_render_login_settings")) peprodev_ui_render_login_settings(); ?>
                  </div>
                </div>
              </div>
            </div>
            <br>
              <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
                <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
              </button>
              <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_register_fields">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("Registration Fields", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("Turn the default fields of the registration form on or off and add your own fields.", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body">
            <div class="register-fields">
              <template id="raw_field">
                <div class="register-field-single p-2 mb-2 border">
                  <div class="register-field-single-title pd-item-head">
                    <h5 class='live-title m-0 text-primary text-bold' data-default="<?php esc_html_e("New Field", "peprodev-ups"); ?>"><?php esc_html_e("New Field", "peprodev-ups"); ?></h5>
                    <div class="pd-item-actions">
                      <a href="javascript:;" class='pd-icon-btn register--duplicate-field' title="<?php echo esc_attr_x("Duplicate", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">content_copy</span></a>
                      <a href="javascript:;" class='pd-icon-btn register--arrow-up-field' title="<?php echo esc_attr_x("Move up", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">arrow_upward</span></a>
                      <a href="javascript:;" class='pd-icon-btn register--arrow-down-field' title="<?php echo esc_attr_x("Move down", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">arrow_downward</span></a>
                      <a href="javascript:;" class='pd-icon-btn pd-icon-danger register--clear-field' title="<?php echo esc_attr_x("Delete", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">delete</span></a>
                    </div>
                  </div>
                  <div class="register-field-single-content slide-up">
                    <!-- text|textarea|number|email|mobile|editor|date|select|color|recaptcha -->
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mt-3 field-opt-meta_name mb-2" data-show="all">
                      <div class="col-lg-4"><?php esc_html_e("Field Name (meta_name)", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Field Name (meta_name)", "peprodev-ups"); ?>" class='form-input meta-name' name="meta_name" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-type" data-show="all">
                      <div class="col-lg-4"><?php esc_html_e("Field Type", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <select autocomplete="off" class="filteritem single-field-type" name="type">
                          <?php
                          $get_fileds_types = $this->get_fileds_types();
                          array_walk($get_fileds_types, function ($val, $key) {
                            echo "<option value=\"$key\">$val</option>";
                          });
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-title" data-show="all">
                      <div class="col-lg-4"><?php esc_html_e("Field Title", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Field Title", "peprodev-ups"); ?>" class='form-input single-title' name="title" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-placeholder" data-show="text|textarea|number|email|mobile|date">
                      <div class="col-lg-4"><?php esc_html_e("Field Placeholder", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Field Placeholder", "peprodev-ups"); ?>" class='form-input single-placeholder' name="placeholder" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-classes" data-show="all">
                      <div class="col-lg-4"><?php esc_html_e("Field Classes", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Field Classes", "peprodev-ups"); ?>" class='form-input single-classes' name="classes" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-attributes" data-show="text|textarea|number|email|mobile|date|select|color">
                      <div class="col-lg-4"><?php esc_html_e("Field HTML attributes", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Field HTML attributes", "peprodev-ups"); ?>" class='form-input single-html-attributes' name="attributes" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-site-key" data-show="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Site key", "peprodev-ups"); ?> <a href="https://www.google.com/recaptcha/admin/" target="_blank" class="btn btn-sm btn-round btn-group btn-info float-left m-0"><i class="fas fa-external-link-alt"></i></a></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Site key", "peprodev-ups"); ?>" class='form-input single-html-attributes' name="site-key" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-secret-key" data-show="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Secret key", "peprodev-ups"); ?> <a href="https://www.google.com/recaptcha/admin/" target="_blank" class="btn btn-sm btn-round btn-group btn-info float-left m-0"><i class="fas fa-external-link-alt"></i></a></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Secret key", "peprodev-ups"); ?>" class='form-input single-html-attributes' name="secret-key" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-size" data-show="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Theme Color", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><select autocomplete="off" class='form-input single-html-attributes' name="size">
                          <option value="normal"><?php esc_html_e("Normal",   "peprodev-ups"); ?></option>
                          <option value="compact"><?php esc_html_e("Compact", "peprodev-ups"); ?></option>
                        </select></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-theme" data-show="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Widget Size", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><select autocomplete="off" class='form-input single-html-attributes' name="theme">
                          <option value="light"><?php esc_html_e("Light", "peprodev-ups"); ?></option>
                          <option value="dark"><?php esc_html_e("Dark",   "peprodev-ups"); ?></option>
                        </select></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-select-options" data-show="select">
                      <div class="col-lg-4"><?php esc_html_e("Select Field Options", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><textarea autocomplete="off" type="text" placeholder="<?php esc_html_e("Field Options per line, e.g. value:Title", "peprodev-ups"); ?>" class='form-input single-options' rows="4" name="options"></textarea></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-default" data-show="text|textarea|number|email|mobile|editor|date|select|color">
                      <div class="col-lg-4"><?php esc_html_e("Field Default Value", "peprodev-ups"); ?></div>
                      <div class="col-lg-8"><input autocomplete="off" type="text" placeholder="<?php esc_html_e("Field Default Value", "peprodev-ups"); ?>" class='form-input single-default-value' name="default" /></div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-login" data-show="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Use in Login form?", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <label class="row w-100 align-items-center pl-3 pr-1">
                          <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' checked name="login" /> <?php esc_html_e("Check to Use in Login form", "peprodev-ups"); ?>
                        </label>
                      </div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-verification" data-show="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Use in Verification form?", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <label class="row w-100 align-items-center pl-3 pr-1">
                          <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' checked name="verification" /> <?php esc_html_e("Check to Use in Verification form", "peprodev-ups"); ?>
                        </label>
                      </div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-is-required" data-show="all" data-hide="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Is Required field?", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <label class="row w-100 align-items-center pl-3 pr-1">
                          <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' name="is-required" />
                          <?php esc_html_e("Check to mark field as Required", "peprodev-ups"); ?>
                        </label>
                      </div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-is-editable" data-show="all" data-hide="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Editable on Profile?", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <label class="row w-100 align-items-center pl-3 pr-1">
                          <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' checked name="is-editable" />
                          <?php esc_html_e("Check to make field Editable on Profile", "peprodev-ups"); ?>
                        </label>
                      </div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-is-public" data-show="all" data-hide="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Show in Registeration form?", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <label class="row w-100 align-items-center pl-3 pr-1">
                          <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' checked name="is-public" />
                          <?php esc_html_e("Check to Show field in Registeration form", "peprodev-ups"); ?>
                        </label>
                      </div>
                    </div>
                    <div class="fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-in-column" data-show="all" data-hide="recaptcha">
                      <div class="col-lg-4"><?php esc_html_e("Show in Admin Column?", "peprodev-ups"); ?></div>
                      <div class="col-lg-8">
                        <label class="row w-100 align-items-center pl-3 pr-1">
                          <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' checked name="in-column" />
                          <?php esc_html_e("Check to Show field in Admin Column", "peprodev-ups"); ?>
                        </label>
                      </div>
                    </div>
                    <?php do_action("pepro_reglogin_register_fields_inner_options"); ?>
                  </div>
                </div>
              </template>
              <div class="row">
                <div class="col-xl-5 col-lg-6 mb-3">
                  <div class="card m mb-0 h-100">
                    <div class="card-body">
                      <div class="pd-deffields">
                        <p class="text-bold mb-1"><?php esc_html_e("Registeration Default Fields", "peprodev-ups"); ?></p>
                        <p class="small text-muted"><?php echo esc_html_x("Turn a field on to show it in the registration form, and tick Required to make it mandatory. Locked fields depend on the registration type.", "login-section", "peprodev-ups"); ?></p>
                        <div class="pd-deffields-head"><span><?php echo esc_html_x("Field", "login-section", "peprodev-ups"); ?></span><span><?php esc_html_e("Required?", "peprodev-ups"); ?></span></div>
                        <div class="save_checkboxes">
                          <?php do_action("pepro_reglogin_show_hide_defaul_registeration_fields"); ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-7 col-lg-6 mb-3">
                  <div class="card m mb-0 h-100">
                    <div class="card-body">
                      <div class="fields--tools">
                        <p class="text-bold"><?php esc_html_e("Registeration Additional Fields", "peprodev-ups"); ?></p>
                        <div class="pd-fields-tools mb-3">
                          <a href="javascript:;" class='btn btn-sm btn-primary m-0 register--add-field'><span class="material-icons">add_circle</span> <?php esc_html_e("Add Field", "peprodev-ups"); ?></a>
                          <a href="javascript:;" class='btn btn-sm btn-primary m-0 register--toggle-fields'><span class="material-icons">expand</span> <?php esc_html_e("Collapse / Expand", "peprodev-ups"); ?></a>
                          <a href="javascript:;" class='btn btn-sm btn-danger m-0 pd-push-end register--clear-fields'><span class="material-icons">delete_sweep</span> <?php esc_html_e("Clear Fields", "peprodev-ups"); ?></a>
                        </div>
                      </div>
                      <div class="register-workspace workspace" data-empty="<?php esc_html_e("No registerations field found.", "peprodev-ups"); ?>"></div>
                    </div>
                  </div>
                </div>
              </div>
              <br>
              <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
                <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
              </button>
              <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_redirection">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title"><?php echo esc_html_x("Redirection", "login-section", "peprodev-ups"); ?></h4>
                <p class="card-category"><?php echo esc_html_x("You can control wordpress redirection hooks from this section.", "login-section", "peprodev-ups"); ?></p>
              </div>
              <div class="card-body">
                <div class="redirection-fields">
                  <template id="redirection_raw_field">
                    <div class="redirection-field-single p-2 mb-2 border">
                      <div class="redirection-field-single-title pd-item-head">
                        <h5 class='live-title m-0 text-primary text-bold' data-default="<?php esc_html_e("Redirection for: ", "peprodev-ups"); ?>"><?php esc_html_e("New Redirection", "peprodev-ups"); ?></h5>
                        <div class="pd-item-actions">
                          <a href="javascript:;" class='pd-icon-btn redirection--duplicate-field' title="<?php echo esc_attr_x("Duplicate", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">content_copy</span></a>
                          <a href="javascript:;" class='pd-icon-btn redirection--arrow-up-field' title="<?php echo esc_attr_x("Move up", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">arrow_upward</span></a>
                          <a href="javascript:;" class='pd-icon-btn redirection--arrow-down-field' title="<?php echo esc_attr_x("Move down", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">arrow_downward</span></a>
                          <a href="javascript:;" class='pd-icon-btn pd-icon-danger redirection--clear-field' title="<?php echo esc_attr_x("Delete", "field-actions", "peprodev-ups"); ?>"><span class="material-icons">delete</span></a>
                        </div>
                      </div>
                      <div class="redirection-field-single-content">
                        <div class='fields-wrapper-inner row justify-content-between align-items-center mb-3 mt-3 field-opt-role' data-show="all">
                          <div class="col-lg-4"><?php esc_html_e("User Role", "peprodev-ups"); ?></div>
                          <div class="col-lg-8">
                            <select autocomplete="off" class="filteritem single-field-role" name="role">
                              <?php
                              $roles = $this->get_all_users_role();
                              array_walk($roles, function ($val, $key) {
                                echo "<option value=\"{$val["role"]}\">{$val["name"]}</option>";
                              }); ?>
                            </select>
                          </div>
                        </div>
                        <div class='fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-url' data-show="all">
                          <?php
                          $redirect_macros = array();
                          foreach ($this->special_pages() as $key => $value) {
                            $redirect_macros[] = array("{" . $key . "}", "{" . $key . "}", $value["name"]);
                          }
                          $redirect_macros[] = array("{profile}?section=courses", "{profile}?section=courses", __("You can use page sections too, e.g. for LearnDash Courses page in profile", "peprodev-ups"));
                          $redirect_macros[] = array("#page_id", "#", wp_strip_all_tags(__("You can use page ID as <b>#page_id</b>, e.g. for ID 275 use <b>#275</b>", "peprodev-ups")));
                          $redirect_macros[] = array("@page_slug", "@", wp_strip_all_tags(__("You can use page slug as <b>@page_slug</b>, e.g. for slug about-us use <b>@about-us</b>", "peprodev-ups")));
                          $redirect_macros[] = array("https://", "https://", __("You can also enter full URL for external addresses, e.g. https://google.com", "peprodev-ups"));
                          ?>
                          <div class="col-lg-4"><?php esc_html_e("Redirect to", "peprodev-ups"); ?></div>
                          <div class="col-lg-8">
                            <input autocomplete="off" type="url" dir="ltr" required placeholder="<?php esc_html_e('#page_id / @page_slug / {special_pages} / Full URL', "peprodev-ups"); ?>" class='form-input redirect-url' name="url" />
                            <div class="pd-macros mt-2">
                              <?php foreach ($redirect_macros as $macro) : ?>
                                <button type="button" class="pd-macro" data-insert="<?php echo esc_attr($macro[1]); ?>" data-tip="<?php echo esc_attr($macro[2]); ?>" aria-label="<?php echo esc_attr($macro[0] . " - " . $macro[2]); ?>"><?php echo esc_html($macro[0]); ?></button>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </div>
                        <div class='fields-wrapper-inner row justify-content-between align-items-center mb-3 field-opt-text' data-show="all">
                          <div class="col-lg-4"><?php esc_html_e("Ajax Popup Button text", "peprodev-ups"); ?></div>
                          <div class="col-lg-8">
                            <input autocomplete="off" type="text" value="<?php esc_html_e("Let's go", "peprodev-ups"); ?>" required placeholder="<?php esc_html_e('Ajax Popup Button text', "peprodev-ups"); ?>" class='form-input redirect-url' name="text" />
                          </div>
                        </div>
                        <div class='fields-wrapper-inner row justify-content-between align-items-center mb-3 mt-3 field-opt-usedfor' data-show="all">
                          <div class="col-lg-4"><?php esc_html_e("Used for", "peprodev-ups"); ?></div>
                          <div class="col-lg-8">
                            <div class='justify-content-between align-items-center mb-3 field-opt-login '>
                              <div class="col-lg-12">
                                <label class="row w-100 align-items-center">
                                  <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' checked name="login" /> <?php esc_html_e("Login Redirect", "peprodev-ups"); ?>
                                </label>
                              </div>
                            </div>
                            <div class='justify-content-between align-items-center mb-3 field-opt-register '>
                              <div class="col-lg-12">
                                <label class="row w-100 align-items-center">
                                  <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' name="register" /> <?php esc_html_e("Registeration Redirect", "peprodev-ups"); ?>
                                </label>
                              </div>
                            </div>
                            <div class='justify-content-between align-items-center mb-3 field-opt-logout '>
                              <div class="col-lg-12">
                                <label class="row w-100 align-items-center">
                                  <input autocomplete="off" type="checkbox" class='form-checkbox single-required mr-2' name="logout" /> <?php esc_html_e("Logout Redirect", "peprodev-ups"); ?>
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <?php do_action("pepro_reglogin_redirection_fields_inner_options"); ?>
                      </div>
                    </div>
                  </template>
                  <div class="mt-3 mb-3">
                    <a href="javascript:;" class='btn btn-sm btn-primary redirection--add-field'><span class="material-icons">add_circle</span> <?php esc_html_e("Add Rule", "peprodev-ups"); ?></a>
                    <a href="javascript:;" class='btn btn-sm btn-primary redirection--toggle-fields'><span class="material-icons">expand</span> <?php esc_html_e("Collapse / Expand", "peprodev-ups"); ?></a>
                    <a href="javascript:;" class='btn btn-sm btn-danger ml-4 mr-4 redirection--clear-fields'><span class="material-icons">delete_sweep</span> <?php esc_html_e("Clear Rules", "peprodev-ups"); ?></a>
                  </div>
                  <div class="redirection-workspace workspace" data-empty="<?php esc_html_e("No redirections rule found.", "peprodev-ups"); ?>"></div>
                </div>
                <br>
                <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
                  <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
                </button>
                <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_verification">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("SMS Verification", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("Choose the SMS provider, set up the verification code and send a test SMS from here.", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-6">
                <div class="card sms-general-settings">
                  <div class="card-body">
                    <div class="row justify-content-between save_sms_settings">
                      <p class="text-bold p-3"><?php esc_html_e("Config SMS Verification Codes", "peprodev-ups"); ?></p>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-sms_expiration '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("Verification expire duration (in seconds)", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <input autocomplete="off" type="text" id="sms_expiration" placeholder="<?php esc_html_e("Verification expire duration", "peprodev-ups"); ?>" dir="ltr" class='form-input single-required mr-2' name="sms_expiration" value="<?php echo esc_attr($this->sms_expiration); ?>" />
                        </div>
                      </div>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-verification_digits '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("Verification Code length", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <input autocomplete="off" type="text" id="verification_digits" placeholder="<?php esc_html_e("Verification Code length", "peprodev-ups"); ?>" dir="ltr" class='form-input single-required mr-2' name="verification_digits" value="<?php echo esc_attr($this->verification_digits); ?>" />
                        </div>
                      </div>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-sms_method '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("SMS Provider", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <select autocomplete="off" class="form-input single-required sms_method" id="sms_method" name="sms_method">
                            <?php
                            $method   = $this->read("sms_method", "smsir");
                            $gateways = (array) apply_filters("pepro_reglogin_sms_verification_gateways", array());
                            foreach ($gateways as $i => $g) {
                              echo "<option value=\"$i\" " . selected($method, $i, false) . ">{$g["name"]}</option>";
                            }
                            ?>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card login-test-sms testotp">
                  <div class='card-body'>
                    <div class='checkotp-test'>
                      <p class="pt-3"><strong><?php esc_html_e("TEST Sending OTP SMS", "peprodev-ups"); ?></strong> <span>(<?php echo __("First Save changes (Ctrl+S), then test SMS Sending", "peprodev-ups"); ?>)</span></p>
                      <div class="pd-test-row">
                        <input id="sms_test" placeholder="<?php echo __("Test mobile number", $this->td); ?>" value="<?php echo esc_attr(get_the_author_meta("user_mobile", get_current_user_id())); ?>" autocomplete="off" type="text" dir="ltr" class='form-input single-required' />
                        <button integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" class="btn btn-success btn-primary icn-btn testotp"><i class="material-icons">send</i> <?php echo __("Send a Test SMS", $this->td); ?></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="card sms-gateways-settings gatewayssettings">
                  <?php
                  foreach ($gateways as $i => $g) {
                    if (is_callable($g["fn_setting"])) {
                      $setting = call_user_func($g["fn_setting"]);
                      echo "<div class='card-body $i hide'><div class='row justify-content-between save_sms_settings $i'>$setting</div></div>";
                    }
                  }
                  ?>
                </div>
              </div>
            </div>
            <br>
            <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
              <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
            </button>
            <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_email_verification">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("Email Verification", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("Set the sender, subject and template of the email that carries the verification code.", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-5">
                <div class="card">
                  <div class="card-body">
                    <div class="row justify-content-between save_email_settings ">
                      <p class="text-bold p-3"><?php esc_html_e("Config Email Settings to send Verification Codes", "peprodev-ups"); ?></p>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-email_expiration '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("Verification expire duration (in seconds)", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <input autocomplete="off" type="text" id="email_expiration" placeholder="<?php esc_html_e("Verification expire duration", "peprodev-ups"); ?>" dir="ltr" class='form-input single-required mr-2' name="email_expiration" value="<?php echo esc_attr($this->email_expiration); ?>" />
                        </div>
                      </div>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-verification_email_digits '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("Verification Code length", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <input autocomplete="off" type="text" id="verification_email_digits" placeholder="<?php esc_html_e("Verification Code length", "peprodev-ups"); ?>" dir="ltr" class='form-input single-required mr-2' name="verification_email_digits" value="<?php echo esc_attr($this->verification_email_digits); ?>" />
                        </div>
                      </div>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-verification_email_sender_name '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("Verification Email Sender name", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <input autocomplete="off" type="text" id="verification_email_sender_name" placeholder="<?php esc_html_e("Verification Email Sender name", "peprodev-ups"); ?>" dir="ltr" class='form-input single-required mr-2' name="verification_email_sender_name" value="<?php echo esc_attr($this->verification_email_sender_name); ?>" />
                        </div>
                      </div>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-verification_email_sender '>
                        <div class="col-lg-6 label">
                          <span><?php esc_html_e("Verification Email Sender address", "peprodev-ups"); ?></span>
                        </div>
                        <div class="col-lg-6">
                          <input autocomplete="off" type="text" id="verification_email_sender" title="<?php echo "e.g. Enter noreply to send mail from noreply@" . wp_parse_url(get_bloginfo('url'), PHP_URL_HOST); ?>" placeholder="<?php echo "e.g. Enter noreply to send mail from noreply@" . wp_parse_url(get_bloginfo('url'), PHP_URL_HOST); ?>" dir="ltr" class='form-input single-required mr-2' name="verification_email_sender" value="<?php echo esc_attr($this->verification_email_sender); ?>" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-7">
                <div class="card">
                  <div class="card-body">
                    <div class="row justify-content-between save_email_settings ">
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-verification_email_subject '>
                        <div class="col-lg-12">
                          <p class="text-bold"><?php esc_html_e("Verification Email Subject", "peprodev-ups"); ?></p>
                          <div class="pd-test-row">
                            <input autocomplete="off" type="text" id="verification_email_subject" placeholder="<?php echo esc_attr($this->get_default_mail_subject()); ?>" dir="auto" class='form-input' name="verification_email_subject" value="<?php echo esc_attr("" !== $this->verification_email_subject ? $this->verification_email_subject : $this->get_default_mail_subject()); ?>" />
                            <button type="button" id="verification_email_subject_reset" class="btn btn-info icn-btn" data-default="<?php echo esc_attr($this->get_default_mail_subject()); ?>"><i class="material-icons">restart_alt</i> <?php esc_html_e("Restore default", "peprodev-ups"); ?></button>
                          </div>
                          <p class="mt-1 mb-0"><small><?php esc_html_e("Subject tags:", "peprodev-ups"); ?> <?php foreach (array("[site_name]", "[OTP]", "[request_email]", "[first_name]", "[last_name]", "[display_name]", "[username]") as $subject_tag) echo "<copy>" . esc_html($subject_tag) . "</copy> "; ?></small></p>
                        </div>
                      </div>
                      <div class='col-lg-12 row justify-content-between align-items-center mb-3 field-opt-verification_email_template '>
                        <div class="col-lg-12">
                          <div class="pd-editor-head">
                            <p class="text-bold m-0"><?php esc_html_e("Verification Email Template", "peprodev-ups"); ?></p>
                            <div class="pd-editor-tabs" role="tablist">
                              <button type="button" role="tab" class="active" aria-selected="true" data-view="code"><?php echo esc_html_x("Code", "email-editor", "peprodev-ups"); ?></button>
                              <button type="button" role="tab" aria-selected="false" data-view="preview"><?php echo esc_html_x("Preview", "email-editor", "peprodev-ups"); ?></button>
                            </div>
                          </div>
                          <div class="pd-editor-view" data-view="code">
                            <textarea class="codeditor" id="verification_email_template_editor" autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80"><?php echo esc_textarea($this->verification_email_template); ?></textarea>
                          </div>
                          <div class="pd-editor-view hide" data-view="preview">
                            <p class="small mb-2 pd-preview-subject" dir="auto"></p>
                            <iframe id="verification_email_preview" sandbox="" title="<?php echo esc_attr_x("Preview", "email-editor", "peprodev-ups"); ?>"></iframe>
                            <p class="small text-muted mt-2 mb-0"><?php echo esc_html_x("Preview with a sample code and your own account data, unsaved changes included.", "email-editor", "peprodev-ups"); ?></p>
                          </div>
                          <textarea class="codeditor" id="verification_email_template" autocomplete="off" name="verification_email_template" spellcheck="false" dir="ltr" rows="8" cols="80" style="display:none !important;"><?php echo esc_textarea($this->verification_email_template); ?></textarea>
                          <p class="text-bold"><?php esc_html_e("Available tags: ", "peprodev-ups"); ?></p>
                          <?php
                          $tags = (array) apply_filters("pepro_reglogin_verification_email_replacements", array(
                            "[OTP]",
                            "[request_email]",
                            "[username]",
                            "[first_name]",
                            "[last_name]",
                            "[display_name]",
                            "[user_email]",
                            "[site_name]",
                            "[site_logo]",
                            "[expire_minutes]",
                            "[year]"
                          ));
                          foreach ($tags as $key) {
                            echo "<copy>$key</copy> ";
                          }
                          ?>
                        </div>
                      </div>
                    </div>
                    <?php /* kept outside .save_email_settings so these controls are not collected by Save Settings */ ?>
                    <div class="verification-email-tools">
                      <p class="mb-2">
                        <button type="button" id="verification_email_template_reset" class="btn btn-secondary icn-btn"><i class="material-icons">restart_alt</i> <?php esc_html_e("Reset to default", "peprodev-ups"); ?></button>
                      </p>
                      <p class="pt-2 mb-2"><strong><?php esc_html_e("Send test email", "peprodev-ups"); ?></strong> <span>(<?php esc_html_e("uses the current editor content with a sample code, unsaved changes included", "peprodev-ups"); ?>)</span></p>
                      <div class="pd-test-row">
                        <input id="verification_email_test_to" type="email" dir="ltr" autocomplete="off" class="form-input" placeholder="<?php esc_attr_e("Test email address", "peprodev-ups"); ?>" value="<?php echo esc_attr(wp_get_current_user()->user_email); ?>" />
                        <button type="button" id="verification_email_test_send" class="btn btn-success btn-primary icn-btn"><i class="material-icons">send</i> <?php esc_html_e("Send test email", "peprodev-ups"); ?></button>
                      </div>
                      <div id="verification_email_test_result" class="mt-2" role="status" aria-live="polite"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <br>
            <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
              <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
            </button>
            <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_wp_login">
        <div class="row">
          <div class="col-lg-6">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title"><?php echo esc_html_x("WordPress Built-in Login", "login-section", "peprodev-ups"); ?></h4>
                <p class="card-category"><?php echo esc_html_x("You can control WordPress Built-in login screen appearance from here.", "login-section", "peprodev-ups"); ?></p>
              </div>
              <div class="card-body table-responsive">
                <table class="table pepcappearance pd-settings-table">
                  <tbody>
                    <tr class="pd-section"><th colspan="2"><span><?php echo esc_html_x("Appearance", "login-section", "peprodev-ups"); ?></span><small><?php echo esc_html_x("Theme of the wp-login.php screen.", "login-section", "peprodev-ups"); ?></small></th></tr>
                    <tr>
                      <td><?php echo esc_html_x("Login Theme", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <select id="login-section-style">
                          <?php echo $styles; ?>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Use only the theme styles", "login-section", "peprodev-ups"); ?><small class="pd-help"><?php echo esc_html_x("On: WordPress' own login styles are removed and only the theme is used. Off: the theme is loaded on top of them.", "login-section", "peprodev-ups"); ?></small></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Only the theme", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("Theme + WordPress styles", "login-section", "peprodev-ups"); ?>' data-on='invert_colors_off' data-off='invert_colors' data-checked='<?php echo esc_attr($this->read("login_use_wp_core", "false") === "true" ? "true" : "false"); ?>' id="login-section-style-force"></a>
                      </td>
                    </tr>
                    <tr class="pd-section"><th colspan="2"><span><?php echo esc_html_x("Logo", "login-section", "peprodev-ups"); ?></span><small><?php echo esc_html_x("Logo above the login form, its size, link and hover text.", "login-section", "peprodev-ups"); ?></small></th></tr>
                    <tr>
                      <td><?php echo esc_html_x("Show Logo", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show it", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide it", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-togglel='[showonlogoshow]' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_showlogo", "false") === "true" ? "true" : "false"); ?>' id="login-section-show-logo"></a>
                      </td>
                    </tr>
                    <tr showonlogoshow="true">
                      <td><?php echo esc_html_x("Logo Image", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <input type="hidden" data-id="<?php echo esc_attr($this->read("login_logo_id", "")); ?>" id="login-section-logo" value="<?php echo esc_attr($this->read("login_logo", "")); ?>" class="form-control primary" placeholder="<?php echo esc_html_x("Logo URL", "login-section", "peprodev-ups"); ?>" />
                        <div class="flex">
                          <img style="border-radius: 5px;<?php echo "" === $this->read("login_logo", "") ? " display:none;" : ""; ?>" src="<?php echo esc_attr($this->read("login_logo", "")); ?>" id="profile-img" width="86px" />
                          <button type="button" style="padding: 12px; display: block;" class="btn btn-primary mediapicker icn-btn mr-4 ml-4" data-ref="#login-section-logo" data-ref4="#profile-img" data-title="<?php echo esc_html_x("Select Custom Image", "login-section", "peprodev-ups"); ?>"><i class='material-icons'>cloud_upload</i> <?php echo esc_html_x("Select or Upload Custom Image", "login-section", "peprodev-ups"); ?></button>
                          <button type="button" style="padding: 12px; display: block;" class="btn btn-danger mediaremover icn-btn" data-ref="#login-section-logo" data-ref4="#profile-img"><i class='material-icons'>delete</i> <?php echo esc_html_x("Remove", "login-section", "peprodev-ups"); ?></button>
                        </div>
                      </td>
                    </tr>
                    <tr showonlogoshow="true">
                      <td><?php echo esc_html_x("Logo Dimensions", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <div class="flex">
                          <input type="text" id="login-section-logo-w" title="<?php echo esc_html_x("Logo Width (e.g. 84px)", "login-section", "peprodev-ups"); ?>" value="<?php echo esc_attr($this->read("login_logo_w", "84px")); ?>" class="text-center form-input" placeholder="<?php echo esc_html_x("Logo Width (e.g. 84px)", "login-section", "peprodev-ups"); ?>" />
                          &times;
                          <input type="text" id="login-section-logo-h" title="<?php echo esc_html_x("Logo Height (e.g. 84px)", "login-section", "peprodev-ups"); ?>" value="<?php echo esc_attr($this->read("login_logo_h", "84px")); ?>" class="text-center form-input" placeholder="<?php echo esc_html_x("Logo Height (e.g. 84px)", "login-section", "peprodev-ups"); ?>" />
                        </div>
                      </td>
                    </tr>
                    <tr showonlogoshow="true">
                      <td><?php echo esc_html_x("Logo Href", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <input type="text" id="login-section-logohref" value="<?php echo esc_attr($this->read("login_logo_href", home_url())); ?>" class="form-input" placeholder="<?php echo esc_html_x("Login slug", "login-section", "peprodev-ups"); ?>" />
                      </td>
                    </tr>
                    <tr showonlogoshow="true">
                      <td><?php echo esc_html_x("Logo Title", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <input type="text" id="login-section-logotitle" value="<?php echo esc_attr($this->read("login_logo_title", get_bloginfo('name'))); ?>" class="form-input" placeholder="<?php echo esc_html_x("Login slug", "login-section", "peprodev-ups"); ?>" />
                      </td>
                    </tr>
                    <tr class="pd-section"><th colspan="2"><span><?php echo esc_html_x("Form elements", "login-section", "peprodev-ups"); ?></span><small><?php echo esc_html_x("Links and options shown with the login form.", "login-section", "peprodev-ups"); ?></small></th></tr>
                    <tr>
                      <td><?php echo esc_html_x("'Remeber Me' Checkbox", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show it", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide it", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_rmc", "true") === "true" ? "true" : "false"); ?>' id="login-section-rmc"></a>
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Back to Blog Link", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show it", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide it", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_b2b", "true") === "true" ? "true" : "false"); ?>' id="login-section-b2b"></a>
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Privacy Link", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show it", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide it", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_privacy", "true") === "true" ? "true" : "false"); ?>' id="login-section-privacy"></a>
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Show Password Button", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show it", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide it", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_spb", "true") === "true" ? "true" : "false"); ?>' id="login-section-spb"></a>
                      </td>
                    </tr>
                    <tr class="pd-section"><th colspan="2"><span><?php echo esc_html_x("Background", "login-section", "peprodev-ups"); ?></span><small><?php echo esc_html_x("Replace the theme background with a color, gradient, image or video.", "login-section", "peprodev-ups"); ?></small></th></tr>
                    <tr>
                      <td><?php echo esc_html_x("Force Background?", "login-section", "peprodev-ups"); ?><small class="pd-help"><?php echo esc_html_x("Off: the background of the login theme is used.", "login-section", "peprodev-ups"); ?></small></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Apply My Setting for Background", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Use Default Login Theme's Background setting", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-togglel='[onlyforcedbg]' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_forcebg", "false") === "true" ? "true" : "false"); ?>' id="login-section-forcebg"></a>
                      </td>
                    </tr>
                    <tr onlyforcedbg="true">
                      <td><?php echo esc_html_x("Background Type", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <select id="login-section-bgtype" class="filteritem" data-filter='showfilteredbybgtype'>
                          <?php echo "<option filter-item='solid'" . selected($this->read("login_bgtype", "color"), "color", false) . " value='color'>" . esc_html_x("Solid Color", "login-section", "peprodev-ups") . "</option>"; ?>
                          <?php echo "<option filter-item='gradient'" . selected($this->read("login_bgtype", "color"), "gradient", false) . " value='gradient'>" . esc_html_x("Gradient Color", "login-section", "peprodev-ups") . "</option>"; ?>
                          <?php echo "<option filter-item='image'" . selected($this->read("login_bgtype", "color"), "image", false) . " value='image'>" . esc_html_x("Image", "login-section", "peprodev-ups") . "</option>"; ?>
                          <?php echo "<option filter-item='video'" . selected($this->read("login_bgtype", "color"), "video", false) . " value='video'>" . esc_html_x("Video", "login-section", "peprodev-ups") . "</option>"; ?>
                        </select>
                        <div showfilteredbybgtype="solid">
                          <input type="text" colorpicker="true" data-alpha="true" id="login-section-bg-solid" value="<?php echo esc_attr($this->read("login_bg_solid", "white")); ?>" class="form-control primary" placeholder="<?php echo esc_html_x("Background Solid Color", "login-section", "peprodev-ups"); ?>" />
                        </div>
                        <div showfilteredbybgtype="gradient">
                          <input type="text" autocomplete="off" data-alpha="true" colorpicker="true" id="login-section-bg-gradient1" value="<?php echo esc_attr($this->read("login_bg_gradient1", "#6a11cb")); ?>" class="form-control primary" placeholder="<?php echo esc_html_x("Background Solid Color", "login-section", "peprodev-ups"); ?>" />
                          <input type="text" autocomplete="off" data-alpha="true" colorpicker="true" id="login-section-bg-gradient2" value="<?php echo esc_attr($this->read("login_bg_gradient2", "#2575fc")); ?>" class="form-control primary float-right" placeholder="<?php echo esc_html_x("Background Solid Color", "login-section", "peprodev-ups"); ?>" />
                          <div style="margin: 1rem 0 0 0;" class="text-center">👇 <info><?php echo esc_html_x("Linear Gradient direction or Angels", "login-section", "peprodev-ups"); ?></info> 👇</div>
                          <input type="text" id="login-section-bg-gradient3" value="<?php echo esc_attr($this->read("login_bg_gradient3", "to left")); ?>" class="form-control primary" title="<?php echo esc_attr(sprintf(_x("Linear Gradient direction or Angels (and extra color steps)%sExamples: to left | to top | 65deg | 90deg, blue, green, rgba(203, 24, 201, 0.86), #13c253", "login-section", "peprodev-ups"), PHP_EOL)); ?>" placeholder="<?php echo esc_html_x("e.g. to left | to top | 65deg | 90deg, blue, green, rgba(203, 24, 201, 0.86), #13c253", "login-section", "peprodev-ups"); ?>" />
                        </div>
                        <div showfilteredbybgtype="image">
                          <input type="hidden" data-id="<?php echo esc_attr($this->read("login_bg_img_id", "")); ?>" id="login-section-bg-img" value="<?php echo esc_attr($this->read("login_bg_img", "")); ?>" class="form-control primary" />
                          <div class="flex">
                            <img style="border-radius: 5px;" src="<?php echo esc_attr($this->read("login_bg_img", "")); ?>" id="login-section-bg-img-preview" width="86px" />
                            <button type="button" style="padding: 12px; display: block;" class="btn btn-primary mediapicker icn-btn mr-4 ml-4" data-ref="#login-section-bg-img" data-ref4="#login-section-bg-img-preview" data-title="<?php echo esc_html_x("Select Custom Background Image", "login-section", "peprodev-ups"); ?>"><i class='material-icons'>cloud_upload</i> <?php echo esc_html_x("Select or Upload Background Image", "login-section", "peprodev-ups"); ?></button>
                          </div>
                        </div>
                        <div showfilteredbybgtype="video">
                          <input type="hidden" data-id="<?php echo esc_attr($this->read("login_bg_video_id", "")); ?>" id="login-section-bg-video" value="<?php echo esc_attr($this->read("login_bg_video", "")); ?>" class="form-control primary" />
                          <div class="flex">
                            <video width="200" controls>
                              <source style="border-radius: 5px;" id="login-section-bg-video-preview" src="<?php echo esc_attr($this->read("login_bg_video", "")); ?>" type="video/mp4" />
                              Your browser does not support HTML5 video.
                            </video>
                            <button type="button" style="padding: 12px; display: block;" class="btn btn-primary mediapicker icn-btn mr-4 ml-4" data-picktype="video/mp4" data-ref="#login-section-bg-video" data-ref4="#login-section-bg-video-preview" data-title="<?php echo esc_html_x("Select Custom Background Video", "login-section", "peprodev-ups"); ?>"><i class='material-icons'>cloud_upload</i> <?php echo esc_html_x("Upload Video", "login-section", "peprodev-ups"); ?></button>
                          </div>
                          <div class="flex margin-top">
                            <a class='mr-2 ml-2 btncheckbox' data-text-on='<?php echo esc_html_x("Autoplay: ON", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("Autoplay: OFF", "login-section", "peprodev-ups"); ?>' data-on='play_circle_outline' data-off='pause_circle_outline' data-checked='<?php echo esc_attr($this->read("login_bg_video_autoplay", "true") === "true" ? "true" : "false"); ?>' id="login-section-bg-video-autoplay"></a>
                            <a class='mr-2 ml-2 btncheckbox' data-text-on='<?php echo esc_html_x("Muted", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("Sound", "login-section", "peprodev-ups"); ?>' data-on='volume_off' data-off='volume_up' data-checked='<?php echo esc_attr($this->read("login_bg_video_muted", "true") === "true" ? "true" : "false"); ?>' id="login-section-bg-video-muted"></a>
                            <a class='mr-2 ml-2 btncheckbox' data-text-on='<?php echo esc_html_x("Loop: ON", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("Loop: OFF", "login-section", "peprodev-ups"); ?>' data-on='sync' data-off='sync_disabled' data-checked='<?php echo esc_attr($this->read("login_bg_video_loop", "true") === "true" ? "true" : "false"); ?>' id="login-section-bg-video-loop"></a>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <br>
                <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
                  <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
                </button>
                <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card">
              <div class="card-header card-header-primary">
                <h4 class="card-title"><?php echo esc_html_x("Security & Permalinks", "login-section", "peprodev-ups"); ?></h4>
                <p class="card-category"><?php echo esc_html_x("You can control WordPress Built-in Login screen permalinks from here", "login-section", "peprodev-ups"); ?></p>
              </div>
              <div class="card-body table-responsive">
                <div class="mt-2 mb-4">
                  <label class="row w-100 align-items-center m-0 mb-2" for="login-section-active">
                    <input autocomplete="off" type="checkbox" <?php checked($this->read("activesecurity", ""), "yes", true); ?> class="form-checkbox iostoggle single-required mr-2 login-section-active" id="login-section-active" name="login-section-active" value="yes">
                    <?php echo esc_html_x("Activate Permalink section?", "login-section", "peprodev-ups"); ?>
                  </label>
                </div>
                <div id="alert-primary">
                  <div class="alert alert-success alert-dismissible fade show" role="alert"> <?php printf(_x('%1$s Your login page is: %2$s. Bookmark this page!', "login-section", "peprodev-ups"), "<strong>" . _x("Attention!", "login-section", "peprodev-ups") . "</strong>", "<strong><u><a href='" . wp_login_url() . "' target='_blank'>" . untrailingslashit(wp_login_url()) . "</a></u></strong>"); ?></div>
                </div>
                <table class="table pepcappearance pd-settings-table activesecurity-table">
                  <tbody>
                    <tr>
                      <td><?php echo esc_html_x("Login Base Slug", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <input type="text" id="login-section-loginslug" value="<?php echo esc_attr(get_option("whl_page", "login")); ?>" class="form-control primary" placeholder="<?php echo esc_html_x("Login slug", "login-section", "peprodev-ups"); ?>" />
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Redirect Slug", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <input type="text" id="login-section-redirectslug" value="<?php echo esc_attr(get_option("whl_redirect_admin", "403")); ?>" class="form-control primary" placeholder="<?php echo esc_html_x("Redirect slug", "login-section", "peprodev-ups"); ?>" />
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Shake Effect", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Keep it", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Remove it", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_shake", "true") === "true" ? "true" : "false"); ?>' id="login-section-shake"></a>
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Login Errors", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show them", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide them", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_error", "true") === "true" ? "true" : "false"); ?>' id="login-section-error"></a>
                      </td>
                    </tr>
                    <tr>
                      <td><?php echo esc_html_x("Login Messages", "login-section", "peprodev-ups"); ?></td>
                      <td>
                        <a class='btncheckbox' data-text-on='<?php echo esc_html_x("Yes, Show them", "login-section", "peprodev-ups"); ?>' data-text-off='<?php echo esc_html_x("No, Hide them", "login-section", "peprodev-ups"); ?>' data-on='visibility' data-off='visibility_off' data-checked='<?php echo esc_attr($this->read("login_msg", "true") === "true" ? "true" : "false"); ?>' id="login-section-msg"></a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php do_action("pepro_reglogin_settings_tabs_content"); ?>
      <div class="tab-pane" id="tab_advanced">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("Custom Codes", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("Add extra CSS or Custom Heading/Footer (supports shortcodes)", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body table-responsive">

            <div class="row">
              <div class="col-lg-6">
                <p class="text-bold"><?php echo esc_html_x("Login/Register Heading Content (html, shortcode)", "login-section", "peprodev-ups"); ?></p>
                <textarea autocomplete="off" name="headerhtml" spellcheck="false" dir="ltr" rows="8" cols="80" style="display:none !important;" id="headerhtml"><?php echo stripslashes($this->read("login_header_html", "")); ?></textarea>
                <textarea autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80" id="headerhtml_editor"><?php echo stripslashes($this->read("headerhtml", "")); ?></textarea>
              </div>
              <div class="col-lg-6">
                <p class="text-bold"><?php echo esc_html_x("Login/Register Footer Content (html, shortcode)", "login-section", "peprodev-ups"); ?></p>
                <textarea autocomplete="off" name="footerhtml" spellcheck="false" dir="ltr" rows="8" cols="80" style="display:none !important;" id="footerhtml"><?php echo stripslashes($this->read("login_footer_html", "")); ?></textarea>
                <textarea autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80" id="footerhtml_editor"><?php echo stripslashes($this->read("footerhtml", "")); ?></textarea>
              </div>
              <div class="col-12">
                <p class="text-bold"><?php echo esc_html_x("Login/Register Custom CSS Codes", "login-section", "peprodev-ups"); ?></p>
                <textarea autocomplete="off" name="customcss" spellcheck="false" dir="ltr" rows="8" cols="80" id="customcss" style="display:none !important;"><?php echo stripslashes($this->read("login_custom_css", "")); ?></textarea>
                <textarea autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80" id="customcss_editor"><?php echo stripslashes($this->read("login_custom_css", "")); ?></textarea>
              </div>
            </div>

            <br>
            <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
              <i class='material-icons'>save</i> <?php echo esc_html_x("Save Settings", "login-section", "peprodev-ups"); ?>
            </button>
            <?php echo PeproDevUPS_WPML::admin_link_html(); ?>
          </div>
        </div>
      </div>
      <div class="tab-pane" id="tab_migrate">
        <div class="card">
          <div class="card-header card-header-primary">
            <h4 class="card-title"><?php echo esc_html_x("Import/Export", "login-section", "peprodev-ups"); ?></h4>
            <p class="card-category"><?php echo esc_html_x("Sync settings between your sites or make a backup for future", "login-section", "peprodev-ups"); ?></p>
          </div>
          <div class="card-body table-responsive">
            <div class="row">
              <div class="col-lg-6 register-fields-import-export">
                <p class="text-bold"><?php esc_html_e("Import/Export Registeration-Additional fields as JSON data", "peprodev-ups"); ?></p>
                <textarea class="codeditor" id="register_fileds_editor" autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80"></textarea>
                <textarea class="codeditor" id="register_fileds" autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80" style="display:none !important;"><?php echo wp_unslash($this->read("fileds_register")); ?></textarea>
              </div>
              <div class="col-lg-6 redirection-fields-import-export">
                <p class="text-bold"><?php esc_html_e("Import/Export Redirection-rules as JSON data", "peprodev-ups"); ?></p>
                <textarea class="codeditor" id="redirection_fileds_editor" autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80"></textarea>
                <textarea class="codeditor" id="redirection_fileds" autocomplete="off" spellcheck="false" dir="ltr" rows="8" cols="80" style="display:none !important;"><?php echo wp_unslash($this->read("fileds_redirect")); ?></textarea>
              </div>
            </div>

            <br>
            <button class="login-section-save btn btn-success btn-primary icn-btn btn-wide" integrity="<?php echo esc_attr(wp_create_nonce('peprocorenounce')); ?>" wparam="loginregister" lparam="savelogin" dparam="" fn="">
              <i class='material-icons'>save</i> <?php echo esc_html_x("Import (Overwrite) Settings", "login-section", "peprodev-ups"); ?>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>