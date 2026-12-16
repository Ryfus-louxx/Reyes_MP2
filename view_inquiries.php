<!DOCTYPE html>
<html>
  <head>
    <title>Inquiries</title>
    <link href="style.css" rel="stylesheet">
    <script src="script.js"></script>
  </head>
  <body>
    <?php
        require 'connect.php';
        $sql    = "SELECT * FROM inquiries ORDER BY id DESC";
        $result = mysqli_query($conn, $sql);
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
        <li><a href="contact.php">Contact</a></li>
        <li><a href="review.html">Review</a></li>
        <li><a href="groceries.html">Groceries</a></li>
      </ul>
     </nav>
     <main id="nopattern">
        <section>
          <h3>Submitted Inquiries</h3>
          <table border="0">
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Email</th>
              <th>Inquiry</th>
              <th>Message</th>
              <th>Submitted At</th>
            </tr>
             <?php
                if (mysqli_num_rows($result) > 0){
                  while ($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                      <td><?= $row['id'] ?></td>
                      <td><?= $row['full_name'] ?></td>
                      <td><?= $row['phone'] ?></td>
                      <td><?= $row['email'] ?></td>
                      <td><?= $row['inquiry_type'] ?></td>
                      <td><?= $row['message'] ?></td>
                      <td><?= $row['submitted_at'] ?></td>
                    </tr>
            <?php 
                  }
                } else { ?>
              <tr>
                <td colspan="7">No inquiries submitted yet.</td>
              </tr>
            <?php
                }
                mysqli_close($conn);
            ?>
          </table>
        </section>
     </main>
  </body>
</html>
