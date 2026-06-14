<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Application Approved</title>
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
            
            <h2 style="color: #002868; text-align: center;">Congratulations, <?= esc($school_name) ?>!</h2>
            
            <p>Your school application has been <strong>approved</strong> by the District Education Office.</p>
            
            <div style="background: #F8F4E9; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <h3 style="color: #002868; margin-top: 0;">Your Login Credentials</h3>
                <p><strong>Username:</strong> <?= esc($username) ?></p>
                <p><strong>Password:</strong> <?= esc($password) ?></p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= $login_url ?>" style="background: #002868; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px;">Login to Dashboard</a>
            </div>
            
            <p><strong>Important:</strong> Please login and change your password immediately.</p>
            
            <hr style="border-color: #e9ecef;">
            
            <p style="color: #6c757d; font-size: 12px; text-align: center;">
                This is an automated message from the DEO School Management System. Please do not reply.
            </p>
        </div>
    </div>
</body>
</html>