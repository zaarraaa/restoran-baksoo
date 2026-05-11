<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"content="width=device-width, initial-scale=1.0">
        <title>NavbarSimple</title>
        <style>
            /* Reset */
            *{
                margin: 8;
                padding: 0;
                box-sizing:border-box;
            }

            .card {
                width: 200px;
                border: 1px solid #ccc;
                overflow: hidden;
                margin: 0;
                box-shadow: 2px 2px 8px rgb(0,0,0,0,1);
                text-align: center; /* ini memastikan teks tetap di tengah */
            }

            body {

                font-family:Arial, sans-serif;
                background-color: #754f63ff;
                
            }
            /*navbar*/

            nav{
                background-color: #55243cff;
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:10px 20px;

            }


            .logo{
                color:white;
                font-size: 20px;
                font-weight: bold;
                text-decoration:none;

            }

            .nav-links a {
              color: white;
              text-decoration: none;
              margin-left: 20px;
              font-size: 16px;
              transition: color 0.3s;

            }

            .btn {
  display: inline-block;
  padding: 8px 16px;
  background-color:  #ff9fcfff;  /* warna tombol */
  color: white;              /* warna teks */
  border-radius: 6px;        /* sudut melengkung */
  text-decoration: none;     /* hilangkan garis bawah */
  font-weight: bold;
  transition: 0.2s;
            }
            
             .nav-links a:hover {
                color:#ff5ccd;
            }
            .menu-container {
  display: flex;
  gap: 300px;        /* jarak antar card */
  justify-content: center; /* agar berada di tengah */
  flex-wrap: wrap;  /* supaya turun ke bawah kalau layar sempit */
}
.btn
            </style>
            </head>
            <body>

<nav>
  <a href= "#" class="logo">
    <img src="logo.jpeg.jpeg" width="120">
    </a>
    <div class="nav-links">
      <a href="home">home</a>
      <a href="about">about</a>
      <a href="services">services</a>
      <a href="contact">contact</a>
    </div>
    </nav>
        <div class="container">
            <div clsdd="row mt-3">
                <div class="col">
                    <h1>ALL MENU</h1>
           
        </div>
        </div>
        </div class="row">
            <div class="col-md-4"></div>
        </div>
        </div>
        </nav>
        <div class="menu-container">
        <div class='card' style='background: #864b68ff; color: black; text-align:center;'> 
        <img src="haluss.jpeg" width="160">
        <h3>BAKSO HALUS</h3>
        <p>bakso kecil, bakso besar, bihun, mie kuning, bawang goreng, sledri, sawi</p>
        <b>Rp 12.000</b>
        <a href="#" class="btn">buy</a>
    </div>

   <div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="kasars.jpeg" width="160">
        <h3>BAKSO KASAR</h3>
        <p>pangsit, bakso kasar besar, bakso besar urat, bihun, mie kuning, bawang goreng, sledri, sawi</p>
        <b>Rp 20.000</b>
        <a href="#" class="btn">buy</a>
    </div>


   <div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="tahus.jpeg" width="160">
        <h3>BAKSO TAHU</h3>
        <p>pangsit, bakso kecil urat, bakso besar urat, tahu, bihun, mie kuning, bawang goreng, sledri, sawi</p>
        <b>Rp 15.000</b>
        <a href="#" class="btn">buy</a>
    </div>


    <!-- Baris 2 (otomatis turun ke bawah) -->
<div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="tetelanss.jpeg" width="160">
        <h3>BAKSO TETELAN</h3>
        <p>pangsit, bakso kecil urat, bakso besar urat, tetelan, bihun, bawang goreng, sledri, sawi</p>
        <b>Rp22.000</b>
        <a href="#" class="btn">buy</a>
    </div>

   <div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="baksotulang.jpeg.jpeg" width="160">
        <h3>BAKSO TULANG</h3>
        <p>pangsit, bakso tulang besar, bakso kecil urat, bihun, mie kuning, bawang goreng, sledri, sawi</p>
        <b>Rp 23000</b>
        <a href="#" class="btn">buy</a>
    </div>

 <div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="urats.jpeg" width="160">
        <h3>BAKSO URAT</h3>
        <p>pangsit, bakso kecil urat, bakso besar urat, bihun, mie kuning, bawang goreng, sledri, sawi</p>
        <b>Rp18000</b>
        <a href="#" class="btn">buy</a>
    </div>

    
   <div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="mercons.jpeg" width="160">
        <h3>BAKSO MERCON</h3>
        <p>bakso kerucut besar berisi bakso kecil urat, bawang goreng</p>
        <b>Rp 25.000</b>
        <a href="#" class="btn">buy</a>
    </div>

 <div class='card' style='background: #864b68ff; color: black; text-align:center;'>
        <img src="mozaas.jpeg" width="160">
        <h3>BAKSO MOZA</h3>
        <p>pangsit, bakso kecil urat, bakso besar isi moza, tahu, bihun, mie kuning, bawang goreng, sledri, sawi</p>
        <b>Rp19.000</b>
        <a href="#" class="btn">buy</a>
    </div>


        </div>
        </div>
        </body>
        </html>