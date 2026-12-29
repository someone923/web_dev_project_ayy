<?php
session_start();
$conn=mysqli_connect("localhost","root","","thedatabase");?>
<!doctype html>
<html>
  <head>

    <title>Quizzy | Homepage</title>

    <link rel="icon" href="resources/img/icon.png">
    <link rel="stylesheet" href="css/main.css">

  </head>
  <body>
    <header>

      <a id="logo" href="homepage.php">
          <img src="resources/img/logo.png" draggable="false" alt="logo">
      </a>

      <?php
      if (isset($_SESSION["id_utilisateur"])) {
        if ($_SESSION["role"] == 'E') {
          echo <<<HTML
          <span class="piece">
            Pass Your Exams!
          </span>
          HTML;
        } else {
          if ($_SESSION["role"] == 'A') {
            echo <<<HTML
            <span class="piece">
              Review Students!
            </span>
            HTML;
          }
        }
      } else {
      echo <<<HTML
      <span class="piece">
        Join Us!
      </span>
      HTML;
      }
      ?>
      <span class="piece">
        Don't Know Where To Start?
      </span>
      <span class="piece" onclick="window.scrollTo(0, document.body.footer)">
        About Us!
      </span>

      <div id="buttons">
      <?php
      if(isset($_SESSION["id_utilisateur"])){
      echo <<<HTML
      <div id="profile">
        <img src="resources/img/profilepic.png" id="profilepic" alt="profilepic" draggable="false">
        <span id="profilename">
      HTML;
      $res = mysqli_query($conn,"SELECT * FROM utilisateur WHERE id_utilisateur='{$_SESSION["id_utilisateur"]}'");
      $row = mysqli_fetch_assoc($res);
      echo "{$row["nom"]} {$row["prenom"]}";
      echo <<<HTML
      </span>
      </div>
        <div id="log" class="move" onclick="if(confirm('Are you sure you wanna log out?')) location.href='logout.php'">
          Log Out!
        </div>
      HTML;
      } else {
        echo <<<HTML
          <div id="sign" class="move" onclick="location.href='signup.html'">
            Sign Up!
          </div>

          <div id="log" class="move" onclick="location.href='login.html'">
            Log In!
          </div>
        HTML;
      }
      echo <<<HTML
      </div>
      </header>
      <main>
        <div id="welcomer">
          <div class="miniwindow">
      HTML;

    if(isset($_SESSION["id_utilisateur"])) {

      $res=mysqli_query($conn,"SELECT * FROM utilisateur WHERE id_utilisateur='{$_SESSION["id_utilisateur"]}'");
      $row=mysqli_fetch_assoc($res);

      echo <<<HTML
      HTML;

      if ($_SESSION["role"] == 'E') {
        echo <<<HTML
            <div class="textzone">
              <div>
                <h3>Hey, student!</h3>
                <p>Your comfort is our priority!</p>
              </div>
              <div class="clickbox">
                Checkout The Exams!
              </div>
            </div>
            <div class="banner">
              <img src="resources/img/welcomer/idea.jpg" draggable="false" alt="idea">
            </div>
          </div>
        </div>
        HTML;
      } else {
        if ($_SESSION["role"] == 'A') {
          echo <<<HTML
              <div class="textzone">
                <div>
                  <h3>Welcomings to you, Admin!</h3>
                  <p>Proceed with identifying students & their scores</p>
                </div>
                <div class="clickbox">
                  Inspect Students List!
                </div>
              </div>
              <div class="banner">
                <img src="resources/img/welcomer/inspection.jpg" draggable="false" alt="inspection">
              </div>
            </div>
          </div>
          HTML;
        }
      }
    } else {
      echo <<<HTML
          <div class="textzone">
            <div>
              <h3>Every student is welcomed!</h3>
              <p>This is a space that endorses the student with the sole purpose of quantifying his capabilities and potential</p>
            </div>
            <div class="clickbox">
              Sign Up Now!
            </div>
          </div>
          <div class="banner">
            <img src="resources/img/welcomer/welcomed.jpg" draggable="false" alt="welcomed">
          </div>
        </div>
      </div>
      HTML;
    }

    if (isset($_SESSION["id_utilisateur"])) {
      if ($_SESSION["role"] != 'A') {
        echo <<<HTML
          <div id="followup">
            <div class="miniwindow">
              <div class="textzone">
                <div>
                  <h3>Already passed the exam?</h3>
                  <p>Time to view your auto-evaluated grades!</p>
                </div>
                <div class="clickbox">
                  View Results
                </div>
              </div>
              <div class="banner">
                <img src="resources/img/welcomer/view.jpg" draggable="false" alt="idea">
              </div>
            </div>

            <div class="miniwindow">

            </div>
          </div>
        HTML;
      }
      else {

      }
    }
    ?>
    </main>
    <footer>


      <div class="minisect">

        <span class="sectiontitle">
          About the company:
        </span>

        <p class="info">
          We're sincerely dedicated to bringing this project to the servitude of our students across the nation. Backed by a reliable staff, honesty in teamwork, & our supportive clients handing feedback for the enlightment to continue.
        </p>

      </div>

      <div class="minisect">

        <span class="sectiontitle">

        </span>


      </div>

      <div class="minisect">

        <span class="sectiontitle">
          Contact info:
        </span>

        <p class="info">Mail: developer-team@quizzy.net</p>
        <p class="info">Fix: 025 47 47 98</p>
        <p class="info">Urgent Helpline: (+213) 69 52 14 12</p>

      </div>


    </footer>
  </body>
</html>
