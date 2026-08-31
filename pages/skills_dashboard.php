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
            🎯 <span>Skills</span>
        </h1>

        <div>
            <button class="btn-send" onclick="openAdd()">+ Add Skill</button>
            <a href="dashboard.php" class="btn-logout">← Back</a>
        </div>
    </div>

    <!-- MAIN FEEDBACK -->
    <div
            id="skillFeedback"
            class="form-feedback"
    ></div>

    <!-- ADD MODAL -->
    <div id="addModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <h2 class="modal-title">
                ➕ Add <span>Skill</span>
            </h2>

            <div id="addModalFeedback" class="form-feedback"></div>

            <input class="form-field" type="text" id="addIcon" placeholder="Image URL / Icon Path" />
            <input class="form-field" type="text" id="addName" placeholder="Skill Name" />
            <input class="form-field" type="text" id="addDesc" placeholder="Description" />
            <input class="form-field" type="number" id="addLevel" placeholder="Level (0-100)" min="0" max="100" />

            <div class="modal-actions">
                <button class="btn-send" onclick="saveAdd()">Add Skill</button>
                <button class="btn-cancel" onclick="closeAdd()">Cancel</button>
            </div>
        </div>
    </div>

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

            <div id="editModalFeedback" class="form-feedback"></div>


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
       FEEDBACK FUNCTION
       ========================================================= */

    function showFeedback(type, message, targetId = "skillFeedback") {
        var feedback = document.getElementById(targetId);
        if (!feedback) return;

        feedback.className = "form-feedback " + type;
        feedback.textContent = message;

        setTimeout(function() {
            feedback.className = "form-feedback";
            feedback.textContent = "";
        }, 3000);
    }

    /* =========================================================
       DELETE SKILL
       ========================================================= */

    function deleteSkill(id) {

        if (!confirm("Are you sure you want to delete this skill?")) {
            return;
        }

        var formData = new FormData();
        formData.append("id", id);

        var request = new XMLHttpRequest();
        request.open("POST", "../api/delete_skill.php");

        request.onload = function() {
            if (request.status === 200) {
                try {
                    var result = JSON.parse(request.responseText);
                    if (result.success === true) {
                        var row = document.getElementById("row-" + id);
                        if (row) row.remove();
                        showFeedback("success", "✅ Skill deleted successfully!");
                    } else {
                        showFeedback("error", "⚠️ " + result.message);
                    }
                } catch (e) {
                    showFeedback("error", "⚠️ Server Error: Invalid response format.");
                }
            } else {
                showFeedback("error", "⚠️ HTTP Error: " + request.status);
            }
        };

        request.send(formData);
    }

    /* =========================================================
       OPEN / CLOSE EDIT
       ========================================================= */

    function openEdit(id, icon, name, desc, level) {
        document.getElementById("editId").value = id;
        document.getElementById("editIcon").value = icon;
        document.getElementById("editName").value = name;
        document.getElementById("editDesc").value = desc;
        document.getElementById("editLevel").value = level;

        document.getElementById("editModal").style.display = "flex";
    }

    function closeEdit() {
        document.getElementById("editModal").style.display = "none";
    }

    /* =========================================================
       SAVE EDIT
       ========================================================= */

    function saveEdit() {
        var id = document.getElementById("editId").value;
        var icon = document.getElementById("editIcon").value.trim();
        var name = document.getElementById("editName").value.trim();
        var desc = document.getElementById("editDesc").value.trim();
        var level = document.getElementById("editLevel").value.trim();

        if (icon === "" || name === "" || desc === "" || level === "") {
            showFeedback("error", "⚠️ Please fill in all fields.", "editModalFeedback");
            return;
        }

        if (level < 0 || level > 100) {
            showFeedback("error", "⚠️ Level must be between 0 and 100.", "editModalFeedback");
            return;
        }

        var formData = new FormData();
        formData.append("id", id);
        formData.append("icon", icon);
        formData.append("name", name);
        formData.append("desc", desc);
        formData.append("level", level);

        var request = new XMLHttpRequest();
        request.open("POST", "../api/update_skill.php");

        request.onload = function() {
            if (request.status === 200) {
                try {
                    var result = JSON.parse(request.responseText);
                    if (result.success === true) {
                        closeEdit();
                        showFeedback("success", "✅ Skill updated successfully!");
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showFeedback("error", "⚠️ " + result.message, "editModalFeedback");
                    }
                } catch (e) {
                    showFeedback("error", "⚠️ Response Error: Check PHP file response.", "editModalFeedback");
                }
            } else {
                showFeedback("error", "⚠️ Server Error Code: " + request.status, "editModalFeedback");
            }
        };

        request.send(formData);
    }

    /* =========================================================
       ADD SKILL
       ========================================================= */

    function openAdd() {
        document.getElementById("addIcon").value = "";
        document.getElementById("addName").value = "";
        document.getElementById("addDesc").value = "";
        document.getElementById("addLevel").value = "";

        document.getElementById("addModal").style.display = "flex";
    }

    function closeAdd() {
        document.getElementById("addModal").style.display = "none";
    }

    function saveAdd() {
        var icon = document.getElementById("addIcon").value.trim();
        var name = document.getElementById("addName").value.trim();
        var desc = document.getElementById("addDesc").value.trim();
        var level = document.getElementById("addLevel").value.trim();

        if (icon === "" || name === "" || desc === "" || level === "") {
            showFeedback("error", "⚠️ Please fill in all fields.", "addModalFeedback");
            return;
        }

        if (level < 0 || level > 100) {
            showFeedback("error", "⚠️ Level must be between 0 and 100.", "addModalFeedback");
            return;
        }

        var formData = new FormData();
        formData.append("icon", icon);
        formData.append("name", name);
        formData.append("desc", desc);
        formData.append("level", level);

        var request = new XMLHttpRequest();
        request.open("POST", "../api/add_skill.php");

        request.onload = function() {
            if (request.status === 200) {
                try {
                    var result = JSON.parse(request.responseText);
                    if (result.success === true) {
                        closeAdd();
                        showFeedback("success", "✅ Skill added successfully!");
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        showFeedback("error", "⚠️ " + result.message, "addModalFeedback");
                    }
                } catch (e) {
                    showFeedback("error", "⚠️ Invalid response from server.", "addModalFeedback");
                }
            } else {
                showFeedback("error", "⚠️ Server HTTP Error: " + request.status, "addModalFeedback");
            }
        };

        request.send(formData);
    }
</script>

</body>

</html>