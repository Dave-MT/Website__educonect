<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Class</title>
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
            <h1>Update Class</h1>
            <form id="updateClassForm">
                <input type="hidden" id="class_id" name="class_id">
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
                <button type="submit" class="btn btn-primary">Update Class</button>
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

        // Get class ID from URL
        const urlParams = new URLSearchParams(window.location.search);
        const classId = urlParams.get('id');
        if (!classId) {
            alert('Invalid class ID');
            window.location.href = 'administrator_class.php';
        }
        document.getElementById('class_id').value = classId;

        // Fetch all users and filter teachers
        function fetchTeachers() {
            return fetch('../api/user.php', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById('teacher_id');
                select.innerHTML = '<option value="" disabled selected>Select a teacher</option>';
                // Filter users with role 'teacher'
                const teachers = data.data.filter(user => user.role === 'teacher');
                teachers.forEach(teacher => {
                    const option = document.createElement('option');
                    option.value = teacher.id;
                    option.textContent = `${teacher.first_name} ${teacher.last_name}`;
                    select.appendChild(option);
                });
            });
        }

        // Load existing class data
        async function loadClass() {
            try {
                const response = await fetch(`../api/classes.php?id=${classId}`, {
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    }
                });
                
                const result = await response.json();
                if (result.status === 'success' && result.data) {
                    const classData = result.data;
                    document.getElementById('class_name').value = classData.class_name;
                    document.getElementById('teacher_id').value = classData.teacher_id;
                } else {
                    throw new Error(result.message || 'Failed to load class data');
                }
            } catch (error) {
                console.error('Error loading class:', error);
                alert('Failed to load class data. Please try again later.');
            }
        }

        // Handle form submission
        document.getElementById('updateClassForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const classId = document.getElementById('class_id').value;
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
                id: classId,
                class_name: className,
                teacher_id: teacherId
            };

            try {
                const response = await fetch('../api/classes.php', {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(requestData)
                });
                
                const result = await response.json();
                if (result.status === 'success') {
                    alert('Class updated successfully');
                    window.location.href = 'administrator_class.php';
                } else {
                    alert('Error updating class: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred while updating the class');
            }
        });

        // Initial load
        Promise.all([fetchTeachers(), loadClass()]);
    </script>
</body>
</html>
