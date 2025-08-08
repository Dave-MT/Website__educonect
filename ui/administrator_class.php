<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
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
    </style>
    
    <div class="main-content">
        <div class="container-fluid mt-4">
            <h1>Manage Classes</h1>
            <a href="administrator_create_class.php" class="btn btn-primary mb-3">Create New Class</a>
            <div id="classesTable" class="table-responsive"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fetch and display classes
        function loadClasses() {
            fetch('../api/classes.php', {
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('token')}`,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const table = document.createElement('table');
                table.className = 'table table-striped table-hover';
                
                // Create table header
                const thead = document.createElement('thead');
                const headerRow = document.createElement('tr');
                ['Class Name', 'Teacher', 'Actions'].forEach(headerText => {
                    const th = document.createElement('th');
                    th.textContent = headerText;
                    headerRow.appendChild(th);
                });
                thead.appendChild(headerRow);
                table.appendChild(thead);

                // Create table body
                const tbody = document.createElement('tbody');
                data.data.forEach(classItem => {
                    const row = document.createElement('tr');
                    
                    // Class Name
                    const classNameCell = document.createElement('td');
                    classNameCell.textContent = classItem.class_name;
                    row.appendChild(classNameCell);

                    // Teacher
                    const teacherCell = document.createElement('td');
                    teacherCell.textContent = classItem.teacher_name || 'N/A';
                    row.appendChild(teacherCell);

                    // Actions
                    const actionsCell = document.createElement('td');
                    
                    const editButton = document.createElement('button');
                    editButton.className = 'btn btn-sm btn-warning me-2';
                    editButton.textContent = 'Edit';
                    editButton.onclick = () => editClass(classItem.id);
                    actionsCell.appendChild(editButton);

                    const deleteButton = document.createElement('button');
                    deleteButton.className = 'btn btn-sm btn-danger';
                    deleteButton.textContent = 'Delete';
                    deleteButton.onclick = () => deleteClass(classItem.id);
                    actionsCell.appendChild(deleteButton);
                    row.appendChild(actionsCell);

                    tbody.appendChild(row);
                });
                table.appendChild(tbody);

                const tableContainer = document.getElementById('classesTable');
                tableContainer.innerHTML = '';
                tableContainer.appendChild(table);
            });
        }

        // Edit class
        function editClass(id) {
            window.location.href = `administrator_update_class.php?id=${id}`;
        }

        // Delete class
        function deleteClass(id) {
            if (confirm('Are you sure you want to delete this class?')) {
                fetch(`../api/classes.php`, {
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
                        loadClasses();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the class');
                });
            }
        }
    

        // Initial load
        loadClasses();
    </script>
</body>
</html>
