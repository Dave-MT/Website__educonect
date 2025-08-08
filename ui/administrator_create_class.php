<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Class</title>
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
            <h1>Create New Class</h1>
            <form id="createClassForm">
                <div class="mb-3">
                    <label for="class_name" class="form-label">Class Name</label>
                    <input type="text" class="form-control" id="class_name" name="class_name" required>
                </div>
                <div class="mb-3">
                    <label for="teacher_id" class="form-label">Teacher</label>
                    <select class="form-select" id="teacher_id" name="teacher_id" required>
                        <option value="" disabled selected>Select a teacher</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create Class</button>
                <a href="administrator_class.php" class="btn btn-secondary">Back to List</a>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Token validation
        const token = localStorage.getItem('token');
        if (!token || typeof token !== 'string' || token.split('.').length !== 3) {
            alert('Invalid or expired session. Please login again.');
            window.location.href = '/login.html';
        }

        // Fetch all users and filter teachers
        fetch('../api/user.php', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('teacher_id');
            // Filter users with role 'teacher'
            const teachers = data.data.filter(user => user.role === 'teacher');
            teachers.forEach(teacher => {
                const option = document.createElement('option');
                option.value = teacher.id;
                option.textContent = `${teacher.first_name} ${teacher.last_name}`;
                select.appendChild(option);
            });
        });

        // Handle form submission
        document.getElementById('createClassForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const className = document.getElementById('class_name').value.trim();
            const teacherId = document.getElementById('teacher_id').value;

            if (!className) {
                alert('Please enter a class name');
                return;
            }
            if (!teacherId) {
                alert('Please select a teacher');
                return;
            }

            const requestData = {
                class_name: className,
                teacher_id: teacherId
            };

            try {
                const response = await fetch('../api/classes.php', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(requestData)
                });
                
                const result = await response.json();
                if (result.status === 'success') {
                    alert('Class created successfully');
                    window.location.href = 'administrator_class.php';
                } else {
                    alert('Error creating class: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while creating the class');
            }
        });
    </script>
</body>
</html>
