<?php

namespace app\models;

// deny access to app files and folders access.
defined('ROOTPATH') or exit('Access Denied!');

/**
 * Email class for handling automated email alerts
 */
class Email
{
    /**
     * Generic mail sender
     */
    public function send($to, $subject, $message)
    {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">" . "\r\n";
        $headers .= "Reply-To: " . EMAIL_FROM . "\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        // Wrap the message in a generic layout
        $html_message = $this->getLayout($subject, $message);

        if (DEBUG) {
            // Log the email in debug mode
            $log_msg = "[" . date('Y-m-d H:i:s') . "] To: $to | Subject: $subject" . PHP_EOL;
            file_put_contents(ROOTPATH . "logs/email_log.txt", $log_msg, FILE_APPEND);
        }

        return @mail($to, $subject, $html_message, $headers);
    }

    /**
     * Send welcome email for signup
     */
    public function sendSignupWelcome($user_data)
    {
        $subject = "Welcome to " . APP_NAME;
        $name = $user_data['name'] ?? 'User';

        $message = "
            <h2 style='color: #2c3e50;'>Hello $name,</h2>
            <p>Welcome to <strong>" . APP_NAME . "</strong>. Your account has been successfully created.</p>
            <p>You can now log in to report incidents, track your cases, and access support resources securely and confidentially.</p>
            <div style='margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;'>
                <p style='margin: 0;'><strong>Login ID:</strong> " . $user_data['phone_number'] . "</p>
            </div>
            <p>If you did not sign up for this account, please ignore this email.</p>
            <p>Stay safe,<br>Team " . APP_NAME . "</p>
        ";

        return $this->send($user_data['email'], $subject, $message);
    }

    /**
     * Send case report confirmation
     */
    public function sendCaseReportConfirmation($email, $name, $case_details)
    {
        $subject = "Case Report Confirmation - " . $case_details['case_number'];
        $name = $name ?? 'User';

        $message = "
            <h2 style='color: #2c3e50;'>Hello $name,</h2>
            <p>We have received your case report. Your safety and confidentiality are our top priorities.</p>
            <p>Your case has been registered with the following details:</p>
            <div style='margin: 20px 0; padding: 15px; background: #eef2f7; border-left: 4px solid #3498db; border-radius: 4px;'>
                <p style='margin: 5px 0;'><strong>Tracking Number:</strong> <span style='font-size: 1.2em; color: #e74c3c;'>" . $case_details['case_number'] . "</span></p>
                <p style='margin: 5px 0;'><strong>Incident Type:</strong> " . $case_details['incident_type'] . "</p>
                <p style='margin: 5px 0;'><strong>Date Reported:</strong> " . date('jS M, Y') . "</p>
            </div>
            <p>You can track the progress of your case at any time by logging into your dashboard or using the tracking tool on our website with your tracking number.</p>
            <p>If you are in immediate danger, please contact local emergency services or the nearest police station.</p>
            <p>Regards,<br>Team " . APP_NAME . "</p>
        ";

        return $this->send($email, $subject, $message);
    }

    /**
     * HTML Email Layout Wrapper
     */
    private function getLayout($title, $content)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
                .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; }
                .header { text-align: center; padding-bottom: 20px; border-bottom: 2px solid #3498db; }
                .content { padding: 20px 0; }
                .footer { text-align: center; font-size: 0.8em; color: #777; padding-top: 20px; border-top: 1px solid #eee; }
                .btn { display: inline-block; padding: 10px 20px; background: #3498db; color: #fff; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1 style='margin: 0; color: #3498db;'>" . APP_NAME . "</h1>
                </div>
                <div class='content'>
                    $content
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                    <p>Building a safer Kenya for everyone.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Send welcome email for admin signup
     */
    public function sendAdminSignupWelcome($admin_data)
    {
        $subject = "Welcome to " . APP_NAME . " Admin Portal";
        $name = $admin_data['full_name'] ?? 'Admin';

        $message = "
            <h2 style='color: #2c3e50;'>Hello $name,</h2>
            <p>Welcome to the <strong>" . APP_NAME . " Admin Portal</strong>. Your administrator account has been successfully created.</p>
            <p>You now have access to the administrative dashboard where you can manage cases, users, and system settings securely.</p>
            <div style='margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 8px;'>
                <p style='margin: 0;'><strong>Login Email:</strong> " . $admin_data['email'] . "</p>
                <p style='margin: 5px 0 0 0;'><strong>Role:</strong> " . ucwords(str_replace('_', ' ', $admin_data['role'])) . "</p>
            </div>
            <p>If you did not sign up for this account, please contact the system administrator immediately.</p>
            <p>Stay secure,<br>Team " . APP_NAME . "</p>
        ";

        return $this->send($admin_data['email'], $subject, $message);
    }
}
