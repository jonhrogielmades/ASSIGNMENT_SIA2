<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>@yield('title')</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
      <style>
         body{
         background:#f5f6fa;
         }
         .sidebar{
         height:100vh;
         background:#1e293b;
         color:white;
         position:fixed;
         width:220px;
         }
         .sidebar h4{
         text-align:center;
         padding:20px;
         border-bottom:1px solid #334155;
         }
         .sidebar a{
         color:white;
         text-decoration:none;
         display:block;
         padding:12px 20px;
         }
         .sidebar a:hover{
         background:#334155;
         }
         .main{
         margin-left:220px;
         padding:20px;
         }
         .card{
         border-radius:12px;
         }
      </style>
   </head>
   <body>
      <div class="sidebar">
         <h4>Admin Panel</h4>
         <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
      </div>
      <div class="main">
         <nav class="navbar navbar-light bg-white shadow-sm mb-4 rounded">
            <div class="container-fluid">
               <span class="navbar-brand mb-0 h5">Admin Dashboard</span>
               <div>
                  <button class="btn btn-outline-danger btn-sm">
                  <a href="/" >
                  <i class="bi bi-box-arrow-right"></i> Logout
                  </a>
                  </button>
               </div>
            </div>
         </nav>
         @yield('content')
      </div>
   </body>
</html>