
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>STUDENT REGISTRATION</h1>
        <p>College Online Application Portal</p>
        <p>Academic Year 2026-2027</p>
    </div>

    <form id="registrationForm" action="register.php" method="POST">

        <h2>Personal Information</h2>
        

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name"
                   placeholder="Enter your full name"
                   maxlength="100" required>
        </div>

        <div class="form-group">
            <label>USN / Registration Number</label>
            <input type="text" name="usn"
                   placeholder="Enter your USN"
                   maxlength="20" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="tel" name="mobile"
                   placeholder="10-digit mobile number"
                   pattern="[0-9]{10}" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob"
                   max="2026-12-29" required>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="Female">Female</option>
                <option value="Male">Male</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <h2>Academic Information</h2>

        <div class="form-group">
            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="CSE">Computer Science</option>
                <option value="ISE">Information Science</option>
                <option value="ECE">Electronics</option>
                <option value="EEE">Electrical</option>
                <option value="ME">Mechanical</option>
                <option value="Civil">Civil</option>
            </select>
        </div>

        <div class="form-group">
            <label>Year of Study</label>
            <select name="year_of_study" required>
                <option value="">Select Year</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address"
                      placeholder="Enter your complete address"
                      maxlength="1000" required></textarea>
        </div>

        <h2>Account Information</h2>

        <div class="form-group">
            <label>Password</label>
            <input type="password" id="password"
                   name="password" minlength="8"
                   placeholder="Minimum 8 characters"
                   required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" id="confirmPassword"
                   placeholder="Re-enter your password"
                   required>
        </div>

        <p id="message" role="alert"></p>

        <div class="buttons">
            <button type="submit">Register Now</button>
            <button type="reset" class="reset">Reset</button>
        </div>

    </form>

    <div class="footer">
        <p>Online Student Registration System</p>
        <p>All Rights Reserved</p>
    </div>

</div>

<script src="script.js"></script>
<footer class="student-footer">
    <p>Designed by: Dhanalakshmi B.C</p>
    <p>USN: 4YG24CS040</p>
</footer>

</body>
</html>
</body>
</html>

