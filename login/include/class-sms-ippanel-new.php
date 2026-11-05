<?php
/*
 * IPPanel NEW SMS gateway.
 *
 * Uses the IPPanel Edge API (https://edge.ippanel.com/v1, docs: https://docs.ippanel.com)
 * with an access key from User Panel > Developers > Access Keys: pattern sending for OTP
 * codes, web service sending for free text, and admin helpers to list the patterns and
 * sender numbers, show the credit and create an OTP pattern.
 *
 * Gateway id "ippanel_new". The older "FarazSMS" / "FarazSMSPattern" gateways
 * (class-sms-faraz.php) talk to the legacy ippanel.com API and keep their ids.
 */

namespace PeproDev\PeproCore\RegLogin;

defined("ABSPATH") or die("PeproDev Ultimate Profile Solutions :: Unauthorized Access! (https://pepro.dev/)");

final class PeproSMS_IPPanelNew_Gateway extends PeproSMS_Gateway_Base {
  protected $api_base = "https://edge.ippanel.com/v1";

  public function __construct() {
    parent::__construct();
    add_action("wp_ajax_pepro_ippanel_new", array($this, "ajax_handler"));
  }
  public function sms_verification_gateways($gateways = array()) {
    $gateways["ippanel_new"] = array(
      "name"       => _x("IPPanel NEW", "gateway", "peprodev-ups"),
      "fn_send"    => array($this, "send"),
      "fn_setting" => array($this, "setting"),
    );
    return $gateways;
  }
  public function save_text_fields($prev = array()) {
    return array_merge((array) $prev, array("ippanel_new_api_key", "ippanel_new_sender", "ippanel_new_send_mode", "ippanel_new_pattern_code", "ippanel_new_pattern_var"));
  }
  public function save_textarea_fields($prev = array()) {
    $prev[] = "ippanel_new_message";
    return $prev;
  }
  public function wpml_strings($strings = array()) {
    $strings["sms: ippanel_new message"] = $this->read_text("ippanel_new_message");
    return $strings;
  }
  /**
   * One IPPanel Edge API call. Every reply carries a "meta" object whose "status" is true on success.
   * @return array|\WP_Error decoded JSON
   */
  protected function api($path, $method = "GET", $body = null, $api_key = "") {
    $args = array(
      "method"  => $method,
      "timeout" => 20,
      "redirection" => 0,
      "headers" => array(
        "Accept"        => "application/json",
        "Content-Type"  => "application/json",
        "Authorization" => (string) $api_key,
      ),
    );
    if (null !== $body && "GET" !== $method) $args["body"] = wp_json_encode($body);
    $response = wp_remote_request($this->api_base . $path, $args);
    if (is_wp_error($response)) return $response;
    $code = (int) wp_remote_retrieve_response_code($response);
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($data) || !isset($data["meta"]) || !is_array($data["meta"])) {
      /* translators: %s: HTTP status code. */
      return new \WP_Error("ippanel_new_bad_response", sprintf(__("Invalid response from IPPanel (HTTP %s).", "peprodev-ups"), $code));
    }
    if ($code >= 400 || empty($data["meta"]["status"])) {
      $msg = $this->error_text($data["meta"]);
      /* translators: %s: HTTP status code. */
      return new \WP_Error("ippanel_new_failed", "" !== $msg ? $msg : sprintf(__("IPPanel request failed (HTTP %s).", "peprodev-ups"), $code));
    }
    return $data;
  }
  /**
   * Error reason of a reply: "meta.errors" (field => messages) when it has any, otherwise "meta.message".
   */
  protected function error_text($meta) {
    $parts = array();
    if (!empty($meta["errors"]) && is_array($meta["errors"])) {
      array_walk_recursive($meta["errors"], function ($v) use (&$parts) { if (is_scalar($v) && "" !== trim((string) $v)) $parts[] = trim((string) $v); });
    }
    if (empty($parts) && isset($meta["message"]) && is_scalar($meta["message"])) $parts[] = trim((string) $meta["message"]);
    return implode(" ", array_unique($parts));
  }
  /**
   * OTP sending method: "pattern" (default) or "simple" (normal SMS with the message text).
   */
  protected function send_mode() {
    return "simple" === $this->read("ippanel_new_send_mode", "") ? "simple" : "pattern";
  }
  /**
   * Latin digits of a number typed with Persian or Arabic digits.
   */
  protected function latin_digits($number) {
    return str_replace(array("۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹", "٠", "١", "٢", "٣", "٤", "٥", "٦", "٧", "٨", "٩"), array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "0", "1", "2", "3", "4", "5", "6", "7", "8", "9"), (string) $number);
  }
  /**
   * Sender line in E.164, which the API requires: 3000505, 983000505 and +983000505 all give +983000505.
   */
  protected function sender() {
    $raw  = trim($this->latin_digits($this->read("ippanel_new_sender")));
    $line = preg_replace('/\D+/', '', $raw);
    if ("" === $line) return "";
    if ("+" === $raw[0]) return "+" . $line;
    if (0 === strpos($line, "00")) return "+" . substr($line, 2);
    if (0 === strpos($line, "98") && strlen($line) >= 9) return "+" . $line;
    return "+98" . ltrim($line, "0");
  }
  /**
   * Recipients in E.164: local Iranian numbers get +98, any other number keeps its country code.
   * @return string[]
   */
  protected function e164_recipients($numbers) {
    $list = is_array($numbers) ? $numbers : explode(",", (string) $numbers);
    $out  = array();
    foreach ($this->recipients(array_map(array($this, "latin_digits"), $list)) as $number) {
      $number = 0 === strpos($number, "00") ? substr($number, 2) : $number;
      $out[]  = "+" . (preg_match('/^09\d{9}$/', $number) ? "98" . substr($number, 1) : $number);
    }
    return array_values(array_unique($out));
  }
  /**
   * Send an OTP (pattern, or the message template in normal SMS mode) or a free text.
   */
  public function send($numbers = "", $message = "", $otp_code = 0) {
    $api_key = trim((string) $this->read("ippanel_new_api_key"));
    if ("" === $api_key) return $this->fail(__("IPPanel access key is not configured.", "peprodev-ups"));
    $recipients = $this->e164_recipients($numbers);
    if (empty($recipients)) return $this->fail(__("No valid mobile number.", "peprodev-ups"));
    $sender = $this->sender();
    if ("" === $sender) return $this->fail(__("IPPanel sender number is not configured.", "peprodev-ups"));
    $is_otp = !empty($otp_code);

    if ($is_otp && "pattern" === $this->send_mode()) {
      $pattern = trim((string) $this->read("ippanel_new_pattern_code"));
      if ("" === $pattern) return $this->fail(__("IPPanel pattern code is not set. Choose a pattern or switch the sending method to normal SMS.", "peprodev-ups"));
      $var = trim((string) $this->read("ippanel_new_pattern_var", "code"));
      $var = "" !== $var ? $var : "code";
      // the pattern endpoint takes a single recipient per request
      foreach ($recipients as $recipient) {
        $result = $this->api("/api/send", "POST", array(
          "sending_type" => "pattern",
          "from_number"  => $sender,
          "code"         => $pattern,
          "recipients"   => array($recipient),
          "params"       => array($var => (string) $otp_code),
        ), $api_key);
        if (is_wp_error($result)) return $this->fail($result->get_error_message());
      }
      return true;
    }

    $text   = $is_otp ? $this->otp_message(\PeproDevUPS_WPML::translate("sms: ippanel_new message", $this->read_text("ippanel_new_message")), $otp_code) : (string) $message;
    $result = $this->api("/api/send", "POST", array(
      "sending_type" => "webservice",
      "from_number"  => $sender,
      "message"      => $text,
      "params"       => array("recipients" => $recipients),
    ), $api_key);
    if (is_wp_error($result)) return $this->fail($result->get_error_message());
    return true;
  }
  /**
   * Admin helpers: patterns, sender numbers, credit, create an OTP pattern.
   * Uses the access key typed in the (maybe unsaved) settings field, else the saved one.
   */
  public function ajax_handler() {
    check_ajax_referer("pepro_ippanel_new", "integrity");
    if (!current_user_can("manage_options")) {
      wp_send_json_error(array("msg" => __("Unauthorized access is prohibited.", "peprodev-ups")));
    }
    $api_key = isset($_POST["api_key"]) ? trim(sanitize_text_field(wp_unslash($_POST["api_key"]))) : "";
    if ("" === $api_key) $api_key = trim((string) $this->read("ippanel_new_api_key"));
    if ("" === $api_key) wp_send_json_error(array("msg" => __("Enter the IPPanel access key first.", "peprodev-ups")));
    $do = isset($_POST["do"]) ? sanitize_key(wp_unslash($_POST["do"])) : "";
    switch ($do) {
      case "patterns":
        $resp = $this->api("/api/patterns?page=1&per_page=100", "GET", null, $api_key);
        if (is_wp_error($resp)) wp_send_json_error(array("msg" => $resp->get_error_message()));
        $list = array();
        foreach (isset($resp["data"]) && is_array($resp["data"]) ? $resp["data"] : array() as $row) {
          if (!is_array($row) || empty($row["pattern_code"]) || !is_scalar($row["pattern_code"])) continue;
          if (isset($row["pattern_status"]) && "active" !== $row["pattern_status"]) continue; // rejected or waiting for review
          $vars = array();
          foreach (isset($row["variable"]) && is_array($row["variable"]) ? $row["variable"] : array() as $variable) {
            if (is_array($variable) && isset($variable["name"]) && is_scalar($variable["name"])) $vars[] = (string) $variable["name"];
          }
          $title = "";
          foreach (array("title", "pattern_description", "pattern_message") as $key) {
            if (!empty($row[$key]) && is_scalar($row[$key])) { $title = (string) $row[$key]; break; }
          }
          $list[] = array("code" => (string) $row["pattern_code"], "description" => $title, "vars" => $vars);
        }
        wp_send_json_success(array("patterns" => $list));
        break;
      case "numbers":
        $resp = $this->api("/api/number/numbers?page=1&per_page=100", "GET", null, $api_key);
        if (is_wp_error($resp)) wp_send_json_error(array("msg" => $resp->get_error_message()));
        $list = array();
        foreach (isset($resp["data"]) && is_array($resp["data"]) ? $resp["data"] : array() as $row) {
          if (!is_array($row) || empty($row["number"]) || !is_scalar($row["number"])) continue;
          $list[] = array("number" => (string) $row["number"], "alias" => isset($row["alias"]) && is_scalar($row["alias"]) ? (string) $row["alias"] : "");
        }
        wp_send_json_success(array("numbers" => $list));
        break;
      case "balance":
        $resp = $this->api("/api/payment/credit/mine", "GET", null, $api_key);
        if (is_wp_error($resp)) wp_send_json_error(array("msg" => $resp->get_error_message()));
        $credit = isset($resp["data"]["credit"]) ? (float) $resp["data"]["credit"] : 0;
        wp_send_json_success(array("amount" => number_format_i18n(floor($credit))));
        break;
      case "create_pattern":
        $text = isset($_POST["text"]) ? trim(sanitize_textarea_field(wp_unslash($_POST["text"]))) : "";
        if ("" === $text) wp_send_json_error(array("msg" => __("The pattern text is empty.", "peprodev-ups")));
        if (false === strpos($text, "%code%")) wp_send_json_error(array("msg" => __("The pattern text must contain %code%.", "peprodev-ups")));
        $site = wp_strip_all_tags(get_bloginfo("name"));
        $resp = $this->api("/api/patterns/normal", "POST", array(
          "title"       => sprintf("OTP %s", $site),
          "description" => sprintf("OTP %s", $site),
          "is_share"    => false,
          "message"     => $text,
          "website"     => home_url(),
          // a string keeps the leading zero of a code
          "variable"    => array(array("name" => "code", "type" => "string")),
        ), $api_key);
        if (is_wp_error($resp)) wp_send_json_error(array("msg" => $resp->get_error_message()));
        wp_send_json_success(array(
          "code" => isset($resp["data"]["pattern_code"]) && is_scalar($resp["data"]["pattern_code"]) ? (string) $resp["data"]["pattern_code"] : "",
          "msg"  => __("Pattern created. It may need approval by IPPanel before use.", "peprodev-ups"),
        ));
        break;
      default:
        wp_send_json_error(array("msg" => __("Incorrect Data Supplied.", "peprodev-ups")));
    }
  }
  public function setting() {
    $api_key  = (string) $this->read("ippanel_new_api_key");
    $sender   = (string) $this->read("ippanel_new_sender");
    $mode     = $this->send_mode();
    $pattern  = (string) $this->read("ippanel_new_pattern_code");
    $var      = (string) $this->read("ippanel_new_pattern_var", "code");
    $message  = $this->read_text("ippanel_new_message");
    $template = sprintf("%s: %%code%%\n%s", __("Your verification code", "peprodev-ups"), wp_strip_all_tags(get_bloginfo("name")));
    $i18n     = array(
      "loading"  => __("Please wait ...", "peprodev-ups"),
      "fallback" => __("Could not load the patterns, enter the pattern code manually.", "peprodev-ups"),
      "none"     => __("- Select a pattern -", "peprodev-ups"),
    );
    ob_start();
    ?>
    <p class="font-weight-bold p-3"><?php esc_html_e("IPPanel NEW Setting", "peprodev-ups"); ?></p>
    <div id="ippanel-new-section" class="col-lg-12 p-0" data-ajax="<?php echo esc_url(admin_url("admin-ajax.php")); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce("pepro_ippanel_new")); ?>" data-i18n="<?php echo esc_attr(wp_json_encode($i18n)); ?>">
      <p class="pd-gw-section"><?php esc_html_e("Account", "peprodev-ups"); ?></p>
      <div class='col-lg-12 row justify-content-between mb-3 field-opt-ippanel_new_api_key'>
        <div class="col-lg-6 label"><span><?php esc_html_e("Access key (API key)", "peprodev-ups"); ?></span><br><small class="text-muted"><?php esc_html_e("Create it in your IPPanel user panel: Developers > Access Keys.", "peprodev-ups"); ?></small></div>
        <div class="col-lg-6"><input name="ippanel_new_api_key" id="ippanel_new_api_key" value="<?php echo esc_attr($api_key); ?>" dir="ltr" class='form-input single-required mr-2' autocomplete="new-password" type="password" /></div>
      </div>
      <div class='col-lg-12 row justify-content-between mb-3 field-opt-ippanel_new_sender'>
        <div class="col-lg-6 label"><span><?php esc_html_e("Sender number", "peprodev-ups"); ?></span></div>
        <div class="col-lg-6" id="ippanel-new-sender-wrap"><input name="ippanel_new_sender" id="ippanel_new_sender" value="<?php echo esc_attr($sender); ?>" dir="ltr" class='form-input single-required mr-2' autocomplete="off" type="text" placeholder="e.g. +983000505" /></div>
      </div>
      <div class='col-lg-12 row justify-content-between align-items-center mb-3'>
        <div class="col-lg-6 label"><span><?php esc_html_e("Account Balance", "peprodev-ups"); ?></span></div>
        <div class="col-lg-6">
          <div class="pd-balance">
            <span id="ippanel-new-balance" dir="auto">&mdash;</span>
            <button id="ippanel-new-reload" class="pd-icon-btn" type="button" title="<?php esc_attr_e("Reload", "peprodev-ups"); ?>" aria-label="<?php esc_attr_e("Reload", "peprodev-ups"); ?>"><span class="material-icons">refresh</span></button>
          </div>
        </div>
      </div>
      <p class="pd-gw-section"><?php esc_html_e("Sending the code", "peprodev-ups"); ?></p>
      <div class='col-lg-12 row justify-content-between mb-3 field-opt-ippanel_new_send_mode'>
        <div class="col-lg-6 label"><span><?php esc_html_e("Sending method of the code", "peprodev-ups"); ?></span><br><small class="text-muted"><?php esc_html_e("Pattern: a template approved in your IPPanel panel. Normal SMS: the message text below, sent from the sender number.", "peprodev-ups"); ?></small></div>
        <div class="col-lg-6">
          <select name="ippanel_new_send_mode" id="ippanel_new_send_mode" class='form-input single-required mr-2' autocomplete="off">
            <option value="pattern" <?php selected($mode, "pattern"); ?>><?php esc_html_e("Pattern (template)", "peprodev-ups"); ?></option>
            <option value="simple" <?php selected($mode, "simple"); ?>><?php esc_html_e("Normal SMS (message text)", "peprodev-ups"); ?></option>
          </select>
        </div>
      </div>
      <div class="ippanel-new-mode" data-mode="pattern">
        <div class='col-lg-12 row justify-content-between mb-3 field-opt-ippanel_new_pattern_code'>
          <div class="col-lg-6 label"><span><?php esc_html_e("OTP pattern (template) code", "peprodev-ups"); ?></span><br><small class="text-muted"><?php esc_html_e("Enter the access key and click Reload to choose from your approved patterns.", "peprodev-ups"); ?></small></div>
          <div class="col-lg-6" id="ippanel-new-pattern-wrap"><input name="ippanel_new_pattern_code" id="ippanel_new_pattern_code" value="<?php echo esc_attr($pattern); ?>" dir="ltr" class='form-input single-required mr-2' autocomplete="off" type="text" /></div>
        </div>
        <div class='col-lg-12 row justify-content-between mb-3 field-opt-ippanel_new_pattern_var'>
          <div class="col-lg-6 label"><span><?php esc_html_e("Pattern variable of the code", "peprodev-ups"); ?></span></div>
          <div class="col-lg-6" id="ippanel-new-var-wrap"><input name="ippanel_new_pattern_var" id="ippanel_new_pattern_var" value="<?php echo esc_attr($var ? $var : "code"); ?>" dir="ltr" class='form-input single-required mr-2' autocomplete="off" type="text" /></div>
        </div>
        <p class="pd-gw-section mt-4"><?php esc_html_e("Create an OTP pattern", "peprodev-ups"); ?></p>
        <div class="pd-gw-tool">
          <p class="small text-muted mb-2"><?php esc_html_e("No pattern yet? Write the text here and send it to IPPanel. Use %code% for the code. New patterns are reviewed by IPPanel before they can be used; then choose it above.", "peprodev-ups"); ?></p>
          <textarea id="ippanel-new-newpattern" class="form-input mb-2" rows="3" aria-label="<?php esc_attr_e("Create an OTP pattern", "peprodev-ups"); ?>"><?php echo esc_textarea($template); ?></textarea>
          <button id="ippanel-new-create" class="btn btn-sm btn-success m-0" type="button"><?php esc_html_e("Create Pattern", "peprodev-ups"); ?></button>
        </div>
      </div>
      <div class="ippanel-new-mode" data-mode="simple">
        <div class='col-lg-12 row justify-content-between mb-3 field-opt-ippanel_new_message'>
          <div class="col-lg-6 label"><span><?php esc_html_e("Message containing [OTP]", "peprodev-ups"); ?></span><br><small class="text-muted"><?php esc_html_e("Sent as a normal SMS from the sender number; [OTP] is replaced with the code.", "peprodev-ups"); ?></small></div>
          <div class="col-lg-6"><textarea name="ippanel_new_message" autocomplete="off" class='form-input single-required mr-2' rows="3" placeholder="<?php echo esc_attr__("e.g: Your Code: [OTP]", "peprodev-ups"); ?>"><?php echo esc_textarea($message); ?></textarea></div>
        </div>
      </div>
    </div>
    <script type="text/javascript">
      (function ($) {
        $(function () {
          var $sec = $("#ippanel-new-section");
          if (!$sec.length || $sec.data("ready")) { return; }
          $sec.data("ready", 1);
          var i18n = $sec.data("i18n") || {}, patterns = [];
          function post(data, done, fail) {
            data.action = "pepro_ippanel_new"; data.integrity = $sec.data("nonce"); data.api_key = $("#ippanel_new_api_key").val() || "";
            $.post($sec.data("ajax"), data).done(function (r) {
              if (r && r.success) { done(r.data || {}); } else { fail(r && r.data && r.data.msg ? r.data.msg : "error"); }
            }).fail(function () { fail("network error"); });
          }
          function showMode() {
            var mode = $("#ippanel_new_send_mode").val();
            $sec.find(".ippanel-new-mode").each(function () { $(this).toggle($(this).data("mode") === mode); });
          }
          function renderVars(code) {
            var cur = $("[name=ippanel_new_pattern_var]").val() || "code";
            var p = patterns.filter(function (x) { return x.code === code; })[0];
            if (!p || !p.vars.length) { return; }
            var $s = $("<select class='form-input' dir='ltr' name='ippanel_new_pattern_var' id='ippanel_new_pattern_var'></select>");
            p.vars.forEach(function (v) { $("<option>").val(v).text(v).prop("selected", v === cur).appendTo($s); });
            $("#ippanel-new-var-wrap").empty().append($s);
          }
          function loadPatterns(select) {
            var cur = typeof select === "string" ? select : ($("[name=ippanel_new_pattern_code]").val() || "");
            post({ "do": "patterns" }, function (d) {
              patterns = d.patterns || [];
              if (!patterns.length) { return; }
              var $s = $("<select class='form-input' dir='ltr' name='ippanel_new_pattern_code' id='ippanel_new_pattern_code'></select>");
              $("<option value=''>").text(i18n.none || "-").appendTo($s);
              // code first, description isolated so mixed Persian/Latin text keeps its order
              patterns.forEach(function (p) { $("<option>").val(p.code).text(p.code + (p.description ? "  ·  ⁨" + p.description + "⁩" : "")).prop("selected", p.code === cur).appendTo($s); });
              if (cur && !$s.find("option").filter(function () { return this.value === cur; }).length) { $("<option>").val(cur).text(cur).prop("selected", true).appendTo($s); }
              $("#ippanel-new-pattern-wrap").empty().append($s);
              renderVars(cur);
            }, function (msg) {
              $("#ippanel-new-pattern-wrap small.ippanel-new-note").remove();
              $("#ippanel-new-pattern-wrap").append($("<small class='text-muted d-block ippanel-new-note'>").text((i18n.fallback || "") + " (" + msg + ")"));
            });
          }
          function loadNumbers() {
            var cur = $("[name=ippanel_new_sender]").val() || "";
            post({ "do": "numbers" }, function (d) {
              var list = d.numbers || [];
              if (!list.length) { return; }
              var $s = $("<select class='form-input' dir='ltr' name='ippanel_new_sender' id='ippanel_new_sender'></select>");
              list.forEach(function (n) { $("<option>").val(n.number).text(n.number + (n.alias ? "  ·  ⁨" + n.alias + "⁩" : "")).prop("selected", n.number === cur).appendTo($s); });
              if (cur && !$s.find("option").filter(function () { return this.value === cur; }).length) { $("<option>").val(cur).text(cur).prop("selected", true).prependTo($s); }
              $("#ippanel-new-sender-wrap").empty().append($s);
            }, function () {});
          }
          function loadBalance() {
            $("#ippanel-new-balance").text(i18n.loading || "...");
            post({ "do": "balance" }, function (d) { $("#ippanel-new-balance").text(d.amount); }, function (msg) { $("#ippanel-new-balance").text(msg); });
          }
          function loadAll() { loadPatterns(); loadNumbers(); loadBalance(); }
          $sec.on("change", "#ippanel_new_send_mode", showMode);
          $sec.on("change", "#ippanel_new_pattern_code", function () { renderVars($(this).val()); });
          $sec.on("click", "#ippanel-new-reload", function (e) { e.preventDefault(); loadAll(); });
          $sec.on("click", "#ippanel-new-create", function (e) {
            e.preventDefault();
            var $b = $(this).prop("disabled", true);
            post({ "do": "create_pattern", text: $("#ippanel-new-newpattern").val() }, function (d) {
              $b.prop("disabled", false); window.alert(d.msg || ""); loadPatterns(d.code || undefined);
            }, function (msg) { $b.prop("disabled", false); window.alert(msg); });
          });
          showMode();
          // only call the API when this gateway is the selected one and a key exists
          function autoload() { if ($("#sms_method").val() === "ippanel_new" && $("#ippanel_new_api_key").val()) { loadAll(); } }
          $(document).on("change", "#sms_method", autoload);
          autoload();
        });
      })(jQuery);
    </script>
    <?php
    return ob_get_clean();
  }
}

return new PeproSMS_IPPanelNew_Gateway;
