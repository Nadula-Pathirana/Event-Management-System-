<?php
    include_once 'header.php'; 
?>   
    <div class="signin-container">
        <h2>Sign In</h2>
        <form action="includes/login.inc.php" method="post">
            <input type="text" name="uid" placeholder="Username or Email" required>
            <input type="password" name="pwd" placeholder="Password" required>
            <button type="submit" name="submit">Sign In</button>
        </form>
        <div class="links">
            <a href="signup.php">Create an account</a>
        </div>
        <?php
            if (isset($_GET["error"])) {
                if ($_GET["error"] == "emptyinput") {
                    echo "<p>Please fill in all fields.</p>";
                } else if ($_GET["error"] == "wronglogin") {
                    echo "<p>Incorrect login information.</p>";
                } else if ($_GET["error"] == "wrongpassword") {
                    echo "<p>Incorrect password.</p>";
                }
            }
        ?>
    </div>
<?php
    include_once 'footer.php'; 
?> 
  
