<?php
/**
 * File: includes/mailer.php
 * Purpose: Centralised PHPMailer SMTP helper — sendOtpEmail()
 * Author: AI-Solutions Dev Team | Year: 2025
 *
 * ── CONFIGURATION ────────────────────────────────────────────────────────────
 * Edit the constants below to match your SMTP provider.
 *
 * Gmail example:
 *   SMTP_HOST = 'smtp.gmail.com'
 *   SMTP_PORT = 587
 *   SMTP_USER = 'youraddress@gmail.com'
 *   SMTP_PASS = 'your-app-password'   ← NOT your Gmail login password.
 *              Generate at: https://myaccount.google.com/apppasswords
 *              (Requires 2-Factor Authentication to be enabled on your account)
 *
 * Outlook / Hotmail:
 *   SMTP_HOST = 'smtp-mail.outlook.com'
 *   SMTP_PORT = 587
 *
 * Other providers: use their SMTP hostname + credentials.
 * ─────────────────────────────────────────────────────────────────────────────
 */

// ── SMTP Settings — edit these ────────────────────────────────────────────────
define('SMTP_HOST',      'smtp.gmail.com');
define('SMTP_PORT',      587);
define('SMTP_USER',      'safaldhngn@gmail.com');
define('SMTP_PASS',      'hsuyjmlyqnkpapxo');
define('SMTP_FROM_EMAIL','safaldhngn@gmail.com');
define('SMTP_FROM_NAME', 'AI-Solutions Admin');
// ─────────────────────────────────────────────────────────────────────────────

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as MailerException;

require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/phpmailer/Exception.php';

/**
 * Send OTP password-reset email.
 *
 * @param  string $toEmail   Recipient email address
 * @param  string $toName    Recipient display name (username)
 * @param  string $otp       The plain-text 6-digit OTP
 * @return array{ok:bool, error:string}
 */
function sendOtpEmail(string $toEmail, string $toName, string $otp): array
{
    $mail = new PHPMailer(true);

    try {
        // ── Server settings ──────────────────────────────────────────
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 15;

        // Disable verbose debug output in production
        $mail->SMTPDebug = SMTP::DEBUG_OFF;

        // ── Recipients ───────────────────────────────────────────────
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

        // ── Content ──────────────────────────────────────────────────
        $mail->isHTML(true);
        $mail->Subject = '🔐 AI-Solutions Admin — Your Password Reset OTP';

        $year     = date('Y');
        $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
        $expMins  = '10';

        $mail->Body = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="x-apple-disable-message-reformatting">
</head>
<body style="margin:0;padding:0;background:#EEF2F7;font-family:'Segoe UI',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#EEF2F7;padding:48px 20px;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0"
             style="max-width:600px;width:100%;background:#ffffff;border-radius:20px;
                    overflow:hidden;box-shadow:0 12px 48px rgba(10,15,44,0.15);">

        <!-- ── Header ── -->
        <tr>
          <td style="background:linear-gradient(135deg,#0A0F2C 0%,#0D1B3E 100%);
                     padding:40px;text-align:center;">
            <div style="width:72px;height:72px;background:linear-gradient(135deg,#00A8FF,#00D4AA);
                        border-radius:50%;display:inline-flex;align-items:center;
                        justify-content:center;margin-bottom:16px;
                        box-shadow:0 0 30px rgba(0,168,255,0.4);font-size:2rem;
                        line-height:72px;">🤖</div>
            <h1 style="color:#ffffff;font-size:22px;font-weight:800;margin:0 0 4px;
                       letter-spacing:-0.3px;">AI-Solutions</h1>
            <p style="color:#00D4AA;font-size:13px;margin:0;font-weight:600;
                      letter-spacing:1px;text-transform:uppercase;">Admin Portal</p>
          </td>
        </tr>

        <!-- ── Body ── -->
        <tr>
          <td style="padding:40px 48px 32px;">
            <h2 style="color:#0A0F2C;font-size:20px;font-weight:800;margin:0 0 8px;">
              Password Reset Request
            </h2>
            <p style="color:#64748B;font-size:15px;line-height:1.7;margin:0 0 32px;">
              Hello <strong style="color:#0A0F2C;">$safeName</strong>, we received a password
              reset request for your administrator account. Use the code below —
              it expires in <strong>$expMins minutes</strong>.
            </p>

            <!-- OTP Card -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:32px;">
              <tr>
                <td align="center">
                  <div style="background:linear-gradient(135deg,#0A0F2C,#0D1B3E);
                              border-radius:16px;padding:32px 48px;display:inline-block;
                              text-align:center;border:1px solid rgba(0,168,255,0.2);">
                    <p style="color:rgba(245,247,250,0.55);font-size:11px;font-weight:700;
                               letter-spacing:3px;text-transform:uppercase;margin:0 0 14px;">
                      One-Time Password
                    </p>
                    <p style="color:#00A8FF;font-size:44px;font-weight:900;
                               letter-spacing:16px;margin:0;
                               font-family:'Courier New',Courier,monospace;
                               text-shadow:0 0 20px rgba(0,168,255,0.5);">
                      $otp
                    </p>
                    <p style="color:rgba(245,247,250,0.35);font-size:12px;margin:14px 0 0;">
                      Valid for $expMins minutes only
                    </p>
                  </div>
                </td>
              </tr>
            </table>

            <!-- Warning box -->
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px;">
              <tr>
                <td style="background:#FFF7ED;border-left:4px solid #F59E0B;
                           border-radius:0 8px 8px 0;padding:14px 18px;">
                  <p style="color:#92400E;font-size:13px;margin:0;line-height:1.6;">
                    ⚠️ <strong>Never share this code.</strong>
                    AI-Solutions staff will <strong>never</strong> ask for your OTP.
                    If you did not request this, please ignore this email.
                  </p>
                </td>
              </tr>
            </table>

            <p style="color:#94A3B8;font-size:13px;line-height:1.6;margin:0;">
              Your account remains secure if you did not initiate this request.
            </p>
          </td>
        </tr>

        <!-- ── Footer ── -->
        <tr>
          <td style="background:#F8FAFC;padding:20px 48px;border-top:1px solid #E2E8F0;
                     text-align:center;">
            <p style="color:#94A3B8;font-size:12px;margin:0;line-height:1.6;">
              &copy; $year AI-Solutions Ltd &mdash; Sunderland, UK<br>
              Secure Admin Portal &mdash; This is an automated email, do not reply.
            </p>
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;

        $mail->AltBody = "AI-Solutions Admin Portal\n\n"
                       . "PASSWORD RESET OTP\n\n"
                       . "Hello {$toName},\n\n"
                       . "Your OTP code is: {$otp}\n\n"
                       . "This code expires in {$expMins} minutes.\n\n"
                       . "If you did not request this, please ignore this email.\n\n"
                       . "Never share this code with anyone.\n\n"
                       . "© {$year} AI-Solutions Ltd – Sunderland, UK";

        $mail->send();
        return ['ok' => true, 'error' => ''];

    } catch (MailerException $e) {
        error_log("OTP Email send failed: " . $mail->ErrorInfo);
        return ['ok' => false, 'error' => $mail->ErrorInfo];
    }
}
