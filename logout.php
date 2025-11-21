<?php
session_start();        // Starts or resumes the session
session_unset();        // Clears all session variables (username, role, etc.)
session_destroy();      // Fully ends the session

header("Location: login.html");  // Redirects to login page
exit;
