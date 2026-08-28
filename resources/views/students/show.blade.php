<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #e6f0fa;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.15);
            border-top: 5px solid #2e7d32;
        }

        h1 {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 25px;
        }

        .photo-box {
            text-align: center;
            margin-bottom: 25px;
        }

        .photo-box img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #1e88e5;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        .info-row {
            padding: 10px 0;
            border-bottom: 1px solid #e3f2fd;
        }

        .info-row strong {
            color: #0d47a1;
            display: inline-block;
            width: 140px;
        }

        .btn {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background: linear-gradient(135deg, #1976d2, #1e88e5);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(135deg, #1565c0, #1976d2);
        }

        .success-banner {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-banner">✅ {{ session('success') }}</div>
        <h1>Student Profile</h1>

        <div class="photo-box">
            <img src="{{ asset('storage/' . $student->profile_photo) }}" alt="Profile Photo">
        </div>

        <div class="info-row"><strong>Student ID:</strong> {{ $student->student_id }}</div>
        <div class="info-row"><strong>Full Name:</strong> {{ $student->first_name }} {{ $student->last_name }}</div>
        <div class="info-row"><strong>Email:</strong> {{ $student->email }}</div>
        <div class="info-row"><strong>Mobile:</strong> {{ $student->mobile }}</div>
        <div class="info-row"><strong>Gender:</strong> {{ $student->gender }}</div>
        <div class="info-row"><strong>Birthdate:</strong> {{ $student->birthdate }}</div>
        <div class="info-row"><strong>Program:</strong> {{ $student->program }}</div>
        <div class="info-row"><strong>Year Level:</strong> {{ $student->year_level }}</div>
        <div class="info-row"><strong>Address:</strong> {{ $student->address }}</div>

        <a href="{{ route('student.register') }}" class="btn">📝 Register Another Student</a>
    </div>
</body>
</html>