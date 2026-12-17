<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donor Certificate</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Georgia', serif;
            background: #70100d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        #certificate {
            background: white;
            width: 800px;
            padding: 50px;
            border: 15px solid #cc0000;
            outline: 5px solid #800000;
            text-align: center;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 200px;
            opacity: 0.05;
            z-index: 0;
        }
        .content { position: relative; z-index: 1; }
        h1 { color: #cc0000; font-size: 50px; text-transform: uppercase; margin-bottom: 10px; }
        h2 { font-style: italic; color: #555; margin-bottom: 30px; }
        p { font-size: 20px; color: #333; line-height: 1.6; }
        .donor-name {
            font-size: 35px;
            color: #cc0000;
            font-weight: bold;
            text-decoration: underline;
            margin: 20px 0;
            display: block;
        }
        .details { font-weight: bold; color: #000; }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .signature {
            border-top: 2px solid #333;
            width: 180px;
            padding-top: 10px;
            font-size: 14px;
        }
        .stamp {
            width: 90px;
            height: 90px;
            border: 4px double #cc0000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #cc0000;
            font-weight: bold;
            transform: rotate(-15deg);
            font-size: 12px;
        }
        .no-print {
            margin-top: 30px;
            text-align: center;
        }
        .btn {
            padding: 12px 25px;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 0 10px;
        }
        .btn-print { background: #cc0000; }
        .btn-download { background: #333; }
    </style>
</head>
<body>

    <div id="app-container">
        <div id="certificate">
            <div class="watermark">🩸</div>
            <div class="content">
                <h1>Certificate of Appreciation</h1>
                <h2>Proud Blood Donor</h2>
                <p>This is to certify that</p>
                <span class="donor-name"><?php echo htmlspecialchars($_GET['name'] ?? 'Donor Name'); ?></span>
                <p>has successfully registered as a voluntary blood donor.</p>
                <p>Blood Group: <span class="details"><?php echo htmlspecialchars($_GET['blood_group'] ?? 'N/A'); ?></span></p>
                <p>Location: <span class="details"><?php echo htmlspecialchars($_GET['city'] ?? 'N/A'); ?></span></p>
                <p style="margin-top: 20px; font-size: 16px;">
                    Thank you for your noble contribution to humanity. <br>
                    This donor meets all medical eligibility criteria (Age 18+ and Weight 45kg+).
                </p>
                <div class="footer">
                    <div class="signature">Hospital Authority</div>
                    <div class="stamp">BLOOD BANK<br>APPROVED</div>
                    <div class="signature">Date: <?php echo date("d-m-Y"); ?></div>
                </div>
            </div>
        </div>

        <div class="no-print">
            <button class="btn btn-print" onclick="window.print()">Print</button>
            <button class="btn btn-download" onclick="downloadPDF()">Download PDF</button>
        </div>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('certificate'); // Select the certificate box
            const options = {
                margin:       0.5,
                filename:     'Blood_Donor_Certificate.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 }, // Higher scale = better quality
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
            };

            // Run the library function
            html2pdf().set(options).from(element).save();
        }
    </script>
</body>
</html>