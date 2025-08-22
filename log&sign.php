<?php
include ('mail.php');


$message = "";
$logmessage = "";

if (isset($_POST['signup'])) {

    $user_name = $_POST['user_name'];
    $user_email = $_POST['user_email'];
    //  $user_email ="mohamedtarekbadr047@gmail.com";
    $user_phone = $_POST['user_phone'];
    $user_password = $_POST['user_password'];
    $confirm_password = $_POST['confirm_password'];
    $hashpassword = password_hash($user_password, PASSWORD_DEFAULT);
    $gender = $_POST['gender'];



    $select = "SELECT * FROM `user` WHERE `user_email` = '$user_email'";
    $run_select = mysqli_query($connect, $select);
    $rows = mysqli_num_rows($run_select);

    $uppercase = preg_match('@[A-Z]@', $user_password);
    $lowercase = preg_match('@[a-z]@', $user_password);
    $numbers = preg_match('@[0-9]@', $user_password);
    $specialChars = preg_match('@[^\w]@', $user_password);

    if (empty($user_name) || empty($user_email) || empty($user_phone) || empty($user_password) || empty($confirm_password) || empty($gender)) {
        $message = "Please fill all the required fields.";
    } elseif ($user_password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (!$uppercase || !$lowercase || !$numbers || !$specialChars) {
        $message = "Password must contain an uppercase letter, a lowercase letter, a number, and a special character.";
    } elseif ($rows > 0) {
        $message = "Email already taken.";
    } elseif (strlen($user_phone) != 11) {
        $message = "phone invalid";
    } else {
        $avatar_id = ($gender === 'Male') ? 1 : 2;
        $role_id = 1;
        // $_SESSION['user_email'] = $user_email;
        // $user_email = $_SESSION['user_email'];
        $_SESSION['user_name'] = $user_name;
        $_SESSION['user_email'] = $user_email;
        $_SESSION['user_phone'] = $user_phone;
        $_SESSION['hashpassword'] = $hashpassword;
        $_SESSION['avatar_id'] = $avatar_id;
        $_SESSION['role_id'] = $role_id;
        $_SESSION['gender'] = $gender;

        $rand = rand(1000, 9999);
        $_SESSION['otp'] = $rand;
        $_SESSION['otp_expiration'] = time() + 60;
        
        $msg = "Hello dear,
                   Your OTP number is $rand";

        $mail->setFrom('jana.ayoub.004@gmail.com', 'plaNest');          //sender mail address , website name
        $mail->addAddress($user_email);      //reciever mail address
        $mail->isHTML(true);
        $mail->Subject = 'Activation code';             //mail subject
        $mail->Body = ($msg);                  //mail content
        $mail->send();








        header('Location:signup_otp.php');


    }
}

//start for the login backend


if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $select = "SELECT * FROM `user` where `user_email`='$email'";
    $runSelect = mysqli_query($connect, $select);
    $rows = mysqli_num_rows($runSelect);
    // echo $email;
    // echo $password;
    if ($rows == 1) {
        $fetch = mysqli_fetch_assoc($runSelect);
        $hashedPassword = $fetch['user_password'];
        if (password_verify($password, $hashedPassword)) {
            $user_id = $fetch['user_id'];
            $email = $fetch['user_email'];
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            header("Location:home.php");


             // Update the user_id in project members table if it is NULL
             $join = "SELECT * FROM `project members` WHERE `member` = '$email' AND `user_id` IS NULL";
             $run_join = mysqli_query($connect, $join);
             
             if (mysqli_num_rows($run_join) > 0) {
                 $update = "UPDATE `project members` SET `user_id` = '$user_id' WHERE `member` = '$email' AND `user_id` IS NULL";
                 $run_update = mysqli_query($connect, $update);
             }
 
             // Update the assignee_id in task table if it is NULL
             $join2 = "SELECT * FROM `task` WHERE `assignee_email` = '$email' AND `assignee_id` IS NULL";
             $run_join2 = mysqli_query($connect, $join2);
             
             if (mysqli_num_rows($run_join2) > 0) {
                 $update2 = "UPDATE `task` SET `assignee_id` = '$user_id' WHERE `assignee_email` = '$email' AND `assignee_id` IS NULL";
                 $run_update2 = mysqli_query($connect, $update2);
             }
 
             // Redirect to home page
             header("Location:home.php");
         } else {
             $logmessage = "Wrong password";
         }
     } else {
         $logmessage = "Enter correct data";
     }
 }


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="css/log&sign.css">
    <title>To-Do Hero</title>
