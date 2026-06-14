<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Message Notification</title>
</head>
<body style="font-family: Georgia, serif; background-color: #F8F4E9; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="background: linear-gradient(135deg, #002868 0%, #BF0A30 100%); padding: 20px; text-align: center;">
            <h1 style="color: white; margin: 0;"><?= SYSTEM_NAME ?></h1>
            <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0;">District Education Office - Liberia</p>
        </div>
        
        <div style="padding: 30px;">
            <h2 style="color: #002868;">New Message Notification</h2>
            
            <p>Dear <?= esc($recipient_name) ?>,</p>
            
            <p>You have received a new message in the DEO School Management System.</p>
            
            <div style="background: #F8F4E9; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <p><strong>Subject:</strong> <?= esc($subject) ?></p>
                <p><strong>Message:</strong></p>
                <p><?= nl2br(esc($message)) ?></p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $login_url ?>" style="background: #002868; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px;">
                    Login to View Message
                </a>
            </div>
            
            <hr style="border-color: #e9ecef;">
            
            <p style="color: #6c757d; font-size: 12px; text-align: center;">
                This is an automated notification from the DEO School Management System.
            </p>
        </div>
    </div>
</body>
</html>