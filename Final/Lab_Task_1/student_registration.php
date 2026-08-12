<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>
    <center>
        <h2>Student Registration</h2>
    </center>
 
<?php
// PHP VALIDATION LOGIC
 
$studentName = $username = $email = $phone = $age = $password = $confirmPassword = $studentID = $website = $dob = "";
$nameErr = $usernameErr = $emailErr = $phoneErr = $ageErr = $passwordErr = $confirmPasswordErr = $studentIDErr = $websiteErr = $dobErr = "";
 
 
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
   
    // Name Validation -

    if (empty($_POST["studentName"]))
    {
        $nameErr = "Full Name is required";
    }
    else
    {
        $studentName = $_POST["studentName"];

        // Checks if only letters and spaces are allowed -
        if (!preg_match("/^[a-zA-Z ]*$/", $studentName))
        {
            $nameErr = "Only alphabetic characters and spaces allowed";
        }

        // Checks name's length -
        else if (strlen($studentName) < 3 || strlen($studentName) > 50)
        {
            $nameErr = "Full Name must be within 3-50 characters";
        }
    }
 
    // Username Validation -

    if (empty($_POST["username"]))
    {
        $usernameErr = "Username is required";
    }
    else
    {
        $username = $_POST["username"];

        // Checks if only letters, numbers and underscore are allowed -
        if (!preg_match("/^[a-zA-Z0-9_]*$/", $username))
        {
            $usernameErr = "Only letters, numbers and underscore allowed";
        }

        // Check username's length -
        elseif (strlen($username) < 5 || strlen($username) > 15)
        {
            $usernameErr = "Username must be between 5 and 15 characters";
        }

        // Checks if first character is alphabetic-
        elseif (!preg_match("/^[a-zA-Z]/", $username))
        {
            $usernameErr = "Username must start with an alphabetic character";
        }
    }


    // Email Validation -

    if (empty($_POST["email"]))
    {
        $emailErr = "Email Address is required";
    }
    else
    {
        $email = $_POST["email"];

        // Checks if email is valid -
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {
            $emailErr = "Invalid email format";
        }

        // Checks if email ends with .com, .org or .edu -
        elseif (!preg_match("/\.(com|org|edu)$/i", $email))
        {
            $emailErr = "Email must end with .com, .org or .edu";
        }
    }


    // Phone Number Validation -

    if (empty($_POST["phone"]))
    {
        $phoneErr = "Phone Number is required";
    }
    else
    {
        $phone = $_POST["phone"];

        // Checks if phone contains digits only -
        if (!preg_match("/^[0-9]+$/", $phone))
        {
            $phoneErr = "Phone Number must contain digits only";
        }

        // Checks phone number length separately -
        elseif (strlen($phone) != 11)
        {
            $phoneErr = "Phone Number must contain exactly 11 digits";
        }

        // Checks phone starting rule separately
        elseif (substr($phone, 0, 2) != "01")
        {
            $phoneErr = "Phone Number must start with 01";
        }
    }


    // Age Validation -

    if (empty($_POST["age"]))
    {
        $ageErr = "Age is required";
    }
    else
    {
        $age = $_POST["age"];

        // Checks if age is numeric -
        if (!is_numeric($age))
        {
            $ageErr = "Age must contain a numeric value";
        }

        // Checks the age range -
        elseif ($age < 18 || $age > 30)
        {
            $ageErr = "Age must be between 18 and 30";
        }
    }


    // Password Validation -

    if (empty($_POST["password"]))
    {
        $passwordErr = "Password is required";
    }
    else
    {
        $password = $_POST["password"];

        // Checks minimum password length -
        if (strlen($password) < 8)
        {
            $passwordErr = "Password must contain at least 8 characters";
        }

        // Checks for at least one uppercase letter -
        elseif (!preg_match("/[A-Z]/", $password))
        {
            $passwordErr = "Password must contain at least one uppercase letter";
        }

        // Checks for at least one numeric digit -
        elseif (!preg_match("/[0-9]/", $password))
        {
            $passwordErr = "Password must contain at least one numeric digit";
        }

        // Check for at least one special character
        elseif (!preg_match("/[@#$%]/", $password))
        {
            $passwordErr = "Password must contain at least one of @, #, $, %";
        }
    }


    // Confirm Password Validation -

    if (empty($_POST["confirmPassword"]))
    {
        $confirmPasswordErr = "Confirm Password is required";
    }
    else
    {
        $confirmPassword = $_POST["confirmPassword"];

        // Checks if Confirm Password matches Password -
        if ($confirmPassword !== $password)
        {
            $confirmPasswordErr = "Confirm Password must exactly match Password";
        }
    }


    // Student ID Validation -

    if (empty($_POST["studentID"]))
    {
        $studentIDErr = "Student ID is required";
    }
    else
    {
        $studentID = $_POST["studentID"];

        // Checks Student ID format -
        if (!preg_match("/^[0-9]{2}-[0-9]{5}-[0-9]$/", $studentID))
        {
            $studentIDErr = "Student ID must follow the format XX-XXXXX-X";
        }
    }


    // Website Validation -

    if (empty($_POST["website"]))
    {
        $websiteErr = "Personal Website is required";
    }
    else
    {
        $website = $_POST["website"];

        // Checks if website starts with http:// or https:// -
        if (!preg_match("/^https?:\/\//i", $website))
        {
            $websiteErr = "Website must begin with http:// or https://";
        }

        // Checks if website is a valid URL -
        elseif (!filter_var($website, FILTER_VALIDATE_URL))
        {
            $websiteErr = "Invalid website URL";
        }
    }


    // DOB Validation -

    if (empty($_POST["dob"]))
    {
        $dobErr = "Date of Birth is required";
    }
    else
    {
        $dob = $_POST["dob"];
    }
}

