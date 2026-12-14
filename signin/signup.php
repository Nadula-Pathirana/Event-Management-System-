<?php
    include_once 'header.php'; 
?>   
    <div class="signin-container">
        <h2>Sign Up</h2>
        <form action="includes/signup.inc.php" method="POST">
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="email" placeholder="Email" required>
            <input type="text" name="uid" placeholder="Username" required>
            <input type="password" name="pwd" placeholder="Password" required>
            <input type="password" name="pwdrepeat" placeholder="Repeat Password" required>
            <button type="submit" name="submit">Register</button>
        </form>
        <div class="links">
            <a href="login.php">Already have an account?</a>
        </div>
        <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "emptyinput") {
                    echo "<p>Please fill in all fields.</p>";
                } else if ($_GET["error"] == "invaliduid") {
                    echo "<p>Choose a proper username.</p>";
                } else if ($_GET["error"] == "invalidemail") {
                    echo "<p>Choose a proper email.</p>";
                } else if ($_GET["error"] == "pwdnotmatch") {
                    echo "<p>Passwords don't match.</p>";
                } else if ($_GET["error"] == "usernametaken") {
                    echo "<p>Username or email already taken.</p>";
                } else if ($_GET["error"] == "stmtfailed") {
                    echo "<p>Something went wrong. Try again.</p>";
                } else if ($_GET["error"] == "none") {
                    echo "<p>Signup successful!</p>";
                }
            }
        ?>
    </div>
<?php
    include_once 'footer.php'; 
?>  
 