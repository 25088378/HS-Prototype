<?php
session_start();
include 'config.php';

$sql = "SELECT * FROM company";
$sql_run = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HS - Stock</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        /* Styling for the three-dot button */
        .more-options-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #333;
            transition: color 0.3s ease;
        }

        .more-options-btn:hover {
            color: #6c00bd;
        }

        /* Popup (modal) styling */
        .popup {
            display: none;
            position: absolute;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            width: 200px;
            padding: 10px;
            z-index: 2;
            transition: opacity 0.3s ease;
        }

        .popup a {
            display: block;
            padding: 10px;
            text-decoration: none;
            color: #333;
            font-size: 14px;
            background-color: #fff;
            transition: background-color 0.2s ease;
        }

        .popup a:hover {
            background-color: #f0f0f0;
        }

        td {
            position: relative;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            overflow: auto;
            padding-top: 100px;
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
            text-align: center;
        }

        .modal-content button {
            padding: 10px 20px;
            margin: 5px;
            background-color: #ff0000;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .modal-content button:hover {
            background-color: #cc0000;
        }

        .modal-content .cancel-btn {
            background-color: #ccc;
        }

        .modal-content .cancel-btn:hover {
            background-color: #999;
        }

        .hide {
            display: none;
        }

                /* Sidebar Styles */
                .sidenav {
            height: 100%;
            width: 0;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: white;
            overflow-x: hidden;
            padding-top: 60px;
            transition: 0.5s;
        }

        .sidenav a {
            padding: 8px 8px 8px 32px;
            text-decoration: none;
            font-size: 18px;
            color:rgb(18, 18, 18);
            display: block;
            transition: 0.3s;
            border-radius: 5px; /* Rounded corners */
        }

        /* Hover effect - glow green */
        .sidenav a:hover {
            color: green;
            box-shadow: 0 0 10px green; /* Green glow effect */
            background-color: rgba(0, 128, 0, 0.2); /* Light green background */
            border: 1px solid green; /* Green border */
        }

        .sidenav .closebtn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }

        /* Hamburger Button */
        .hamburger-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            font-size: 30px;
            cursor: pointer;
            color: white;
            background-color: rgba(0, 0, 0, 0.5); /* Black with 50% transparency */
            padding: 10px;
            border-radius: 100%; /* Keeps it square */
            border: none;
            width: 50px; /* Ensures square shape */
            height: 50px; /* Ensures square shape */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Hover effect - slightly darker */
        .hamburger-btn:hover {
            background-color: rgba(0, 0, 0, 0.7); /* Darker black transparency */
        }

        .btn-hover:hover {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <!-- Hamburger Button -->
    <button class="hamburger-btn" onclick="openNav()">☰</button>

    <!-- Sidebar -->
    <div id="mySidenav" class="sidenav">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
        <a href="home.php">Home</a>
        <a href="preview_stock.php">Stock Items</a>
        <a href="company.php">Company List</a>
        <a href="stk_movement.php">Stock Input / Output</a>
        <a href="preview_stk_history.php">Stock Movement History</a>
        <a href="logout.php" onclick="return confirmLogout();">Logout</a>
    </div>

    <div class="home-button">
        <a href="home.php" class="home-btn">Home</a>
    </div>
    <main class="table" id="customers_table">
        <section class="table__header">
            <h1>Company List</h1>
            <div class="input-group">
                <input type="search" placeholder="Search Data...">
                <img src="images/search.png" alt="">
            </div>
            <button class='input-group btn-hover' style='border: none; font-weight: bold;' onclick="location.href='add_company.php'">Add Company</button>
        </section>
        <section class="table__body">
            <table>
                <thead>
                    <tr>
                        <th>Company ID <span class="icon-arrow">&UpArrow;</span></th>
                        <th>Company Name <span class="icon-arrow">&UpArrow;</span></th>
                        <th>Address <span class="icon-arrow">&UpArrow;</span></th>
                        <th>Phone No. <span class="icon-arrow">&UpArrow;</span></th>
                        <th>Fax no. <span class="icon-arrow">&UpArrow;</span></th>
                        <th>Email <span class="icon-arrow">&UpArrow;</span></th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if (mysqli_num_rows($sql_run) > 0) {
                            while ($row = mysqli_fetch_assoc($sql_run)) {
                                echo "
                                <tr>
                                  <td>{$row['companyID']}</td>
                                  <td>{$row['companyName']}</td>
                                  <td>" . $row['address1'] . ", " . $row['address2'] . ", " . $row['address3'] . "</td>
                                  <td>{$row['phone']}</td>
                                  <td>{$row['fax']}</td>
                                  <td>{$row['email']}</td>
                                  <td>
                                    <button class='more-options-btn' data-id='{$row['companyID']}' data-row='row-{$row['companyID']}'>&#8230;</button>
                                  </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='none'>No company found</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- Popup container (beside table) -->
    <div id="popup-container" class="popup">
        <a href="" id="popup-view">View Sales</a>
        <a href="" id="popup-edit">Edit</a>
        <a href="javascript:void(0)" id="popup-delete">Delete</a>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>Are you sure you want to delete this product?</h2>
            <button id="confirm-delete" style="background-color: #ff0000;">Delete</button>
            <button id="cancel-delete" class="cancel-btn">Cancel</button>
        </div>
    </div>

    <script>
        const search = document.querySelector('.input-group input'),
            table_rows = document.querySelectorAll('tbody tr'),
            table_headings = document.querySelectorAll('thead th');

        // 1. Searching for specific data of HTML table
        search.addEventListener('input', searchTable);

        function searchTable() {
            const search_data = search.value.toLowerCase();

            table_rows.forEach((row, i) => {
                let table_data = row.textContent.toLowerCase();

                // Toggle 'hide' class based on whether the row matches search data
                row.classList.toggle('hide', table_data.indexOf(search_data) === -1);

                // Set a delay for row animation
                row.style.setProperty('--delay', i / 25 + 's');
            });

            // Change background color of visible rows
            document.querySelectorAll('tbody tr:not(.hide)').forEach((visible_row, i) => {
                visible_row.style.backgroundColor = (i % 2 === 0) ? 'transparent' : '#0000000b';
            });
        }

        // 2. Sorting | Ordering data of HTML table
        table_headings.forEach((head, i) => {
            let sort_asc = true;
            head.onclick = () => {
                table_headings.forEach(head => head.classList.remove('active'));
                head.classList.add('active');

                document.querySelectorAll('td').forEach(td => td.classList.remove('active'));
                table_rows.forEach(row => {
                    row.querySelectorAll('td')[i].classList.add('active');
                });

                head.classList.toggle('asc', sort_asc);
                sort_asc = !sort_asc;

                sortTable(i, sort_asc);
            };
        });

        function sortTable(column, sort_asc) {
            [...table_rows].sort((a, b) => {
                let first_row = a.querySelectorAll('td')[column].textContent.toLowerCase(),
                    second_row = b.querySelectorAll('td')[column].textContent.toLowerCase();

                return sort_asc ? (first_row < second_row ? 1 : -1) : (first_row < second_row ? -1 : 1);
            })
                .map(sorted_row => document.querySelector('tbody').appendChild(sorted_row));
        }

        // JavaScript to show the popup beside the row
        document.querySelectorAll('.more-options-btn').forEach(function (button) {
            button.addEventListener('click', function (event) {
                event.stopPropagation(); // Prevents the click from propagating to the window

                // Get the company ID
                const companyId = button.getAttribute('data-id');

                // Get the row associated with the button
                const row = button.closest('tr');

                // Get the company name from the correct column
                const companyName = row.querySelector('td:nth-child(2)').textContent.trim();

                // Select popup elements
                const popup = document.getElementById('popup-container');
                const popupView = document.getElementById('popup-view');
                const popupEdit = document.getElementById('popup-edit');
                const popupDelete = document.getElementById('popup-delete');

                // Get the position of the clicked button
                const rect = button.getBoundingClientRect();

                // Position the popup beside the clicked button
                popup.style.left = rect.right + 'px';
                popup.style.top = rect.top + 'px';
                popup.style.display = 'block';

                // Set the links in the popup
                popupView.href = `view_company.php?name=${encodeURIComponent(companyName)}`;
                popupEdit.href = `edit_company.php?id=${companyId}`;
                popupDelete.setAttribute('data-id', companyId);
            });
        });

        // Open the delete confirmation modal
        document.getElementById('popup-delete').addEventListener('click', function () {
            const companyId = this.getAttribute('data-id');
            const modal = document.getElementById('deleteModal');
            const confirmButton = document.getElementById('confirm-delete');
            const cancelButton = document.getElementById('cancel-delete');

            // Show the modal
            modal.style.display = 'block';

            // Handle the delete action
            confirmButton.onclick = function () {
                window.location.href = 'delete_company.php?id=' + companyId;
            };

            // Close the modal if cancel button is clicked
            cancelButton.onclick = function () {
                modal.style.display = 'none';
            };
        });

        // Close the popup when clicking anywhere else
        window.addEventListener('click', function (event) {
            const popup = document.getElementById('popup-container');
            if (!popup.contains(event.target) && !event.target.matches('.more-options-btn')) {
                popup.style.display = 'none';
            }

            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });

    </script>

    <script>
        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
        }
    </script>
    <script>
        function confirmLogout() {
            return confirm("Are you sure you want to log out?");
        }
    </script>
</body>

</html>
