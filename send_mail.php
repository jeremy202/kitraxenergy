<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Honeypot – bots fill hidden fields, humans don't
if (!empty($_POST['website'])) {
    echo json_encode(['success' => true, 'message' => 'Message sent.']);
    exit;
}

$name    = trim(strip_tags($_POST['name']    ?? ''));
$company = trim(strip_tags($_POST['company'] ?? ''));
$email   = trim(strip_tags($_POST['email']   ?? ''));
$phone   = trim(strip_tags($_POST['phone']   ?? ''));
$service = trim(strip_tags($_POST['service'] ?? ''));
$message = trim(strip_tags($_POST['message'] ?? ''));

$errors = [];
if (empty($name))                                             $errors[] = 'Name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required.';
if (empty($message))                                          $errors[] = 'Message is required.';

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$to      = 'info@kitraxenergy.com';
$subject = 'New Enquiry from ' . $name . ($company ? ' (' . $company . ')' : '');
$html    = build_email($name, $company, $email, $phone, $service, $message);

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "From: Kitrax Energy Website <noreply@kitraxenergy.com>\r\n";
$headers .= "Reply-To: " . $name . " <" . $email . ">\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

if (mail($to, $subject, $html, $headers)) {
    echo json_encode(['success' => true, 'message' => 'Your message has been sent. We\'ll respond within one business day.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not send your message. Please email us directly at info@kitraxenergy.com.']);
}

function build_email($name, $company, $email, $phone, $service, $message) {
    $date         = date('D, d M Y \a\t H:i T');
    $name_e       = htmlspecialchars($name,    ENT_QUOTES);
    $company_e    = htmlspecialchars($company, ENT_QUOTES);
    $email_e      = htmlspecialchars($email,   ENT_QUOTES);
    $phone_e      = htmlspecialchars($phone,   ENT_QUOTES);
    $service_e    = htmlspecialchars($service, ENT_QUOTES);
    $message_e    = nl2br(htmlspecialchars($message, ENT_QUOTES));

    $company_row = $company_e
        ? "<tr><td style='padding:8px 16px 8px 0;color:#6B7A90;font-size:13px;white-space:nowrap;vertical-align:top'>Company</td><td style='padding:8px 0;color:#0B1F3A;font-size:14px'>{$company_e}</td></tr>"
        : '';
    $phone_row = $phone_e
        ? "<tr><td style='padding:8px 16px 8px 0;color:#6B7A90;font-size:13px;white-space:nowrap;vertical-align:top'>Phone</td><td style='padding:8px 0;color:#0B1F3A;font-size:14px'>{$phone_e}</td></tr>"
        : '';
    $service_row = $service_e
        ? "<tr><td style='padding:8px 16px 8px 0;color:#6B7A90;font-size:13px;white-space:nowrap;vertical-align:top'>Service</td><td style='padding:8px 0;color:#0B1F3A;font-size:14px'><span style='display:inline-block;background:#FFF3E0;color:#E67E00;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600'>{$service_e}</span></td></tr>"
        : '';

    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>New Enquiry – Kitrax Energy</title>
</head>
<body style="margin:0;padding:0;background:#F0F3F8;font-family:'Segoe UI',Arial,sans-serif">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#F0F3F8;padding:32px 16px">
  <tr><td align="center">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(11,31,58,.12)">

      <!-- Header -->
      <tr>
        <td style="background:#0B1F3A;padding:32px 40px">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td>
                <div style="font-family:'Segoe UI',Arial,sans-serif;font-size:22px;font-weight:800;color:#FFFFFF;letter-spacing:-.3px">KITRAX ENERGY</div>
                <div style="font-size:11px;color:#7A9CC6;letter-spacing:2px;text-transform:uppercase;margin-top:2px">COMPANIES</div>
              </td>
              <td align="right">
                <span style="display:inline-block;background:#E67E00;color:#FFFFFF;padding:5px 14px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase">New Enquiry</span>
              </td>
            </tr>
          </table>
        </td>
      </tr>

      <!-- Orange accent bar -->
      <tr><td style="background:#E67E00;height:4px;font-size:0;line-height:0">&nbsp;</td></tr>

      <!-- Body -->
      <tr>
        <td style="background:#FFFFFF;padding:36px 40px">

          <p style="margin:0 0 24px;font-size:16px;color:#0B1F3A;font-weight:600">You have a new website enquiry.</p>

          <!-- Sender details box -->
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;margin-bottom:28px">
            <tr><td style="padding:20px 24px">
              <p style="margin:0 0 14px;font-size:11px;font-weight:700;color:#1D5FD1;letter-spacing:1.5px;text-transform:uppercase">Contact Details</p>
              <table cellpadding="0" cellspacing="0">
                <tr>
                  <td style="padding:8px 16px 8px 0;color:#6B7A90;font-size:13px;white-space:nowrap;vertical-align:top">Name</td>
                  <td style="padding:8px 0;color:#0B1F3A;font-size:14px;font-weight:600">{$name_e}</td>
                </tr>
                {$company_row}
                <tr>
                  <td style="padding:8px 16px 8px 0;color:#6B7A90;font-size:13px;white-space:nowrap;vertical-align:top">Email</td>
                  <td style="padding:8px 0;font-size:14px"><a href="mailto:{$email_e}" style="color:#1D5FD1;text-decoration:none">{$email_e}</a></td>
                </tr>
                {$phone_row}
                {$service_row}
              </table>
            </td></tr>
          </table>

          <!-- Message box -->
          <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;border:1px solid #E2E8F0;border-left:4px solid #E67E00;border-radius:0 8px 8px 0;margin-bottom:28px">
            <tr><td style="padding:20px 24px">
              <p style="margin:0 0 12px;font-size:11px;font-weight:700;color:#1D5FD1;letter-spacing:1.5px;text-transform:uppercase">Message</p>
              <p style="margin:0;font-size:14px;color:#334155;line-height:1.7">{$message_e}</p>
            </td></tr>
          </table>

          <!-- Reply CTA -->
          <table cellpadding="0" cellspacing="0" style="margin-bottom:28px">
            <tr>
              <td style="border-radius:8px;background:#E67E00">
                <a href="mailto:{$email_e}?subject=Re: {$service_e}" style="display:inline-block;padding:13px 28px;color:#FFFFFF;font-size:14px;font-weight:700;text-decoration:none;border-radius:8px">Reply to {$name_e}</a>
              </td>
            </tr>
          </table>

          <p style="margin:0;font-size:12px;color:#94A3B8">Received: {$date}</p>
        </td>
      </tr>

      <!-- Footer -->
      <tr>
        <td style="background:#0B1F3A;padding:24px 40px">
          <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
              <td>
                <p style="margin:0 0 4px;font-size:12px;color:#7A9CC6">Kitrax Energy &nbsp;·&nbsp; Port Harcourt, Rivers State, Nigeria</p>
                <p style="margin:0;font-size:12px;color:#4A6480">info@kitraxenergy.com &nbsp;|&nbsp; www.kitraxenergy.com</p>
              </td>
              <td align="right" valign="middle">
                <p style="margin:0;font-size:10px;color:#3D5470">This email was sent<br>from your website contact form.</p>
              </td>
            </tr>
          </table>
        </td>
      </tr>

    </table>
  </td></tr>
</table>
</body>
</html>
HTML;
}
