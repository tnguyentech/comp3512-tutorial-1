<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
</head>
<body>
    <h1>Registration Form</h1>

    <form action="process.php" method="post">
        <!-- First Name -->
        <div>
            <label for="firstName">First Name:</label>
            <input type="text" id="firstName" name="firstName" placeholder="Enter your first name" required>
        </div>

        <!-- Last Name -->
        <div>
            <label for="lastName">Last Name:</label>
            <input type="text" id="lastName" name="lastName" placeholder="Enter your last name" required>
        </div>

        <!-- Email -->
        <div>
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <!-- Password -->
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter a password" required>
        </div>

        <!-- Program (select) -->
        <div>
            <label for="program">Program:</label>
            <select id="program" name="program" required>
                <option value="">-- Select a program --</option>
                <option value="web">Web Development</option>
                <option value="cis">Computer Information Systems</option>
                <option value="cs">Computer Science</option>
            </select>
        </div>

        <!-- Study Mode (radio buttons) -->
        <div>
            <span>Study Mode:</span><br>
            <label>
                <input type="radio" name="studyMode" value="full-time" required>
                Full-time
            </label><br>
            <label>
                <input type="radio" name="studyMode" value="part-time">
                Part-time
            </label>
        </div>

        <!-- Submit -->
        <div>
            <button type="submit">Register</button>
        </div>
    </form>
</body>
</html>