?>
 

<form method="post" action="">

    Full Name:
    <input type="text" name="studentName"
           value="<?php echo htmlspecialchars($studentName); ?>">

    <span style="color:red">
        * <?php echo $nameErr; ?>
    </span>

    <br><br>


    Username:
    <input type="text" name="username"
           value="<?php echo htmlspecialchars($username); ?>">

    <span style="color:red">
        * <?php echo $usernameErr; ?>
    </span>

    <br><br>


    Email Address:
    <input type="text" name="email"
           value="<?php echo htmlspecialchars($email); ?>">

    <span style="color:red">
        * <?php echo $emailErr; ?>
    </span>

    <br><br>


    Phone Number:
    <input type="text" name="phone"
           value="<?php echo htmlspecialchars($phone); ?>">

    <span style="color:red">
        * <?php echo $phoneErr; ?>
    </span>

    <br><br>


    Age:
    <input type="text" name="age"
           value="<?php echo htmlspecialchars($age); ?>">

    <span style="color:red">
        * <?php echo $ageErr; ?>
    </span>

    <br><br>


    Password:
    <input type="password" name="password">

    <span style="color:red">
        * <?php echo $passwordErr; ?>
    </span>

    <br><br>


    Confirm Password:
    <input type="password" name="confirmPassword">

    <span style="color:red">
        * <?php echo $confirmPasswordErr; ?>
    </span>

    <br><br>


    Student ID:
    <input type="text" name="studentID"
           value="<?php echo htmlspecialchars($studentID); ?>">

    <span style="color:red">
        * <?php echo $studentIDErr; ?>
    </span>

    <br><br>


    Personal Website:
    <input type="text" name="website"
           value="<?php echo htmlspecialchars($website); ?>">

    <span style="color:red">
        * <?php echo $websiteErr; ?>
    </span>

    <br><br>


    Date of Birth:
    <input type="date" name="dob"
           value="<?php echo htmlspecialchars($dob); ?>">

    <span style="color:red">
        * <?php echo $dobErr; ?>
    </span>

    <br><br>


    <input type="submit" name="submit" value="Register">

</form>
 
<?php

// Checks whether all validation rules passed -
if ($_SERVER["REQUEST_METHOD"] == "POST" &&
    empty($nameErr) &&
    empty($usernameErr) &&
    empty($emailErr) &&
    empty($phoneErr) &&
    empty($ageErr) &&
    empty($passwordErr) &&
    empty($confirmPasswordErr) &&
    empty($studentIDErr) &&
    empty($websiteErr) &&
    empty($dobErr))
    {

    echo "<h3>Registration Successful!</h3>";

    echo "Full Name: " . htmlspecialchars($studentName) . "<br>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Student ID: " . htmlspecialchars($studentID) . "<br>";
    echo "Email Address: " . htmlspecialchars($email) . "<br>";
    }
?>
</body>
</html>

// Answer to the Questions: 

// 1.
// htmlspecialchars() converts special characters like <, >, ", ' into HTML entities, preventing XSS attacks when outputting user-submitted data back into the browser.

// 2.
// Client-side HTML validation for example - "required" or "type=email" can be bypassed easily by disabling JavaScript or editing the DOM, so server-side validation is the only reliable enforcement for security and data integrity.

// 3.
// Age is an example where validation order matters because the numeric check must be completed before checking the age range. Each field has its own error message and only the first applicable validation error for that field is displayed.