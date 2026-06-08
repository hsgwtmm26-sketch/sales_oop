<nav class="navbar navbar-expand navbar-light" style="margin-bottom:10px;">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="dashboard.php" class="text-dark fs-3">
            <i class="fa-solid fa-house"></i>
             </a>
          
       
        <div class="navbar-brand m-0">
             <h1 class="h5 text-secondary mb-0">Welcome, Admin</h1>
       </div>
         <!-- <p class="text-center text-secondary mb-0 me-3 d-flex align-items-center">Welcome,<?= $_SESSION['username'] ?></p> -->
         <form action="../actions/logout.php" method="post" class="d-flex">
           <button type="submit" class="btn btn-danger bg-transparent border-0 text-danger"><i class="fa-solid fa-user-xmark fs-4 "></i></button>
         </form>
        
    </div>
</nav>