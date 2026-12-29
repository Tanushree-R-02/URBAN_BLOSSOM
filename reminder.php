<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Reminder - Urban Blossoms</title>
    <link rel="stylesheet" href="css/reminder.css">
    <link rel="stylesheet" href="css/home.css">
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="nav-container">

            <div class="logo">URBAN BLOSSOMS</div>

            <div class="icons">
                <a href="index.php" title="Home">🏠</a>
                <a href="wishlist.php" title="Wishlist">❤</a>
                <a href="products.php" title="Products">🛍</a>
                <a href="cart.php" title="Cart">🛒</a>
                <a href="orders.php" title="Orders">📦</a>
                <a href="account.php" title="My Account">👤</a>
                <a href="reminder.php" title="Reminders">📅</a>
            </div>

        </div>
    </header>


    <!-- REMINDER SECTION -->

    <div class="container">

        <h2>🎉 Reminder</h2>

        <div class="preview">
            <strong id="previewName">Name</strong><br>
            <span id="previewOccasion">Occasion</span><br>
            <span id="previewDate">Date</span>
        </div>

        <form id="reminderForm">

            <input type="text" id="name" placeholder="Enter Name">

            <div class="occasion-buttons">
                <button type="button" onclick="setOccasion(this,'Birthday')">
                    🎂 Birthday
                </button>

                <button type="button" onclick="setOccasion(this,'Anniversary')">
                    💕 Anniversary
                </button>

                <button type="button" onclick="setOccasion(this,'Event')">
                    🎊 Event
                </button>
            </div>

            <input type="date" id="date">

            <input type="text" id="relation"
                placeholder="Relationship (Optional)">

            <button type="submit" class="save-btn">
                💾 Save Reminder
            </button>

        </form>

        <h3>📅 Saved Reminders</h3>

        <ul id="reminderList"></ul>

    </div>


    <!-- JAVASCRIPT -->

    <script>
        let selectedOccasion = "";

        // Select Occasion
        function setOccasion(btn, type) {

            selectedOccasion = type;

            document.querySelectorAll(".occasion-buttons button")
                .forEach(b => b.classList.remove("active"));

            btn.classList.add("active");

            document.getElementById("previewOccasion").innerText = type;
        }


        // Live Preview
        document.getElementById("name").addEventListener("input", function() {
            document.getElementById("previewName").innerText =
                this.value || "Name";
        });

        document.getElementById("date").addEventListener("input", function() {
            document.getElementById("previewDate").innerText =
                this.value || "Date";
        });


        // Load Reminders
        function loadReminders() {

            const list = document.getElementById("reminderList");
            list.innerHTML = "";

            let reminders =
                JSON.parse(localStorage.getItem("reminders")) || [];

            let today = new Date();
            let todayStr = today.getFullYear() + "-" +
                String(today.getMonth() + 1).padStart(2, "0") + "-" +
                String(today.getDate()).padStart(2, "0");

            reminders.forEach((r, index) => {

                let li = document.createElement("li");

                let eventDate = new Date(r.date + "T00:00:00");
                let todayDate = new Date(todayStr + "T00:00:00");

                let diffTime = eventDate - todayDate;
                let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                if (r.date === todayStr) {
                    li.classList.add("today");
                } else if (diffDays > 0 && diffDays <= 7) {
                    li.classList.add("upcoming");
                }

                let details = document.createElement("div");

                let title = document.createElement("strong");
                title.textContent = r.name;

                details.appendChild(title);
                details.appendChild(document.createElement("br"));
                details.append("Occasion: " + r.occasion);
                details.appendChild(document.createElement("br"));
                details.append("Date: " + r.date);
                details.appendChild(document.createElement("br"));
                details.append("Relationship: " + (r.relation || "Not specified"));

                let deleteBtn = document.createElement("button");
                deleteBtn.textContent = "🗑 Delete";
                deleteBtn.type = "button";
                deleteBtn.onclick = function() {
                    deleteReminder(index);
                };

                li.appendChild(details);
                li.appendChild(deleteBtn);

                list.appendChild(li);

            });
        }


        // Delete Reminder
        function deleteReminder(index) {

            let reminders =
                JSON.parse(localStorage.getItem("reminders")) || [];

            reminders.splice(index, 1);

            localStorage.setItem("reminders", JSON.stringify(reminders));

            loadReminders();
        }


        // Validation and Save
        document.getElementById("reminderForm")
            .addEventListener("submit", function(e) {

                e.preventDefault();

                let name = document.getElementById("name").value.trim();
                let date = document.getElementById("date").value;
                let relation = document.getElementById("relation").value.trim();

                if (name === "") {
                    alert("Please enter name");
                    return;
                }

                if (selectedOccasion === "") {
                    alert("Please select occasion");
                    return;
                }

                if (date === "") {
                    alert("Please select date");
                    return;
                }

                let reminders =
                    JSON.parse(localStorage.getItem("reminders")) || [];

                reminders.push({
                    name: name,
                    occasion: selectedOccasion,
                    date: date,
                    relation: relation
                });

                localStorage.setItem("reminders", JSON.stringify(reminders));

                alert("Reminder Saved 🎉");

                this.reset();

                selectedOccasion = "";

                document.querySelectorAll(".occasion-buttons button")
                    .forEach(b => b.classList.remove("active"));

                document.getElementById("previewName").innerText = "Name";
                document.getElementById("previewOccasion").innerText = "Occasion";
                document.getElementById("previewDate").innerText = "Date";

                loadReminders();

            });


        // Initial Load
        loadReminders();
    </script>

</body>

</html>