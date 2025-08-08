<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Assignments</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <style>
        .main-content {
            margin-left: 280px; /* Match sidebar width */
            padding: 20px;
            overflow-x: auto;
        }
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 10px;
            }
        }
    </style>
    
    <div class="main-content">
        <div class="container-fluid mt-4">
            <h1>Assignments</h1>
            <a href="teacher_create_assignment.php" class="btn btn-primary mb-3">Create New Assignment</a>
            <div id="assignmentsTable" class="table-responsive"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Get user ID from token
        function getUserId() {
            const token = localStorage.getItem('token');
            try {
                const payload = JSON.parse(atob(token.split('.')[1]));
                const userId = parseInt(payload.id);
                if (isNaN(userId) || userId <= 0) {
                    throw new Error('Invalid user ID in token');
                }
                return userId;
            } catch (error) {
                console.error('Error parsing token:', error);
                alert('Failed to get user information. Please log in again.');
                window.location.href = 'login.html';
                return null;
            }
        }

        // Fetch and display assignments
        function loadAssignments() {
            const userId = getUserId();
            if (!userId) return;

            fetch('../api/assignment.php')
                .then(response => response.json())
                .then(data => {
                    // Filter assignments by teacher_id
                    const filteredData = data.data.filter(assignment => 
                        assignment.teacher_id === userId
                    );

                    const table = document.createElement('table');
                    table.className = 'table table-striped table-hover';
                    
                    // Create table header
                    const thead = document.createElement('thead');
                    const headerRow = document.createElement('tr');
                    ['Title', 'Description', 'Class', 'Deadline', 'File', 'Actions'].forEach(headerText => {
                        const th = document.createElement('th');
                        th.textContent = headerText;
                        if (headerText === 'Title') th.style.width = '20%';
                        if (headerText === 'Description') th.style.width = '25%';
                        if (headerText === 'Class') th.style.width = '10%';
                        if (headerText === 'Deadline') th.style.width = '15%';
                        if (headerText === 'File') th.style.width = '10%';
                        if (headerText === 'Actions') th.style.width = '20%';
                        headerRow.appendChild(th);
                    });
                    thead.appendChild(headerRow);
                    table.appendChild(thead);

                    // Create table body
                    const tbody = document.createElement('tbody');
                    filteredData.forEach(assignment => {
                        const row = document.createElement('tr');
                        
                        // Title
                        const titleCell = document.createElement('td');
                        titleCell.textContent = assignment.title;
                        row.appendChild(titleCell);

                        // Description
                        const descCell = document.createElement('td');
                        descCell.textContent = assignment.description;
                        row.appendChild(descCell);

                        // Class
                        const classCell = document.createElement('td');
                        classCell.textContent = assignment.class_name;
                        row.appendChild(classCell);

                        // Deadline
                        const deadlineCell = document.createElement('td');
                        deadlineCell.textContent = new Date(assignment.deadline).toLocaleString();
                        row.appendChild(deadlineCell);

                        // File
                        const fileCell = document.createElement('td');
                        if (assignment.file) {
                            const fileLink = document.createElement('a');
                            fileLink.href = '../api/' + assignment.file.replace('api/', '');
                            fileLink.textContent = 'Download';
                            fileLink.target = '_blank';
                            fileCell.appendChild(fileLink);
                        }
                        row.appendChild(fileCell);

                        // Actions
                        const actionsCell = document.createElement('td');
                        const gradeButton = document.createElement('button');
                        gradeButton.className = 'btn btn-sm btn-success me-2';
                        gradeButton.textContent = 'Grade';
                        gradeButton.onclick = () => {
                            window.location.href = `grade_submissions.php?assignment_id=${assignment.id}`;
                        };
                        actionsCell.appendChild(gradeButton);

                        const editButton = document.createElement('button');
                        editButton.className = 'btn btn-sm btn-warning me-2';
                        editButton.textContent = 'Edit';
                        editButton.onclick = () => editAssignment(assignment.id);
                        actionsCell.appendChild(editButton);

                        const deleteButton = document.createElement('button');
                        deleteButton.className = 'btn btn-sm btn-danger';
                        deleteButton.textContent = 'Delete';
                        deleteButton.onclick = () => deleteAssignment(assignment.id);
                        actionsCell.appendChild(deleteButton);
                        row.appendChild(actionsCell);

                        tbody.appendChild(row);
                    });
                    table.appendChild(tbody);

                    const tableContainer = document.getElementById('assignmentsTable');
                    tableContainer.innerHTML = '';
                    tableContainer.appendChild(table);
                });
        }

        // Edit assignment
        function editAssignment(id) {
            window.location.href = `teacher_update_assignment.php?id=${id}`;
        }

        // Delete assignment
        function deleteAssignment(id) {
            if (confirm('Are you sure you want to delete this assignment?')) {
                fetch(`../api/assignment.php`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        loadAssignments();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the assignment');
                });
            }
        }

        // Initial load
        loadAssignments();
    </script>
</body>
</html>
