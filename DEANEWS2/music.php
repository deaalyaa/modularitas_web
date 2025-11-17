<?php
$view = $_GET['view'] ?? 'default';
$id   = $_GET['id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music - DeaNews</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/nav.css">
    <link rel="stylesheet" href="assets/css/music.css">
</head>
<body>
     <header><img src="assets/img/header1.png"></header>            
            <?php include 'includes/navbar.php'; ?>  
   <!-- Hero Section -->
<?php if ($view == 'default'): ?>
        <section class="hero">
           <div class="hero-text">
             <p class="meta">February 5, 2019 — Fiction — 1 Comment</p>
             <h1>At daybreak of the fifteenth day of my search</h1>
             <p>When the sun pushed above the horizon I could actually see the top end of the great monolithic sky…</p>
            </div>
            <div class="hero-image"></div>
             <img src="assets/img/hero.jpg" alt="Hero Image">
            </div>
        </section>
    <!-- Latest Stories Section -->
        <section class="latest">
          <h2>Latest Stories</h2>
            <div class="music-grid">
                <div class="music-card">
                  <a href="music.php?view=detail&id=1">
                  <img src="assets/img/music1.jpg" >
                  <h3>US Air Force: Why It’s The Best</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                  </a>
                </div>
                <div class="music-card">
                  <a href="music.php?view=detail&id=2">
                  <img src="assets/img/music2.jpg" alt="">
                  <h3>Story From Soldiers After World War: Historic View</h3>
                  <p>Labores molestiae veniam, cum harum doloremque.</p>
                  </a>
                </div>
                <div class="music-card">
                  <a href="music.php?view=detail&id=3">
                  <img src="assets/img/music3.jpg" alt="">
                  <h3>Donald Trump is back?</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                  </a>
                </div>
                <div class="music-card">
                  <a href="music.php?view=detail&id=1">
                  <img src="assets/img/music1.jpg" >
                  <h3>US Air Force: Why It’s The Best</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                  </a>
                </div>
                <div class="music-card">
                  <a href="music.php?view=detail&id=2">
                  <img src="assets/img/music2.jpg" alt="">
                  <h3>Story From Soldiers After World War: Historic View</h3>
                  <p>Labores molestiae veniam, cum harum doloremque.</p>
                  </a>
                </div>
                <div class="music-card">
                  <a href="music.php?view=detail&id=3">
                  <img src="assets/img/music3.jpg" alt="">
                  <h3>Donald Trump is back?</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                  </a>
                </div>
            </div>
        </section>

<?php elseif ($view == 'detail'): ?>

     <?php if ($id == 1): ?>
       <section class="music-detail">
        <div class="music-image">
        <img src="assets/img/music1.jpg" alt="Gambar Lagu">
<div class="music-lyrics">
    <h2>Lyrics of Staying by Lizzy McAlpine</h2>

    <h3>VERSE</h3>
    <p>
        Whisper to me, baby<br>
        I'm too far gone to care<br>
        I wish I coulda said what I meant when it was right there<br>
        Now I'm laying in bed with you<br>
        And you’re fallin' asleep<br>
        How can you look so peaceful<br>
        When you know I'm gonna leave?
    </p>

    <h3>CHORUS</h3>
    <p>
        What happens when you love me dry?<br>
        I give myself to help you get by<br>
        I keep on lyin’ and sweatin’ at night<br>
        Hold me until someone sends me a sign
    </p> 
  <!-- Tombol Back -->
    <div class="back-wrapper">
        <a href="music.php" class="back-btn">← Kembali</a>
    </div>
</div>
     </div>
    <div class="music-info">
      <h1 class="music-title">Judul Lagu: STAYING</h1>
      <p class="music-artist">Artist: Lizzy McAlpine</p>
      <p class="music-date">Rilis: 2024</p>

       <!-- Embed Spotify -->
        <iframe style="border-radius:12px"
                src="https://open.spotify.com/embed/track/3tcCT8WhAIeRW2Ey9M4bL5?utm_source=generator"
                width="100%" 
                height="152" 
                frameborder="0" 
                allowfullscreen="" 
                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
        </iframe>
        <p class="music-desc">
        Lagu ini menceritakan tentang kenangan manis masa lalu dan kehilangan seseorang yang dicintai.
        Dengan lirik yang emosional dan melodi lembut, “Memories” berhasil menyentuh banyak pendengar.
      </p>
     </div>
    </section>
======view 2=============
    <?php elseif ($id == 2): ?>
    <section class="music-detail">
 <div class="music-image">
        <img src="assets/img/music2.jpg" alt="Gambar Lagu">
<div class="music-lyrics">
    <h2>Lyrics of Staying by Lizzy McAlpine</h2>

    <h3>VERSE</h3>
    <p>
        Whisper to me, baby<br>
        I'm too far gone to care<br>
        I wish I coulda said what I meant when it was right there<br>
        Now I'm laying in bed with you<br>
        And you’re fallin' asleep<br>
        How can you look so peaceful<br>
        When you know I'm gonna leave?
    </p>

    <h3>CHORUS</h3>
    <p>
        What happens when you love me dry?<br>
        I give myself to help you get by<br>
        I keep on lyin’ and sweatin’ at night<br>
        Hold me until someone sends me a sign
    </p> 
  <!-- Tombol Back -->
    <div class="back-wrapper">
        <a href="music.php" class="back-btn">← Kembali</a>
    </div>
</div>
     </div>
    <div class="music-info">
      <h1 class="music-title">Judul Lagu: STAYING</h1>
      <p class="music-artist">Artist: Lizzy McAlpine</p>
      <p class="music-date">Rilis: 2024</p>

       <!-- Embed Spotify -->
        <iframe style="border-radius:12px"
                src="https://open.spotify.com/intl-id/track/5WOSNVChcadlsCRiqXE45K?si=26c0df3410ed4159"
                width="100%" 
                height="152" 
                frameborder="0" 
                allowfullscreen="" 
                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
        </iframe>
        <p class="music-desc">
        Lagu ini menceritakan tentang kenangan manis masa lalu dan kehilangan seseorang yang dicintai.
        Dengan lirik yang emosional dan melodi lembut, “Memories” berhasil menyentuh banyak pendengar.
      </p>
           </div>
</section>
 <?php elseif ($id == 3): ?>
<section class="music-detail">
 <div class="music-image">
        <img src="assets/img/music3.jpg" alt="Gambar Lagu">
<div class="music-lyrics">
    <h2>Lyrics of Staying by Lizzy McAlpine</h2>

    <h3>VERSE</h3>
    <p>
        Whisper to me, baby<br>
        I'm too far gone to care<br>
        I wish I coulda said what I meant when it was right there<br>
        Now I'm laying in bed with you<br>
        And you’re fallin' asleep<br>
        How can you look so peaceful<br>
        When you know I'm gonna leave?
    </p>

    <h3>CHORUS</h3>
    <p>
        What happens when you love me dry?<br>
        I give myself to help you get by<br>
        I keep on lyin’ and sweatin’ at night<br>
        Hold me until someone sends me a sign
    </p> 
  <!-- Tombol Back -->
    <div class="back-wrapper">
        <a href="music.php" class="back-btn">← Kembali</a>
    </div>
</div>
     </div>
    <div class="music-info">
      <h1 class="music-title">Judul Lagu: STAYING</h1>
      <p class="music-artist">Artist: Lizzy McAlpine</p>
      <p class="music-date">Rilis: 2024</p>

       <!-- Embed Spotify -->
        <iframe style="border-radius:12px"
                src="https://open.spotify.com/intl-id/track/3hEfpBHxgieRLz4t3kLNEg?si=63ce765862384db8"
                width="100%" 
                height="152" 
                frameborder="0" 
                allowfullscreen="" 
                allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture">
        </iframe>
        <p class="music-desc">
        Lagu ini menceritakan tentang kenangan manis masa lalu dan kehilangan seseorang yang dicintai.
        Dengan lirik yang emosional dan melodi lembut, “Memories” berhasil menyentuh banyak pendengar.
      </p>
           </div>
</section>
    <?php else: ?>

        <p>Data tidak ditemukan!</p>

    <?php endif; ?>

<?php endif; ?>
    <?php include 'includes/footer.php'; ?>
</body>
</html>