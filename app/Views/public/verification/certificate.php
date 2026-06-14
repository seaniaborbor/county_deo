<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Certificate - <?= esc($student->student_name) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --liberia-blue: #002868;
            --liberia-red: #BF0A30;
            --liberia-white: #FFFFFF;
            --gray-50: #F8F9FA;
            --gray-100: #F1F3F5;
            --gray-200: #E9ECEF;
            --gray-600: #6C757D;
            --gray-800: #343A40;
            --gold: #DAA520;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e8f0fe 0%, #f8f4e9 100%);
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        /* Main container to push buttons to bottom */
        .certificate-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 4rem);
        }
        
        .certificate {
            max-width: 950px;
            width: 100%;
            margin: 0 auto;
            background: var(--liberia-white);
            border: 1px solid rgba(191, 10, 48, 0.2);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .certificate:hover {
            transform: translateY(-5px);
        }
        
        /* Decorative Border */
        .certificate::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            border: 1px solid rgba(191, 10, 48, 0.15);
            border-radius: 16px;
            pointer-events: none;
            z-index: 1;
        }
        
        /* Watermark Background */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-25deg);
            font-size: 6rem;
            font-weight: 900;
            color: rgba(191, 10, 48, 0.03);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            font-family: 'Playfair Display', serif;
            text-transform: uppercase;
            letter-spacing: 15px;
        }
        
        /* Gold Seal */
        .gold-seal {
            position: absolute;
            bottom: 60px;
            right: 40px;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold) 0%, #B8860B 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 2;
        }
        
        .gold-seal i {
            font-size: 3rem;
            color: white;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }
        
        /* Corner decorations */
        .certificate-corner {
            position: absolute;
            width: 60px;
            height: 60px;
            border-color: var(--liberia-red);
            border-style: solid;
            z-index: 1;
        }
        
        .corner-tl {
            top: 20px;
            left: 20px;
            border-top: 3px solid;
            border-left: 3px solid;
        }
        
        .corner-tr {
            top: 20px;
            right: 20px;
            border-top: 3px solid;
            border-right: 3px solid;
        }
        
        .corner-bl {
            bottom: 20px;
            left: 20px;
            border-bottom: 3px solid;
            border-left: 3px solid;
        }
        
        .corner-br {
            bottom: 20px;
            right: 20px;
            border-bottom: 3px solid;
            border-right: 3px solid;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid var(--liberia-blue);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--liberia-blue);
            margin: 0;
        }
        
        .header h3 {
            font-size: 0.9rem;
            color: var(--gray-600);
            margin: 0.25rem 0;
        }
        
        .header p {
            font-size: 0.8rem;
            color: var(--liberia-red);
            font-weight: 600;
            letter-spacing: 3px;
            margin-top: 0.5rem;
        }
        
        .verification-number {
            background: linear-gradient(135deg, var(--gray-100) 0%, #e9ecef 100%);
            padding: 0.6rem;
            text-align: center;
            font-family: monospace;
            font-size: 0.85rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            color: var(--gray-600);
            position: relative;
            z-index: 1;
            font-weight: 500;
        }
        
        .verification-number i {
            color: var(--liberia-red);
            margin-right: 0.5rem;
        }
        
        .certificate-content {
            margin: 1.5rem 0;
            position: relative;
            z-index: 1;
        }
        
        .certify-text {
            font-size: 1rem;
            color: var(--gray-600);
            text-align: center;
            letter-spacing: 1px;
        }
        
        .student-name {
            text-align: center;
            margin: 1rem 0;
        }
        
        .student-name h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--liberia-blue);
            border-bottom: 2px solid var(--liberia-red);
            display: inline-block;
            padding: 0 1.5rem 0.5rem;
            letter-spacing: 1px;
        }
        
        .school-name {
            text-align: center;
            margin: 1rem 0;
        }
        
        .school-name h4 {
            font-size: 1.25rem;
            color: var(--gray-800);
            font-weight: 500;
        }
        
        .student-photo-section {
            display: flex;
            justify-content: center;
            margin: 1rem 0 1.5rem;
        }
        
        .student-photo-cert {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--liberia-red);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }
        
        .student-photo-cert:hover {
            transform: scale(1.02);
        }
        
        .info-table {
            width: 100%;
            margin: 1.5rem 0;
            border-collapse: collapse;
            background: var(--gray-50);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .info-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .info-table tr:last-child td {
            border-bottom: none;
        }
        
        .info-table td:first-child {
            font-weight: 600;
            color: var(--liberia-blue);
            width: 35%;
            background: rgba(0, 40, 104, 0.03);
        }
        
        .info-table td:last-child {
            color: var(--gray-800);
        }
        
        /* Status Badge in Certificate */
        .status-badge-cert {
            display: inline-block;
            padding: 0.35rem 1.25rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .status-failed {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(220,53,69,0.3);
        }
        
        .status-expelled {
            background: linear-gradient(135deg, var(--gray-800) 0%, #23272b 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(52,58,64,0.3);
        }
        
        .status-dropped {
            background: linear-gradient(135deg, #fd7e14 0%, #e66a0a 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(253,126,20,0.3);
        }
        
        .status-not-promoted {
            background: linear-gradient(135deg, var(--gray-600) 0%, #5a6268 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(108,117,125,0.3);
        }
        
        /* QR Code Section */
        .qr-section {
            display: flex;
            justify-content: center;
            margin: 1.5rem 0;
        }
        
        .qr-code {
            text-align: center;
            padding: 0.75rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--gray-200);
        }
        
        .qr-code img {
            width: 100px;
            height: 100px;
        }
        
        .qr-code p {
            font-size: 0.7rem;
            color: var(--gray-600);
            margin-top: 0.5rem;
        }
        
        .footer-text {
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: var(--gray-600);
            text-align: center;
            line-height: 1.5;
        }
        
        .footer-text strong {
            color: var(--liberia-blue);
        }
        
        .signatures {
            margin-top: 2rem;
            display: flex;
            justify-content: space-between;
            padding: 0 1rem;
        }
        
        .signature {
            text-align: center;
            width: 220px;
        }
        
        .signature-line {
            border-top: 2px solid var(--gray-800);
            padding-top: 0.75rem;
            margin-top: 0.5rem;
            width: 100%;
        }
        
        .signature-title {
            font-size: 0.75rem;
            color: var(--gray-600);
            margin-top: 0.5rem;
        }
        
        /* Button Container - Fixed at bottom */
        .button-container {
            margin-top: 2rem;
            text-align: center;
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .btn-print {
            background: var(--liberia-blue);
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-print:hover {
            background: #001a4d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 40, 104, 0.3);
            color: white;
        }
        
        .btn-close-cert {
            background: white;
            border: 1px solid var(--gray-200);
            padding: 0.75rem 2rem;
            border-radius: 50px;
            color: var(--gray-600);
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-close-cert:hover {
            background: var(--gray-100);
            border-color: var(--gray-300);
            transform: translateY(-2px);
        }
        
        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
            .certificate {
                box-shadow: none;
                border: 2px solid var(--liberia-red);
                margin: 0;
                padding: 1.5rem;
                page-break-inside: avoid;
            }
            .watermark {
                color: rgba(191, 10, 48, 0.08);
            }
            .gold-seal {
                opacity: 0.8;
            }
            .button-container {
                display: none;
            }
            .certificate:hover {
                transform: none;
            }
        }
        
        @media (max-width: 600px) {
            body {
                padding: 1rem;
            }
            .certificate {
                padding: 1.5rem;
            }
            .student-name h2 {
                font-size: 1.3rem;
            }
            .signatures {
                flex-direction: column;
                gap: 1.5rem;
                align-items: center;
            }
            .gold-seal {
                width: 60px;
                height: 60px;
                bottom: 30px;
                right: 20px;
            }
            .gold-seal i {
                font-size: 2rem;
            }
            .info-table td {
                padding: 0.75rem;
            }
            .button-container {
                margin-top: 1.5rem;
                gap: 0.75rem;
            }
            .btn-print, .btn-close-cert {
                padding: 0.6rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <div class="certificate">
            <!-- Gold Seal -->
            <div class="gold-seal">
                <i class="bi bi-shield-check"></i>
            </div>
            
            <!-- Watermark based on student status -->
            <div class="watermark">
                <?php 
                    $watermarkText = 'NOT PROMOTED';
                    if ($student->remark == 'Failed') $watermarkText = 'FAILED';
                    elseif ($student->remark == 'Expelled') $watermarkText = 'EXPELLED';
                    elseif ($student->remark == 'Dropped') $watermarkText = 'DROPPED';
                    else $watermarkText = 'NOT PROMOTED';
                ?>
                <?= $watermarkText ?>
            </div>
            
            <!-- Corner Decorations -->
            <div class="certificate-corner corner-tl"></div>
            <div class="certificate-corner corner-tr"></div>
            <div class="certificate-corner corner-bl"></div>
            <div class="certificate-corner corner-br"></div>
            
            <!-- Header -->
            <div class="header">
                <h1><i class="bi bi-building"></i> District Education Office</h1>
                <h3>Montserrado County District #2 | Left Bank 1B, Republic of Liberia</h3>
                <p>OFFICIAL SCHOOL VERIFICATION CERTIFICATE</p>
            </div>
            
            <!-- Verification Number -->
            <div class="verification-number">
                <i class="bi bi-upc-scan"></i> VERIFICATION #: <?= $verification_number ?>
                <span style="margin-left: 1rem;"><i class="bi bi-calendar"></i> ISSUED: <?= $verification_date ?></span>
            </div>
            
            <div class="certificate-content">
                <!-- Student Photo (if available) -->
                <?php if ($student->thumbnail && file_exists(FCPATH . 'assets/uploads/thumbnails/' . $student->thumbnail)): ?>
                    <div class="student-photo-section">
                        <img src="<?= base_url('assets/uploads/thumbnails/' . $student->thumbnail) ?>" 
                             alt="<?= esc($student->student_name) ?>" 
                             class="student-photo-cert">
                    </div>
                <?php endif; ?>
                
                <!-- Certification Text -->
                <p class="certify-text">THIS IS TO CERTIFY THAT</p>
                
                <div class="student-name">
                    <h2><?= esc($student->student_name) ?></h2>
                </div>
                
                <p class="certify-text">IS A REGISTERED STUDENT AT</p>
                
                <div class="school-name">
                    <h4><?= esc($student->school_name) ?></h4>
                </div>
                
                <!-- Student Information Table -->
                <table class="info-table">
                    <tr>
                        <td><i class="bi bi-bookmark"></i> Class/Grade:</td>
                        <td><?= esc($student->class) ?? 'Not Specified' ?></td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-flag"></i> Academic Status:</td>
                        <td>
                            <?php 
                                $statusClass = 'status-not-promoted';
                                $statusText = $student->remark ?? 'Not Promoted';
                                if ($student->remark == 'Failed') {
                                    $statusClass = 'status-failed';
                                } elseif ($student->remark == 'Expelled') {
                                    $statusClass = 'status-expelled';
                                } elseif ($student->remark == 'Dropped') {
                                    $statusClass = 'status-dropped';
                                }
                            ?>
                            <span class="status-badge-cert <?= $statusClass ?>">
                                <?= $statusText ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td><i class="bi bi-building"></i> School District:</td>
                        <td>Montserrado County District #2} ?>
                    </tr>
                </table>
                
                <!-- QR Code Section -->
                <div class="qr-section">
                    <div class="qr-code">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode(site_url('verification/verify/' . $student->id)) ?>" alt="QR Code">
                        <p>Scan to verify online</p>
                    </div>
                </div>
            </div>
            
            <!-- Footer Text -->
            <div class="footer-text">
                <p>This certificate is issued by the District Education Office as an official verification of student records.</p>
                <p>For online verification, please visit: <strong><?= site_url('verification') ?></strong></p>
            </div>
            
            <!-- Signatures -->
            <div class="signatures">
                <div class="signature">
                    <div class="signature-line"></div>
                    <div class="signature-title">District Education Officer</div>
                </div>
                <div class="signature">
                    <div class="signature-line"></div>
                    <div class="signature-title">School Principal</div>
                </div>
            </div>
        </div>
        
        <!-- Print and Close Buttons - Fixed at bottom -->
        <div class="button-container no-print">
            <button onclick="window.print()" class="btn-print">
                <i class="bi bi-printer"></i> Print Certificate
            </button>
            <button onclick="window.close()" class="btn-close-cert">
                <i class="bi bi-x-circle"></i> Close
            </button>
        </div>
    </div>
    
    <script>
        // Auto print on load (uncomment if needed)
        // window.print();
    </script>
</body>
</html>