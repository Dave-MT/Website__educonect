<?php
include('template.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Resources</title>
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
            <h1>Resources</h1>
            <div id="resourcesTable" class="table-responsive"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fetch and display resources
        function loadResources() {
            fetch('../api/resource.php')
                .then(response => response.json())
                .then(data => {
                    const table = document.createElement('table');
                    table.className = 'table table-striped table-hover';
                    
                    // Create table header
                    const thead = document.createElement('thead');
                    const headerRow = document.createElement('tr');
                    ['Title', 'Class', 'Uploaded By', 'Upload Date', 'File'].forEach(headerText => {
                        const th = document.createElement('th');
                        th.textContent = headerText;
                        if (headerText === 'Title') th.style.width = '20%';
                        if (headerText === 'Class') th.style.width = '15%';
                        if (headerText === 'Uploaded By') th.style.width = '15%';
                        if (headerText === 'Upload Date') th.style.width = '15%';
                        if (headerText === 'File') th.style.width = '15%';
                        headerRow.appendChild(th);
                    });
                    thead.appendChild(headerRow);
                    table.appendChild(thead);

                    // Create table body
                    const tbody = document.createElement('tbody');
                    data.data.forEach(resource => {
                        const row = document.createElement('tr');
                        
                        // Title
                        const titleCell = document.createElement('td');
                        titleCell.textContent = resource.title;
                        row.appendChild(titleCell);

                        // Class
                        const classCell = document.createElement('td');
                        classCell.textContent = resource.class_name;
                        row.appendChild(classCell);

                        // Uploaded By
                        const uploadedByCell = document.createElement('td');
                        uploadedByCell.textContent = `${resource.first_name} ${resource.last_name}`;
                        row.appendChild(uploadedByCell);

                        // Upload Date
                        const dateCell = document.createElement('td');
                        dateCell.textContent = new Date(resource.created_at).toLocaleString();
                        row.appendChild(dateCell);

                        // File
                        const fileCell = document.createElement('td');
                        if (resource.file_url) {
                            const fileLink = document.createElement('a');
                            fileLink.href = '../api/' + resource.file_url.replace('api/', '');
                            fileLink.textContent = 'Download';
                            fileLink.target = '_blank';
                            fileCell.appendChild(fileLink);
                        }
                        row.appendChild(fileCell);

                        tbody.appendChild(row);
                    });
                    table.appendChild(tbody);

                    const tableContainer = document.getElementById('resourcesTable');
                    tableContainer.innerHTML = '';
                    tableContainer.appendChild(table);
                });
        }

        // Initial load
        loadResources();
    </script>
</body>
</html>