</head>

<body>
    <div class="semi-body">
        <form method="post">
            <div class="form-structor">
                <div class="signup">
                    <h2 class="form-title" id="signup"><span>or</span>Sign up</h2>



                    <div class="form-holder">
                        <div class="input-0">
                            <div class="input-1">
                                <label for="username">Username:</label>
                                <div class="icons">
                                    <input type="text" id="username" class="input" placeholder="Username"
                                        name="user_name" />
                                    <i class="fa-solid fa-user"></i>
                                </div>
                            </div>
                            <div class="input-1">
                                <label for="phone">Phone:</label>
                                <div class="icons">
                                    <input type="number" id="phone" class="input" placeholder="Enter Your Number"
                                        name="user_phone" />
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                            </div>
                        </div>
                        <div class="input-1">
                            <label for="email">Email:</label>
                            <div class="icons">
                                <input type="email" id="email" class="input" placeholder="Enter Your email"
                                    name="user_email" />
                                <i class="fa-solid fa-envelope icon3 "></i>
                            </div>
                        </div>

                        <div class="input-1">
                            <label for="password">Password:</label>
                            <div class="icons">
                                <input type="password" id="password" class="input" placeholder="Enter Your Password"
                                    name="user_password" />
                                <i class="fa-solid fa-lock icon3 "></i>
                            </div>
                        </div>
                        <div class="input-1">
                            <label for="Confirm">Confirm Password:</label>
                            <div class="icons">
                                <input type="password" id="Confirm" class="input" placeholder="Confirm Your Password"
                                    name="confirm_password" />
                                <i class="fa-solid fa-lock icon3 "></i>
                            </div>
                        </div>
                        <div class="input-1 extra">
                            <label class="gender" for="gender">Gender:</label>
                            <div class="radio-group">
                                <input class="check" type="radio" id="male" name="gender" value="Male" required>
                                <label for="male">Male</label>
                            </div>
                            <div class="radio-group">
                                <input class="check" type="radio" id="female" name="gender" value="Female" required>
                                <label for="female">Female</label>
                            </div>
                        </div>
                        <div class="check-it">
                            <input type="checkbox" id="termsCheckbox">
                            <label class="check-it" for="termsCheckbox">I have read and agree to the <a href="#">Terms
                                    and Conditions.</a></label>
                        </div>
                    </div>
                    <button class="submit-btn" name="signup">Sign up</button>
                </div>
        </form>
        <form method="post">
            <div class="login slide-up">
                <div class="center">
                    <h2 class="form-title" id="login"><span>or</span>Log in</h2>

                    <div class="form-holder">
                        <div class="input-1">
                            <label for="email">Email:</label>
                            <div class="icons">
                                <input type="email" id="email" class="input" placeholder="Enter Your Email"
                                    name="email" />
                                <i class="fa-solid fa-envelope icon2"></i>
                            </div>
                        </div>
                        <div class="input-1">
                            <label for="password">Password:</label>
                            <div class="icons">
                                <input type="password" id="password" class="input" placeholder="Enter Your Password"
                                    name="password" />
                                <i class="fa-solid fa-lock icon3 "></i>
                            </div>
                        </div>
                    </div>

                    <a href="checkemail.php" class="forget-password"> <i class="fa-solid fa-key"></i>Forget Password<a>
                            <button class="submit-btn" name="login">Log in</button>
                            <?php if ($logmessage): ?>
                                <div class="message"><?php echo $logmessage; ?></div>
                            <?php endif; ?>
                </div>
            </div>
            <?php if ($message): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>
        </form>
    </div>
    <!-- BUTTON TO UP START -->
    <span class="up" id="up">
        <i class="fa-solid fa-angles-up"></i>
    </span>
    <!-- BUTTON TO UP START -->
    <script src="js/main.js"></script>
</body>

</html>