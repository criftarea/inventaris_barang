<!DOCTYPE html>
<!-- Created by CodingLab |www.youtube.com/CodingLabYT-->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Logout </title>
    <link rel="stylesheet" href="style.css">
    <!-- Boxicons CDN Link -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
   </head>
<body>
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
        <a href="index.php">
          <i class='bx bx-home-alt'></i>
          <span class="links_name">Home</span>
        </a>
        <span class="tooltip">Home</span>
      </li>
      <li>
       <a href="aktivitasform.php">
         <i class='bx bx-grid-alt'></i>
         <span class="links_name">Aktivitas & Form</span>
       </a>
       <span class="tooltip">Aktivitas & Form</span>
     </li>
     <li>
       <a href="kerusakan.php">
         <i class='bx bx-message-square-error' ></i>
         <span class="links_name">Kerusakan</span>
       </a>
       <span class="tooltip">Kerusakan</span>
     </li>   
     <li class="profile">
         <a href="validasikeluar.php">
         <span class="links_name">log out</span>
         <i class='bx bx-log-out' id="log_out" ></i>
        </a>
     </li>
    </ul>
  </div>
  <section class="home-section">
    <center>
        <br><br><br><br><br><br><br><br><br><br><br><br>
        <style>
            .box1{
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
            width:15%;
            background: #8b8b8b;
            text-align: center;
            border-radius: 10px;
            }
            </style>
            <div class="box1">
                <span style="color: white;">Keluar dari akun anda</span>
              <a href="login.php"><span style="color: red;">Keluar</span></a>
              <a href="index.php"><span style="color: white;">Batalkan</span></a>
            </div></center>
  </section>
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