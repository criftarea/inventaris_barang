<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<!-- Created by CodingLab |www.youtube.com/CodingLabYT-->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Login </title>
    <link rel="stylesheet" href="style.css">
    <!-- Boxicons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
   </head>
<body>

<!-- Panggilan Data -->
<?php
    $sql = mysqli_query($koneksi,"SELECT * FROM user");
    $data = $sql->fetch_assoc();
    ?>

  <div class="sidebar">
    <div class="logo-details">
        <style>
            .gambar-logo {
              width: 50px;
              height: auto; /* Menjaga aspek rasio gambar */
            }
          </style>
          <img src="logotelkom.png" alt="Logo Telkom" class="gambar-logo"></i>
          <div class="logo_name">Inventaris Barang</div>
    </div>
    <ul class="nav-list">
      <li>
        <a href="index1.php">
          <i class='bx bx-home-alt'></i>
          <span class="links_name">Home</span>
        </a>
        <span class="tooltip">Home</span>
      </li>
      <li>
       <a href="aktivitasform1.php">
         <i class='bx bx-grid-alt'></i>
         <span class="links_name">Aktivitas & Form</span>
       </a>
       <span class="tooltip">Aktivitas & Form</span>
     </li>
     <li>
       <a href="kerusakan1.php">
         <i class='bx bx-message-square-error' ></i>
         <span class="links_name">Kerusakan</span>
       </a>
       <span class="tooltip">Kerusakan</span>
     </li>   
     <li class="profile">
         <a href="login.php">
         <span class="links_name">log out</span>
         <i class='bx bx-user' id="log_out" ></i>
        </a>
     </li>
    </ul>
  </div>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
 </head>
<body>
<div class="container">
  <input type="checkbox" id="flip">
  <div class="cover">
    <div class="front">
      <img src="telkom.jpg" alt="">
      <div class="text">
        <span class="text-1">Every new friend is a <br> new adventure</span>
        <span class="text-2">Let's get connected</span>
      </div>
    </div>
    <div class="back">
      <!--<img class="backImg" src="images/backImg.jpg" alt="">-->
      <div class="text">
        <span class="text-1">Complete miles of journey <br> with one step</span>
        <span class="text-2">Let's get started</span>
      </div>
    </div>
  </div>
  <div class="forms">
      <div class="form-content">
        <div class="login-form">
          <div class="title">Login</div>
          <form action="proses.php" method="POST">
          <div class="input-boxes">
            <div class="input-box">
              <i class="fas fa-envelope" style="color: #000000;"></i>
              <input type="text" name="email" placeholder="Enter your email" required>
            </div>
            <div class="input-box">
              <i class="fas fa-lock" style="color: #000000;"></i>
              <input type="password" name="pass" placeholder="Enter your password" required>
            </div>
            <div class="button input-box">
              <input type="submit" name="login" value="login">
            </div>
          </div>
      </form>
    </div>
</div>

  <script>
  let sidebar = document.querySelector(".sidebar");
  let closeBtn = document.querySelector("#btn");
  let searchBtn = document.querySelector(".bx-search");

  closeBtn.addEventListener("click", ()=>{
    sidebar.classList.toggle("open");
    menuBtnChange();//calling the function(optional)
  });

  searchBtn.addEventListener("click", ()=>{ // Sidebar open when you click on the search iocn
    sidebar.classList.toggle("open");
    menuBtnChange(); //calling the function(optional)
  });

  // following are the code to change sidebar button(optional)
  function menuBtnChange() {
   if(sidebar.classList.contains("open")){
     closeBtn.classList.replace("bx-menu", "bx-menu-alt-right");//replacing the iocns class
   }else {
     closeBtn.classList.replace("bx-menu-alt-right","bx-menu");//replacing the iocns class
   }
  }
  </script>
</body>
</html>