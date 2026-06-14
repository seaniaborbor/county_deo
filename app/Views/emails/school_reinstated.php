<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Account Reinstated</title>
</head>
<body style="font-family: Georgia, serif; background-color: #F8F4E9; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="background: linear-gradient(135deg, #002868 0%, #BF0A30 100%); padding: 20px; text-align: center;">
            <h1 style="color: white; margin: 0;"><?= SYSTEM_NAME ?></h1>
            <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0;">District Education Office - Liberia</p>
        </div>
        
        <div style="padding: 30px;">
            <div style="text-align: center;">
                <div style="background: #28a745; width: 60px; height: 60px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;">
                    <span style="color: white; font-size: 30px;">✓</span>
                </div>
            </div>
            
            <h2 style="color: #28a745; text-align: center;">Account Reinstated</h2>
            
            <p>Dear <?= esc($school_name) ?>,</p>
            
            <p>Your school account has been <strong>reinstated</strong> by the District Education Office.</p>
            
            <p>You can now access all school management features again.</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $login_url ?>" style="background: #002868; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px;">Login to Dashboard</a>
            </div>
            
            <hr style="border-color: #e9ecef;">
            
            <p style="color: #6c757d; font-size: 12px; text-align: center;">
                This is an automated message from the DEO School Management System. Please do not reply.
            </p>
        </div>
    </div>
</body>
</html>