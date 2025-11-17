<?php
  $current_page = basename($_SERVER['PHP_SELF']);
?>

<nav>
  <ul>
    <li><a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>">HOME</a></li>
    <li><a href="music.php" class="<?= ($current_page == 'music.php') ? 'active' : '' ?>">MUSIC</a></li>
    <li><a href="film.php" class="<?= ($current_page == 'film.php') ? 'active' : '' ?>">FILM</a></li>
    <li><a href="about.php" class="<?= ($current_page == 'about.php') ? 'active' : '' ?>">ABOUT ME</a>
      <ul class="submenu">
        <li><a href="about.php" class="<?= ($current_page == 'about.php') ? 'active' : '' ?>">About Me</a></li>
        <li><a href="#hubungi" class="<?= ($current_page == 'contact.php') ? 'active' : '' ?>">Hubungi</a></li>
     </ul>
    </li>
  </ul>
</nav>