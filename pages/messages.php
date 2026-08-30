<?php

session_start();

require_once __DIR__ . "/../classes/Message.php";


if (!isset($_SESSION["user"])) {

    header("Location: login.php");
    exit;
}


$msg = new Message();

$messages = $msg->getAll();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Messages | Portfolio</title>

    <link rel="stylesheet"
          href="../assets/style.css">

</head>


<body class="dash-page">


<div class="dash-main">


    <!-- TOP BAR -->

    <div class="dash-topbar">

        <h1 class="dash-title">

            📬
            <span>Messages</span>

        </h1>


        <a
                href="dashboard.php"
                class="btn-logout"
        >
            ← Back
        </a>

    </div>



    <!-- TABLE -->

    <div class="messages-table-wrap">

        <table class="messages-table">


            <thead>

            <tr>

                <th>#</th>

                <th>Name</th>

                <th>Email</th>

                <th>Subject</th>

                <th>Message</th>

                <th>Date</th>

            </tr>

            </thead>



            <tbody>


            <?php if (count($messages) == 0) { ?>

                <tr>

                    <td
                            colspan="6"
                            style="text-align:center; color:#9b938e;"
                    >
                        No messages yet.
                    </td>

                </tr>


            <?php } else { ?>


                <?php foreach ($messages as $row) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row["id"]); ?>
                        </td>


                        <td>
                            <?php

                            echo htmlspecialchars(
                                    $row["first_name"] .
                                    " " .
                                    $row["last_name"]
                            );

                            ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($row["email"]); ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($row["subject"]); ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($row["message"]); ?>
                        </td>


                        <td>
                            <?php echo htmlspecialchars($row["sent_at"]); ?>
                        </td>

                    </tr>

                <?php } ?>


            <?php } ?>


            </tbody>

        </table>

    </div>


</div>


</body>

</html>