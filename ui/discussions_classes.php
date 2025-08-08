<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Classes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        .main-content {
            margin-left: 280px;
            padding: 20px;
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
        }
        .discussion-btn {
            background-color: #4CAF50;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="container-fluid mt-4">
            <h1>My Classes</h1>
            <div id="classesTable" class="table-responsive"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fetch and display classes
        function loadClasses() {
            // Get user ID from token
            const token = localStorage.getItem('token');
            try {
                const payload = JSON.parse(atob(token.split('.')[1]));
                console.log('Token payload:', payload);
                
                // Get user ID from known field
                const userId = parseInt(payload.id);
                if (isNaN(userId) || userId <= 0) {
                    throw new Error('Invalid user ID in token');
                }

                fetch('../api/classes.php')
                .then(response => response.json())
                .then(data => {
                    const table = document.createElement('table');
                    table.className = 'table table-striped table-hover';
                    
                    // Create table header
                    const thead = document.createElement('thead');
                    const headerRow = document.createElement('tr');
                    ['Class Name', 'Actions'].forEach(headerText => {
                        const th = document.createElement('th');
                        th.textContent = headerText;
                        headerRow.appendChild(th);
                    });
                    thead.appendChild(headerRow);
                    table.appendChild(thead);

                    // Create table body
                    const tbody = document.createElement('tbody');
                    data.data.forEach(cls => {
                        // Filter classes by teacher ID
                        if (cls.teacher_id == userId) {
                            const row = document.createElement('tr');
                            
                            // Class Name
                            const nameCell = document.createElement('td');
                            nameCell.textContent = cls.class_name;
                            row.appendChild(nameCell);

                            // Actions
                            const actionsCell = document.createElement('td');
                            const discussionButton = document.createElement('button');
                            discussionButton.className = 'discussion-btn';
                            discussionButton.textContent = 'View Discussions';
                            discussionButton.onclick = () => {
                                window.location.href = `discussions.php?class_id=${cls.id}`;
                            };
                            actionsCell.appendChild(discussionButton);
                            row.appendChild(actionsCell);

                            tbody.appendChild(row);
                        }
                    });
                    table.appendChild(tbody);

                    const tableContainer = document.getElementById('classesTable');
                    tableContainer.innerHTML = '';
                    tableContainer.appendChild(table);
                });
            } catch (error) {
                console.error('Error parsing token:', error);
                alert('Failed to get user information. Please log in again.');
                window.location.href = 'login.html';
            }
        }

        // Initial load
        loadClasses();
    </script>
</body>
</html>
