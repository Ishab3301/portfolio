<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Portfolio 95</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="desktop">
        <div class="icon" data-window="about">
            <img src="icons/thispc.png" alt="">
            <span>About Me</span>
        </div>
        <div class="icon" data-window="projects">
            <img src="icons/projects.png" alt="">
            <span>Projects</span>
        </div>
        <div class="icon" data-window="skills">
            <img src="icons/folder.png" alt="">
            <span>Skills</span>
        </div>
        <div class="icon" data-window="resume">
            <img src="icons/resume.png" alt="">
            <span>Resume</span>
        </div>
        <div class="icon" data-window="contact">
            <img src="icons/contact.png" alt="">
            <span>Contact</span>
        </div>
    </div>

    <!-- Windows -->
    <div id="window-container"></div>

    <!-- Notification Container -->
    <div id="notification-area"></div>

    <!-- Taskbar -->
    <div id="taskbar">
        <div id="start-button">
            <img src="icons/start.jpg" alt="Start">
        </div>
        <div id="quick-launch">
            <img src="icons/browser.png" title="Browser" data-window="browser">
            <img src="icons/notepad.png" title="Notepad" data-window="notepad">
            <img src="icons/games.png" title="Games" data-window="games">
            <img src="icons/calculator.jpg" title="calculator" data-window="calculator">
        </div>

        <div id="divider"></div>
        <div id="clock"></div>
    </div>

    <!-- Start Menu -->
    <div id="start-menu" class="hidden">
        <ul>
            <li id="admin-login">Admin Login</li>
            <li id="my-profile">My Profile</li>
            <li id="restart">Restart</li>
            <li id="shutdown">Shutdown</li>
        </ul>
    </div>

    <script src="script.js"></script>
</body>

</html>