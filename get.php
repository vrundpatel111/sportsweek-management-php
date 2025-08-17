<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="login-form">
    <header>
        <h1 class="title">sports week </h1>
        <p class="title2">If you signed up in the past, please enter your email and password</p>
    </header>
    <div>
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" placeholder="username" value="<?php echo $inputs['username'] ?? '' ?>">
        <small class="error-message"><?php echo $errors['username'] ?? '' ?></small>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="Enter the password" value="<?php echo $inputs['password'] ?? '' ?>">
        <small class="error-message"><?php echo $errors['password'] ?? '' ?></small>
    </div>
    <div>
    <input type="radio" id="student" name="role" value="student">
    <label for="student">Student</label><br>
    <input type="radio" id="admin" name="role" value="admin">
     <label for="admin">Admin</label><br>
    </div>

    <?php if (!empty($errors['login'])): ?>
        <small class="error-message"><?php echo $errors['login']; ?></small>
    <?php endif; ?>
    <small>Don't have an account? <a href="signup.php" class="signup-page">Register here</a></small>
    <button type="submit">Log in</button>
</form>

<?php
if (isset($_GET['msg'])) {
    echo "<h1>{$_GET['msg']}</h1>";
}

?>