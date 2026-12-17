<?php include "../static/top.php"; ?>
        <form action="/login" method="POST">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Log In</button>
            <h4 class="content text-dark small">Don't have an account? <a href="signup.php">Sign up for free today!</a></h4>
        </form>
<?php include "../static/bottom.php"; ?>