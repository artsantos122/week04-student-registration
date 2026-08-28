<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #e6f0fa;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.15);
            border-top: 5px solid #1e88e5;
        }

        h1 {
            text-align: center;
            color: #1565c0;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #0d47a1;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #90caf9;
            border-radius: 6px;
            font-size: 15px;
            background-color: #f0f7ff;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #1e88e5;
            background-color: #ffffff;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #1976d2, #1e88e5);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        button:hover {
            background: linear-gradient(135deg, #1565c0, #1976d2);
            transform: translateY(-2px);
        }

        .error-box {
            background-color: #ffebee;
            border-left: 4px solid #e53935;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .error-text {
            color: #c62828;
            font-size: 14px;
            margin: 3px 0;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 576px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📘 Student Registration System</h1>

        @if($errors->any())
            <div class="error-box">
                @foreach($errors->all() as $error)
                    <p class="error-text">⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" name="student_id" value="{{ old('student_id') }}" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="tel" name="mobile" value="{{ old('mobile') }}" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender" required>
                        <option value="">-- Select --</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Birthdate</label>
                    <input type="date" name="birthdate" value="{{ old('birthdate') }}" required>
                </div>
                <div class="form-group">
                    <label>Year Level</label>
                    <select name="year_level" required>
                        <option value="">-- Select --</option>
                        <option value="1st Year" {{ old('year_level') == '1st Year' ? 'selected' : '' }}>1st Year</option>
                        <option value="2nd Year" {{ old('year_level') == '2nd Year' ? 'selected' : '' }}>2nd Year</option>
                        <option value="3rd Year" {{ old('year_level') == '3rd Year' ? 'selected' : '' }}>3rd Year</option>
                        <option value="4th Year" {{ old('year_level') == '4th Year' ? 'selected' : '' }}>4th Year</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Program / Course</label>
                <select name="program" required>
                    <option value="">-- Select Program --</option>
                    <option value="BS Information Technology" {{ old('program') == 'BS Information Technology' ? 'selected' : '' }}>BS Information Technology</option>
                    <option value="BS Computer Science" {{ old('program') == 'BS Computer Science' ? 'selected' : '' }}>BS Computer Science</option>
                    <option value="BS Information Systems" {{ old('program') == 'BS Information Systems' ? 'selected' : '' }}>BS Information Systems</option>
                    <option value="Computer Engineering" {{ old('program') == 'Computer Engineering' ? 'selected' : '' }}>Computer Engineering</option>
                </select>
            </div>

            <div class="form-group">
                <label>Complete Address</label>
                <textarea name="address" rows="3" required>{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label>Profile Photo</label>
                <input type="file" name="profile_photo" accept="image/*" required>
            </div>

            <button type="submit">✅ Register Student</button>
        </form>
    </div>
</body>
</html>