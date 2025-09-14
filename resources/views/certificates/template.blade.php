<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
        }
        .certificate {
            background: white;
            padding: 60px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            font-size: 48px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .subtitle {
            font-size: 24px;
            color: #7f8c8d;
            margin-bottom: 40px;
        }
        .student-name {
            font-size: 36px;
            font-weight: bold;
            color: #e74c3c;
            margin: 30px 0;
            text-decoration: underline;
        }
        .course-title {
            font-size: 28px;
            color: #2980b9;
            margin: 30px 0;
            font-style: italic;
        }
        .completion-text {
            font-size: 18px;
            line-height: 1.6;
            margin: 30px 0;
        }
        .certificate-number {
            font-size: 14px;
            color: #95a5a6;
            margin-top: 40px;
        }
        .date {
            font-size: 16px;
            color: #34495e;
            margin-top: 20px;
        }
        .signature-line {
            border-top: 2px solid #34495e;
            width: 200px;
            margin: 40px auto 10px;
        }
        .signature-text {
            font-size: 14px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">Certificate of Completion</div>
        <div class="subtitle">This is to certify that</div>
        
        <div class="student-name">{{ $certificate->student->name }}</div>
        
        <div class="completion-text">
            has successfully completed the course
        </div>
        
        <div class="course-title">"{{ $certificate->course->title }}"</div>
        
        <div class="completion-text">
            and has demonstrated proficiency in the subject matter
            through successful completion of all course requirements.
        </div>
        
        <div class="date">
            Issued on {{ $certificate->issued_at->format('F j, Y') }}
        </div>
        
        <div class="certificate-number">
            Certificate Number: {{ $certificate->certificate_number }}
        </div>
        
        <div class="signature-line"></div>
        <div class="signature-text">Learning Management System</div>
    </div>
</body>
</html>