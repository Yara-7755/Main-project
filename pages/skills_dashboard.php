<?php

session_start();

require_once __DIR__ . "/../classes/Skill.php";


if (!isset($_SESSION["user"])) {

    header("Location: login.php");
    exit;
}


$skill = new Skill();

$skills = $skill->getAll();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Skills | Portfolio</title>

    <link rel="stylesheet"
          href="../assets/style.css">

</head>


<body class="dash-page">


<div class="dash-main">


    <!-- TOP BAR -->

    <div class="dash-topbar">

        <h1 class="dash-title">

            🎯
            <span>Skills</span>

        </h1>


        <a
                href="dashboard.php"
                class="btn-logout"
        >
            ← Back
        </a>

    </div>



    <!-- FEEDBACK -->

    <div
            id="skillFeedback"
            class="form-feedback"
    ></div>



    <!-- TABLE -->

    <div class="messages-table-wrap">

        <table class="messages-table">


            <thead>

            <tr>

                <th>#</th>

                <th>Icon</th>

                <th>Name</th>

                <th>Description</th>

                <th>Level</th>

                <th>Actions</th>

            </tr>

            </thead>



            <tbody id="skillsTableBody">


            <?php if (count($skills) == 0) { ?>

                <tr>

                    <td
                            colspan="6"
                            style="text-align:center; color:#9b938e;"
                    >
                        No skills yet.
                    </td>

                </tr>


            <?php } else { ?>


                <?php foreach ($skills as $row) { ?>

                    <tr
                            id="row-<?php echo $row['id']; ?>"
                    >


                        <td>

                            <?php echo htmlspecialchars($row['id']); ?>

                        </td>



                        <td>

                            <img
                                    src="<?php echo htmlspecialchars($row['icon']); ?>"
                                    alt="<?php echo htmlspecialchars($row['name']); ?>"
                            />

                        </td>



                        <td>

                            <?php echo htmlspecialchars($row['name']); ?>

                        </td>



                        <td>

                            <?php echo htmlspecialchars($row['description']); ?>

                        </td>



                        <td>

                            <div class="skill-bar-wrap">

                                <div
                                        class="skill-bar"
                                        style="width:<?php echo $row['level']; ?>%;"
                                ></div>

                            </div>


                            <?php echo htmlspecialchars($row['level']); ?>%

                        </td>



                        <td>


                            <button
                                    class="btn-edit"
                                    onclick="openEdit(
                                    <?php echo $row['id']; ?>,
                                            '<?php echo addslashes($row['icon']); ?>',
                                            '<?php echo addslashes($row['name']); ?>',
                                            '<?php echo addslashes($row['description']); ?>',
                                    <?php echo $row['level']; ?>
                                            )"
                            >

                                ✏️ Edit

                            </button>



                            <button
                                    class="btn-delete"
                                    onclick="deleteSkill(
                                    <?php echo $row['id']; ?>
                                            )"
                            >

                                🗑️ Delete

                            </button>


                        </td>


                    </tr>

                <?php } ?>


            <?php } ?>


            </tbody>

        </table>

    </div>



    <!-- EDIT MODAL -->

    <div
            id="editModal"
            class="modal-overlay"
            style="display:none;"
    >

        <div class="modal-box">


            <h2 class="modal-title">

                ✏️ Edit
                <span>Skill</span>

            </h2>


            <input
                    type="hidden"
                    id="editId"
            />


            <input
                    class="form-field"
                    type="text"
                    id="editIcon"
                    placeholder="Image URL"
            />


            <input
                    class="form-field"
                    type="text"
                    id="editName"
                    placeholder="Skill Name"
            />


            <input
                    class="form-field"
                    type="text"
                    id="editDesc"
                    placeholder="Description"
            />


            <input
                    class="form-field"
                    type="number"
                    id="editLevel"
                    placeholder="Level (0-100)"
                    min="0"
                    max="100"
            />


            <div class="modal-actions">

                <button
                        class="btn-send"
                        onclick="saveEdit()"
                >
                    Save Changes
                </button>


                <button
                        class="btn-cancel"
                        onclick="closeEdit()"
                >
                    Cancel
                </button>

            </div>


        </div>

    </div>


</div>



<script>


    /* =========================================================
       DELETE SKILL
       ========================================================= */

    function deleteSkill(id) {

        if (!confirm(
            "Are you sure you want to delete this skill?"
        )) {
            return;
        }


        var formData = new FormData();

        formData.append("id", id);


        var request = new XMLHttpRequest();

        request.open(
            "POST",
            "delete_skill.php"
        );


        request.onload = function() {

            var result =
                JSON.parse(request.responseText);


            if (result.success == true) {

                document
                    .getElementById("row-" + id)
                    .remove();


                showFeedback(
                    "success",
                    "✅ Skill deleted successfully!"
                );

            } else {

                showFeedback(
                    "error",
                    "⚠️ " + result.message
                );

            }

        };


        request.send(formData);
    }



    /* =========================================================
       OPEN EDIT
       ========================================================= */

    function openEdit(
        id,
        icon,
        name,
        desc,
        level
    ) {

        document.getElementById("editId").value =
            id;

        document.getElementById("editIcon").value =
            icon;

        document.getElementById("editName").value =
            name;

        document.getElementById("editDesc").value =
            desc;

        document.getElementById("editLevel").value =
            level;


        document.getElementById("editModal")
            .style.display = "flex";
    }



    /* =========================================================
       CLOSE EDIT
       ========================================================= */

    function closeEdit() {

        document.getElementById("editModal")
            .style.display = "none";
    }



    /* =========================================================
       SAVE EDIT
       ========================================================= */

    function saveEdit() {

        var id =
            document.getElementById("editId").value;

        var icon =
            document.getElementById("editIcon").value;

        var name =
            document.getElementById("editName").value;

        var desc =
            document.getElementById("editDesc").value;

        var level =
            document.getElementById("editLevel").value;


        if (
            icon == "" ||
            name == "" ||
            desc == "" ||
            level == ""
        ) {

            showFeedback(
                "error",
                "⚠️ Please fill in all fields."
            );

            return;
        }


        if (level < 0 || level > 100) {

            showFeedback(
                "error",
                "⚠️ Level must be between 0 and 100."
            );

            return;
        }


        var formData = new FormData();

        formData.append("id", id);
        formData.append("icon", icon);
        formData.append("name", name);
        formData.append("desc", desc);
        formData.append("level", level);


        var request = new XMLHttpRequest();

        request.open(
            "POST",
            "update_skill.php"
        );


        request.onload = function() {

            var result =
                JSON.parse(request.responseText);


            if (result.success == true) {

                closeEdit();


                showFeedback(
                    "success",
                    "✅ Skill updated successfully!"
                );


                setTimeout(function() {

                    location.reload();

                }, 1500);


            } else {

                showFeedback(
                    "error",
                    "⚠️ " + result.message
                );

            }

        };


        request.send(formData);
    }



    /* =========================================================
       FEEDBACK
       ========================================================= */

    function showFeedback(
        type,
        message
    ) {

        var feedback =
            document.getElementById(
                "skillFeedback"
            );


        feedback.className =
            "form-feedback " + type;


        feedback.textContent =
            message;


        setTimeout(function() {

            feedback.className =
                "form-feedback";

        }, 3000);
    }

</script>


</body>

</html>