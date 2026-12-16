<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>ZTR Contact Page</title>
    <link href="style.css" rel="stylesheet">
    <script src="script.js"></script>
  </head>
  <body>
     <?php 
        require 'connect.php';
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
              $full_name    = $_POST['name'];
              $phone        = $_POST['phone'];
              $email        = $_POST['email'];
              $inquiry_type = $_POST['inquiry'];
              $message      = $_POST['message'];
              $sql  = "INSERT INTO inquiries (full_name, phone, email, inquiry_type, message) VALUES (?, ?, ?, ?, ?)";
              $stmt = mysqli_prepare($conn, $sql);
              mysqli_stmt_bind_param($stmt, "sssss", $full_name, $phone, $email, $inquiry_type, $message);
       ?>
    <header>
      <h2><img src="logo.jpg" alt="logo"/></h2>
    </header>
     <nav id="navigation">
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="products.html">Products</a></li>
        <li><a href="media.html">Highlights</a></li>
        <li><a href="contact.php" id="active">Contact</a></li>
        <li><a href="review.html">Review</a></li>
        <li><a href="groceries.html">Groceries</a></li>
      </ul>
     </nav>
     <main id="zigzags">
        <section>
          <h3>Address</h3>
          <table border="0">
            <tr>
              <td><a href="https://maps.app.goo.gl/94D59g6aYKfH8Vn48">Pidawan, 93C, Loakan Proper, Baguio</a>
              </td>
            </tr>
          </table>
        </section>
        <section>
          <h3>Contact</h3>
          <table border="0">
            <tr>
              <td rowspan="2">Zaldy Reyes</td>
              <td> Email: ydlaz_469@yahoo.com</td>
            </tr>
            <tr>
              <td>Number: 0918 926 5443</td>
            </tr>
          </table>
        </section>
        <section>
          <h3>Social Media</h3>
          <table border="0">
            <tr>
              <td><img src="socialmedia.jpg"></td>
              <td><a href="https://www.facebook.com/ztrchiligarlic">ZTR Food Products</a></td>
            </tr>
          </table>
        </section>
       <section>
         <form method="POST">
           <legend>Send Inquiries Here!</legend>
           <?php
              if (mysqli_stmt_execute($stmt)) {
                echo "<p>Inquiry Submitted!</p>";
               }
              mysqli_stmt_close($stmt);
              mysqli_close($conn);
            }
            ?>
           <label for="name">Name:</label>
           <input type="text" id="name" name="name" placeholder="Enter Full Name" required>
           <label for="phone">Phone:</label>
           <input type="text" id="phone" name="phone" placeholder="+63 912 345 6789" required>
           <label for="email">Email:</label>
           <input type="text" id="email" name="email" placeholder="jdoe@domain" required>
           <label for="inqtype">Inquiry:</label>
           <input type="text" id="inqtype" name="inquiry" placeholder="Business Partnership" required>
           <label for="message">Message:</label>
           <textarea id="message" name="message" rows="4"></textarea>
           <button type="submit">Submit</button>
         </form>
       </section>
     </main>
  </body>
</html>
