<?php

session_start();

if (!isset($_SESSION["user"])) {

    header("Location: login.php");
    exit;
}

$username = $_SESSION["user"];

$initial = strtoupper(
        substr($username, 0, 1)
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Portfolio</title>

    <link rel="stylesheet"
          href="../assets/style.css">

</head>


<body class="dash-page">


<div class="dash-main">


    <!-- TOP BAR -->

    <div class="dash-topbar">

        <h1 class="dash-title">

            Hello,
            <span>
                <?php echo htmlspecialchars($username); ?>
            </span>

            👋

        </h1>


        <div class="dash-user">

            <div class="dash-avatar">

                <?php echo htmlspecialchars($initial); ?>

            </div>


            <div class="dash-user">

                <a href="../Index.html" class="btn-portfolio">
                    View Portfolio
                </a>

                <a href="logout.php" class="btn-logout">
                    Logout
                </a>
            </div>
        </div>

    </div>



    <!-- WELCOME -->

    <div class="welcome">

        <div class="welcome-icon">
            💼
        </div>

        <p>
            Welcome to your dashboard!
            From here you can manage your portfolio content.
        </p>

    </div>



    <!-- DASHBOARD CARDS -->

    <div class="dash-cards">


        <!-- MESSAGES -->

        <a
                href="messages.php"
                class="dash-card"
        >

            <div class="dash-card-icon">
                📬
            </div>

            <div class="dash-card-label">
                Messages
            </div>

            <div class="dash-card-sub">
                View all contact messages
            </div>

        </a>



        <!-- SKILLS -->

        <a
                href="skills_dashboard.php"
                class="dash-card"
        >

            <div class="dash-card-icon">
                🎯
            </div>

            <div class="dash-card-label">
                Skills
            </div>

            <div class="dash-card-sub">
                Manage your skills
            </div>

        </a>



        <!-- PROJECTS -->

        <a
                href="projects_dashboard.php"
                class="dash-card"
        >

            <div class="dash-card-icon">
                🚀
            </div>

            <div class="dash-card-label">
                Projects
            </div>

            <div class="dash-card-sub">
                Manage your projects
            </div>

        </a>


    </div>


</div>


</body>

</html>