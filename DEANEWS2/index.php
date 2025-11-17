<!DOCTYPE html>
<html>
<head>
    <title>DeaNews</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div id="wrapper">
        <div id="container">            
            <header><img src="assets/img/header1.png"></header>            
            <?php include 'includes/navbar.php'; ?>  

          <div class="main-content">
            <!-- Sidebar Kiri -->
            <aside class="sidebar sidebar-left">
              <div class="sidebar-card">
               <img src="assets/img/sidebar1.jpg" class="sidebar-img-left">
                  <div>
                    <h5>20th Century Girl menjadi Film Tersedih</h5>
                    <p>FIlm ini di rilis tahun 2020 dan sampai sekarang penonton masih tidak menerima ending dari film tersebut waw</p>
                  </div>
              </div>

              <div class="sidebar-card">
                <img src="assets/img/sidebar2.jpg" class="sidebar-img-left">
                  <div>
                    <h5>Album Taylor Swifty Melonjak Pendengar hingga 5000 Pendengar Musik</h5>
                    <p>Banyak anak genz mulai relate tentang kehidupan percintaannya...</p>
                  </div>
              </div>

              <div class="sidebar-card">
                <img src="assets/img/sidebar3.jpg" class="sidebar-img-left">
                  <div>
                    <h5>Lagu Baru Afgan Berjudul KACAMATA Banyak diminati orang</h5>
                    <p>kamu pilih orang berkacamata atau tidak ya hm..</p>
                  </div>
              </div>

              <div class="sidebar-card">
                <img src="assets/img/sidebar4.jpg" class="sidebar-img-left">
                  <div>
                    <h5>Lagu Backburner dari Penyanyi Niki ini menjadi Favorit Gen-z</h5>
                    <p>siapa nih yang suka realte dengan lagu ini???</p>
                  </div>
              </div>
            </aside>

            <!-- Artikel Utama -->
            <article>
              <div id="single">
                <div id="t-image1" style="background:url(assets/img/berita1.jpg)">&nbsp;</div>
                  <p> FILM</p>
                    <div id="utama">
                      <a href="article/article1.html">
                      <h1>10 Film dengan Sad Ending Terbaik Tahun 2025</h1>
                      Badan Meteorologi, Klimatologi, dan Geofisika (BMKG) mengimbau masyarakat agar menghindari aktivitas di luar ruangan pada pukul 10.00–16.00 WIB selama periode cuaca panas ekstrem...
                      <p>BY JOKO 16 November 2025</p>
                      </a>
                    </div>
                </div>
            </article>

            <!-- Sidebar Kanan -->
            <aside class="sidebar sidebar-right">
              <div class="sidebar-card">
                <img src="assets/img/kanan1.jpg" class="sidebar-img-right">
                 <div>
                   <h5>Oil and Gasoline Price Surge: Why and Solutions</h5>
                   <p>Justo fabulas singulis at pri, saepe luptatum.</p>
                  </div>
              </div>
              
              <div class="sidebar-card">
                <img src="assets/img/kanan2.jpg" class="sidebar-img-right">
                  <div>
                    <h5>I Chose My Own Path To Be Successful</h5>
                    <p>Patrique assentior ea vim...</p>
                  </div>
               </div>
            </aside>
          </div>  <!-- Akhir main-content -->
          
          <section id="music" class="music-section">
            <h2 class="section-title">MUSIC </h2>
            <a href= "music.php" class="section-subtitle">VIEW ALL →</a>
              
              <div class="news-grid">
                <div class="news-card">
                  <a href="music.php?view=detail&id=1" >
                  <img src="assets/img/music1.jpg" >
                  <h3>US Air Force: Why It’s The Best</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                  </a>
                </div>
                <div class="news-card">
                  <img src="assets/img/music2.jpg" alt="">
                  <h3>Story From Soldiers After World War: Historic View</h3>
                  <p>Labores molestiae veniam, cum harum doloremque.</p>
                </div>
                <div class="news-card">
                  <img src="assets/img/music3.jpg" alt="">
                  <h3>Donald Trump is back?</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                </div>
                <div class="news-card">
                  <img src="assets/img/music4.jpg" alt="">
                  <h3>Oil and Gasoline Price Surge: Why and Solutions</h3>
                  <p>Justo fabulas singulis at pri, sapep luptatum.</p>
                </div>
              </div>
          </section>

          <section id="film" class="film-section">
            <h2 class="section-title">FILM </h2>
            <a href="film.php" class="section-subtitle">VIEW ALL →</a>

              <div class="news-grid">
                <div class="news-card">
                  <img src="assets/img/film1.jpg" alt="">
                  <h3>US Air Force: Why It’s The Best</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
                <div class="news-card">
                  <img src="assets/img/film2.jpg" alt="">
                  <h3>Story From Soldiers After World War: Historic View</h3>
                  <p>Labores molestiae veniam, cum harum doloremque.</p>
                </div>
                <div class="news-card">
                  <img src="assets/img/film3.jpg" alt="">
                  <h3>Donald Trump is back?</h3>
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                </div>
                <div class="news-card">
                  <img src="assets/img/film4.jpg" alt="">
                  <h3>Oil and Gasoline Price Surge: Why and Solutions</h3>
                  <p>Justo fabulas singulis at pri, sapep luptatum.</p>
                </div>
             </div>
          </section>
          <?php include 'includes/footer.php'; ?>           
        </div>        
    </div>
</body>
</html>