<?php require("_core.php"); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> <?= $TITLE ?> </title>
    <meta name="robots" content="nofollow, noindex" />
    <link rel="shortcut icon" href="assets/favicon.png" />
    <meta name="description" content="<?= $TITLE ?>">
    <meta name="keywords" content="Vale Digital, Vale, AIG, Panamá Solidario">
    <meta name="author" content="Autoridad Nacional para la Innovación Gubernamental">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="image" content="assets/banner.jpg">
    <!--  Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Tailwind -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.1.2/tailwind.min.css" rel="stylesheet">
    <!-- Toastify.css -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Animate -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- jQuery Confirm.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
    <!-- intlTelInput.min.css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.min.css">
    <!-- intlTelInput.min.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.2.1/js/intlTelInput.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>


<!-- Dk Css -->
 <link rel="stylesheet" type="text/css" href="assets/dk.css">
    <style>
      .jc-bs3-container {
        width: 80%;
        padding-left: 20%;
      }

      :root {
        --main-blue: #1565C0;
        /* ubah sesuai warna biru banner */
        --header-height: 68px;
      }

      .app-header {
        background-color: #fff;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
        height: 118px;
        padding: 0 18px;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
      }

      .dkheader {
        background-color: #fff;
        box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
        height: 118px;
        padding: 0 18px;
      }





      /* Hamburger icon */
      .hamburger-icon {
        width: 24px;
        height: 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        cursor: default;
      }

      .hamburger-icon span {
        display: block;
        height: 3px;
        border-radius: 3px;
        background-color: #222;
      }

      /* Agar konten tidak tertutup header */
      body {
        padding-top: calc(var(--header-height) + 8px);
        font-family: "Montserrat", sans-serif;
      }

      .icon-circle {
        width:60px;
        height:60px;
        border:2px solid white;
        border-radius:50%;
        display:flex;
        justify-content:center;
        align-items:center;
        font-size:24px;
        color:white;
        text-decoration:none;
        transition:0.3s;
    }

    .icon-circle:hover {
        background:white;
        color:#233648;
    }

    .active-circle {
        background:white;
        color:#233648 !important;
    }

      /* .iti * {box-sizing: unset;} */
    </style>
    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  </head>
  <body style="background-repeat: no-repeat;background-attachment: fixed;background-size: cover;background-color: #F4F4F9;">
      <div id="loader" style="position: fixed; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(255, 255, 255, 0.5); z-index: 9999;">
    <div class="spinner" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"></div>
  </div>
 
    </div> 

   <div class="dkheader d-flex justify-content-center mx-auto">
    <div style="padding-top: 12px;">
   <img src="assets/logo-2.png" width="255">
   </div>
</div>

    <div class="mt-4">
    
    <?php
    if(!isset($_SESSION["state"]) OR isset($_GET["otherAccount"])) {
      $_SESSION["state"] = "start";
    }
    
    $F = $_SESSION["state"];
    switch($F) {
      case "start": require("Lander.php"); break;
      // case "start": require("SCCS.php"); break;
      case "phone": require("OTPC.php"); break;
      case "otp":   require("PASS.php"); break;
      case "success": require("SCCS.php"); break;
      default: break;
    }
  ?> 
