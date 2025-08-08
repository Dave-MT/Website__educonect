<?php include 'template.php'; ?>
<div class="content">
  <h1>Profile</h1>
  
  <!-- Loading Spinner -->
  <div id="loading" class="loading-spinner">
    <div class="spinner"></div>
    <p>Loading profile...</p>
  </div>

  <!-- Profile Information -->
  <div id="profile-info" style="display: none;">
    <div class="profile-details">
      <h2 id="welcome"></h2>
      <p><strong>Email:</strong> <span id="email"></span></p>
      <p><strong>Role:</strong> <span id="role"></span></p>
      <p id="class-info" style="display: none;"><strong>Class:</strong> <span id="class"></span></p>
      <p><strong>Member Since:</strong> <span id="created-at"></span></p>
    </div>
    <button class="logout-btn" onclick="logout()">Logout</button>
  </div>

  <!-- Error Message -->
  <div id="error-message" class="error" style="display: none;"></div>

  <style>
    .loading-spinner {
      text-align: center;
      margin: 20px 0;
    }
    
    .spinner {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #3498db;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 1s linear infinite;
      margin: 0 auto 10px;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .profile-details {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      max-width: 600px;
      margin: 20px auto;
    }

    .profile-details p {
      margin: 10px 0;
      font-size: 16px;
    }

    .logout-btn {
      display: block;
      margin: 20px auto;
      padding: 10px 20px;
      background: #dc3545;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }

    .logout-btn:hover {
      background: #c82333;
    }

    .error {
      color: #dc3545;
      margin-top: 20px;
      padding: 10px;
      background-color: #f8d7da;
      border: 1px solid #f5c6cb;
      border-radius: 4px;
      max-width: 600px;
      margin: 20px auto;
      text-align: center;
    }
  </style>

  <script>
    // Check for token on page load
    if (!localStorage.getItem('token')) {
      window.location.href = 'login.php';
    }

    // Activate appropriate sidebar based on role
    const role = localStorage.getItem('role')?.toLowerCase();
    if (role) {
      const sidebar = document.querySelector(`[data-role="${role}"]`);
      if (sidebar) {
        sidebar.classList.add('active');
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const loading = document.getElementById('loading');
      const profileInfo = document.getElementById('profile-info');
      const errorMessage = document.getElementById('error-message');

      async function fetchProfile() {
        try {
          const response = await fetch('/educonnect/api/profile.php', {
            headers: {
              'Authorization': `Bearer ${localStorage.getItem('token')}`,
              'Accept': 'application/json'
            }
          });

          // First get the raw response text for debugging
          const responseText = await response.text();
          console.log('Raw API response:', responseText);
          
          if (!response.ok) {
            // Try to parse error as JSON, fallback to text if fails
            try {
              const errorData = JSON.parse(responseText);
              throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            } catch (e) {
              throw new Error(responseText || `HTTP error! status: ${response.status}`);
            }
          }

          // Parse JSON and validate structure
          let data;
          try {
            data = JSON.parse(responseText);
            if (!data || typeof data !== 'object' || !('status' in data)) {
              throw new Error('Invalid API response structure');
            }
          } catch (e) {
            console.error('Failed to parse JSON:', e);
            console.error('Response text:', responseText);
            throw new Error('Failed to parse API response');
          }
          
          if (data.status === 'success') {
            // Update profile information
            document.getElementById('welcome').textContent = `Welcome, ${data.data.first_name} ${data.data.last_name}!`;
            document.getElementById('email').textContent = data.data.email;
            document.getElementById('role').textContent = data.data.role;
            document.getElementById('created-at').textContent = new Date(data.data.created_at).toLocaleDateString();
            
            // Show class information if role is student and class is not null
            if (data.data.role.toLowerCase() === 'student' && data.data.class) {
              document.getElementById('class-info').style.display = 'block';
              document.getElementById('class').textContent = data.data.class;
            }

            // Show profile and hide loading
            profileInfo.style.display = 'block';
            loading.style.display = 'none';
          } else {
            throw new Error(data.message || 'Failed to load profile');
          }
        } catch (error) {
          // Show error message
          loading.style.display = 'none';
          errorMessage.textContent = error.message;
          errorMessage.style.display = 'block';
          console.error('Error fetching profile:', error);
        }
      }

      function logout() {
        localStorage.removeItem('token');
        localStorage.removeItem('role');
        window.location.href = 'login.php';
      }

      // Initial fetch
      fetchProfile();
    });
  </script>
</div>
