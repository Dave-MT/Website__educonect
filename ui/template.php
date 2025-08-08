<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduConnect</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main-container {
      display: flex;
      flex: 1;
    }

    #sidebar-container {
      width: 250px;
      background: #f4f4f4;
      padding: 20px;
      box-shadow: 2px 0 5px rgba(0,0,0,0.1);
      position: fixed;
      height: 100vh;
      overflow-y: auto;
      z-index: 1000;
    }

    #sidebar-container .sidebar {
      display: block !important;
      visibility: visible !important;
    }

    .content {
      margin-left: 250px;
      flex: 1;
      padding: 20px;
      background: #fff;
    }

    .content {
      flex: 1;
      padding: 20px;
      background: #fff;
    }

    @media (max-width: 768px) {
      .main-container {
        flex-direction: column;
      }

      #sidebar-container {
        width: 100%;
        box-shadow: none;
        border-bottom: 1px solid #ddd;
      }
    }
  </style>
</head>
<body>
  <script>
    // Check for token on page load
    if (!localStorage.getItem('token')) {
      window.location.href = 'login.php';
    }

    // Activate appropriate sidebar based on role
    document.addEventListener('DOMContentLoaded', function() {
      const role = localStorage.getItem('role')?.toLowerCase();
      console.log('Current role:', role); // Debugging
      
      if (role) {
        // Hide all role sections first
        document.querySelectorAll('[data-role]').forEach(el => {
          console.log('Hiding:', el.getAttribute('data-role'));
          el.style.display = 'none';
        });
        
        // Show the active role section
        const activeSection = document.querySelector(`[data-role="${role}"]`);
        if (activeSection) {
          console.log('Showing:', role);
          activeSection.style.display = 'block';
        } else {
          console.error('No section found for role:', role);
        }
      } else {
        console.error('No role found in localStorage');
      }
    });
  </script>


    <!-- Sidebar -->
    <div id="sidebar-container">
      <?php include 'sidebar.html'; ?>
    </div>

    <!-- Main Content -->


  <script>
    // Logout function
    function logout() {
      localStorage.removeItem('token');
      localStorage.removeItem('role');
      window.location.href = 'login.html';
    }
  </script>
</body>
</html>
