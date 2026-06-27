<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - Student Management System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      margin: 0;
      min-height: 100vh;
      background: linear-gradient(-45deg, #667eea, #764ba2, #764ba2, #667eea);
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      color: #333;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    header {
      text-align: center;
      padding: 30px;
      color: white;
      font-size: 28px;
      font-weight: bold;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
    }

    nav {
      display: flex;
      justify-content: center;
      background: rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(5px);
      flex-wrap: wrap;
    }

    nav a {
      color: white;
      padding: 15px 20px;
      font-size: 18px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    nav a:hover {
      background-color: rgba(255, 255, 255, 0.2);
      transform: scale(1.05);
    }

    section {
      max-width: 900px;
      margin: 40px auto;
      background: rgba(255, 255, 255, 0.95);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    h2 {
      text-align: center;
      color: #4e54c8;
    }

    .contact-details {
      text-align: center;
      margin-bottom: 30px;
    }

    .contact-details h3 {
      margin-bottom: 10px;
      color: #333;
    }

    .contact-details p {
      margin: 5px 0;
      font-size: 1.05rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    form input,
    form textarea {
      padding: 15px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      width: 100%;
    }

    form textarea {
      resize: vertical;
      height: 120px;
    }

    form button {
      background-color: #667eea;
      color: white;
      border: none;
      padding: 15px;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }

    form button:hover {
      background-color: #5a67d8;
    }

    .map-container {
      margin-top: 40px;
    }

    .map-container h3 {
      text-align: center;
      margin-bottom: 15px;
      color: #4e54c8;
    }

    iframe {
      border: none;
      border-radius: 10px;
    }

    footer {
      background: rgba(0,0,0,0.3);
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
      border-radius: 0 0 15px 15px;
    }

    @media screen and (max-width: 600px) {
      nav {
        flex-direction: column;
      }

      nav a {
        font-size: 18px;
        padding: 14px;
      }
    }
  </style>
</head>
<body>

<header>
  Student Management System
</header>

<nav>
  <a href="../index.php">Home</a>
  <a href="about.php">About Us</a>
  <a href="notices.php">Notices</a>
  <a href="events.php">Events</a>
  <a href="achievements.php">Achievements</a>
  <a href="contact.php">Contact Us</a>
  <a href="../admin/login.php">Admin Login</a>
  <a href="login.php">Student Login</a>
  <a href="../logout.php">Logout</a>
</nav>

<section>
  <h2>Contact Us</h2>
  <p style="text-align:center;">Have questions or need support? Reach out to us!</p>

  <div class="contact-details">
    <h3>Our Contact Information</h3>
    <p><strong>Email:</strong> support@smartstudentmanager.com</p>
    <p><strong>Phone:</strong> +91-98765-43210</p>
    <p><strong>Address:</strong> 2nd Floor, ABC Coaching Center, Mumbai, India</p>
  </div>

  <form>
    <input type="text" placeholder="Your Full Name" required>
    <input type="email" placeholder="Your Email Address" required>
    <textarea placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>

  <div class="map-container">
    <h3>Visit Us</h3>
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241317.1160994235!2d72.74109873321904!3d19.082197838926797!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b63e148bbd45%3A0x1d387429fcde87df!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1628861223456!5m2!1sen!2sin"
      width="100%" height="300" loading="lazy" allowfullscreen>
    </iframe>
  </div>
</section>

<footer>
  <p>© Student Management Portal. All rights reserved.</p>
</footer>

</body>
</html>
