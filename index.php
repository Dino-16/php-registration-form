<!----- Model ----->
<?php
    
    $server = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'Your Database';

    try{
        $pdo = new PDO("mysql:host={$server};dbname={$db}", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(Exception $e) {
        die('Connection Failed'. $e->getMessage());
    }

    function register($fname, $lname, $email, $passwordHash, $contact, $age, $gender, $dob, $address, $accountType, $check){
        global $pdo; // Needed to access $pdo inside the function

        $stmt = $pdo->prepare("INSERT INTO Your Database(fname, lname, email, password, contact, age, gender, dob, address, account_type, check) 
                                VALUES(:fname, :lname, :email, :password, :contact, :age, :gender, :dob, :address, :account_type, :check)");

        $success = $stmt->execute([
            ':fname' => $fname,
            ':lname' => $lname,
            ':email' => $email,
            ':password' => $passwordHash,
            ':contact' => $contact,
            ':age' => $age,
            ':gender' => $gender,
            ':dob' => $dob,
            ':address' => $address,
            ':account_type' => $accountType,
            ':checkbox' => $check
        ]);

        return $success ? "Registered Successfully" : "Registration Unsuccessful";

    }

?>

<!----- Controller ----->
<?php

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
        // Sanitize and validate inputs
        $fname = filter_input(INPUT_POST, 'fname', FILTER_SANITIZE_SPECIAL_CHARS);
        $lname = filter_input(INPUT_POST, 'lname', FILTER_SANITIZE_SPECIAL_CHARS);

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

        $password = $_POST['password']; // Passwords are usually hashed directly, not filtered

        $contact = filter_input(INPUT_POST, 'contact', FILTER_SANITIZE_NUMBER_INT);
        $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
        $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_SPECIAL_CHARS);
        $dob = filter_input(INPUT_POST, 'dob', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $accountType = filter_input(INPUT_POST, 'account', FILTER_SANITIZE_SPECIAL_CHARS);
        $check = isset($_POST['checkbox']) ? 1 : 0;

        // Hash password securely
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Optional: Validate required fields before proceeding
        if ($fname && $lname && $email && $password && $contact && $age !== false) {
            $message = register($fname, $lname, $email, $passwordHash, $contact, $age, $gender, $dob, $address, $accountType, $check);
        } else {
            echo "Invalid input detected. Please check your entries.";
        }
    }

?>

<!----- View ----->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="registration">
        <?php echo $message; ?>
        <h1>Registration</h1>
        <p>Please fill out this form for required information</p>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST">

            <fieldset class="input-box-1">
                <label for="first-name"> Enter Your First Name:
                    <input type="text" id="first-name" name="fname" required />
                </label>
                <label for="last-name"> Enter Your Last Name:
                    <input type="text" id="last-name" name="lname" required />
                </label>
                <label for="email"> Enter Your Email:
                    <input type="email" id="email" name="email" required />
                </label>
                <label for="password"> Create Your Password:
                    <input type="password" id="password" name="password" required />
                </label>
            </fieldset>

            <fieldset class="input-box-2">
                <Legend>Personal Information</Legend>
                <label for="contact"> Contact: 
                    <input type="tel" id="contact" pattern="\d{11}" name="contact"  placeholder="Enter a 11-digit phone number" required />
                </label>
                <label for="age"> Age: 
                    <input type="number" id="age" name="age" min="8" max="90" required />
                </label>
                <label for="gender"> Gender: 
                    <div class="gender-options">
                        <label for="male">Male
                            <input type="radio" id="male" name="gender" value="Male" required />
                        </label>
                        <label for="female">Female
                            <input type="radio" id="female" name="gender" value="Female" required />
                        </label>
                    </div>
                </label>
                <label for="dob"> Date of Birth: 
                    <input type="date" id="dob" name="dob" required />
                </label>
                <label for="address"> Address: 
                    <input type="text" id="address" name="address" required />
                </label>
            </fieldset>

            <fieldset>
                <legend>Account Type (Required)</legend>
                <select name="account" id="account">
                    <option value="1">option 1</option>
                    <option value="2">option 2</option>
                    <option value="3">option 3</option>
                    <option value="4">option 4</option>
                    <option value="5">option 5</option>
                </select>
            </fieldset>

            <fieldset>
                <label for="terms-and-condition">
                    <input type="checkbox" class="inline" name="checkbox" />
                    <a href="">Terms and Conditions</a>
                </label>
                <input type="submit"  name="submit" value="Submit" />
            </fieldset>

        </form>
    </div>
</body>
</html>