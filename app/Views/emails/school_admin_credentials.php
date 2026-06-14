<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Admin Account</title>
</head>
<body style="font-family: Georgia, serif; background-color: #F8F4E9; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="background: linear-gradient(135deg, #002868 0%, #BF0A30 100%); padding: 20px; text-align: center;">
            <h1 style="color: white; margin: 0;"><?= SYSTEM_NAME ?></h1>
            <p style="color: rgba(255,255,255,0.8); margin: 5px 0 0;">District Education Office - Liberia</p>
        </div>
        
        <div style="padding: 30px;">
            <h2 style="color: #002868;">Welcome, <?= esc($school_name) ?>!</h2>
            
            <p>Your school has been approved by the District Education Office. A school administrator account has been created for you.</p>
            
            <div style="background: #F8F4E9; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <p><strong>Login Credentials:</strong></p>
                <p><strong>Username:</strong> <?= esc($username) ?></p>
                <p><strong>Password:</strong> <?= esc($password) ?></p>
            </div>
            
            <p><strong>Please login and change your password immediately.</strong></p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="<?= site_url('login') ?>" style="background: #002868; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Login to Dashboard</a>
            </div>
            
            <hr style="border-color: #e9ecef;">
            
            <p style="color: #6c757d; font-size: 12px; text-align: center;">
                This is an automated message from the DEO School Management System. Please do not reply.
            </p>
        </div>
    </div>
</body>
</html>