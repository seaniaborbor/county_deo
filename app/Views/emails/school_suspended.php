<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Account Suspension</title>
</head>
<body style="font-family: Georgia, serif; background-color: #F8F4E9; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="background: linear-gradient(135deg, #002868 0%, #BF0A30 100%); padding: 20px; text-align: center;">
            <h1 style="color: white; margin: 0;"><?= SYSTEM_NAME ?></h1>
            <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0;">District Education Office - Liberia</p>
        </div>
        
        <div style="padding: 30px;">
            <h2 style="color: #dc3545;">Account Suspension Notice</h2>
            
            <p>Dear <?= esc($school_name) ?>,</p>
            
            <p>Your school account has been <strong>suspended</strong> by the District Education Office.</p>
            
            <div style="background: #f8d7da; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #dc3545;">
                <h4 style="color: #721c24; margin-top: 0;">Reason for Suspension:</h4>
                <p style="color: #721c24; margin-bottom: 0;"><?= esc($reason) ?></p>
            </div>
            
            <p>During suspension, you will not be able to access the school management features.</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $contact_url ?>" style="background: #BF0A30; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px;">Contact DEO</a>
            </div>
            
            <hr style="border-color: #e9ecef;">
            
            <p style="color: #6c757d; font-size: 12px; text-align: center;">
                This is an automated message from the DEO School Management System. Please do not reply.
            </p>
        </div>
    </div>
</body>
</html>