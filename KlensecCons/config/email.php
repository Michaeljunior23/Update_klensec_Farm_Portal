<?php
class EmailConfig {
    private $smtp_host = 'smtp.gmail.com';
    private $smtp_port = 587;
    private $smtp_username = 'your-email@gmail.com';
    private $smtp_password = 'your-app-password';
    private $from_email = 'noreply@klensecfarm.com';
    private $from_name = 'Klensec Farm';

    public function sendPasswordResetEmail($to_email, $user_name, $reset_token) {
        $reset_link = "http://localhost/KlensecCons/reset-password.html?token=" . $reset_token;
        
        $subject = "Password Reset Request - Klensec Farm";
        $message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #2e7d32; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background: #f9f9f9; }
                    .button { background: #2e7d32; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Klensec Farm</h1>
                    </div>
                    <div class='content'>
                        <h2>Password Reset Request</h2>
                        <p>Hello $user_name,</p>
                        <p>You requested to reset your password. Click the button below to create a new password:</p>
                        <p>
                            <a href='$reset_link' class='button'>Reset Password</a>
                        </p>
                        <p>This link will expire in 1 hour.</p>
                        <p>If you didn't request this reset, please ignore this email.</p>
                    </div>
                </div>
            </body>
            </html>
        ";
        
        // For demo purposes, we'll log instead of actually sending
        $this->logEmail($to_email, $subject, $reset_link);
        return true;
    }
    
    private function logEmail($to, $subject, $link) {
        $log_message = "[" . date('Y-m-d H:i:s') . "] Password reset email to: $to\n";
        $log_message .= "Subject: $subject\n";
        $log_message .= "Reset Link: $link\n";
        $log_message .= "------------------------\n";
        
        file_put_contents(__DIR__ . '/email_log.txt', $log_message, FILE_APPEND);
    }
}
?>