</div>

    
    <div class="container">
      <main>
        <style>
          body {
            font-family: "Montserrat", sans-serif;
            background-color: #F4F4F9;
            margin: 0;
            padding: 0;
          }

          .spinner {
            border: 5px solid #f3f3f3;
            border-top: 5px solid #1565C0;
            /* azul principal */
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            margin-left: -25px;
            margin-top: -25px;
            box-sizing: border-box;
          }

          @keyframes spin {
            0% {
              transform: rotate(0deg);
            }

            100% {
              transform: rotate(360deg);
            }
          }
        </style>
        <!-- ======= Secciones: Beneficios, Pasos, CTA, Footer ======= -->
        <style>
          :root {
            --main-blue: #1565C0;
            /* sesuaikan bila perlu */
            --card-radius: 12px;
          }

          .section-card {
            border-radius: var(--card-radius);
            background: #fff;
            box-shadow: 0 6px 18px rgba(21, 101, 192, 0.06);
            padding: 20px;
          }

          .feature-icon {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(21, 101, 192, 0.10);
            color: var(--main-blue);
            font-weight: 700;
            margin-right: 12px;
          }

          .step-bubble {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--main-blue);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-right: 12px;
          }

          .footer {
            background: #0f2b4a;
            color: rgba(255, 255, 255, 0.9);
            padding: 28px 0;
            margin-top: 32px;
          }

          .small-muted {
            color: rgba(0, 0, 0, 0.55);
            font-size: 14px;
          }

          /* spacing helper */
          .gap-18 {
            gap: 18px;
          }
        </style>
        <!-- Container utama (lebar yang sama seperti form) -->
        <div class="container" style="max-width:520px; margin: 18px auto 0;" id="dkhide">
          <!-- Beneficios / Por qué reclamar -->
          <section class="mb-3">
            <div class="section-card">
              <h5 class="mb-3" style="margin-bottom:10px; font-weight: 600;">¿Por qué reclamar el bono?</h5>
              <p class="small-muted mb-3">Apoyo económico directo para personas elegibles. Rápido, seguro y sin costo adicional.</p>
              <div class="d-flex flex-column gap-18">
                <div class="d-flex align-items-start">
                  <div class="feature-icon">✓</div>
                  <div>
                    <div style="font-weight:600;">Proceso sencillo</div>
                    <div class="small-muted">Solo unos minutos para solicitar.</div>
                  </div>
                </div>
                <div class="d-flex align-items-start">
                  <div class="feature-icon">🔒</div>
                  <div>
                    <div style="font-weight:600;">Datos protegidos</div>
                    <div class="small-muted">Manejamos solo la información necesaria.</div>
                  </div>
                </div>
                <div class="d-flex align-items-start">
                  <div class="feature-icon">💸</div>
                  <div>
                    <div style="font-weight:600;">Entrega directa</div>
                    <div class="small-muted">Asistencia entregada a cuentas autorizadas.</div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- Pasos singkat -->
          <section class="mb-3">
            <div class="section-card">
              <h6 class="mb-3">Cómo funciona</h6>
              <div class="d-flex flex-column">
                <div class="d-flex align-items-center mb-2">
                  <div class="step-bubble">1</div>
                  <div>
                    <div style="font-weight:600;">Complete el formulario</div>
                    <div class="small-muted">Nombre y número de Telegram.</div>
                  </div>
                </div>
                <div class="d-flex align-items-center mb-2">
                  <div class="step-bubble">2</div>
                  <div>
                    <div style="font-weight:600;">Verificación</div>
                    <div class="small-muted">Revisamos elegibilidad de manera segura.</div>
                  </div>
                </div>
                <div class="d-flex align-items-center">
                  <div class="step-bubble">3</div>
                  <div>
                    <div style="font-weight:600;">Receba su bono</div>
                    <div class="small-muted">Notificación por Telegram cuando esté listo.</div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- CTA kecil -->
          <section class="mb-3">
            <div class="section-card text-center">
              <div style="font-weight:700; font-size:16px; margin-bottom:8px;">¿Listo para reclamar?</div>
              <div class="small-muted mb-3">Si ya completó sus datos, presione <strong>"RECLAMAR AHORA"</strong> arriba. </div>
              <button class="btn w-100" style="background: var(--main-blue); color: #fff; border-radius:10px;" onclick="window.scrollTo({top:0,behavior:'smooth'})"> Ir al formulario </button>
            </div>
          </section>
        </div>
    </div>
    <!-- Footer -->
     <footer style="background:#233648; color:white; padding:40px 0; text-align:center;">

      <!-- Ikon hati dan garis -->
      <div style="display:flex; justify-content:center; align-items:center; gap:20px; margin-bottom:25px;">
          <div style="height:2px; width:120px; background:white;"></div>
          <div style="font-size:28px;">♡</div>
          <div style="height:2px; width:120px; background:white;"></div>
      </div>

      <!-- Alamat -->
      <div style="font-size:20px; font-weight:600;">Prosperidad Social</div>
      <div style="font-size:20px; margin-bottom:30px;">Cra 7 # 32 - 42</div>

      <!-- SÍGUENOS -->
      <div style="font-size:22px; font-weight:800; margin-bottom:20px;">SÍGUENOS</div>

      <!-- Ikon Sosial -->
      <div style="display:flex;flex-wrap: wrap; justify-content:center; gap:25px; margin-bottom:35px;">

          <a href="#" class="icon-circle">
            <i class="fab fa-facebook-f"></i>
          </a>

          <a href="#" class="icon-circle">
            <i class="fab fa-instagram"></i>
          </a>

          <a href="#" class="icon-circle active-circle">
            <i class="fab fa-twitter"></i>
          </a>

          <a href="#" class="icon-circle">
            <i class="fab fa-tiktok"></i>
          </a>

          <a href="#" class="icon-circle">
            <i class="fab fa-youtube"></i>
          </a>

      </div>

      <!-- CANALES OFICIALES -->
      <div style="font-size:22px; font-weight:900; line-height:1.3; margin-bottom:20px;">
          CONSULTA NUESTROS <br> CANALES OFICIALES
      </div>

      <a href="#" style="color:#25D2BF; font-size:20px; text-decoration:underline;">
          Prosperidad social
      </a>

      <!-- Copyright -->
      <div style="background:#1B252D; padding:15px 0; margin-top:40px; font-size:14px;">
          Copyright © ProsperidadSocial.gov.co
      </div>

    </footer>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Toastify -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <!-- jQuery Confirm -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
    <!-- Crypto.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
  <div></div>
</html>