<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
            <h1>Manage Users</h1>
            <a href="administrator_create_user.php" class="btn btn-primary mb-3">Create New User</a>
            <div id="usersTable" class="table-responsive"></div>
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

        // Fetch and display users
        function loadUsers() {
            fetch('../api/user.php', {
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
                    ['First Name', 'Last Name', 'Email', 'Role', 'Actions'].forEach(headerText => {
                        const th = document.createElement('th');
                        th.textContent = headerText;
                        if (headerText === 'First Name') th.style.width = '20%';
                        if (headerText === 'Last Name') th.style.width = '20%';
                        if (headerText === 'Email') th.style.width = '30%';
                        if (headerText === 'Role') th.style.width = '15%';
                        if (headerText === 'Actions') th.style.width = '15%';
                        headerRow.appendChild(th);
                    });
                    thead.appendChild(headerRow);
                    table.appendChild(thead);

                    // Create table body
                    const tbody = document.createElement('tbody');
                    data.data.forEach(user => {
                        const row = document.createElement('tr');
                        
                        // First Name
                        const firstNameCell = document.createElement('td');
                        firstNameCell.textContent = user.first_name;
                        row.appendChild(firstNameCell);

                        // Last Name
                        const lastNameCell = document.createElement('td');
                        lastNameCell.textContent = user.last_name;
                        row.appendChild(lastNameCell);

                        // Email
                        const emailCell = document.createElement('td');
                        emailCell.textContent = user.email;
                        row.appendChild(emailCell);

                        // Role
                        const roleCell = document.createElement('td');
                        roleCell.textContent = user.role;
                        row.appendChild(roleCell);

                        // Actions
                        const actionsCell = document.createElement('td');
                        
                        const editButton = document.createElement('button');
                        editButton.className = 'btn btn-sm btn-warning me-2';
                        editButton.textContent = 'Edit';
                        editButton.onclick = () => editUser(user.id);
                        actionsCell.appendChild(editButton);

                        const deleteButton = document.createElement('button');
                        deleteButton.className = 'btn btn-sm btn-danger';
                        deleteButton.textContent = 'Delete';
                        deleteButton.onclick = () => deleteUser(user.id);
                        actionsCell.appendChild(deleteButton);
                        row.appendChild(actionsCell);

                        tbody.appendChild(row);
                    });
                    table.appendChild(tbody);

                    const tableContainer = document.getElementById('usersTable');
                    tableContainer.innerHTML = '';
                    tableContainer.appendChild(table);
                });
        }

        // Edit user
        function editUser(id) {
            window.location.href = `administrator_update_user.php?id=${id}`;
        }

        // Delete user
        function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch(`../api/user.php`, {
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
                        loadUsers();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while deleting the user');
                });
            }
        }

        // Initial load
        loadUsers();
    </script>
</body>
</html>
